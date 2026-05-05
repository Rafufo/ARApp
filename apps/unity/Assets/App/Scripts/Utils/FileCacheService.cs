using System;
using System.Collections;
using System.IO;
using System.Threading.Tasks;
using UnityEngine;
using UnityEngine.Networking;

namespace App.Utils
{
    public class FileCacheService : MonoBehaviour
    {
        private static FileCacheService _instance;
        public static FileCacheService Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("FileCacheService");
                    _instance = go.AddComponent<FileCacheService>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        private string CacheDir => Path.Combine(Application.persistentDataPath, "ar_models");

        private void Awake()
        {
            Directory.CreateDirectory(CacheDir);
        }

        private string CacheFilePath(string cacheKey, string version)
            => Path.Combine(CacheDir, $"{SanitizeKey(cacheKey)}_{SanitizeKey(version)}.glb");

        private static string SanitizeKey(string key)
            => string.IsNullOrEmpty(key) ? "nokey"
               : key.Replace("/", "_").Replace(":", "_").Replace(".", "_").Replace("?", "_").Replace("=", "_");

        public bool Exists(string cacheKey, string version)
            => File.Exists(CacheFilePath(cacheKey, version));

        public async Task<string> GetOrDownloadFileAsync(string url, string cacheKey, string version)
        {
            var path = CacheFilePath(cacheKey, version);

            if (File.Exists(path))
            {
                Debug.Log($"[Cache] Hit: {path}");
                return path;
            }

            Debug.Log($"[Cache] Downloading: {url}");

            var tcs = new TaskCompletionSource<string>();
            StartCoroutine(DownloadCoroutine(url, path, tcs));
            return await tcs.Task;
        }

        private IEnumerator DownloadCoroutine(string url, string destPath,
            TaskCompletionSource<string> tcs)
        {
            using var req = UnityWebRequest.Get(url);
            req.timeout = 120;
            req.downloadHandler = new DownloadHandlerBuffer();

            yield return req.SendWebRequest();

            if (req.result == UnityWebRequest.Result.Success)
            {
                try
                {
                    File.WriteAllBytes(destPath, req.downloadHandler.data);
                    Debug.Log($"[Cache] Saved: {destPath}");
                    tcs.SetResult(destPath);
                }
                catch (Exception ex)
                {
                    tcs.SetException(new Exception($"Write failed: {ex.Message}"));
                }
            }
            else
            {
                var msg = $"Download failed: {url} — {req.error}";
                Debug.LogError(msg);
                tcs.SetException(new Exception(msg));
            }
        }

        public void ClearCache()
        {
            if (Directory.Exists(CacheDir))
            {
                foreach (var f in Directory.GetFiles(CacheDir, "*.glb"))
                    File.Delete(f);
            }
            Debug.Log("[Cache] Cleared.");
        }
    }
}
