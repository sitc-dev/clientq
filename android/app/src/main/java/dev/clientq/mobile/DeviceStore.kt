package dev.clientq.mobile

import android.content.Context
import android.security.keystore.KeyGenParameterSpec
import android.security.keystore.KeyProperties
import android.util.Base64
import java.io.IOException
import java.security.GeneralSecurityException
import java.security.KeyStore
import java.security.MessageDigest
import java.util.UUID
import javax.crypto.Cipher
import javax.crypto.KeyGenerator
import javax.crypto.SecretKey
import javax.crypto.spec.GCMParameterSpec
import org.json.JSONArray
import org.json.JSONException
import org.json.JSONObject

class DeviceStore(context: Context, private val config: ServerConfig) {
    private val namespace = MessageDigest.getInstance("SHA-256").digest(config.base.toString().toByteArray())
        .joinToString("") { "%02x".format(it) }
    private val preferences = context.getSharedPreferences("clientq-$namespace", Context.MODE_PRIVATE)
    private val alias = "clientq-device-credentials"

    fun favorites(): List<Tenant> = parseList(preferences.getString("favorites", "[]")!!)
    fun saveFavorites(tenants: List<Tenant>) {
        val array = JSONArray()
        tenants.forEach { array.put(toJson(config.validateTenant(it))) }
        commit(preferences.edit().putString("favorites", array.toString()).commit())
    }
    fun lastPortal(): Tenant? = preferences.getString("last-portal", null)?.let { parseList("[$it]").single() }
    fun rememberPortal(tenant: Tenant?) {
        commit(if (tenant == null) preferences.edit().remove("last-portal").commit()
            else preferences.edit().putString("last-portal", toJson(config.validateTenant(tenant)).toString()).commit())
    }
    fun deviceId(): String {
        preferences.getString("device-id", null)?.let { return it }
        val id = UUID.randomUUID().toString()
        commit(preferences.edit().putString("device-id", id).commit())
        return id
    }
    fun token(slug: String): String? {
        val stored = preferences.getString("credential-$slug", null) ?: return null
        return try {
            val parts = stored.split('.')
            if (parts.size != 2) throw IOException("Stored device sign-in is damaged. Sign out and sign in again.")
            val cipher = Cipher.getInstance("AES/GCM/NoPadding")
            cipher.init(Cipher.DECRYPT_MODE, key(), GCMParameterSpec(128, Base64.decode(parts[0], Base64.NO_WRAP)))
            String(cipher.doFinal(Base64.decode(parts[1], Base64.NO_WRAP)), Charsets.UTF_8)
        } catch (e: GeneralSecurityException) {
            throw IOException("Stored device sign-in could not be unlocked. Sign out and sign in again.", e)
        } catch (e: IllegalArgumentException) {
            throw IOException("Stored device sign-in is damaged. Sign out and sign in again.", e)
        }
    }
    fun saveToken(slug: String, token: String) {
        try {
            val cipher = Cipher.getInstance("AES/GCM/NoPadding")
            cipher.init(Cipher.ENCRYPT_MODE, key())
            val encrypted = cipher.doFinal(token.toByteArray(Charsets.UTF_8))
            val value = Base64.encodeToString(cipher.iv, Base64.NO_WRAP) + "." + Base64.encodeToString(encrypted, Base64.NO_WRAP)
            commit(preferences.edit().putString("credential-$slug", value).commit())
        } catch (e: GeneralSecurityException) {
            throw IOException("Device sign-in could not be saved securely.", e)
        }
    }
    fun removeToken(slug: String) {
        commit(preferences.edit().remove("credential-$slug").commit())
    }
    private fun key(): SecretKey {
        val store = KeyStore.getInstance("AndroidKeyStore").apply { load(null) }
        (store.getKey(alias, null) as? SecretKey)?.let { return it }
        val generator = KeyGenerator.getInstance(KeyProperties.KEY_ALGORITHM_AES, "AndroidKeyStore")
        generator.init(KeyGenParameterSpec.Builder(alias, KeyProperties.PURPOSE_ENCRYPT or KeyProperties.PURPOSE_DECRYPT)
            .setBlockModes(KeyProperties.BLOCK_MODE_GCM).setEncryptionPaddings(KeyProperties.ENCRYPTION_PADDING_NONE).build())
        return generator.generateKey()
    }
    private fun parseList(value: String): List<Tenant> {
        try {
            val array = JSONArray(value)
            return List(array.length()) { index ->
                val row = array.getJSONObject(index)
                config.validateTenant(Tenant(row.getLong("id"), row.getString("name"), row.getString("slug"),
                    row.getString("industry"), row.getString("industry_label"), row.getString("url")))
            }
        } catch (e: JSONException) {
            throw IOException("Saved tenants could not be read.", e)
        } catch (e: IllegalArgumentException) {
            throw IOException("A saved tenant has an invalid address.", e)
        }
    }
    private fun toJson(tenant: Tenant) = JSONObject().put("id", tenant.id).put("name", tenant.name).put("slug", tenant.slug)
        .put("industry", tenant.industry).put("industry_label", tenant.industryLabel).put("url", tenant.url)
    private fun commit(success: Boolean) {
        if (!success) throw IOException("Changes could not be saved on this device.")
    }
}
