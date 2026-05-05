using System;
using System.Threading.Tasks;
using App.Api;
using App.Config;
using UnityEngine;

namespace App.Config
{
    /// <summary>
    /// Fetches /api/app-config from Laravel and overwrites AppConfig fields.
    /// Attach to a persistent GameObject that starts before ARSceneBootstrap
    /// and RecognitionController (Script Execution Order: -100).
    /// </summary>
    public class RemoteConfigLoader : MonoBehaviour
    {
        [Tooltip("If true, log fetched values to Console.")]
        public bool verboseLog = true;

        public static bool IsLoaded { get; private set; }
        public static event Action OnConfigLoaded;

        private async void Awake()
        {
            await LoadAsync();
        }

        public async Task LoadAsync()
        {
            try
            {
                var json = await ApiClient.Instance.GetStringAsync("/app-config");
                if (string.IsNullOrEmpty(json)) return;

                var dto = JsonUtility.FromJson<AppConfigDto>(json);
                Apply(dto);
                IsLoaded = true;
                OnConfigLoaded?.Invoke();

                if (verboseLog)
                    Debug.Log($"[RemoteConfig] Loaded — DetectImage: {AppConfig.DetectImageBaseUrl}  threshold: {AppConfig.RecognitionThreshold}");
            }
            catch (Exception ex)
            {
                Debug.LogWarning($"[RemoteConfig] Failed to load remote config (using defaults): {ex.Message}");
                IsLoaded = true;
                OnConfigLoaded?.Invoke();
            }
        }

        private static void Apply(AppConfigDto dto)
        {
            if (!string.IsNullOrEmpty(dto.app_name))
                AppConfig.AppName = dto.app_name;

            if (!string.IsNullOrEmpty(dto.detect_image_url))
                AppConfig.DetectImageBaseUrl = dto.detect_image_url.TrimEnd('/');

            if (!string.IsNullOrEmpty(dto.laravel_base_url))
                AppConfig.ApiBaseUrl = dto.laravel_base_url.TrimEnd('/') + "/api";

            if (dto.recognition_threshold > 0)
                AppConfig.RecognitionThreshold = dto.recognition_threshold;

            if (dto.recognition_gray_zone > 0)
                AppConfig.RecognitionGrayZone = dto.recognition_gray_zone;

            if (dto.recognition_top_k > 0)
                AppConfig.RecognitionTopK = dto.recognition_top_k;

            if (dto.recognition_max_image_size > 0)
                AppConfig.RecognitionMaxImageSize = dto.recognition_max_image_size;

            if (!string.IsNullOrEmpty(dto.primary_color))
                AppConfig.PrimaryColor = dto.primary_color;
        }

        // ── DTO ───────────────────────────────────────────────────────────────

        [Serializable]
        private class AppConfigDto
        {
            public string app_name;
            public string primary_color;
            public string laravel_base_url;
            public string detect_image_url;
            public float  recognition_threshold;
            public float  recognition_gray_zone;
            public int    recognition_top_k;
            public int    recognition_max_image_size;
        }
    }
}
