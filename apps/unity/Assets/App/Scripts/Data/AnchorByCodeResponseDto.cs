using System;

namespace App.Data
{
    [Serializable]
    public class AnchorByCodeResponseDto
    {
        public int site_id;
        public int anchor_id;
        public string redirect_api;
    }
}
