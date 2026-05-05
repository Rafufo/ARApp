using System.Collections.Generic;
using System.Threading.Tasks;
using App.Api;
using App.Data;
using UnityEngine;

namespace App.Models
{
    public class SiteRepository : MonoBehaviour
    {
        private static SiteRepository _instance;
        public static SiteRepository Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("SiteRepository");
                    _instance = go.AddComponent<SiteRepository>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        private List<SiteDto> _cachedSites;
        private readonly Dictionary<int, ArContentResponseDto> _arContentCache = new();
        private int _currentSiteId  = -1;
        private int _currentPhaseId = -1;

        public async Task<List<SiteDto>> LoadSitesAsync()
        {
            if (_cachedSites != null)
                return _cachedSites;

            _cachedSites = await ApiClient.Instance.GetSitesAsync();
            return _cachedSites;
        }

        public async Task<ArContentResponseDto> LoadArContentAsync(int siteId)
        {
            if (_arContentCache.TryGetValue(siteId, out var cached))
                return cached;

            var content = await ApiClient.Instance.GetArContentAsync(siteId);
            if (content != null)
                _arContentCache[siteId] = content;

            return content;
        }

        public void SetCurrentSite(int siteId)   => _currentSiteId  = siteId;
        public int  GetCurrentSiteId()            => _currentSiteId;
        public void SetCurrentPhase(int phaseId)  => _currentPhaseId = phaseId;
        public int  GetCurrentPhaseId()           => _currentPhaseId;

        public async Task<SiteDto> GetSiteBySlugAsync(string slug)
            => await ApiClient.Instance.GetSiteBySlugAsync(slug);

        public ArContentResponseDto GetCurrentArContent()
            => _currentSiteId >= 0 && _arContentCache.TryGetValue(_currentSiteId, out var c)
               ? c : null;

        public void InvalidateArContent(int siteId) => _arContentCache.Remove(siteId);

        public void ClearAll()
        {
            _cachedSites = null;
            _arContentCache.Clear();
            _currentSiteId  = -1;
            _currentPhaseId = -1;
        }
    }
}
