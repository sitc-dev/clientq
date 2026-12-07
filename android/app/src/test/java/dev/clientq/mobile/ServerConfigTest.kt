package dev.clientq.mobile

import org.junit.Assert.*
import org.junit.Test

class ServerConfigTest {
    private val config = ServerConfig("http://clientq.local:8080", true, "")
    private val tenant = Tenant(1, "Fictional Barber", "demo", "barbershop", "Barbershops", config.tenantUrl("demo"))

    @Test fun tenantAddressesRetainTheDevelopmentPortAndOnlyAllowTheirOwnOrigin() {
        assertEquals("http://demo.clientq.local:8080/", tenant.url)
        assertTrue(config.isTenantPage("${tenant.url}admin/dashboard", tenant))
        assertFalse(config.isTenantPage("http://other.clientq.local:8080/admin/dashboard", tenant))
        assertFalse(config.isTenantPage("http://demo.clientq.local:8090/admin/dashboard", tenant))
        assertFalse(config.isTenantPage("https://example.com/", tenant))
        assertFalse(config.isTenantPage("file:///etc/passwd", tenant))
    }
    @Test(expected = IllegalArgumentException::class)
    fun productionRejectsCleartextServers() { ServerConfig("http://clientq.local:8080", false, "") }
    @Test(expected = IllegalArgumentException::class)
    fun directoryCannotSupplyAnExternalCredentialDestination() {
        config.validateTenant(tenant.copy(url = "https://example.com/"))
    }
    @Test(expected = IllegalArgumentException::class)
    fun malformedSlugsCannotEscapeTheTenantHost() { config.tenantUrl("demo.example.com") }
}
