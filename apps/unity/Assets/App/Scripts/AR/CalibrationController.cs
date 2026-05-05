using System;
using System.Threading.Tasks;
using App.Api;
using App.Config;
using App.Data;
using App.UI;
using UnityEngine;

namespace App.AR
{
    /// <summary>
    /// Calibration mode: fine-tune model position/rotation/scale and POST to backend.
    /// Attach to CalibrationPanel or ARScene root. Set AnchorId and BearerToken before enabling.
    /// </summary>
    public class CalibrationController : MonoBehaviour
    {
        [Header("Config")]
        public int AnchorId = -1;
        public string BearerToken = "";

        [Header("Target")]
        public Transform targetTransform;

        private float _posX, _posY, _posZ;
        private float _rotX, _rotY, _rotZ;
        private float _scale;

        public event Action<string> OnCalibrationSaved;
        public event Action<string> OnCalibrationError;

        private void OnEnable()
        {
            if (targetTransform != null)
                ReadFromTransform();
        }

        public void ReadFromTransform()
        {
            _posX = targetTransform.localPosition.x;
            _posY = targetTransform.localPosition.y;
            _posZ = targetTransform.localPosition.z;
            var e  = targetTransform.localEulerAngles;
            _rotX = e.x; _rotY = e.y; _rotZ = e.z;
            _scale = targetTransform.localScale.x;
        }

        // ── Move ─────────────────────────────────────────────────────────────

        public void MovePosX(float sign) { _posX += sign * AppConfig.CalibrationStep; Apply(); }
        public void MovePosY(float sign) { _posY += sign * AppConfig.CalibrationStep; Apply(); }
        public void MovePosZ(float sign) { _posZ += sign * AppConfig.CalibrationStep; Apply(); }

        // ── Rotate ───────────────────────────────────────────────────────────

        public void RotateY(float sign) { _rotY += sign * AppConfig.CalibrationRotationStep; Apply(); }

        // ── Scale ────────────────────────────────────────────────────────────

        public void AdjustScale(float sign) { _scale = Mathf.Max(0.001f, _scale + sign * AppConfig.CalibrationScaleStep); Apply(); }

        // ── Reset ────────────────────────────────────────────────────────────

        public void Reset()
        {
            _posX = _posY = _posZ = 0f;
            _rotX = _rotY = _rotZ = 0f;
            _scale = 1f;
            Apply();
        }

        private void Apply()
        {
            if (targetTransform == null) return;
            targetTransform.localPosition    = new Vector3(_posX, _posY, _posZ);
            targetTransform.localEulerAngles = new Vector3(_rotX, _rotY, _rotZ);
            targetTransform.localScale       = Vector3.one * _scale;
        }

        // ── Save ─────────────────────────────────────────────────────────────

        public async void SaveCalibration()
        {
            if (AnchorId < 0)
            {
                OnCalibrationError?.Invoke("AnchorId non impostato.");
                return;
            }
            if (string.IsNullOrEmpty(BearerToken))
            {
                OnCalibrationError?.Invoke("Bearer token mancante.");
                return;
            }

            var payload = new CalibrationPayload
            {
                position_x = _posX, position_y = _posY, position_z = _posZ,
                rotation_x = _rotX, rotation_y = _rotY, rotation_z = _rotZ,
                scale_x    = _scale, scale_y = _scale, scale_z = _scale,
                confidence = 100f,
            };

            try
            {
                await ApiClient.Instance.CalibrateAnchorAsync(AnchorId, payload, BearerToken);
                Debug.Log("[Calibration] Saved successfully.");
                OnCalibrationSaved?.Invoke("Calibrazione salvata.");
            }
            catch (Exception ex)
            {
                Debug.LogError($"[Calibration] Save failed: {ex.Message}");
                OnCalibrationError?.Invoke($"Errore salvataggio: {ex.Message}");
            }
        }
    }
}
