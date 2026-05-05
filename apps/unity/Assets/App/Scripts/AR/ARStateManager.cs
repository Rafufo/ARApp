using System;
using UnityEngine;

namespace App.AR
{
    public enum ARAppState
    {
        Loading,
        Scanning,
        Recognizing,
        NotRecognized,
        InfoVisible,
        WaitingForMarker,
        MarkerFound,
        ContentVisible,
        MarkerLost,
        Error
    }

    public class ARStateManager : MonoBehaviour
    {
        private static ARStateManager _instance;
        public static ARStateManager Instance
        {
            get
            {
                if (_instance == null)
                {
                    var go = new GameObject("ARStateManager");
                    _instance = go.AddComponent<ARStateManager>();
                    DontDestroyOnLoad(go);
                }
                return _instance;
            }
        }

        public event Action<ARAppState> OnStateChanged;

        private ARAppState _state = ARAppState.Loading;

        public ARAppState GetState() => _state;

        public void SetState(ARAppState state)
        {
            if (_state == state) return;
            Debug.Log($"[ARState] {_state} → {state}");
            _state = state;
            OnStateChanged?.Invoke(_state);
        }
    }
}
