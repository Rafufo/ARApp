using System;
using System.Threading.Tasks;
using App.Config;
using App.Data;
using App.Models;
using App.UI;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.AR
{
    public class RecognitionController : MonoBehaviour
    {
        [Header("Camera")]
        public Camera previewCamera;

        [Header("UI")]
        public Button              scanButton;
        public GameObject          scanningOverlay;
        public GameObject          notRecognizedOverlay;
        public GameObject          maybeOverlay;
        public Button              maybeConfirmButton;
        public TMPro.TMP_Text      maybeLabel;
        public SiteInfoPanel       siteInfoPanel;
        public ReconstructionPanel reconstructionPanel;

        private bool    _isScanning;
        private SiteDto _pendingMaybeSite;

        private void Start()
        {
            scanButton?.onClick.AddListener(OnScanTapped);
            maybeConfirmButton?.onClick.AddListener(OnMaybeConfirmed);

            SetOverlay(false, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);

            if (AppConfig.RecognitionAutoInterval > 0)
                InvokeRepeating(nameof(OnScanTapped), 1f, AppConfig.RecognitionAutoInterval);
        }

        private void OnScanTapped()
        {
            if (_isScanning) return;
            _ = RunRecognitionAsync();
        }

        private async Task RunRecognitionAsync()
        {
            _isScanning = true;
            SetOverlay(true, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);

            try
            {
                var jpeg = CaptureFrameJpeg();
                ARStateManager.Instance.SetState(ARAppState.Recognizing);

                var result = await ApiClient.Instance.RecognizeAsync(jpeg, 0f);

                if (result?.matches == null || result.matches.Count == 0)
                {
                    ShowNotRecognized();
                    return;
                }

                var   best       = result.matches[0];
                float similarity = best.similarity;
                string slug      = best.image?.title;

                if (string.IsNullOrEmpty(slug))
                {
                    ShowNotRecognized();
                    return;
                }

                if (similarity >= AppConfig.RecognitionThreshold)
                {
                    await HandleMatchAsync(slug);
                }
                else if (similarity >= AppConfig.RecognitionThreshold - AppConfig.RecognitionGrayZone)
                {
                    ShowMaybe(slug, similarity);
                }
                else
                {
                    ShowNotRecognized();
                }
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Recognition] {ex.Message}");
                ARStateManager.Instance.SetState(ARAppState.Error);
                ShowNotRecognized();
            }
            finally
            {
                _isScanning = false;
                SetOverlay(false, false, false);
            }
        }

        private async Task HandleMatchAsync(string slug)
        {
            try
            {
                var site = await SiteRepository.Instance.GetSiteBySlugAsync(slug);
                if (site == null) { ShowNotRecognized(); return; }

                SiteRepository.Instance.SetCurrentSite(site.id);

                if (site.has_ar_content)
                {
                    var arContent = await SiteRepository.Instance.LoadArContentAsync(site.id);
                    if (arContent?.phases == null || arContent.phases.Count == 0)
                    {
                        Debug.LogWarning("[Recognition] has_ar_content=true but no phases — fallback to info");
                        ShowInfoPanel(site);
                        return;
                    }
                    reconstructionPanel?.Show(site, arContent.phases);
                }
                else
                {
                    ShowInfoPanel(site);
                }
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Recognition] HandleMatch: {ex.Message}");
                ShowNotRecognized();
            }
        }

        private void ShowInfoPanel(SiteDto site)
        {
            siteInfoPanel?.Show(site);
            ARStateManager.Instance.SetState(ARAppState.InfoVisible);
        }

        private void ShowNotRecognized()
        {
            ARStateManager.Instance.SetState(ARAppState.NotRecognized);
            SetOverlay(false, true, false);
            Invoke(nameof(HideNotRecognized), 2.5f);
        }

        private void HideNotRecognized()
        {
            SetOverlay(false, false, false);
            ARStateManager.Instance.SetState(ARAppState.Scanning);
        }

        private void ShowMaybe(string slug, float similarity)
        {
            _pendingMaybeSite = new SiteDto { slug = slug };
            if (maybeLabel != null)
                maybeLabel.text = $"Forse: {slug}? ({similarity:P0})";
            SetOverlay(false, false, true);
        }

        private void OnMaybeConfirmed()
        {
            if (_pendingMaybeSite == null) return;
            SetOverlay(false, false, false);
            _ = HandleMatchAsync(_pendingMaybeSite.slug);
            _pendingMaybeSite = null;
        }

        private void SetOverlay(bool scanning, bool notRecognized, bool maybe)
        {
            scanningOverlay?.SetActive(scanning);
            notRecognizedOverlay?.SetActive(notRecognized);
            maybeOverlay?.SetActive(maybe);
        }

        private byte[] CaptureFrameJpeg()
        {
            int size = AppConfig.RecognitionMaxImageSize;
            var rt   = RenderTexture.GetTemporary(size, size, 0, RenderTextureFormat.ARGB32);

            if (previewCamera != null)
            {
                previewCamera.targetTexture = rt;
                previewCamera.Render();
                previewCamera.targetTexture = null;
            }

            RenderTexture.active = rt;
            var tex = new Texture2D(size, size, TextureFormat.RGB24, false);
            tex.ReadPixels(new Rect(0, 0, size, size), 0, 0);
            tex.Apply();
            RenderTexture.active = null;
            RenderTexture.ReleaseTemporary(rt);

            var bytes = tex.EncodeToJPG(85);
            Destroy(tex);
            return bytes;
        }
    }
}
