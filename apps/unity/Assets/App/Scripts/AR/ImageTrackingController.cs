using System.Collections.Generic;
using App.Data;
using UnityEngine;
using UnityEngine.XR.ARFoundation;
using UnityEngine.XR.ARSubsystems;

namespace App.AR
{
    /// <summary>
    /// Listens to ARTrackedImageManager and attaches ARContentRoot to marker pose.
    /// The XRReferenceImageLibrary must be preconfigured in the Inspector (MVP).
    /// Image names in the library should match ArAnchorDto.name.
    /// </summary>
    [RequireComponent(typeof(ARTrackedImageManager))]
    public class ImageTrackingController : MonoBehaviour
    {
        [Header("References")]
        [Tooltip("Root transform that holds all AR content. Will be repositioned on marker detection.")]
        public Transform arContentRoot;

        private ARTrackedImageManager _manager;
        private readonly Dictionary<string, ArAnchorDto> _anchorsByMarkerName = new();
        private bool _contentAnchored = false;

        private void Awake()
        {
            _manager = GetComponent<ARTrackedImageManager>();
        }

        private void OnEnable()
        {
            if (_manager != null)
                _manager.trackedImagesChanged += OnTrackedImagesChanged;
        }

        private void OnDisable()
        {
            if (_manager != null)
                _manager.trackedImagesChanged -= OnTrackedImagesChanged;
        }

        public void ConfigureMarkers(List<ArAnchorDto> anchors)
        {
            _anchorsByMarkerName.Clear();
            _contentAnchored = false;
            if (anchors == null) return;

            foreach (var a in anchors)
                if (!string.IsNullOrEmpty(a.name))
                    _anchorsByMarkerName[a.name] = a;

            Debug.Log($"[ImageTracking] Configured {_anchorsByMarkerName.Count} marker(s).");
        }

        public void OnTrackedImagesChanged(ARTrackedImagesChangedEventArgs args)
        {
            foreach (var img in args.added)   OnMarkerFound(img);
            foreach (var img in args.updated) OnMarkerUpdated(img);
            foreach (var img in args.removed) OnMarkerLost(img);
        }

        public void OnMarkerFound(ARTrackedImage trackedImage)
        {
            if (trackedImage.trackingState != TrackingState.Tracking) return;

            Debug.Log($"[ImageTracking] Found: {trackedImage.referenceImage.name}");
            AttachContentToMarker(trackedImage);
            ARStateManager.Instance.SetState(ARAppState.MarkerFound);
        }

        public void OnMarkerUpdated(ARTrackedImage trackedImage)
        {
            if (trackedImage.trackingState == TrackingState.Tracking)
                AttachContentToMarker(trackedImage);
        }

        public void OnMarkerLost(ARTrackedImage trackedImage)
        {
            Debug.Log($"[ImageTracking] Lost: {trackedImage.referenceImage.name}");
            ARStateManager.Instance.SetState(ARAppState.MarkerLost);
        }

        private void AttachContentToMarker(ARTrackedImage trackedImage)
        {
            if (arContentRoot == null) return;

            arContentRoot.position = trackedImage.transform.position;
            arContentRoot.rotation = trackedImage.transform.rotation;

            if (!_contentAnchored)
            {
                _contentAnchored = true;
                if (arContentRoot.gameObject.activeSelf == false)
                    arContentRoot.gameObject.SetActive(true);
            }
        }
    }
}
