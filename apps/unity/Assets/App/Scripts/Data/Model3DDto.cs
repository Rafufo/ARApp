using System;
using System.Collections.Generic;

namespace App.Data
{
    [Serializable]
    public class Model3DDto
    {
        public int id;
        public string title;
        public string slug;
        public string description;
        public string file_glb_url;
        public string file_usdz_url;
        public string thumbnail_url;
        public string version;
        public float default_opacity;
        public Vector3Dto scale;
        public bool mobile_optimized;
        public bool draco_compressed;
        public int sort_order;
        public List<ArAnchorDto> anchors;
        public List<HotspotDto> hotspots;
    }
}
