using System;
using App.Data;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    public class PhaseCardView : MonoBehaviour
    {
        public TMP_Text phaseTitle;
        public TMP_Text phasePeriod;
        public Button   selectButton;
        public Image    colorAccent;

        public void Setup(HistoricalPhaseDto phase, Action<int> onSelected)
        {
            if (phaseTitle  != null) phaseTitle.text  = phase.title ?? "";
            if (phasePeriod != null) phasePeriod.text = phase.period_label ?? "";

            if (colorAccent != null && !string.IsNullOrEmpty(phase.color))
            {
                if (ColorUtility.TryParseHtmlString(phase.color, out var col))
                    colorAccent.color = col;
            }

            selectButton?.onClick.AddListener(() => onSelected(phase.id));
        }
    }
}
