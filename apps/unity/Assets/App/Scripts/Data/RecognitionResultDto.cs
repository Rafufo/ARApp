using System;
using System.Collections.Generic;

namespace App.Data
{
    [Serializable]
    public class RecognitionImageDto
    {
        public int    id;
        public string title;
    }

    [Serializable]
    public class RecognitionMatchDto
    {
        public RecognitionImageDto image;
        public float               similarity;
    }

    [Serializable]
    public class RecognitionResultDto
    {
        public string                    query_id;
        public List<RecognitionMatchDto> matches;
        public int                       total_indexed;
    }
}
