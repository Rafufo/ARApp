using System;

namespace App.Data
{
    [Serializable]
    public class HotspotDto
    {
        public int id;
        public string title;
        public string description;
        public Vector3Dto position;
        public string media_type;
        public string media_url;
        public int sort_order;
    }
}
