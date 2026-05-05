using TMPro;
using UnityEngine;

namespace App.UI
{
    public class LoadingOverlay : MonoBehaviour
    {
        public TMP_Text messageText;

        private void Awake() => gameObject.SetActive(false);

        public void Show(string message = "Caricamento...")
        {
            if (messageText != null) messageText.text = message;
            gameObject.SetActive(true);
        }

        public void Hide() => gameObject.SetActive(false);
    }
}
