using System;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class ErrorOverlay : MonoBehaviour
    {
        public TMP_Text titleText;
        public TMP_Text messageText;
        public Button   retryButton;
        public Button   backButton;

        private void Awake()
        {
            gameObject.SetActive(false);
            backButton?.onClick.AddListener(Hide);
        }

        public void Show(string title, string message, Action onRetry = null)
        {
            if (titleText   != null) titleText.text   = title;
            if (messageText != null) messageText.text  = message;

            retryButton?.onClick.RemoveAllListeners();
            if (onRetry != null)
            {
                retryButton?.gameObject.SetActive(true);
                retryButton?.onClick.AddListener(() => { Hide(); onRetry(); });
            }
            else
            {
                retryButton?.gameObject.SetActive(false);
            }

            gameObject.SetActive(true);
        }

        public void Hide() => gameObject.SetActive(false);
    }
}
