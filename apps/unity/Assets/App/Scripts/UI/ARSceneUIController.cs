using System;
using System.Collections.Generic;
using App.AR;
using App.Data;
using UnityEngine;
using UnityEngine.UI;
using TMPro;

namespace App.UI
{
    /// <summary>
    /// Manages all UI elements in ARScene.
    /// Assign references in the Inspector.
    /// </summary>
    public class ARSceneUIController : MonoBehaviour
    {
        public static ARSceneUIController Instance { get; private set; }

        [Header("Top Bar")]
        public TMP_Text siteTitleText;
        public Button backButton;

        [Header("Timeline")]
        public Transform timelineContainer;
        public GameObject timelineButtonPrefab;

        [Header("Info Panel")]
        public GameObject infoPanel;
        public TMP_Text phaseTitle;
        public TMP_Text phaseDescription;
        public Button infoPanelCloseButton;

        [Header("Opacity")]
        public Slider opacitySlider;

        [Header("Loading / Error")]
        public GameObject loadingPanel;
        public GameObject errorPanel;
        public TMP_Text errorText;
        public Button errorDismissButton;

        [Header("State Label")]
        public TMP_Text stateLabelText;

        private void Awake()
        {
            if (Instance != null && Instance != this) { Destroy(gameObject); return; }
            Instance = this;
        }

        private void Start()
        {
            infoPanelCloseButton?.onClick.AddListener(() => infoPanel?.SetActive(false));
            errorDismissButton?.onClick.AddListener(() => errorPanel?.SetActive(false));
            backButton?.onClick.AddListener(OnBack);

            ARStateManager.Instance.OnStateChanged += OnStateChanged;
        }

        private void OnDestroy()
        {
            if (ARStateManager.Instance != null)
                ARStateManager.Instance.OnStateChanged -= OnStateChanged;
        }

        // ── Public API ───────────────────────────────────────────────────────

        public void SetSiteTitle(string title)
        {
            if (siteTitleText != null) siteTitleText.text = title;
        }

        public void BuildTimeline(List<HistoricalPhaseDto> phases)
        {
            if (timelineContainer == null || timelineButtonPrefab == null) return;

            foreach (Transform child in timelineContainer)
                Destroy(child.gameObject);

            if (phases == null) return;

            foreach (var phase in phases)
            {
                var go  = Instantiate(timelineButtonPrefab, timelineContainer);
                var btn = go.GetComponentInChildren<Button>();
                var txt = go.GetComponentInChildren<TMP_Text>();

                if (txt != null) txt.text = phase.period_label ?? phase.title;

                var capturedId = phase.id;
                btn?.onClick.AddListener(async () =>
                {
                    await ARContentManager.Instance.ShowPhaseAsync(capturedId);
                });
            }
        }

        public void SetLoading(bool value)
        {
            loadingPanel?.SetActive(value);
        }

        public void ShowError(string message)
        {
            if (errorPanel != null) errorPanel.SetActive(true);
            if (errorText  != null) errorText.text  = message;
            Debug.LogError($"[UI] Error: {message}");
        }

        public void ShowPhaseInfo(HistoricalPhaseDto phase)
        {
            if (phase == null) return;
            if (phaseTitle       != null) phaseTitle.text       = phase.title;
            if (phaseDescription != null) phaseDescription.text = phase.description;
            infoPanel?.SetActive(true);
        }

        public void BindOpacitySlider(Action<float> onChanged)
        {
            if (opacitySlider == null) return;
            opacitySlider.onValueChanged.RemoveAllListeners();
            opacitySlider.onValueChanged.AddListener(v => onChanged?.Invoke(v));
            opacitySlider.SetValueWithoutNotify(1f);
        }

        // ── State label ──────────────────────────────────────────────────────

        private void OnStateChanged(ARAppState state)
        {
            if (stateLabelText == null) return;
            stateLabelText.text = state switch
            {
                ARAppState.Loading        => "Caricamento...",
                ARAppState.WaitingForMarker => "Inquadra il marker",
                ARAppState.MarkerFound    => "Marker trovato",
                ARAppState.ContentVisible => "",
                ARAppState.MarkerLost     => "Marker perso — mantieni contenuto",
                ARAppState.Error          => "Errore",
                _                         => "",
            };
        }

        public void OnChangeReconstruction()
        {
            App.Models.SiteRepository.Instance.SetCurrentPhase(-1);
            UnityEngine.SceneManagement.SceneManager.LoadScene("RecognitionScene");
        }

        private void OnBack()
        {
            UnityEngine.SceneManagement.SceneManager.LoadScene("HomeScene");
        }
    }
}
