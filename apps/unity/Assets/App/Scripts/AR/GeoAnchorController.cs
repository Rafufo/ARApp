using System;
using System.Threading.Tasks;
using App.Data;
using UnityEngine;

namespace App.AR
{
    public class GeoAnchorController : MonoBehaviour
    {
        private static GeoAnchorController _instance;
        public static GeoAnchorController Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("GeoAnchorController");
                    _instance = go.AddComponent<GeoAnchorController>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        /// <summary>
        /// Returns true if device GPS is within maxDistanceMeters of the site.
        /// </summary>
        public async Task<bool> IsUserNearSiteAsync(SiteDto site, float maxDistanceMeters)
        {
            if (!Input.location.isEnabledByUser)
            {
                Debug.LogWarning("[Geo] Location services not enabled.");
                return true; // fallback: allow content
            }

            Input.location.Start(10f, 5f);

            int timeout = 10;
            while (Input.location.status == LocationServiceStatus.Initializing && timeout > 0)
            {
                await Task.Delay(1000);
                timeout--;
            }

            if (Input.location.status != LocationServiceStatus.Running)
            {
                Debug.LogWarning("[Geo] Location failed to start.");
                Input.location.Stop();
                return true;
            }

            var loc = Input.location.lastData;
            Input.location.Stop();

            float dist = CalculateDistanceMeters(loc.latitude, loc.longitude, site.latitude, site.longitude);
            Debug.Log($"[Geo] Distance to site: {dist:F0} m (max {maxDistanceMeters} m)");
            return dist <= maxDistanceMeters;
        }

        /// <summary>
        /// Haversine distance between two GPS coordinates in metres.
        /// </summary>
        public float CalculateDistanceMeters(double lat1, double lng1, double lat2, double lng2)
        {
            const double R = 6371000; // Earth radius metres
            double phi1 = lat1 * Math.PI / 180;
            double phi2 = lat2 * Math.PI / 180;
            double dphi = (lat2 - lat1) * Math.PI / 180;
            double dlam = (lng2 - lng1) * Math.PI / 180;

            double a = Math.Sin(dphi / 2) * Math.Sin(dphi / 2)
                     + Math.Cos(phi1) * Math.Cos(phi2)
                     * Math.Sin(dlam / 2) * Math.Sin(dlam / 2);

            double c = 2 * Math.Atan2(Math.Sqrt(a), Math.Sqrt(1 - a));
            return (float)(R * c);
        }
    }
}
