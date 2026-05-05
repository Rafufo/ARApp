using App.AR;
using App.Config;
using App.UI;
using TMPro;
using UnityEditor;
using UnityEditor.SceneManagement;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

public static class CreateRecognitionScene
{
    [MenuItem("BCServices/Create RecognitionScene")]
    public static void Create()
    {
        var scene = EditorSceneManager.NewScene(NewSceneSetup.DefaultGameObjects, NewSceneMode.Single);

        // ── Canvas ──────────────────────────────────────────────────────────
        var canvasGo = new GameObject("Canvas");
        var canvas   = canvasGo.AddComponent<Canvas>();
        canvas.renderMode = RenderMode.ScreenSpaceOverlay;
        canvasGo.AddComponent<CanvasScaler>().uiScaleMode = CanvasScaler.ScaleMode.ScaleWithScreenSize;
        canvasGo.AddComponent<GraphicRaycaster>();

        // ── Scan button ──────────────────────────────────────────────────────
        var scanBtn = MakeButton(canvasGo, "ScanButton", "Scansiona",
            new Vector2(0, -350), new Vector2(220, 60));

        // ── Overlays ─────────────────────────────────────────────────────────
        var scanningOverlay     = MakeOverlay(canvasGo, "ScanningOverlay",     "Riconoscimento in corso...", new Color(0, 0, 0, 0.55f));
        var notRecognizedOverlay = MakeOverlay(canvasGo, "NotRecognizedOverlay", "Bene non riconosciuto.\nRiprova.", new Color(0.6f, 0, 0, 0.7f));

        // ── Maybe overlay ────────────────────────────────────────────────────
        var maybePanel = MakePanel(canvasGo, "MaybeOverlay", new Vector2(0, 0), new Vector2(500, 200), new Color(0.1f, 0.1f, 0.3f, 0.9f));
        var maybeLbl   = MakeLabel(maybePanel, "MaybeLabel",  "Forse: [sito]?", new Vector2(0, 40),  new Vector2(460, 60));
        var maybeBtn   = MakeButton(maybePanel, "MaybeConfirmButton", "Sì, è questo", new Vector2(0, -50), new Vector2(200, 50));
        maybePanel.SetActive(false);

        // ── SiteInfoPanel ────────────────────────────────────────────────────
        var infoPanel  = MakePanel(canvasGo, "SiteInfoPanel", new Vector2(0, 0), new Vector2(650, 500), new Color(0.05f, 0.05f, 0.05f, 0.92f));
        var infoName   = MakeLabel(infoPanel, "SiteNameText",  "Nome sito",    new Vector2(0, 190), new Vector2(600, 50), 26, FontStyles.Bold);
        var infoDesc   = MakeLabel(infoPanel, "SiteDescText",  "Descrizione",  new Vector2(0, 50),  new Vector2(600, 140), 18);
        var infoCity   = MakeLabel(infoPanel, "SiteCityText",  "Città",        new Vector2(0, -80), new Vector2(600, 40), 16);
        var infoCover  = MakeRawImage(infoPanel, "CoverImage", new Vector2(220, 50), new Vector2(180, 120));
        var infoClose  = MakeButton(infoPanel, "CloseButton", "✕", new Vector2(295, 225), new Vector2(40, 40));
        var siteInfoComp = infoPanel.AddComponent<SiteInfoPanel>();
        siteInfoComp.siteNameText        = infoName.GetComponent<TMP_Text>();
        siteInfoComp.siteDescriptionText = infoDesc.GetComponent<TMP_Text>();
        siteInfoComp.siteCityText        = infoCity.GetComponent<TMP_Text>();
        siteInfoComp.coverImage          = infoCover.GetComponent<RawImage>();
        siteInfoComp.closeButton         = infoClose.GetComponent<Button>();
        infoPanel.SetActive(false);

        // ── ReconstructionPanel ───────────────────────────────────────────────
        var reconPanel = MakePanel(canvasGo, "ReconstructionPanel", new Vector2(0, 0), new Vector2(650, 700), new Color(0.05f, 0.05f, 0.05f, 0.95f));
        var reconName  = MakeLabel(reconPanel, "SiteNameText",  "Nome sito",   new Vector2(0, 310),  new Vector2(600, 50), 26, FontStyles.Bold);
        var reconDesc  = MakeLabel(reconPanel, "SiteDescText",  "Descrizione", new Vector2(0, 230),  new Vector2(600, 80), 16);
        var phaseList  = MakeScrollView(reconPanel, "PhaseList", new Vector2(0, -40), new Vector2(620, 380));
        var reconClose = MakeButton(reconPanel, "CloseButton", "✕", new Vector2(295, 325), new Vector2(40, 40));
        var reconComp  = reconPanel.AddComponent<ReconstructionPanel>();
        reconComp.siteNameText        = reconName.GetComponent<TMP_Text>();
        reconComp.siteDescriptionText = reconDesc.GetComponent<TMP_Text>();
        reconComp.phaseListContainer  = phaseList.transform.Find("Viewport/Content");
        reconComp.closeButton         = reconClose.GetComponent<Button>();
        reconPanel.SetActive(false);

        // ── RemoteConfigLoader ────────────────────────────────────────────────
        var configGo = new GameObject("RemoteConfigLoader");
        configGo.AddComponent<RemoteConfigLoader>();

        // ── RecognitionManager ────────────────────────────────────────────────
        var managerGo = new GameObject("RecognitionManager");
        var ctrl      = managerGo.AddComponent<RecognitionController>();
        ctrl.previewCamera        = Camera.main;
        ctrl.scanButton           = scanBtn.GetComponent<Button>();
        ctrl.scanningOverlay      = scanningOverlay;
        ctrl.notRecognizedOverlay = notRecognizedOverlay;
        ctrl.maybeOverlay         = maybePanel;
        ctrl.maybeConfirmButton   = maybeBtn.GetComponent<Button>();
        ctrl.maybeLabel           = maybeLbl.GetComponent<TMP_Text>();
        ctrl.siteInfoPanel        = siteInfoComp;
        ctrl.reconstructionPanel  = reconComp;

        // ── Save ──────────────────────────────────────────────────────────────
        string path = "Assets/Scenes/RecognitionScene.unity";
        EditorSceneManager.SaveScene(scene, path);
        AssetDatabase.Refresh();
        Debug.Log($"[BCServices] RecognitionScene created at {path}");

        // Add to Build Settings
        AddSceneToBuild(path);

        EditorUtility.DisplayDialog("BCServices",
            "RecognitionScene creata!\n\n" +
            "Passo successivo (1 solo click):\n" +
            "  BCServices → Create PhaseCard Prefab\n\n" +
            "Il prefab verrà creato e assegnato automaticamente.\n\n" +
            "Prima del deploy: aggiorna AppConfig.DetectImageBaseUrl con l'IP reale del server.", "OK");
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    static GameObject MakeButton(GameObject parent, string name, string label, Vector2 pos, Vector2 size)
    {
        var go  = new GameObject(name);
        go.transform.SetParent(parent.transform, false);
        var img = go.AddComponent<Image>();
        img.color = new Color(0.2f, 0.5f, 0.9f, 1f);
        var btn = go.AddComponent<Button>();
        var rt  = go.GetComponent<RectTransform>();
        rt.anchoredPosition = pos;
        rt.sizeDelta        = size;

        var txt = new GameObject("Text").AddComponent<TMP_Text>();
        txt.transform.SetParent(go.transform, false);
        txt.text      = label;
        txt.fontSize  = 18;
        txt.alignment = TextAlignmentOptions.Center;
        txt.color     = Color.white;
        var trt = txt.GetComponent<RectTransform>();
        trt.anchorMin = Vector2.zero; trt.anchorMax = Vector2.one;
        trt.offsetMin = Vector2.zero; trt.offsetMax = Vector2.zero;
        return go;
    }

    static GameObject MakeLabel(GameObject parent, string name, string text, Vector2 pos, Vector2 size,
        float fontSize = 20, FontStyles style = FontStyles.Normal)
    {
        var go  = new GameObject(name);
        go.transform.SetParent(parent.transform, false);
        var tmp = go.AddComponent<TextMeshProUGUI>();
        tmp.text       = text;
        tmp.fontSize   = fontSize;
        tmp.fontStyle  = style;
        tmp.color      = Color.white;
        tmp.alignment  = TextAlignmentOptions.Center;
        var rt = go.GetComponent<RectTransform>();
        rt.anchoredPosition = pos;
        rt.sizeDelta        = size;
        return go;
    }

    static GameObject MakePanel(GameObject parent, string name, Vector2 pos, Vector2 size, Color color)
    {
        var go  = new GameObject(name);
        go.transform.SetParent(parent.transform, false);
        var img = go.AddComponent<Image>();
        img.color = color;
        var rt = go.GetComponent<RectTransform>();
        rt.anchoredPosition = pos;
        rt.sizeDelta        = size;
        return go;
    }

    static GameObject MakeOverlay(GameObject parent, string name, string text, Color bgColor)
    {
        var panel = MakePanel(parent, name, Vector2.zero, new Vector2(800, 150), bgColor);
        var rt    = panel.GetComponent<RectTransform>();
        rt.anchorMin = new Vector2(0, 0.5f); rt.anchorMax = new Vector2(1, 0.5f);
        rt.offsetMin = new Vector2(0, -75);  rt.offsetMax = new Vector2(0, 75);
        MakeLabel(panel, "Label", text, Vector2.zero, new Vector2(780, 120), 22);
        panel.SetActive(false);
        return panel;
    }

    static GameObject MakeRawImage(GameObject parent, string name, Vector2 pos, Vector2 size)
    {
        var go = new GameObject(name);
        go.transform.SetParent(parent.transform, false);
        go.AddComponent<RawImage>();
        var rt = go.GetComponent<RectTransform>();
        rt.anchoredPosition = pos;
        rt.sizeDelta        = size;
        return go;
    }

    static GameObject MakeScrollView(GameObject parent, string name, Vector2 pos, Vector2 size)
    {
        var sv  = new GameObject(name);
        sv.transform.SetParent(parent.transform, false);
        var img = sv.AddComponent<Image>(); img.color = new Color(0, 0, 0, 0.3f);
        var scroll = sv.AddComponent<ScrollRect>();
        var rt = sv.GetComponent<RectTransform>();
        rt.anchoredPosition = pos; rt.sizeDelta = size;

        var viewport = new GameObject("Viewport");
        viewport.transform.SetParent(sv.transform, false);
        var vpImg  = viewport.AddComponent<Image>(); vpImg.color = Color.clear;
        viewport.AddComponent<Mask>().showMaskGraphic = false;
        var vpRt = viewport.GetComponent<RectTransform>();
        vpRt.anchorMin = Vector2.zero; vpRt.anchorMax = Vector2.one;
        vpRt.offsetMin = Vector2.zero; vpRt.offsetMax = Vector2.zero;

        var content = new GameObject("Content");
        content.transform.SetParent(viewport.transform, false);
        var vlg = content.AddComponent<VerticalLayoutGroup>();
        vlg.spacing = 10; vlg.padding = new RectOffset(10, 10, 10, 10);
        vlg.childControlHeight = false; vlg.childControlWidth = true;
        content.AddComponent<ContentSizeFitter>().verticalFit = ContentSizeFitter.FitMode.PreferredSize;
        var cRt = content.GetComponent<RectTransform>();
        cRt.anchorMin = new Vector2(0, 1); cRt.anchorMax = new Vector2(1, 1);
        cRt.pivot = new Vector2(0.5f, 1); cRt.sizeDelta = new Vector2(0, 0);

        scroll.viewport  = viewport.GetComponent<RectTransform>();
        scroll.content   = cRt;
        scroll.horizontal = false;

        return sv;
    }

    static void AddSceneToBuild(string scenePath)
    {
        var scenes = new System.Collections.Generic.List<EditorBuildSettingsScene>(EditorBuildSettings.scenes);
        bool exists = scenes.Exists(s => s.path == scenePath);
        if (!exists)
        {
            scenes.Add(new EditorBuildSettingsScene(scenePath, true));
            EditorBuildSettings.scenes = scenes.ToArray();
        }
    }
}
