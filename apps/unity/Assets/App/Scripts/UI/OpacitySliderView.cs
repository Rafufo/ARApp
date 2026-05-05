using System;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    /// <summary>
    /// Standalone opacity slider — "Reale ↔ Ricostruzione".
    /// Bind via BindCallback(Action<float>) from ARSceneUIController.
    /// </summary>
    public class OpacitySliderView : MonoBehaviour
    {
        public Slider   slider;
        public TMP_Text labelMin;  // "Reale"
        public TMP_Text labelMax;  // "Ricostruzione"
        public TMP_Text valueLabel;

        private Action<float> _callback;

        private void Awake()
        {
            if (slider != null)
            {
                slider.minValue = 0f;
                slider.maxValue = 1f;
                slider.value    = 1f;
                slider.onValueChanged.AddListener(OnSliderChanged);
            }
        }

        public void BindCallback(Action<float> onChanged)
        {
            _callback = onChanged;
        }

        private void OnSliderChanged(float v)
        {
            if (valueLabel != null)
                valueLabel.text = Mathf.RoundToInt(v * 100) + "%";
            _callback?.Invoke(v);
        }

        public void SetValueWithoutNotify(float v)
        {
            slider?.SetValueWithoutNotify(v);
            if (valueLabel != null) valueLabel.text = Mathf.RoundToInt(v * 100) + "%";
        }
    }
}
