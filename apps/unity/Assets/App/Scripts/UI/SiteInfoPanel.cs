using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class SiteInfoPanel : MonoBehaviour
    {
        [Header("UI References")]
        public TMP_Text siteNameText;
        public TMP_Text siteDescriptionText;
        public TMP_Text siteCityText;
        public RawImage coverImage;
        public Button   closeButton;

        private void Awake()
        {
            closeButton?.onClick.AddListener(Hide);
            gameObject.SetActive(false);
        }

        public void Show(SiteDto site)
        {
            if (siteNameText        != null) siteNameText.text        = site.name ?? "";
            if (siteDescriptionText != null) siteDescriptionText.text = site.short_description ?? "";
            if (siteCityText        != null) siteCityText.text        = site.city ?? "";

            gameObject.SetActive(true);

            if (!string.IsNullOrEmpty(site.cover_image_url) && coverImage != null)
                StartCoroutine(LoadImageCoroutine(site.cover_image_url));
        }

        public void Hide() => gameObject.SetActive(false);

        private System.Collections.IEnumerator LoadImageCoroutine(string url)
        {
            using var req = UnityEngine.Networking.UnityWebRequestTexture.GetTexture(url);
            yield return req.SendWebRequest();
            if (req.result == UnityEngine.Networking.UnityWebRequest.Result.Success && coverImage != null)
                coverImage.texture = ((UnityEngine.Networking.DownloadHandlerTexture)req.downloadHandler).texture;
        }
    }
}
