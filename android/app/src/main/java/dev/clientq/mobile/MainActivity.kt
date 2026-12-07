package dev.clientq.mobile

import android.annotation.SuppressLint
import android.content.ActivityNotFoundException
import android.content.Intent
import android.net.Uri
import android.os.Bundle
import android.webkit.ValueCallback
import android.webkit.WebChromeClient
import android.webkit.WebResourceError
import android.webkit.WebResourceRequest
import android.webkit.WebResourceResponse
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import androidx.activity.ComponentActivity
import androidx.activity.compose.BackHandler
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.text.KeyboardActions
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.input.ImeAction
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.viewinterop.AndroidView
import androidx.lifecycle.ViewModelProvider
import androidx.webkit.ProxyConfig
import androidx.webkit.ProxyController
import androidx.webkit.WebViewFeature
import java.util.concurrent.Executor

class MainActivity : ComponentActivity() {
    private var uploadCallback: ValueCallback<Array<Uri>>? = null
    private val upload = registerForActivityResult(ActivityResultContracts.StartActivityForResult()) { result ->
        uploadCallback?.onReceiveValue(WebChromeClient.FileChooserParams.parseResult(result.resultCode, result.data))
        uploadCallback = null
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()
        val config = ServerConfig(BuildConfig.BASE_URL, BuildConfig.DEBUG, BuildConfig.DEV_PROXY)
        if (config.proxy.isNotEmpty()) {
            if (!WebViewFeature.isFeatureSupported(WebViewFeature.PROXY_OVERRIDE)) {
                setContent { Text("This WebView does not support the local development proxy. Update WebView or use HTTPS.") }
                return
            }
            ProxyController.getInstance().setProxyOverride(
                ProxyConfig.Builder().addProxyRule(config.proxy, ProxyConfig.MATCH_HTTP).build(),
                Executor { runOnUiThread(it) }
            ) { showApp(config) }
        } else {
            showApp(config)
        }
    }

    private fun showApp(config: ServerConfig) {
        val factory = object : ViewModelProvider.Factory {
            override fun <T : androidx.lifecycle.ViewModel> create(modelClass: Class<T>): T {
                return modelClass.cast(ClientQViewModel(config, DeviceStore(applicationContext, config)))!!
            }
        }
        val model = ViewModelProvider(this, factory)[ClientQViewModel::class.java]
        setContent {
            MaterialTheme(colorScheme = lightColorScheme(primary = Color(0xFFDC2626), secondary = Color(0xFF111827))) {
                ClientQApp(model)
            }
        }
    }

    @OptIn(ExperimentalMaterial3Api::class)
    @Composable
    private fun ClientQApp(model: ClientQViewModel) {
        var savedTab by remember { mutableStateOf(false) }
        var manualDialog by remember { mutableStateOf(false) }
        var manualSlug by remember { mutableStateOf("") }
        Scaffold(topBar = {
            TopAppBar(title = { Text(model.selected?.name ?: "ClientQ") }, navigationIcon = {
                if (model.selected != null) TextButton(onClick = model::backToTenants) { Text("Tenants") }
            }, actions = {
                if (model.selected == null) TextButton(onClick = { manualDialog = true }) { Text("Staff login") }
            })
        }) { padding ->
            Column(Modifier.fillMaxSize().padding(padding)) {
                model.error?.let { message ->
                    Surface(color = MaterialTheme.colorScheme.errorContainer) {
                        Column(Modifier.fillMaxWidth().padding(12.dp)) {
                            Text(message, color = MaterialTheme.colorScheme.onErrorContainer)
                            Row {
                                TextButton(onClick = model::dismissError) { Text("Dismiss") }
                                TextButton(onClick = {
                                    model.selected?.let { model.openTenant(it, model.portal) } ?: model.search()
                                }) { Text("Retry") }
                            }
                        }
                    }
                }
                val target = model.webTarget
                if (model.selected != null) {
                    Row(Modifier.fillMaxWidth().padding(horizontal = 12.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                        TextButton(onClick = { model.selected?.let { external(it.url, model) } }) { Text("Open in browser") }
                        if (model.portal && !model.loginRequired) TextButton(onClick = model::signOut, enabled = !model.busy) { Text("Sign out") }
                    }
                    if (model.portal && model.retainedSignIn) {
                        Text("Signed in on this device until you sign out or your access changes.",
                            style = MaterialTheme.typography.bodySmall, modifier = Modifier.padding(horizontal = 16.dp, vertical = 4.dp))
                    }
                    if (model.busy) LinearProgressIndicator(Modifier.fillMaxWidth())
                    if (model.loginRequired) {
                        var email by remember(model.selected?.slug) { mutableStateOf("") }
                        var password by remember(model.selected?.slug) { mutableStateOf("") }
                        Column(Modifier.fillMaxWidth().padding(24.dp), verticalArrangement = Arrangement.spacedBy(12.dp)) {
                            Text("Staff / admin sign-in", style = MaterialTheme.typography.headlineSmall)
                            OutlinedTextField(value = email, onValueChange = { email = it }, label = { Text("Email") },
                                singleLine = true, modifier = Modifier.fillMaxWidth(), enabled = !model.busy,
                                keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Email, imeAction = ImeAction.Next))
                            OutlinedTextField(value = password, onValueChange = { password = it }, label = { Text("Password") },
                                singleLine = true, modifier = Modifier.fillMaxWidth(), enabled = !model.busy,
                                visualTransformation = PasswordVisualTransformation(),
                                keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password, imeAction = ImeAction.Done),
                                keyboardActions = KeyboardActions(onDone = { model.login(email, password); password = "" }))
                            Button(onClick = { model.login(email, password); password = "" },
                                enabled = !model.busy && email.isNotBlank() && password.isNotEmpty(),
                                modifier = Modifier.fillMaxWidth()) { Text("Log in") }
                            TextButton(onClick = model::forgotPassword, enabled = !model.busy) { Text("Forgot password?") }
                            Text("Your sign-in stays on this device until you sign out or your account access changes.",
                                style = MaterialTheme.typography.bodySmall)
                        }
                    }
                    if (target != null) PortalWebView(target, model, Modifier.weight(1f))
                } else {
                    TabRow(selectedTabIndex = if (savedTab) 1 else 0) {
                        Tab(selected = !savedTab, onClick = { savedTab = false }, text = { Text("Find tenants") })
                        Tab(selected = savedTab, onClick = { savedTab = true }, text = { Text("Saved (${model.favorites.size})") })
                    }
                    if (!savedTab) {
                        var chooseIndustry by remember { mutableStateOf(false) }
                        Column(Modifier.fillMaxWidth().padding(16.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                            OutlinedTextField(value = model.query, onValueChange = { model.query = it }, label = { Text("Business name or tenant slug") },
                                singleLine = true, modifier = Modifier.fillMaxWidth(), keyboardOptions = KeyboardOptions(imeAction = ImeAction.Search),
                                keyboardActions = KeyboardActions(onSearch = { model.search() }))
                            Box {
                                OutlinedButton(onClick = { chooseIndustry = true }, modifier = Modifier.fillMaxWidth()) {
                                    Text("Industry: " + (model.directory.industries.find { it.id == model.industry }?.label ?: "All industries"))
                                }
                                DropdownMenu(expanded = chooseIndustry, onDismissRequest = { chooseIndustry = false }) {
                                    for (item in listOf(Industry("", "All industries")) + model.directory.industries) {
                                        DropdownMenuItem(text = { Text(item.label) }, onClick = {
                                            model.industry = item.id
                                            chooseIndustry = false
                                            model.search()
                                        })
                                    }
                                }
                            }
                            Button(onClick = { model.search() }, enabled = !model.loading, modifier = Modifier.fillMaxWidth()) { Text("Search") }
                            Text("Only active businesses that opt in are listed.", style = MaterialTheme.typography.bodySmall)
                        }
                    }
                    if (model.loading && !savedTab) LinearProgressIndicator(Modifier.fillMaxWidth())
                    val tenants = if (savedTab) model.favorites else model.directory.tenants
                    LazyColumn(Modifier.weight(1f), contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(12.dp)) {
                        if (tenants.isEmpty() && (savedTab || !model.loading)) item {
                            Text(if (savedTab) "Save a tenant to find it here next time." else "No listed tenants found. Try another name or industry.")
                        }
                        items(tenants, key = { it.slug }) { tenant ->
                            Card(Modifier.fillMaxWidth()) {
                                Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                                    Text(tenant.name, style = MaterialTheme.typography.titleLarge)
                                    Text(tenant.industryLabel + " | " + tenant.slug, style = MaterialTheme.typography.bodyMedium)
                                    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                        TextButton(onClick = { model.toggleSaved(tenant) }) {
                                            Text(if (model.favorites.any { it.slug == tenant.slug }) "Remove saved" else "Save tenant")
                                        }
                                        Button(onClick = { model.openTenant(tenant, false) }) { Text("Waitlist") }
                                    }
                                    TextButton(onClick = { model.openTenant(tenant, true) }) { Text("Staff / admin sign-in") }
                                }
                            }
                        }
                        if (!savedTab && model.directory.pages > 1) item {
                            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                TextButton(enabled = model.directory.page > 1 && !model.loading, onClick = { model.search(model.directory.page - 1) }) { Text("Previous") }
                                Text("${model.directory.page} / ${model.directory.pages}", Modifier.padding(top = 12.dp))
                                TextButton(enabled = model.directory.page < model.directory.pages && !model.loading, onClick = { model.search(model.directory.page + 1) }) { Text("Next") }
                            }
                        }
                    }
                }
            }
        }
        if (manualDialog) AlertDialog(onDismissRequest = { manualDialog = false }, title = { Text("Staff / admin sign-in") },
            text = {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("Your business may be unlisted. Enter the slug from its ClientQ address.")
                    OutlinedTextField(value = manualSlug, onValueChange = { manualSlug = it }, label = { Text("Tenant slug (for example, demo)") }, singleLine = true)
                }
            }, confirmButton = { TextButton(onClick = { manualDialog = false; model.openManualTenant(manualSlug) }) { Text("Open portal") } },
            dismissButton = { TextButton(onClick = { manualDialog = false }) { Text("Cancel") } })
    }

    @SuppressLint("SetJavaScriptEnabled")
    @Composable
    private fun PortalWebView(target: WebTarget, model: ClientQViewModel, modifier: Modifier) {
        var web by remember(target.key) { mutableStateOf<WebView?>(null) }
        BackHandler {
            if (web?.canGoBack() == true) web?.goBack() else model.backToTenants()
        }
        AndroidView(modifier = modifier.fillMaxWidth(), factory = { context ->
            WebView(context).apply {
                settings.javaScriptEnabled = true
                settings.domStorageEnabled = true
                settings.allowFileAccess = false
                settings.allowContentAccess = false
                settings.mixedContentMode = WebSettings.MIXED_CONTENT_NEVER_ALLOW
                WebView.setWebContentsDebuggingEnabled(BuildConfig.DEBUG)
                webViewClient = object : WebViewClient() {
                    override fun shouldOverrideUrlLoading(view: WebView, request: WebResourceRequest): Boolean {
                        val url = request.url.toString()
                        if (!request.isForMainFrame) return false
                        if (!model.config.isTenantPage(url, target.tenant)) {
                            external(url, model)
                            return true
                        }
                        if (target.portal && request.url.path?.removeSuffix(".php")?.trimEnd('/') == "/admin/logout") {
                            model.signOut()
                            return true
                        }
                        return false
                    }
                    override fun onPageFinished(view: WebView, url: String) {
                        if (!model.config.isTenantPage(url, target.tenant) || !target.portal) return
                        val path = Uri.parse(url).path.orEmpty().removeSuffix(".php").trimEnd('/')
                        if (path == "/admin/login" && model.retainedSignIn && model.webTarget?.key == target.key) {
                            model.openTenant(target.tenant, true)
                            return
                        }
                        val publicPages = listOf("/admin/login", "/admin/logout", "/admin/set-password", "/admin/forgot-password", "/admin/reset-password")
                        if (path.startsWith("/admin/") && !path.startsWith("/admin/api/") && path !in publicPages) model.retainWebLogin(target.tenant)
                    }
                    override fun onReceivedError(view: WebView, request: WebResourceRequest, error: WebResourceError) {
                        if (request.isForMainFrame) model.reportError("The tenant page could not be loaded. Check your connection and try again.")
                    }
                    override fun onReceivedHttpError(view: WebView, request: WebResourceRequest, response: WebResourceResponse) {
                        if (request.isForMainFrame && response.statusCode >= 400) model.reportError("The tenant page is unavailable (HTTP ${response.statusCode}).")
                    }
                }
                webChromeClient = object : WebChromeClient() {
                    override fun onShowFileChooser(view: WebView, callback: ValueCallback<Array<Uri>>, params: FileChooserParams): Boolean {
                        uploadCallback?.onReceiveValue(null)
                        uploadCallback = callback
                        return try {
                            upload.launch(params.createIntent())
                            true
                        } catch (_: ActivityNotFoundException) {
                            uploadCallback = null
                            model.reportError("No file picker is available on this device.")
                            false
                        }
                    }
                }
                setDownloadListener { url, _, _, _, _ ->
                    if (url.startsWith("blob:")) model.reportError("For this download, use Open in browser and download it from that page.")
                    else external(url, model)
                }
                web = this
            }
        }, update = { view ->
            if (view.tag != target.key) {
                view.tag = target.key
                view.loadUrl(target.url)
            }
        }, onRelease = { view ->
            view.stopLoading()
            view.destroy()
            web = null
        })
    }

    private fun external(url: String, model: ClientQViewModel) {
        val uri = Uri.parse(url)
        if (uri.scheme !in listOf("http", "https", "tel", "mailto")) {
            model.reportError("This link cannot be opened in the app.")
            return
        }
        try { startActivity(Intent(Intent.ACTION_VIEW, uri)) }
        catch (_: ActivityNotFoundException) { model.reportError("No application is available to open this link.") }
    }

    override fun onDestroy() {
        uploadCallback?.onReceiveValue(null)
        uploadCallback = null
        super.onDestroy()
    }
}
