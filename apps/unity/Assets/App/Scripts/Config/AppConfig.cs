using UnityEngine;

namespace App.Config
{
    /// <summary>
    /// Runtime configuration.
    /// Priority: RemoteConfigLoader (API) > app_config.json (baked at build) > compile-time defaults.
    /// </summary>
    public static class AppConfig
    {
        // ── Writable fields (set by RemoteConfigLoader or BuildConfig) ────────
        public static string ApiBaseUrl              = "http://192.168.1.1:8000/api";
        public static string DetectImageBaseUrl      = "http://192.168.1.1:8001";
        public static float  RecognitionThreshold    = 0.75f;
        public static float  RecognitionGrayZone     = 0.10f;
        public static int    RecognitionTopK         = 5;
        public static int    RecognitionMaxImageSize = 640;
        public static string AppName                 = "AR Heritage";
        public static string PrimaryColor            = "#1e3a5f";

        // ── Static (not remote-configurable) ─────────────────────────────────
        public const int    RecognitionAutoInterval  = 0;
        public const float  DefaultModelOpacity      = 1.0f;
        public const int    RequestTimeoutSeconds    = 30;
        public const float  CameraProximityThreshold = 5000f;
        public const float  CalibrationStep          = 0.01f;
        public const float  CalibrationRotationStep  = 5f;
        public const float  CalibrationScaleStep     = 0.05f;

        // ── Boot from baked JSON (called once at app start) ───────────────────
        [RuntimeInitializeOnLoadMethod(RuntimeInitializeLoadType.BeforeSceneLoad)]
        private static void LoadBuildConfig()
        {
            var asset = Resources.Load<TextAsset>("app_config");
            if (asset == null) return;

            try
            {
                var dto = JsonUtility.FromJson<BuildConfigDto>(asset.text);
                if (!string.IsNullOrEmpty(dto.laravel_base_url))
                    ApiBaseUrl = dto.laravel_base_url.TrimEnd('/') + "/api";
                if (!string.IsNullOrEmpty(dto.detect_image_url))
                    DetectImageBaseUrl = dto.detect_image_url.TrimEnd('/');
                if (dto.recognition_threshold > 0) RecognitionThreshold = dto.recognition_threshold;
                if (dto.recognition_gray_zone  > 0) RecognitionGrayZone  = dto.recognition_gray_zone;
                if (dto.recognition_top_k      > 0) RecognitionTopK      = dto.recognition_top_k;
                if (dto.recognition_max_image_size > 0) RecognitionMaxImageSize = dto.recognition_max_image_size;
                if (!string.IsNullOrEmpty(dto.app_name))      AppName      = dto.app_name;
                if (!string.IsNullOrEmpty(dto.primary_color)) PrimaryColor = dto.primary_color;

                Debug.Log("[AppConfig] Loaded build config from app_config.json");
            }
            catch (System.Exception ex)
            {
                Debug.LogWarning($"[AppConfig] app_config.json parse failed: {ex.Message}");
            }
        }

        [System.Serializable]
        private class BuildConfigDto
        {
            public string laravel_base_url;
            public string detect_image_url;
            public float  recognition_threshold;
            public float  recognition_gray_zone;
            public int    recognition_top_k;
            public int    recognition_max_image_size;
            public string app_name;
            public string primary_color;
        }
    }
}
