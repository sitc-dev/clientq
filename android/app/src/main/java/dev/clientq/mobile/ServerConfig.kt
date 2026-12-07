package dev.clientq.mobile

import java.net.URI

data class Tenant(val id: Long, val name: String, val slug: String, val industry: String, val industryLabel: String, val url: String)
data class Industry(val id: String, val label: String)
data class Directory(val tenants: List<Tenant>, val industries: List<Industry>, val page: Int, val pages: Int, val total: Int)

class ServerConfig(baseUrl: String, debug: Boolean, val proxy: String) {
    val base = URI(baseUrl.trimEnd('/'))
    private val slugPattern = Regex("[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?")

    init {
        require(base.scheme in listOf("http", "https") && base.host != null && base.userInfo == null
            && base.query == null && base.fragment == null && base.path.isNullOrEmpty()) { "Invalid ClientQ server address." }
        require(debug || base.scheme == "https") { "Production ClientQ connections require HTTPS." }
    }

    fun tenantUrl(slug: String): String {
        require(slugPattern.matches(slug)) { "Enter a valid tenant slug." }
        return URI(base.scheme, null, "$slug.${base.host}", base.port, "/", null, null).toString()
    }

    fun validateTenant(tenant: Tenant): Tenant {
        require(URI(tenant.url) == URI(tenantUrl(tenant.slug))) { "The server returned an unsafe tenant address." }
        return tenant
    }

    fun isTenantPage(url: String, tenant: Tenant): Boolean {
        return try {
            val address = URI(url)
            val origin = URI(tenantUrl(tenant.slug))
            address.scheme == origin.scheme && address.host == origin.host && address.port == origin.port && address.userInfo == null
        } catch (_: java.net.URISyntaxException) {
            false
        }
    }
}
