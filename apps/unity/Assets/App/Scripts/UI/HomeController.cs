using App.Models;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

namespace App.UI
{
    public class HomeController : MonoBehaviour
    {
        [Header("UI")]
        public Button startArButton;
        public Button siteListButton;

        [Header("Config")]
        [Tooltip("Hardcoded siteId for MVP when list is not ready.")]
        public int debugSiteId = 1;

        private void Start()
        {
            startArButton?.onClick.AddListener(OnStartAR);
            siteListButton?.onClick.AddListener(OnSiteList);
        }

        private void OnStartAR()
        {
            SiteRepository.Instance.SetCurrentSite(debugSiteId);
            SceneManager.LoadScene("ARScene");
        }

        private void OnSiteList()
        {
            SceneManager.LoadScene("SiteListScene");
        }
    }
}
