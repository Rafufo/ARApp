using System;

namespace App.Data
{
    [Serializable]
    public class CalibrationPayload
    {
        public float position_x;
        public float position_y;
        public float position_z;
        public float rotation_x;
        public float rotation_y;
        public float rotation_z;
        public float scale_x;
        public float scale_y;
        public float scale_z;
        public float accuracy;
        public float confidence;
    }
}
