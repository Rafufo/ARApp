using System;
using App.AR;
using App.Config;
using App.Models;
using App.UI;
using App.Utils;
using UnityEngine;

namespace App.AR
{
    /// <summary>
    /// Entry point for ARScene.
    /// Attach to the ARScene root GameObject.
    /// Wire all references in Inspector.
    /// </summary>
    public class ARSceneBootstrap : MonoBehaviour
    {
        [Header("AR Components")]
        public ARContentManager contentManager;
        public ImageTrackingController imageTracking;
        public ARSceneUIController uiController;

        [Header("Fallback")]
        [Tooltip("If true, place content at world origin if no image tracking.")]
        public bool fallbackManualPlacement = true;

        private async void Start()
        {
            ARStateManager.Instance.SetState(ARAppState.Loading);
            uiController?.SetLoading(true);

            var siteId = SiteRepository.Instance.GetCurrentSiteId();
            if (siteId < 0)
            {
                // MVP fallback — use default test site
                siteId = 1;
                SiteRepository.Instance.SetCurrentSite(siteId);
                Debug.LogWarning("[Bootstrap] No siteId set — using default 1");
            }

            try
            {
                var content = await SiteRepository.Instance.LoadArContentAsync(siteId);
                if (content == null)
                    throw new Exception("Contenuto AR vuoto per siteId " + siteId);

                // Filter to selected phase when user picked one from ReconstructionPanel
                int selectedPhaseId = SiteRepository.Instance.GetCurrentPhaseId();
                if (selectedPhaseId > 0 && content.phases != null)
                {
                    var selectedPhase = content.phases.Find(p => p.id == selectedPhaseId);
                    if (selectedPhase != null)
                        content = new App.Data.ArContentResponseDto
                        {
                            site   = content.site,
                            phases = new System.Collections.Generic.List<App.Data.HistoricalPhaseDto> { selectedPhase }
                        };
                    else
                        Debug.LogWarning($"[Bootstrap] Phase {selectedPhaseId} not found — loading all phases");
                }

                // Site title
                uiController?.SetSiteTitle(content.site?.name ?? "");

                // Timeline
                uiController?.BuildTimeline(content.phases);

                // Opacity slider
                uiController?.BindOpacitySlider(opacity => contentManager?.SetOpacity(opacity));

                // Collect all image-marker anchors
                var imageAnchors = new System.Collections.Generic.List<App.Data.ArAnchorDto>();
                if (content.phases != null)
                    foreach (var phase in content.phases)
                        if (phase.models != null)
                            foreach (var model in phase.models)
                                if (model.anchors != null)
                                    foreach (var anchor in model.anchors)
                                        if (anchor.anchor_type == "image_marker")
                                            imageAnchors.Add(anchor);

                imageTracking?.ConfigureMarkers(imageAnchors);

                // Initialize content (loads first phase)
                await contentManager.InitializeAsync(content);

                if (fallbackManualPlacement && imageAnchors.Count == 0)
                {
                    Debug.Log("[Bootstrap] No image markers — content placed at origin (fallback).");
                    ARStateManager.Instance.SetState(ARAppState.ContentVisible);
                }
                else
                {
                    ARStateManager.Instance.SetState(ARAppState.WaitingForMarker);
                }
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Bootstrap] Init failed: {ex.Message}");
                uiController?.ShowError(GetUserFriendlyError(ex));
                ARStateManager.Instance.SetState(ARAppState.Error);
            }
            finally
            {
                uiController?.SetLoading(false);
            }
        }

        private string GetUserFriendlyError(Exception ex)
        {
            var msg = ex.Message;
            if (msg.Contains("Unable to connect") || msg.Contains("Cannot connect"))
                return "API non raggiungibile. Controlla la connessione.";
            if (msg.Contains("404"))
                return "Sito non trovato (ID errato).";
            if (msg.Contains("401") || msg.Contains("403"))
                return "Accesso non autorizzato.";
            if (msg.Contains("JSON parse"))
                return "Risposta API non valida.";
            if (msg.Contains("Download failed"))
                return "Download modello 3D fallito.";
            if (msg.Contains("glTFast") || msg.Contains("Load") || msg.Contains("instantiate"))
                return "Caricamento modello 3D fallito.";
            return $"Errore: {msg}";
        }
    }
}
