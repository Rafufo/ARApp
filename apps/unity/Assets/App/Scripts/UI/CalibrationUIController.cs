using App.AR;
using TMPro;
using UnityEngine;
using UnityEngine.UI;

namespace App.UI
{
    /// <summary>
    /// Wires calibration panel buttons to CalibrationController.
    /// Assign buttons and CalibrationController reference in Inspector.
    /// </summary>
    public class CalibrationUIController : MonoBehaviour
    {
        [Header("Controller")]
        public CalibrationController calibrationController;

        [Header("Move buttons")]
        public Button movePosXPlus;
        public Button movePosXMinus;
        public Button movePosYPlus;
        public Button movePosYMinus;
        public Button movePosZPlus;
        public Button movePosZMinus;

        [Header("Rotate buttons")]
        public Button rotateYPlus;
        public Button rotateYMinus;

        [Header("Scale buttons")]
        public Button scalePlus;
        public Button scaleMinus;

        [Header("Actions")]
        public Button resetButton;
        public Button saveButton;

        [Header("Feedback")]
        public TMP_Text feedbackText;
        public TMP_InputField tokenInput;
        public TMP_InputField anchorIdInput;

        private void Start()
        {
            movePosXPlus?.onClick.AddListener(()  => calibrationController?.MovePosX(+1));
            movePosXMinus?.onClick.AddListener(() => calibrationController?.MovePosX(-1));
            movePosYPlus?.onClick.AddListener(()  => calibrationController?.MovePosY(+1));
            movePosYMinus?.onClick.AddListener(() => calibrationController?.MovePosY(-1));
            movePosZPlus?.onClick.AddListener(()  => calibrationController?.MovePosZ(+1));
            movePosZMinus?.onClick.AddListener(() => calibrationController?.MovePosZ(-1));

            rotateYPlus?.onClick.AddListener(()  => calibrationController?.RotateY(+1));
            rotateYMinus?.onClick.AddListener(() => calibrationController?.RotateY(-1));

            scalePlus?.onClick.AddListener(()  => calibrationController?.AdjustScale(+1));
            scaleMinus?.onClick.AddListener(() => calibrationController?.AdjustScale(-1));

            resetButton?.onClick.AddListener(() => calibrationController?.Reset());
            saveButton?.onClick.AddListener(OnSave);

            if (calibrationController != null)
            {
                calibrationController.OnCalibrationSaved  += msg => ShowFeedback(msg, Color.green);
                calibrationController.OnCalibrationError  += msg => ShowFeedback(msg, Color.red);
            }
        }

        private void OnSave()
        {
            if (calibrationController == null) return;

            if (anchorIdInput != null && int.TryParse(anchorIdInput.text, out int id))
                calibrationController.AnchorId = id;

            if (tokenInput != null)
                calibrationController.BearerToken = tokenInput.text;

            calibrationController.SaveCalibration();
        }

        private void ShowFeedback(string msg, Color color)
        {
            if (feedbackText == null) return;
            feedbackText.text  = msg;
            feedbackText.color = color;
        }
    }
}
