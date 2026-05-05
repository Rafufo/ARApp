using System;
using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class SiteCardView : MonoBehaviour
    {
        [Header("UI")]
        public TMP_Text nameText;
        public TMP_Text cityText;
        public Button selectButton;

        private Action<int> _onSelected;
        private int _siteId;

        public void Setup(SiteDto dto, Action<int> onSelected)
        {
            _siteId     = dto.id;
            _onSelected = onSelected;

            if (nameText != null) nameText.text = dto.name;
            if (cityText != null) cityText.text = string.IsNullOrEmpty(dto.city)
                ? dto.country
                : $"{dto.city}, {dto.province}";

            selectButton?.onClick.AddListener(OnClick);
        }

        private void OnClick() => _onSelected?.Invoke(_siteId);
    }
}
