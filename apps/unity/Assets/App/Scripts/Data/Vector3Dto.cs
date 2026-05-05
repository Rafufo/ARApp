using System;
using UnityEngine;

namespace App.Data
{
    [Serializable]
    public class Vector3Dto
    {
        public float x;
        public float y;
        public float z;

        public Vector3 ToUnityVector3() => new Vector3(x, y, z);
    }
}
