using System;

namespace App.Data
{
    [Serializable]
    public class ArAnchorDto
    {
        public int id;
        public string name;
        public string anchor_type;
        public string provider;
        public string external_anchor_id;
        public string marker_image_url;
        public float marker_width;
        public float marker_height;
        public double latitude;
        public double longitude;
        public double altitude;
        public float heading;
        public float pitch;
        public float roll;
        public Vector3Dto position;
        public Vector3Dto rotation;
        public Vector3Dto scale;
        public string qr_value;
        public float accuracy;
        public float confidence;
    }
}
