using System;
using System.Collections.Generic;
using App.Data;
using App.Models;
using TMPro;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.UI
{
    public class SiteListController : MonoBehaviour
    {
        [Header("UI")]
        public Transform listContainer;
        public GameObject siteCardPrefab;
        public GameObject loadingPanel;
        public TMP_Text errorText;
        public Button backButton;

        private async void Start()
        {
            backButton?.onClick.AddListener(() => SceneManager.LoadScene("HomeScene"));

            loadingPanel?.SetActive(true);
            errorText?.gameObject.SetActive(false);

            try
            {
                var sites = await SiteRepository.Instance.LoadSitesAsync();
                PopulateList(sites);
            }
            catch (Exception ex)
            {
                ShowError($"Errore caricamento siti: {ex.Message}");
            }
            finally
            {
                loadingPanel?.SetActive(false);
            }
        }

        private void PopulateList(List<SiteDto> sites)
        {
            if (listContainer == null || siteCardPrefab == null) return;

            foreach (Transform child in listContainer)
                Destroy(child.gameObject);

            foreach (var site in sites)
            {
                var go   = Instantiate(siteCardPrefab, listContainer);
                var view = go.GetComponent<SiteCardView>();
                view?.Setup(site, OnSiteSelected);
            }
        }

        private void OnSiteSelected(int siteId)
        {
            SiteRepository.Instance.SetCurrentSite(siteId);
            SceneManager.LoadScene("ARScene");
        }

        private void ShowError(string message)
        {
            if (errorText == null) return;
            errorText.gameObject.SetActive(true);
            errorText.text = message;
        }
    }
}
