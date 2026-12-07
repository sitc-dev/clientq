package dev.clientq.mobile

import android.webkit.CookieManager
import java.io.IOException
import java.net.HttpURLConnection
import java.net.InetSocketAddress
import java.net.Proxy
import java.net.URI
import java.net.URLEncoder
import org.json.JSONException
import org.json.JSONObject

class ApiException(val status: Int, message: String) : IOException(message)
data class ApiResponse(val json: JSONObject, val cookies: List<String>)

class ClientQApi(private val config: ServerConfig) {
    fun search(query: String, industry: String, page: Int): Directory {
        val encode = { value: String -> URLEncoder.encode(value, "UTF-8") }
        val response = request("${config.base}/api/mobile-tenants?q=${encode(query)}&industry=${encode(industry)}&page=$page").json
        try {
            val tenants = response.getJSONArray("tenants")
            val industries = response.getJSONArray("industries")
            return Directory(
                List(tenants.length()) { index ->
                    val row = tenants.getJSONObject(index)
                    config.validateTenant(Tenant(row.getLong("id"), row.getString("name"), row.getString("slug"),
                        row.getString("industry"), row.getString("industry_label"), row.getString("url")))
                },
                List(industries.length()) { index ->
                    val row = industries.getJSONObject(index)
                    Industry(row.getString("id"), row.getString("label"))
                },
                response.getInt("page"), response.getInt("total_pages"), response.getInt("total")
            )
        } catch (e: JSONException) {
            throw IOException("The directory returned an invalid response.", e)
        } catch (e: IllegalArgumentException) {
            throw IOException("The directory returned an unsafe tenant address.", e)
        }
    }

    fun session(tenant: Tenant, action: String? = null, token: String? = null, csrf: String? = null, deviceId: String? = null): ApiResponse {
        config.validateTenant(tenant)
        val body = action?.let {
            JSONObject().put("action", it).apply {
                if (csrf != null) put("csrf_token", csrf)
                if (deviceId != null) put("device_id", deviceId)
            }
        }
        return request("${tenant.url}admin/api/mobile-session", body, token, true)
    }

    fun logoutWeb(tenant: Tenant): ApiResponse {
        config.validateTenant(tenant)
        return request("${tenant.url}admin/logout", cookies = true, logout = true)
    }

    fun login(tenant: Tenant, email: String, password: String, deviceId: String): ApiResponse {
        config.validateTenant(tenant)
        val body = JSONObject().put("action", "login").put("email", email.trim())
            .put("password", password).put("device_id", deviceId)
        return request("${tenant.url}admin/api/mobile-session", body)
    }

    private fun request(url: String, body: JSONObject? = null, token: String? = null, cookies: Boolean = false, logout: Boolean = false): ApiResponse {
        val address = URI(url).toURL()
        val connection = if (config.proxy.isNotEmpty() && address.protocol == "http") {
            val parts = config.proxy.split(':')
            address.openConnection(Proxy(Proxy.Type.HTTP, InetSocketAddress(parts[0], parts[1].toInt())))
        } else {
            address.openConnection()
        } as HttpURLConnection
        try {
            connection.connectTimeout = 15000
            connection.readTimeout = 20000
            connection.instanceFollowRedirects = false
            connection.setRequestProperty("Accept", "application/json")
            if (cookies) CookieManager.getInstance().getCookie(url)?.let { connection.setRequestProperty("Cookie", it) }
            if (token != null) connection.setRequestProperty("Authorization", "Bearer $token")
            if (body != null) {
                connection.requestMethod = "POST"
                connection.doOutput = true
                connection.setRequestProperty("Content-Type", "application/json; charset=UTF-8")
                val bytes = body.toString().toByteArray(Charsets.UTF_8)
                connection.setFixedLengthStreamingMode(bytes.size)
                connection.outputStream.use { it.write(bytes) }
            }
            val status = connection.responseCode
            val setCookies = connection.headerFields.filterKeys { it?.equals("Set-Cookie", true) == true }.values.flatten()
            if (logout && status == 302) {
                return ApiResponse(JSONObject().put("success", true), setCookies)
            }
            val stream = if (status in 200..299) connection.inputStream else connection.errorStream
            val text = stream?.bufferedReader(Charsets.UTF_8)?.use { it.readText() }
                ?: throw IOException("The server returned an empty response.")
            val json = try { JSONObject(text) } catch (e: JSONException) { throw IOException("The server returned an invalid response (HTTP $status).", e) }
            if (status !in 200..299) throw ApiException(status, json.optString("error", "The request failed (HTTP $status)."))
            return ApiResponse(json, setCookies)
        } finally {
            connection.disconnect()
        }
    }
}
