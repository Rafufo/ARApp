using App.UI;
using TMPro;
using UnityEditor;
using UnityEngine;
using UnityEngine.UI;

public static class CreatePhaseCardPrefab
{
    private const string PrefabPath = "Assets/Prefabs/PhaseCard.prefab";

    [MenuItem("BCServices/Create PhaseCard Prefab")]
    public static void Create()
    {
        // Ensure Prefabs folder exists
        if (!AssetDatabase.IsValidFolder("Assets/Prefabs"))
            AssetDatabase.CreateFolder("Assets", "Prefabs");

        var root = BuildCardHierarchy();

        // Save as prefab
        bool success;
        var prefabAsset = PrefabUtility.SaveAsPrefabAsset(root, PrefabPath, out success);
        Object.DestroyImmediate(root);

        if (!success)
        {
            EditorUtility.DisplayDialog("BCServices", "Errore durante il salvataggio del prefab.", "OK");
            return;
        }

        AssetDatabase.Refresh();
        Debug.Log($"[BCServices] PhaseCard prefab saved to {PrefabPath}");

        // Auto-assign to ReconstructionPanel in open scene
        TryAutoAssign(prefabAsset);

        EditorUtility.DisplayDialog("BCServices",
            $"PhaseCard prefab creato!\n\n{PrefabPath}\n\n" +
            "Se ReconstructionPanel era presente nella scena aperta, il prefab è già stato assegnato automaticamente.",
            "OK");
    }

    static GameObject BuildCardHierarchy()
    {
        // ── Root ──────────────────────────────────────────────────────────────
        var root = new GameObject("PhaseCard");
        var rootImg = root.AddComponent<Image>();
        rootImg.color = new Color(0.12f, 0.12f, 0.18f, 1f);
        var rootRt = root.GetComponent<RectTransform>();
        rootRt.sizeDelta = new Vector2(580, 80);

        // Make entire card a button (transparent overlay added last)
        var selectBtn = root.AddComponent<Button>();
        var btnColors = selectBtn.colors;
        btnColors.highlightedColor = new Color(1, 1, 1, 0.15f);
        btnColors.pressedColor     = new Color(1, 1, 1, 0.25f);
        selectBtn.colors = btnColors;

        // ── Color accent strip ────────────────────────────────────────────────
        var accentGo  = new GameObject("ColorAccent");
        accentGo.transform.SetParent(root.transform, false);
        var accentImg = accentGo.AddComponent<Image>();
        accentImg.color = new Color(0.3f, 0.6f, 1f, 1f);
        var accentRt  = accentGo.GetComponent<RectTransform>();
        accentRt.anchorMin = new Vector2(0, 0);
        accentRt.anchorMax = new Vector2(0, 1);
        accentRt.offsetMin = Vector2.zero;
        accentRt.offsetMax = new Vector2(6, 0);
        accentRt.pivot     = new Vector2(0, 0.5f);

        // ── Title ─────────────────────────────────────────────────────────────
        var titleGo  = new GameObject("TitleText");
        titleGo.transform.SetParent(root.transform, false);
        var titleTmp = titleGo.AddComponent<TextMeshProUGUI>();
        titleTmp.text      = "Titolo fase";
        titleTmp.fontSize  = 18;
        titleTmp.color     = Color.white;
        titleTmp.fontStyle = TMPro.FontStyles.Bold;
        var titleRt = titleGo.GetComponent<RectTransform>();
        titleRt.anchorMin       = new Vector2(0, 0.5f);
        titleRt.anchorMax       = new Vector2(1, 1f);
        titleRt.anchoredPosition = new Vector2(20, 0);
        titleRt.offsetMin       = new Vector2(16, 0);
        titleRt.offsetMax       = new Vector2(-10, 0);

        // ── Period ────────────────────────────────────────────────────────────
        var periodGo  = new GameObject("PeriodText");
        periodGo.transform.SetParent(root.transform, false);
        var periodTmp = periodGo.AddComponent<TextMeshProUGUI>();
        periodTmp.text     = "periodo";
        periodTmp.fontSize = 14;
        periodTmp.color    = new Color(0.7f, 0.7f, 0.7f, 1f);
        var periodRt = periodGo.GetComponent<RectTransform>();
        periodRt.anchorMin       = new Vector2(0, 0f);
        periodRt.anchorMax       = new Vector2(1, 0.5f);
        periodRt.anchoredPosition = new Vector2(20, 0);
        periodRt.offsetMin       = new Vector2(16, 0);
        periodRt.offsetMax       = new Vector2(-10, 0);

        // ── Wire PhaseCardView ────────────────────────────────────────────────
        var cardView          = root.AddComponent<PhaseCardView>();
        cardView.phaseTitle   = titleTmp;
        cardView.phasePeriod  = periodTmp;
        cardView.selectButton = selectBtn;
        cardView.colorAccent  = accentImg;

        return root;
    }

    static void TryAutoAssign(GameObject prefabAsset)
    {
        var panels = Object.FindObjectsByType<ReconstructionPanel>(FindObjectsSortMode.None);
        if (panels.Length == 0) return;

        foreach (var panel in panels)
        {
            if (panel.phaseCardPrefab != null) continue;
            panel.phaseCardPrefab = prefabAsset;
            EditorUtility.SetDirty(panel);
            Debug.Log($"[BCServices] PhaseCard prefab auto-assigned to {panel.gameObject.name}");
        }

        UnityEditor.SceneManagement.EditorSceneManager.SaveOpenScenes();
    }
}
