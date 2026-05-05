using System;
using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    /// <summary>Single button in the horizontal timeline bar.</summary>
    public class TimelineButtonView : MonoBehaviour
    {
        public TMP_Text periodLabel;
        public Button   button;
        public Image    background;
        public Image    colorAccent;

        [Header("Colors")]
        public Color selectedColor   = new Color(0.2f, 0.5f, 0.9f, 1f);
        public Color unselectedColor = new Color(0.1f, 0.1f, 0.15f, 0.8f);
        public Color selectedText    = Color.white;
        public Color unselectedText  = new Color(1f, 1f, 1f, 0.6f);

        private int _phaseId;

        public void Setup(HistoricalPhaseDto phase, Action<int> onSelected)
        {
            _phaseId = phase.id;

            if (periodLabel != null)
                periodLabel.text = phase.period_label ?? phase.title;

            if (colorAccent != null && !string.IsNullOrEmpty(phase.color) &&
                ColorUtility.TryParseHtmlString(phase.color, out var col))
                colorAccent.color = col;

            button?.onClick.AddListener(() => onSelected(_phaseId));
        }

        public void SetSelected(bool selected)
        {
            if (background != null)
                background.color = selected ? selectedColor : unselectedColor;
            if (periodLabel != null)
                periodLabel.color = selected ? selectedText : unselectedText;
        }
    }
}
