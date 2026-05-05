using System;
using System.Threading.Tasks;
using App.Data;
using App.Utils;
using GLTFast;
using UnityEngine;

namespace App.AR
{
    public class RuntimeModelLoader : MonoBehaviour
    {
        private static RuntimeModelLoader _instance;
        public static RuntimeModelLoader Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("RuntimeModelLoader");
                    _instance = go.AddComponent<RuntimeModelLoader>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        /// <summary>
        /// Load a GLB from a local file path, instantiate as child of parent.
        /// </summary>
        public async Task<GameObject> LoadModelAsync(string localFilePath, Transform parent)
        {
            if (string.IsNullOrEmpty(localFilePath))
                throw new ArgumentNullException(nameof(localFilePath));

            var container = new GameObject("ModelRoot");
            container.transform.SetParent(parent, false);

            var gltf = new GltfImport();
            var fileUri = new Uri(localFilePath).AbsoluteUri;

            bool success = await gltf.Load(fileUri);
            if (!success)
            {
                Destroy(container);
                throw new Exception($"glTFast failed to load: {localFilePath}");
            }

            bool instantiated = await gltf.InstantiateMainSceneAsync(container.transform);
            if (!instantiated)
            {
                Destroy(container);
                throw new Exception($"glTFast failed to instantiate: {localFilePath}");
            }

            return container;
        }

        /// <summary>
        /// Apply transform from DTO to instantiated model root.
        /// </summary>
        public void ApplyTransform(GameObject model, Model3DDto modelDto, ArAnchorDto anchor)
        {
            if (model == null) return;

            var anchorPos = anchor?.position?.ToUnityVector3() ?? Vector3.zero;
            var anchorRot = anchor?.rotation != null
                ? Quaternion.Euler(anchor.rotation.x, anchor.rotation.y, anchor.rotation.z)
                : Quaternion.identity;

            var modelScale = modelDto?.scale?.ToUnityVector3() ?? Vector3.one;
            var anchorScale = anchor?.scale?.ToUnityVector3() ?? Vector3.one;
            var finalScale = new Vector3(
                modelScale.x * anchorScale.x,
                modelScale.y * anchorScale.y,
                modelScale.z * anchorScale.z
            );

            model.transform.localPosition = anchorPos;
            model.transform.localRotation = anchorRot;
            model.transform.localScale    = finalScale;
        }

        /// <summary>
        /// Apply default opacity from DTO.
        /// </summary>
        public void ApplyOpacity(GameObject model, float opacity)
        {
            MaterialOpacityUtility.SetOpacity(model, opacity);
        }

        public void UnloadModel(GameObject model)
        {
            if (model != null) Destroy(model);
        }
    }
}
