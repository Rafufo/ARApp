using System;
using System.Collections.Generic;
using System.Threading.Tasks;
using App.Data;
using App.UI;
using App.Utils;
using UnityEngine;

namespace App.AR
{
    public class ARContentManager : MonoBehaviour
    {
        [Header("Scene References")]
        public Transform arContentRoot;
        public Transform modelContainer;
        public GameObject hotspotPrefab;

        private ArContentResponseDto _content;
        private GameObject _currentModel;
        private int _currentPhaseId = -1;
        private readonly List<GameObject> _activeHotspots = new();

        public static ARContentManager Instance { get; private set; }

        private void Awake()
        {
            if (Instance != null && Instance != this) { Destroy(gameObject); return; }
            Instance = this;
        }

        // ── public API ───────────────────────────────────────────────────────

        public async Task InitializeAsync(ArContentResponseDto content)
        {
            _content = content ?? throw new ArgumentNullException(nameof(content));
            _currentPhaseId = -1;
            ClearCurrentModel();

            if (_content.phases?.Count > 0)
                await ShowPhaseAsync(_content.phases[0].id);
        }

        public async Task ShowPhaseAsync(int phaseId)
        {
            if (_content == null) return;

            var phase = _content.phases?.Find(p => p.id == phaseId);
            if (phase == null)
            {
                Debug.LogWarning($"[ARContent] Phase {phaseId} not found.");
                return;
            }

            _currentPhaseId = phaseId;

            if (phase.models == null || phase.models.Count == 0)
            {
                ClearCurrentModel();
                return;
            }

            var model  = phase.models[0];
            var anchor = model.anchors?.Count > 0 ? model.anchors[0] : null;

            await ShowModelAsync(model, anchor);

            CreateHotspots(model);

            ARSceneUIController.Instance?.ShowPhaseInfo(phase);
        }

        public async Task ShowModelAsync(Model3DDto modelDto, ArAnchorDto anchor)
        {
            if (modelDto == null) return;

            ClearCurrentModel();

            var url = modelDto.file_glb_url;
            if (string.IsNullOrEmpty(url))
            {
                Debug.LogWarning($"[ARContent] Model {modelDto.id} has no GLB URL.");
                return;
            }

            string localPath;
            try
            {
                localPath = await FileCacheService.Instance.GetOrDownloadFileAsync(
                    url,
                    $"model_{modelDto.id}",
                    modelDto.version ?? "1.0.0"
                );
            }
            catch (Exception ex)
            {
                Debug.LogError($"[ARContent] Download failed: {ex.Message}");
                ARSceneUIController.Instance?.ShowError($"Download modello fallito: {ex.Message}");
                ARStateManager.Instance.SetState(ARAppState.Error);
                return;
            }

            try
            {
                _currentModel = await RuntimeModelLoader.Instance.LoadModelAsync(
                    localPath,
                    modelContainer != null ? modelContainer : arContentRoot
                );
            }
            catch (Exception ex)
            {
                Debug.LogError($"[ARContent] Load failed: {ex.Message}");
                ARSceneUIController.Instance?.ShowError($"Caricamento modello fallito: {ex.Message}");
                ARStateManager.Instance.SetState(ARAppState.Error);
                return;
            }

            ApplyAnchor(_currentModel, anchor, modelDto);
            RuntimeModelLoader.Instance.ApplyOpacity(_currentModel, modelDto.default_opacity);

            ARStateManager.Instance.SetState(ARAppState.ContentVisible);
        }

        public void ApplyAnchor(GameObject model, ArAnchorDto anchor, Model3DDto modelDto = null)
        {
            RuntimeModelLoader.Instance.ApplyTransform(model, modelDto, anchor);
        }

        public void SetOpacity(float opacity)
        {
            if (_currentModel != null)
                MaterialOpacityUtility.SetOpacity(_currentModel, opacity);
        }

        public void ClearCurrentModel()
        {
            ClearHotspots();
            if (_currentModel != null)
            {
                RuntimeModelLoader.Instance.UnloadModel(_currentModel);
                _currentModel = null;
            }
        }

        public void CreateHotspots(Model3DDto modelDto)
        {
            ClearHotspots();
            if (hotspotPrefab == null || modelDto?.hotspots == null) return;

            foreach (var dto in modelDto.hotspots)
            {
                var go = Instantiate(hotspotPrefab, arContentRoot);
                var view = go.GetComponent<HotspotView>();
                view?.Initialize(dto);

                if (dto.position != null)
                    go.transform.localPosition = dto.position.ToUnityVector3();

                _activeHotspots.Add(go);
            }
        }

        private void ClearHotspots()
        {
            foreach (var hs in _activeHotspots)
                if (hs != null) Destroy(hs);
            _activeHotspots.Clear();
        }

        public ArContentResponseDto GetContent() => _content;
        public int GetCurrentPhaseId()           => _currentPhaseId;
        public GameObject GetCurrentModel()       => _currentModel;
    }
}
