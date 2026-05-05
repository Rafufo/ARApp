using System;
using System.IO;
using System.Linq;
using UnityEditor;
using UnityEditor.Build.Reporting;
using UnityEngine;

/// <summary>
/// Invoked by GitHub Actions via -executeMethod BuildScript.BuildAndroid
/// </summary>
public static class BuildScript
{
    // Scenes to include — missing scenes are skipped with a warning
    private static readonly string[] DesiredScenes =
    {
        "Assets/App/Scenes/SplashScene.unity",
        "Assets/App/Scenes/HomeScene.unity",
        "Assets/App/Scenes/SiteListScene.unity",
        "Assets/App/Scenes/ARScene.unity",
        "Assets/App/Scenes/RecognitionScene.unity",
        "Assets/App/Scenes/CalibrationScene.unity",
    };

    [MenuItem("BCServices/Build Android (Editor)")]
    public static void BuildAndroid()
    {
        // ── Read env vars ──────────────────────────────────────────────────
        string apiBaseUrl       = Env("AR_API_BASE_URL",    "http://192.168.1.1:8000");
        string buildTypeStr     = Env("BUILD_TYPE",         "apk").ToLowerInvariant();
        string devBuildStr      = Env("DEVELOPMENT_BUILD",  "false");
        bool   developmentBuild = devBuildStr.Equals("true", StringComparison.OrdinalIgnoreCase);

        bool buildAAB = buildTypeStr == "aab";

        // ── Write app_config.json ───────────────────────────────────────────
        WriteAppConfigJson(apiBaseUrl);

        // ── Collect scenes ─────────────────────────────────────────────────
        string[] scenes = DesiredScenes
            .Where(File.Exists)
            .ToArray();

        if (scenes.Length == 0)
        {
            // Fallback: use all scenes in EditorBuildSettings
            scenes = EditorBuildSettings.scenes
                .Where(s => s.enabled)
                .Select(s => s.path)
                .ToArray();
        }

        Debug.Log($"[BuildScript] Scenes ({scenes.Length}): {string.Join(", ", scenes)}");

        foreach (var desired in DesiredScenes)
        {
            if (!File.Exists(desired))
                Debug.LogWarning($"[BuildScript] Scene not found, skipped: {desired}");
        }

        // ── Build options ──────────────────────────────────────────────────
        string outputDir = Path.Combine(Application.dataPath, "..", "build", "Android");
        Directory.CreateDirectory(outputDir);

        string ext       = buildAAB ? ".aab" : ".apk";
        string outputPath = Path.Combine(outputDir, "ar-heritage" + ext);

        var options = new BuildPlayerOptions
        {
            scenes          = scenes,
            locationPathName = outputPath,
            target          = BuildTarget.Android,
            subtarget        = buildAAB ? (int)AndroidBuildType.Release : (int)AndroidBuildType.Release,
            options         = BuildOptions.None
                            | (developmentBuild ? BuildOptions.Development : BuildOptions.None),
        };

        // ── Android export format ──────────────────────────────────────────
        EditorUserBuildSettings.buildAppBundle = buildAAB;

        // ── Signing ────────────────────────────────────────────────────────
        string keystoreBase64 = Env("ANDROID_KEYSTORE_BASE64", "");
        if (!string.IsNullOrEmpty(keystoreBase64))
        {
            string keystorePath = Path.Combine(Application.temporaryCachePath, "release.keystore");
            File.WriteAllBytes(keystorePath, Convert.FromBase64String(keystoreBase64));

            PlayerSettings.Android.keystoreName    = keystorePath;
            PlayerSettings.Android.keystorePass    = Env("ANDROID_KEYSTORE_PASS",  "");
            PlayerSettings.Android.keyaliasName    = Env("ANDROID_KEYALIAS_NAME",  "");
            PlayerSettings.Android.keyaliasPass    = Env("ANDROID_KEYALIAS_PASS",  "");
            PlayerSettings.Android.useCustomKeystore = true;
            Debug.Log("[BuildScript] Release signing configured.");
        }
        else
        {
            PlayerSettings.Android.useCustomKeystore = false;
            Debug.Log("[BuildScript] Debug signing (no keystore provided).");
        }

        // ── Build ──────────────────────────────────────────────────────────
        Debug.Log($"[BuildScript] Building {(buildAAB ? "AAB" : "APK")} → {outputPath}");
        var report = BuildPipeline.BuildPlayer(options);
        var summary = report.summary;

        if (summary.result == BuildResult.Succeeded)
        {
            Debug.Log($"[BuildScript] Build succeeded: {outputPath} ({summary.totalSize / 1024 / 1024} MB)");
        }
        else
        {
            Debug.LogError($"[BuildScript] Build FAILED: {summary.result}");
            EditorApplication.Exit(1);
        }
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private static void WriteAppConfigJson(string apiBaseUrl)
    {
        const string dir = "Assets/App/Resources";
        if (!Directory.Exists(dir)) Directory.CreateDirectory(dir);

        string json = "{\n" +
            $"  \"laravel_base_url\": \"{apiBaseUrl}\",\n" +
            $"  \"detect_image_url\": \"{Env("AR_DETECT_IMAGE_URL", "http://192.168.1.1:8001")}\",\n" +
            $"  \"recognition_threshold\": {Env("AR_REC_THRESHOLD", "0.75")},\n" +
            $"  \"recognition_gray_zone\": {Env("AR_REC_GRAY_ZONE", "0.10")},\n" +
            $"  \"recognition_top_k\": {Env("AR_REC_TOP_K", "5")},\n" +
            $"  \"recognition_max_image_size\": {Env("AR_MAX_IMAGE_SIZE", "640")},\n" +
            $"  \"app_name\": \"{Env("AR_APP_NAME", "AR Heritage")}\",\n" +
            $"  \"primary_color\": \"{Env("AR_PRIMARY_COLOR", "#1e3a5f")}\"\n" +
            "}";

        string path = Path.Combine(dir, "app_config.json");
        File.WriteAllText(path, json);
        Debug.Log($"[BuildScript] Written {path}");
    }

    private static string Env(string key, string fallback = "")
        => Environment.GetEnvironmentVariable(key) is { } v && !string.IsNullOrEmpty(v) ? v : fallback;
}
