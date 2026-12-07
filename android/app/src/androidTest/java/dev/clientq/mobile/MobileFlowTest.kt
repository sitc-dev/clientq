package dev.clientq.mobile

import android.view.View
import android.view.ViewGroup
import android.webkit.CookieManager
import android.webkit.WebView
import androidx.compose.ui.test.*
import androidx.compose.ui.test.junit4.createAndroidComposeRule
import androidx.test.platform.app.InstrumentationRegistry
import java.util.concurrent.CountDownLatch
import java.util.concurrent.TimeUnit
import java.util.concurrent.atomic.AtomicReference
import org.junit.Assert.*
import org.junit.FixMethodOrder
import org.junit.Rule
import org.junit.Test
import org.junit.runners.MethodSorters

@FixMethodOrder(MethodSorters.NAME_ASCENDING)
class MobileFlowTest {
    @get:Rule
    val rule = createAndroidComposeRule<MainActivity>()
    private val slug = requireNotNull(InstrumentationRegistry.getArguments().getString("tenant_slug")).also {
        require(it.matches(Regex("mobile-test-[a-f0-9]{12}"))) { "Use an isolated mobile fixture on a disposable emulator." }
    }

    private fun waitForText(text: String, substring: Boolean = false) {
        rule.waitUntil(120_000) { rule.onAllNodesWithText(text, substring).fetchSemanticsNodes().isNotEmpty() }
    }

    private fun webView(view: View): WebView? {
        if (view is WebView) return view
        if (view is ViewGroup) {
            for (index in 0 until view.childCount) {
                webView(view.getChildAt(index))?.let { return it }
            }
        }
        return null
    }

    private fun js(script: String): String {
        val result = AtomicReference<String>()
        val done = CountDownLatch(1)
        rule.activityRule.scenario.onActivity { activity ->
            val web = requireNotNull(webView(activity.window.decorView)) { "The embedded tenant page is missing." }
            web.evaluateJavascript(script) { value -> result.set(value); done.countDown() }
        }
        assertTrue("WebView evaluation timed out.", done.await(20, TimeUnit.SECONDS))
        return result.get()
    }

    private fun waitForJs(condition: String) {
        rule.waitUntil(120_000) { js("Boolean($condition)") == "true" }
    }

    private fun findTenant() {
        waitForText("Business name or tenant slug")
        rule.onNodeWithText("Business name or tenant slug").performTextReplacement(slug)
        rule.onNodeWithText("Search").performClick()
        waitForText("Android Test Barbers")
    }

    @Test
    fun test1IndustrySavedTenantAndWebSignup() {
        findTenant()
        rule.onNodeWithText("Industry: All industries").performClick()
        rule.onNodeWithText("Healthcare").performClick()
        waitForText("No listed tenants found. Try another name or industry.")
        rule.onNodeWithText("Industry: Healthcare").performClick()
        rule.onNodeWithText("Barbershops").performClick()
        waitForText("Android Test Barbers")
        rule.onNodeWithText("Save tenant").performClick()
        waitForText("Saved (1)")
        rule.activityRule.scenario.recreate()
        waitForText("Saved (1)")
        rule.onNodeWithText("Saved (1)").performClick()
        waitForText("Android Test Barbers")
        rule.onNodeWithText("Waitlist").performClick()
        waitForJs("document.getElementById('signupTab')")
        js("document.getElementById('signupTab').click()")
        waitForJs("!document.getElementById('waitlistSignupFields').disabled && document.querySelector('#staffSelect option[value=\"any\"]')")
        js("""
            document.getElementById('clientName').value = 'Jamie Example';
            document.getElementById('clientPhone').value = '(202) 555-0123';
            document.getElementById('staffSelect').value = 'any';
            document.querySelector('.party-btn[data-value="1"]').click();
            document.getElementById('submitBtn').click();
        """.trimIndent())
        waitForJs("new URLSearchParams(location.search).has('code') && document.body.innerText.includes('Jamie Example')")
        assertTrue(js("new URLSearchParams(location.search).get('code')").matches(Regex("\"[A-Z0-9]{6}\"")))
        rule.onNodeWithText("Tenants").performClick()
        waitForText("Saved (1)")
    }

    @Test
    fun test2StaffAndOwnerRetainedLogin() {
        findTenant()
        for (role in listOf("staff", "owner")) {
            rule.onNodeWithText("Staff / admin sign-in").performClick()
            waitForText("Email")
            rule.onNodeWithText("Email").performTextReplacement("$role-mobile@example.test")
            rule.onNodeWithText("Password").performTextReplacement("MobileFixture!2345")
            rule.onNodeWithText("Log in").performClick()
            waitForText("Signed in on this device until you sign out or your access changes.")
            waitForJs("location.pathname.includes('/admin/dashboard')")
            assertEquals(role == "owner", js("Boolean(document.querySelector('a[href=\"staff\"]'))") == "true")
            val config = ServerConfig(BuildConfig.BASE_URL, true, BuildConfig.DEV_PROXY)
            val store = DeviceStore(rule.activity, config)
            assertTrue(store.token(slug)?.matches(Regex("[A-Za-z0-9_-]{43}")) == true)
            val removed = CountDownLatch(1)
            rule.activityRule.scenario.onActivity {
                CookieManager.getInstance().removeAllCookies { removed.countDown() }
            }
            assertTrue(removed.await(20, TimeUnit.SECONDS))
            js("location.reload()")
            rule.waitUntil(120_000) {
                !CookieManager.getInstance().getCookie(config.tenantUrl(slug)).isNullOrEmpty()
            }
            waitForJs("location.pathname.includes('/admin/dashboard')")
            waitForText("Signed in on this device until you sign out or your access changes.")
            rule.activityRule.scenario.recreate()
            waitForText("Signed in on this device until you sign out or your access changes.")
            waitForJs("location.pathname.includes('/admin/dashboard')")
            rule.onNodeWithText("Tenants").performClick()
            waitForText("Android Test Barbers")
            rule.onNodeWithText("Staff / admin sign-in").performClick()
            waitForText("Signed in on this device until you sign out or your access changes.")
            waitForJs("location.pathname.includes('/admin/dashboard')")
            if (role == "staff") {
                rule.onNodeWithText("Sign out").performClick()
                waitForText("Android Test Barbers")
                assertNull(store.token(slug))
            }
        }

    }
}
