using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    /// <summary>
    /// 3D billboard hotspot. Assign a Canvas (World Space) child with title/description.
    /// </summary>
    public class HotspotView : MonoBehaviour
    {
        [Header("UI References")]
        public TMP_Text titleText;
        public Button clickButton;

        [Header("Info Panel")]
        public GameObject infoPanel;
        public TMP_Text infoTitle;
        public TMP_Text infoDescription;
        public Button infoPanelClose;

        private HotspotDto _dto;
        private Camera _mainCamera;

        private void Awake()
        {
            _mainCamera = Camera.main;
            clickButton?.onClick.AddListener(OnClick);
            infoPanelClose?.onClick.AddListener(() => infoPanel?.SetActive(false));
            infoPanel?.SetActive(false);
        }

        private void LateUpdate() => LookAtCamera();

        public void Initialize(HotspotDto dto)
        {
            _dto = dto;
            if (titleText != null) titleText.text = dto?.title ?? "";
        }

        public void LookAtCamera()
        {
            if (_mainCamera == null) _mainCamera = Camera.main;
            if (_mainCamera == null) return;

            transform.LookAt(_mainCamera.transform);
            transform.rotation = Quaternion.LookRotation(
                transform.position - _mainCamera.transform.position
            );
        }

        public void OnClick()
        {
            if (_dto == null) return;

            if (infoPanel != null)
            {
                infoPanel.SetActive(true);
                if (infoTitle       != null) infoTitle.text       = _dto.title;
                if (infoDescription != null) infoDescription.text = _dto.description;
            }
            else
            {
                // Fallback: show in scene UI controller
                ARSceneUIController.Instance?.ShowPhaseInfo(null);
                Debug.Log($"[Hotspot] Clicked: {_dto.title} — {_dto.description}");
            }
        }
    }
}
