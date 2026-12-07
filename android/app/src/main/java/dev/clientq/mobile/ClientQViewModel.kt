package dev.clientq.mobile

import android.webkit.CookieManager
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import java.io.IOException
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.Job
import kotlinx.coroutines.isActive
import kotlinx.coroutines.launch
import kotlinx.coroutines.suspendCancellableCoroutine
import kotlinx.coroutines.sync.Mutex
import kotlinx.coroutines.sync.withLock
import kotlinx.coroutines.withContext
import kotlin.coroutines.resume

data class WebTarget(val key: Int, val tenant: Tenant, val portal: Boolean, val url: String)

class ClientQViewModel(val config: ServerConfig, private val store: DeviceStore) : ViewModel() {
    private val api = ClientQApi(config)
    private val authMutex = Mutex()
    private val favoritesMutex = Mutex()
    private var searchJob: Job? = null
    private var openJob: Job? = null
    private var targetKey = 0
    private var retaining = false
    var query by mutableStateOf("")
    var industry by mutableStateOf("")
    var directory by mutableStateOf(Directory(emptyList(), emptyList(), 1, 1, 0))
        private set
    var favorites by mutableStateOf<List<Tenant>>(emptyList())
        private set
    var loading by mutableStateOf(true)
        private set
    var busy by mutableStateOf(false)
        private set
    var error by mutableStateOf<String?>(null)
        private set
    var selected by mutableStateOf<Tenant?>(null)
        private set
    var portal by mutableStateOf(false)
        private set
    var webTarget by mutableStateOf<WebTarget?>(null)
        private set
    var retainedSignIn by mutableStateOf(false)
        private set
    var loginRequired by mutableStateOf(false)
        private set

    init {
        viewModelScope.launch {
            try {
                val saved = withContext(Dispatchers.IO) { store.favorites() to store.lastPortal() }
                favorites = saved.first
                loading = false
                saved.second?.let { openTenant(it, true) } ?: search()
            } catch (e: IOException) {
                error = e.message
                loading = false
            }
        }
    }

    fun search(page: Int = 1) {
        val requestedQuery = query.trim()
        val requestedIndustry = industry
        searchJob?.cancel()
        searchJob = viewModelScope.launch {
            loading = true
            error = null
            try {
                directory = withContext(Dispatchers.IO) { api.search(requestedQuery, requestedIndustry, page) }
            } catch (e: IOException) {
                error = e.message
            } finally {
                if (isActive) loading = false
            }
        }
    }

    fun toggleSaved(tenant: Tenant) {
        viewModelScope.launch {
            try {
                favoritesMutex.withLock {
                    val next = if (favorites.any { it.slug == tenant.slug }) favorites.filterNot { it.slug == tenant.slug }
                        else favorites + tenant
                    withContext(Dispatchers.IO) { store.saveFavorites(next) }
                    favorites = next
                }
            } catch (e: IOException) {
                error = e.message
            }
        }
    }

    fun openManualTenant(slug: String) {
        try {
            val value = slug.trim().lowercase()
            openTenant(Tenant(0, value, value, "other", "Your tenant", config.tenantUrl(value)), true)
        } catch (e: IllegalArgumentException) {
            error = e.message
        }
    }

    fun openTenant(tenant: Tenant, staffPortal: Boolean) {
        openJob?.cancel()
        selected = config.validateTenant(tenant)
        portal = staffPortal
        retainedSignIn = false
        loginRequired = false
        webTarget = null
        error = null
        openJob = viewModelScope.launch {
            busy = true
            try {
                authMutex.withLock {
                    retainedSignIn = false
                    if (staffPortal) {
                        val token = withContext(Dispatchers.IO) { store.token(tenant.slug) }
                        if (token != null) {
                            try {
                                val response = withContext(Dispatchers.IO) { api.session(tenant, "restore", token) }
                                requireSuccess(response)
                                applyCookies(tenant, response)
                                if (selected?.slug == tenant.slug && portal) retainedSignIn = true
                            } catch (e: ApiException) {
                                if (e.status != 401) throw e
                                withContext(Dispatchers.IO) { store.removeToken(tenant.slug) }
                                clearCookies(tenant)
                            }
                        }
                    } else {
                        withContext(Dispatchers.IO) { store.rememberPortal(null) }
                    }
                    loginRequired = staffPortal && !retainedSignIn
                    if (!loginRequired) {
                        val path = if (staffPortal) "admin/dashboard" else ""
                        webTarget = WebTarget(++targetKey, tenant, staffPortal, tenant.url + path)
                    }
                    if (retainedSignIn) withContext(Dispatchers.IO) { store.rememberPortal(tenant) }
                }
            } catch (e: IOException) {
                error = e.message
            } finally {
                if (isActive) busy = false
            }
        }
    }

    fun login(email: String, password: String) {
        val tenant = selected ?: return
        if (busy || !loginRequired) return
        viewModelScope.launch {
            busy = true
            error = null
            try {
                authMutex.withLock {
                    val response = withContext(Dispatchers.IO) { api.login(tenant, email, password, store.deviceId()) }
                    requireSuccess(response)
                    applyCookies(tenant, response)
                    val changePassword = response.json.optBoolean("password_change_required")
                    if (!changePassword) {
                        val token = response.json.optString("device_token")
                        if (!token.matches(Regex("[A-Za-z0-9_-]{43}"))) throw IOException("The server returned an invalid device credential.")
                        withContext(Dispatchers.IO) {
                            store.saveToken(tenant.slug, token)
                            store.rememberPortal(tenant)
                        }
                    }
                    if (selected?.slug == tenant.slug && portal) {
                        retainedSignIn = !changePassword
                        loginRequired = false
                        webTarget = WebTarget(++targetKey, tenant, true,
                            tenant.url + if (changePassword) "admin/set-password" else "admin/dashboard")
                    }
                }
            } catch (e: IOException) {
                error = e.message
            } finally {
                busy = false
            }
        }
    }

    fun forgotPassword() {
        val tenant = selected ?: return
        loginRequired = false
        webTarget = WebTarget(++targetKey, tenant, true, tenant.url + "admin/forgot-password")
    }

    fun retainWebLogin(tenant: Tenant) {
        if (!portal || selected?.slug != tenant.slug || retainedSignIn || retaining) return
        retaining = true
        viewModelScope.launch {
            try {
                authMutex.withLock {
                    if (selected?.slug != tenant.slug || !portal) return@withLock
                    val current = withContext(Dispatchers.IO) { api.session(tenant) }
                    val csrf = current.json.optString("csrf_token").takeIf { it.isNotEmpty() }
                        ?: throw IOException("The server did not provide a valid session token.")
                    val response = withContext(Dispatchers.IO) {
                        api.session(tenant, "create", csrf = csrf, deviceId = store.deviceId())
                    }
                    requireSuccess(response)
                    val token = response.json.optString("device_token")
                    if (!token.matches(Regex("[A-Za-z0-9_-]{43}"))) throw IOException("The server returned an invalid device credential.")
                    withContext(Dispatchers.IO) {
                        store.saveToken(tenant.slug, token)
                        store.rememberPortal(tenant)
                    }
                    applyCookies(tenant, response)
                    if (selected?.slug == tenant.slug && portal) retainedSignIn = true
                }
            } catch (e: IOException) {
                error = "Sign-in was not retained: ${e.message}"
            } finally {
                retaining = false
            }
        }
    }

    fun signOut() {
        val tenant = selected ?: return
        viewModelScope.launch {
            busy = true
            error = null
            try {
                authMutex.withLock {
                    val token = withContext(Dispatchers.IO) { store.token(tenant.slug) }
                    if (token != null) {
                        try {
                            val response = withContext(Dispatchers.IO) { api.session(tenant, "revoke", token) }
                            requireSuccess(response)
                        } catch (e: ApiException) {
                            if (e.status != 401) throw e
                        }
                    } else {
                        requireSuccess(withContext(Dispatchers.IO) { api.logoutWeb(tenant) })
                    }
                    withContext(Dispatchers.IO) {
                        store.removeToken(tenant.slug)
                        store.rememberPortal(null)
                    }
                    clearCookies(tenant)
                    retainedSignIn = false
                    selected = null
                    webTarget = null
                }
            } catch (e: IOException) {
                error = "Sign-out could not be completed: ${e.message}"
            } finally {
                busy = false
            }
        }
    }

    fun backToTenants() {
        openJob?.cancel()
        selected = null
        webTarget = null
        busy = false
        viewModelScope.launch {
            try { authMutex.withLock { withContext(Dispatchers.IO) { store.rememberPortal(null) } } }
            catch (e: IOException) { error = e.message }
        }
    }

    fun reportError(message: String) { error = message }
    fun dismissError() { error = null }

    private fun requireSuccess(response: ApiResponse) {
        if (!response.json.optBoolean("success")) throw IOException("The server did not confirm the operation.")
    }

    private suspend fun applyCookies(tenant: Tenant, response: ApiResponse) {
        for (cookie in response.cookies) {
            val accepted = suspendCancellableCoroutine { continuation ->
                CookieManager.getInstance().setCookie(tenant.url, cookie) { continuation.resume(it) }
            }
            if (!accepted) throw IOException("The portal session cookie could not be saved.")
        }
        CookieManager.getInstance().flush()
    }

    private suspend fun clearCookies(tenant: Tenant) {
        val manager = CookieManager.getInstance()
        val names = manager.getCookie(tenant.url + "admin/").orEmpty().split(';')
            .map { it.substringBefore('=').trim() }.filter { it.isNotEmpty() }
        for (name in names) {
            for (path in listOf("/", "/admin", "/admin/")) {
                suspendCancellableCoroutine { continuation ->
                    manager.setCookie(tenant.url, "$name=; Max-Age=0; Path=$path") { continuation.resume(it) }
                }
            }
        }
        manager.flush()
    }
}
