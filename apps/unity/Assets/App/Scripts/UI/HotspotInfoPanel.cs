using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    /// <summary>
    /// Bottom sheet panel that shows hotspot detail when a user taps a hotspot marker.
    /// </summary>
    public class HotspotInfoPanel : MonoBehaviour
    {
        public TMP_Text titleText;
        public TMP_Text descriptionText;
        public RawImage mediaImage;
        public Button   closeButton;

        private void Awake()
        {
            gameObject.SetActive(false);
            closeButton?.onClick.AddListener(Hide);
        }

        public void Show(HotspotDto hotspot)
        {
            if (hotspot == null) return;
            if (titleText       != null) titleText.text       = hotspot.title ?? "";
            if (descriptionText != null) descriptionText.text = hotspot.description ?? "";
            if (mediaImage != null)      mediaImage.gameObject.SetActive(false);
            gameObject.SetActive(true);
        }

        public void Hide() => gameObject.SetActive(false);
    }
}
