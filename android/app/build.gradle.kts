import java.net.URI
import org.jetbrains.kotlin.gradle.dsl.JvmTarget

plugins {
    id("com.android.application")
    id("org.jetbrains.kotlin.android")
    id("org.jetbrains.kotlin.plugin.compose")
}
val server = providers.gradleProperty("clientqBaseUrl").getOrElse("http://clientq.local:8080").trimEnd('/')
val address = URI(server)
require(address.host != null && address.scheme in listOf("http", "https") && address.userInfo == null
    && address.query == null && address.fragment == null && address.path.isNullOrEmpty()) {
    "clientqBaseUrl must be an HTTP(S) origin without a path or credentials."
}
val devProxy = providers.gradleProperty("clientqDevProxy").getOrElse("10.0.2.2:8099")
require(devProxy.matches(Regex("[A-Za-z0-9.-]+:[0-9]{1,5}")) || devProxy.isEmpty()) {
    "clientqDevProxy must be host:port, or empty for direct networking."
}
android {
    namespace = "dev.clientq.mobile"
    compileSdk = 35
    defaultConfig {
        applicationId = "dev.clientq.mobile"
        minSdk = 26
        targetSdk = 35
        versionCode = 1
        versionName = "1.0"
        testInstrumentationRunner = "androidx.test.runner.AndroidJUnitRunner"
        buildConfigField("String", "BASE_URL", "\"$server\"")
    }
    buildTypes {
        debug {
            buildConfigField("String", "DEV_PROXY", "\"$devProxy\"")
        }
        release {
            buildConfigField("String", "DEV_PROXY", "\"\"")
            isMinifyEnabled = false
        }
    }
    buildFeatures {
        compose = true
        buildConfig = true
    }
    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }
}
kotlin {
    jvmToolchain(21)
    compilerOptions {
        jvmTarget.set(JvmTarget.JVM_17)
    }
}
dependencies {
    val composeBom = platform("androidx.compose:compose-bom:2025.05.01")
    implementation(composeBom)
    implementation("androidx.activity:activity-compose:1.10.1")
    implementation("androidx.compose.material3:material3")
    implementation("androidx.compose.ui:ui-tooling-preview")
    implementation("androidx.lifecycle:lifecycle-viewmodel-ktx:2.9.0")
    implementation("androidx.webkit:webkit:1.13.0")
    debugImplementation("androidx.compose.ui:ui-tooling")
    testImplementation("junit:junit:4.13.2")
    androidTestImplementation(composeBom)
    androidTestImplementation("androidx.compose.ui:ui-test-junit4")
    androidTestImplementation("androidx.test:runner:1.6.2")
    androidTestImplementation("androidx.test.ext:junit:1.2.1")
    debugImplementation("androidx.compose.ui:ui-test-manifest")
}
tasks.matching { it.name in listOf("assembleRelease", "bundleRelease", "packageRelease") }.configureEach {
    doFirst { require(address.scheme == "https") { "Release builds require -PclientqBaseUrl=https://your-clientq-domain." } }
}
