using System;
using System.Collections;
using System.Collections.Generic;
using System.Text;
using System.Threading.Tasks;
using App.Config;
using App.Data;
using Newtonsoft.Json;
using UnityEngine;
using UnityEngine.Networking;

namespace App.Api
{
    public class ApiException : Exception
    {
        public long HttpStatusCode { get; }
        public ApiException(string message, long statusCode = 0) : base(message)
            => HttpStatusCode = statusCode;
    }

    public class ApiClient : MonoBehaviour
    {
        private static ApiClient _instance;
        public static ApiClient Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("ApiClient");
                    _instance = go.AddComponent<ApiClient>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        // ── helpers ─────────────────────────────────────────────────────────

        private string Url(string path) => $"{AppConfig.ApiBaseUrl}{path}";

        private async Task<string> GetAsync(string url, string bearerToken = null)
        {
            var tcs = new TaskCompletionSource<string>();
            StartCoroutine(GetCoroutine(url, bearerToken, tcs));
            return await tcs.Task;
        }

        private IEnumerator GetCoroutine(string url, string bearerToken,
            TaskCompletionSource<string> tcs)
        {
            using var req = UnityWebRequest.Get(url);
            req.timeout = AppConfig.RequestTimeoutSeconds;
            if (!string.IsNullOrEmpty(bearerToken))
                req.SetRequestHeader("Authorization", $"Bearer {bearerToken}");
            req.SetRequestHeader("Accept", "application/json");

            yield return req.SendWebRequest();

            if (req.result == UnityWebRequest.Result.Success)
            {
                tcs.SetResult(req.downloadHandler.text);
            }
            else
            {
                var msg = $"GET {url} — {req.responseCode}: {req.error}";
                Debug.LogError(msg);
                tcs.SetException(new ApiException(msg, req.responseCode));
            }
        }

        private async Task<string> PostMultipartAsync(string url, byte[] imageBytes, string filename = "image.jpg")
        {
            var tcs = new TaskCompletionSource<string>();
            StartCoroutine(PostMultipartCoroutine(url, imageBytes, filename, tcs));
            return await tcs.Task;
        }

        private IEnumerator PostMultipartCoroutine(string url, byte[] imageBytes, string filename,
            TaskCompletionSource<string> tcs)
        {
            var form = new WWWForm();
            form.AddBinaryData("file", imageBytes, filename, "image/jpeg");

            using var req = UnityWebRequest.Post(url, form);
            req.timeout = AppConfig.RequestTimeoutSeconds;
            req.SetRequestHeader("Accept", "application/json");

            yield return req.SendWebRequest();

            if (req.result == UnityWebRequest.Result.Success)
                tcs.SetResult(req.downloadHandler.text);
            else
            {
                var msg = $"POST {url} — {req.responseCode}: {req.error}";
                Debug.LogError(msg);
                tcs.SetException(new ApiException(msg, req.responseCode));
            }
        }

        private async Task<string> PostAsync(string url, string jsonBody, string bearerToken = null)
        {
            var tcs = new TaskCompletionSource<string>();
            StartCoroutine(PostCoroutine(url, jsonBody, bearerToken, tcs));
            return await tcs.Task;
        }

        private IEnumerator PostCoroutine(string url, string jsonBody, string bearerToken,
            TaskCompletionSource<string> tcs)
        {
            var bytes = Encoding.UTF8.GetBytes(jsonBody);
            using var req = new UnityWebRequest(url, "POST")
            {
                uploadHandler   = new UploadHandlerRaw(bytes),
                downloadHandler = new DownloadHandlerBuffer(),
                timeout         = AppConfig.RequestTimeoutSeconds,
            };
            req.SetRequestHeader("Content-Type", "application/json");
            req.SetRequestHeader("Accept", "application/json");
            if (!string.IsNullOrEmpty(bearerToken))
                req.SetRequestHeader("Authorization", $"Bearer {bearerToken}");

            yield return req.SendWebRequest();

            if (req.result == UnityWebRequest.Result.Success)
            {
                tcs.SetResult(req.downloadHandler.text);
            }
            else
            {
                var msg = $"POST {url} — {req.responseCode}: {req.error}";
                Debug.LogError(msg);
                tcs.SetException(new ApiException(msg, req.responseCode));
            }
        }

        private T Deserialize<T>(string json)
        {
            try
            {
                return JsonConvert.DeserializeObject<T>(json);
            }
            catch (Exception ex)
            {
                throw new ApiException($"JSON parse error: {ex.Message}");
            }
        }

        // ── public API ───────────────────────────────────────────────────────

        /// <summary>GET {ApiBaseUrl}{path} — returns raw JSON string.</summary>
        public Task<string> GetStringAsync(string path) => GetAsync(Url(path));

        public async Task<List<SiteDto>> GetSitesAsync()
        {
            var json = await GetAsync(Url("/sites"));
            var wrapper = Deserialize<SiteListResponseDto>(json);
            return wrapper?.data ?? new List<SiteDto>();
        }

        public async Task<List<SiteDto>> GetNearbySitesAsync(double lat, double lng, float radiusMeters)
        {
            var json = await GetAsync(Url($"/sites/nearby?lat={lat}&lng={lng}&radius={radiusMeters}"));
            var wrapper = Deserialize<SiteListResponseDto>(json);
            return wrapper?.data ?? new List<SiteDto>();
        }

        public async Task<SiteDto> GetSiteAsync(int siteId)
        {
            var json = await GetAsync(Url($"/sites/{siteId}"));
            var wrapper = Deserialize<SiteDetailResponseWrapper>(json);
            return wrapper?.data;
        }

        public async Task<ArContentResponseDto> GetArContentAsync(int siteId)
        {
            var json = await GetAsync(Url($"/sites/{siteId}/ar-content"));
            return Deserialize<ArContentResponseDto>(json);
        }

        public async Task<AnchorByCodeResponseDto> GetAnchorByCodeAsync(string code)
        {
            var json = await GetAsync(Url($"/ar/anchor-by-code/{code}"));
            return Deserialize<AnchorByCodeResponseDto>(json);
        }

        public async Task<RecognitionResultDto> RecognizeAsync(byte[] jpegBytes, float threshold = 0.0f)
        {
            var url = $"{AppConfig.DetectImageBaseUrl}/api/query/?top_k=1&threshold={threshold.ToString("F2", System.Globalization.CultureInfo.InvariantCulture)}";
            var json = await PostMultipartAsync(url, jpegBytes);
            return Deserialize<RecognitionResultDto>(json);
        }

        public async Task<SiteDto> GetSiteBySlugAsync(string slug)
        {
            var json = await GetAsync(Url($"/sites/by-slug/{slug}"));
            var wrapper = Deserialize<SiteDetailResponseWrapper>(json);
            return wrapper?.data;
        }

        public async Task<bool> CalibrateAnchorAsync(int anchorId, CalibrationPayload payload, string token)
        {
            var body = JsonConvert.SerializeObject(payload);
            await PostAsync(Url($"/admin/ar-anchors/{anchorId}/calibrate"), body, token);
            return true;
        }

        // wrapper for single-site detail endpoint that wraps in {data: {...}}
        [Serializable]
        private class SiteDetailResponseWrapper
        {
            public SiteDto data;
        }
    }
}
