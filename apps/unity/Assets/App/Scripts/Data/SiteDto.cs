using System;

namespace App.Data
{
    [Serializable]
    public class SiteDto
    {
        public int id;
        public string name;
        public string slug;
        public string short_description;
        public string cover_image_url;
        public string city;
        public string province;
        public string region;
        public string country;
        public double latitude;
        public double longitude;
        public double altitude;
        public bool   has_ar_content;
    }
}
