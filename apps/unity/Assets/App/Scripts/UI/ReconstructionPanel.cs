using System.Collections.Generic;
using App.Data;
using App.Models;
using TMPro;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.UI
{
    public class ReconstructionPanel : MonoBehaviour
    {
        [Header("UI References")]
        public TMP_Text   siteNameText;
        public TMP_Text   siteDescriptionText;
        public Transform  phaseListContainer;
        public GameObject phaseCardPrefab;
        public Button     closeButton;

        private void Awake()
        {
            closeButton?.onClick.AddListener(Hide);
            gameObject.SetActive(false);
        }

        public void Show(SiteDto site, List<HistoricalPhaseDto> phases)
        {
            if (siteNameText        != null) siteNameText.text        = site.name ?? "";
            if (siteDescriptionText != null) siteDescriptionText.text = site.short_description ?? "";

            if (phaseListContainer != null && phaseCardPrefab != null)
            {
                foreach (Transform child in phaseListContainer)
                    Destroy(child.gameObject);

                foreach (var phase in phases)
                {
                    var go   = Instantiate(phaseCardPrefab, phaseListContainer);
                    var card = go.GetComponent<PhaseCardView>();
                    card?.Setup(phase, OnPhaseSelected);
                }
            }

            gameObject.SetActive(true);
        }

        public void Hide() => gameObject.SetActive(false);

        private void OnPhaseSelected(int phaseId)
        {
            SiteRepository.Instance.SetCurrentPhase(phaseId);
            SceneManager.LoadScene("ARScene");
        }
    }
}
