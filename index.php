<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Platinum Estates | 100 Plots 3D Map | CRM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0e1419;
            font-family: 'Segoe UI', 'Inter', system-ui, sans-serif;
            overflow: hidden;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOP BAR */
        .top-bar {
            background: #0a1015;
            padding: 10px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #2c423f;
            z-index: 20;
            flex-wrap: wrap;
            gap: 12px;
        }
        .brand h1 {
            font-size: 1.35rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ecd9b4, #c2a156);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .brand p {
            font-size: 0.7rem;
            color: #8aaeb9;
        }
        .toggle-group {
            display: flex;
            gap: 12px;
            background: #101d24;
            padding: 6px 16px;
            border-radius: 60px;
        }
        .toggle-btn {
            background: #1e3338;
            border: none;
            padding: 6px 20px;
            border-radius: 40px;
            font-weight: bold;
            font-size: 0.8rem;
            color: #cfdde0;
            cursor: pointer;
            transition: 0.2s;
        }
        .toggle-btn.active {
            background: #e9b35f;
            color: #121f24;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .legend {
            display: flex;
            gap: 20px;
            background: #101d24;
            padding: 5px 18px;
            border-radius: 60px;
        }
        .legend span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.7rem;
            font-weight: 500;
            color: #cfdfcf;
        }
        .legend .badge {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        /* MAIN DASHBOARD */
        .main-dashboard {
            display: flex;
            flex: 1;
            overflow: hidden;
        }
        .canvas-container {
            flex: 3;
            background: #121e1c;
            position: relative;
            overflow: hidden;
            cursor: grab;
            border-right: 1px solid #2e5a51;
        }
        .canvas-container:active {
            cursor: grabbing;
        }

        /* RIGHT DETAILS PANEL */
        .details-panel {
            width: 330px;
            background: #0b171f;
            display: flex;
            flex-direction: column;
            border-left: 1px solid #2a6358;
            box-shadow: -4px 0 18px rgba(0,0,0,0.5);
            z-index: 10;
        }
        .panel-header {
            padding: 20px 18px;
            background: #0f1e24;
            border-bottom: 1px solid #2b5f55;
        }
        .panel-header h3 {
            font-size: 1.2rem;
            color: #ffdeae;
        }
        .search-section {
            margin: 16px 18px;
            background: #07121a;
            border-radius: 60px;
            padding: 6px 8px 6px 18px;
            display: flex;
            gap: 10px;
            border: 1px solid #3f826f;
        }
        .search-section input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 10px 0;
            color: white;
            outline: none;
        }
        .search-section button {
            background: #2f7c68;
            border: none;
            border-radius: 40px;
            padding: 6px 18px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        #plotDetailsDiv {
            flex: 1;
            padding: 10px 18px 24px;
        }
        .detail-card {
            background: #0e1920;
            border-radius: 24px;
            padding: 18px;
            border: 1px solid #3f7a6b;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .detail-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffe2af;
            border-left: 4px solid #ffbc6e;
            padding-left: 14px;
            margin-bottom: 18px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #2b6a5c;
        }
        .detail-label {
            font-weight: 600;
            color: #b9d4d0;
        }
        .detail-value {
            font-weight: 500;
            color: #f7efcf;
            text-align: right;
        }
        .track-btn-panel {
            margin-top: 20px;
            background: linear-gradient(95deg, #1f6e5f, #0f5548);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            width: 100%;
        }
        .toast-msg {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: #000000aa;
            backdrop-filter: blur(8px);
            padding: 6px 16px;
            border-radius: 30px;
            color: #ffefb0;
            font-size: 0.8rem;
            z-index: 999;
            pointer-events: none;
        }
    </style>
</head>
<body>
<div class="top-bar">
    <div class="brand">
        <h1>🏘️ PLATINUM ENCLAVE • 100 PLOTS</h1>
        <p>Every plot with road frontage | 3D Interactive Map</p>
    </div>
    <div class="toggle-group">
        <button id="statusToggleBtn" class="toggle-btn active">📊 Status View</button>
        <button id="typeToggleBtn" class="toggle-btn">💎 Type View</button>
    </div>
    <div class="legend" id="legendPanel"></div>
</div>

<div class="main-dashboard">
    <div class="canvas-container" id="canvas-container">
        <!-- Three.js canvas will be injected here -->
    </div>
    <div class="details-panel">
        <div class="panel-header">
            <h3>📋 PLOT DETAILS</h3>
            <p style="font-size:0.7rem;">Click any plot | 3D map interaction</p>
        </div>
        <div class="search-section">
            <input type="text" id="searchPlotInput" placeholder="🔍 Plot No. (1 to 100)" autocomplete="off">
            <button id="searchBtn">Locate</button>
        </div>
        <div id="plotDetailsDiv">
            <div class="detail-card" id="dynamicDetailCard">
                <div class="detail-title">🏷️ PLOT #—</div>
                <div class="detail-row"><span class="detail-label">📐 Size</span><span class="detail-value" id="detailSize">—</span></div>
                <div class="detail-row"><span class="detail-label">💰 Price / Status</span><span class="detail-value" id="detailPrice">—</span></div>
                <div class="detail-row"><span class="detail-label">🏷️ Type</span><span class="detail-value" id="detailType">—</span></div>
                <div class="detail-row"><span class="detail-label">🧭 Facing</span><span class="detail-value" id="detailFacing">—</span></div>
                <div class="detail-row"><span class="detail-label">📏 Area</span><span class="detail-value" id="detailArea">—</span></div>
                <button id="trackFromPanelBtn" class="track-btn-panel">📍 TRACK ON GOOGLE MAPS</button>
            </div>
        </div>
    </div>
</div>

<!-- Import Three.js core & add-ons -->
<script type="importmap">
    {
        "imports": {
            "three": "https://unpkg.com/three@0.128.0/build/three.module.js",
            "three/addons/": "https://unpkg.com/three@0.128.0/examples/jsm/"
        }
    }
</script>

<script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
    import { CSS2DRenderer, CSS2DObject } from 'three/addons/renderers/CSS2DRenderer.js';

    // ======================== PLOT DATA (100 plots) ========================
    const plots = {};
    const statuses = ["Available", "Sold", "Hold"];
    const types = ["Gold", "Diamond", "Silver"];
    const facings = ["East", "West", "North", "South", "North-East", "South-West"];
    const sizesMap = { "Gold": "40'x60'", "Diamond": "35'x50'", "Silver": "30'x40'" };
    const areaMap = { "Gold": "2400 sqft", "Diamond": "1750 sqft", "Silver": "1200 sqft" };
    const priceMap = { "Gold": "₹32,50,000", "Diamond": "₹24,80,000", "Silver": "₹15,50,000" };
    
    // generate 100 plots with realistic distribution
    for (let i = 1; i <= 100; i++) {
        let type = "Silver";
        if (i <= 20) type = "Gold";
        else if (i <= 50) type = "Diamond";
        else type = "Silver";
        
        let status = "Available";
        if (i > 60 && i <= 85) status = "Sold";
        else if (i > 85) status = "Hold";
        
        if (i === 5 || i === 12 || i === 45) status = "Hold";
        if (i === 99 || i === 100) status = "Sold";
        
        const facing = facings[i % facings.length];
        plots[i] = {
            id: i,
            type: type,
            status: status,
            size: sizesMap[type],
            area: areaMap[type],
            price: status === "Available" ? priceMap[type] : (status === "Sold" ? "SOLD OUT" : "🔒 ON HOLD"),
            facing: facing,
        };
    }
    // manual adjustments
    plots[12].type = "Gold"; plots[12].size = "45'x70'"; plots[12].area = "3150 sqft"; plots[12].price = "₹48,00,000";
    plots[88].status = "Hold"; plots[34].status = "Sold";
    
    // ========== 3D SCENE SETUP ==========
    const container = document.getElementById('canvas-container');
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x121e1c);
    scene.fog = new THREE.FogExp2(0x121e1c, 0.008);
    
    // Camera: Perspective for 3D effect, but top-down angle
    const camera = new THREE.PerspectiveCamera(40, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(16, 18, 18);
    camera.lookAt(0, 0, 0);
    
    // Renderers
    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.shadowMap.enabled = true; // shadows for depth
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);
    
    const labelRenderer = new CSS2DRenderer();
    labelRenderer.setSize(container.clientWidth, container.clientHeight);
    labelRenderer.domElement.style.position = 'absolute';
    labelRenderer.domElement.style.top = '0px';
    labelRenderer.domElement.style.left = '0px';
    labelRenderer.domElement.style.pointerEvents = 'none';
    container.appendChild(labelRenderer.domElement);
    
    // Controls
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.rotateSpeed = 1.0;
    controls.zoomSpeed = 1.2;
    controls.panSpeed = 0.8;
    controls.target.set(0, 0, 0);
    
    // Lighting
    const ambientLight = new THREE.AmbientLight(0x404060);
    scene.add(ambientLight);
    const dirLight = new THREE.DirectionalLight(0xfff5e0, 1.2);
    dirLight.position.set(8, 20, 5);
    dirLight.castShadow = true;
    dirLight.receiveShadow = false;
    dirLight.shadow.mapSize.width = 1024;
    dirLight.shadow.mapSize.height = 1024;
    scene.add(dirLight);
    const fillLight = new THREE.PointLight(0x556688, 0.5);
    fillLight.position.set(-4, 8, 6);
    scene.add(fillLight);
    const backLight = new THREE.PointLight(0x88aacc, 0.4);
    backLight.position.set(0, 5, -8);
    scene.add(backLight);
    const groundHelper = new THREE.GridHelper(30, 20, 0x88aabb, 0x335566);
    groundHelper.position.y = -0.3;
    groundHelper.material.transparent = true;
    groundHelper.material.opacity = 0.25;
    scene.add(groundHelper);
    
    // ========== LAYOUT PARAMETERS ==========
    const cols = 10, rows = 10;
    const plotWidth = 2.0;
    const plotDepth = 2.0;
    const roadWidth = 0.45;      // vertical road width
    const roadHeight = 0.45;     // horizontal road thickness
    const startX = - (cols * (plotWidth + roadWidth)) / 2 + (plotWidth/2);
    const startZ = - (rows * (plotDepth + roadHeight)) / 2 + (plotDepth/2);
    
    // Store references for plots
    const plotMeshes = new Array(101); // index by id
    const plotMaterials = new Array(101);
    const plotLabelObjects = new Array(101);
    let currentSelectedId = 1;
    let currentViewMode = "status"; // "status" or "type"
    
    // Color maps
    const statusColorMap = {
        "Available": 0x6fbf4c,
        "Sold": 0xd9534f,
        "Hold": 0xe6b422
    };
    const typeColorMap = {
        "Gold": 0xFFD966,
        "Diamond": 0x9ad7e8,
        "Silver": 0xb0bec5
    };
    
    // Helper: get color based on current mode
    function getPlotColor(plotData) {
        if (currentViewMode === "status") {
            return statusColorMap[plotData.status] || 0xbaaf8c;
        } else {
            return typeColorMap[plotData.type] || 0xbaaf8c;
        }
    }
    
    // Create roads (asphalt strips)
    function buildRoads() {
        const roadMat = new THREE.MeshStandardMaterial({ color: 0x2e2c28, roughness: 0.7, metalness: 0.1 });
        const lineMat = new THREE.MeshStandardMaterial({ color: 0xdbbc87 });
        
        // Horizontal roads (between rows and after last)
        for (let row = 0; row <= rows; row++) {
            const yPos = startZ + row * (plotDepth + roadHeight) - plotDepth/2 - roadHeight/2;
            const roadLength = cols * (plotWidth + roadWidth);
            const road = new THREE.Mesh(new THREE.BoxGeometry(roadLength, 0.08, roadHeight), roadMat);
            road.position.set(startX + (cols * (plotWidth + roadWidth))/2 - plotWidth/2 - roadWidth/2, -0.05, yPos);
            road.receiveShadow = true;
            road.castShadow = false;
            scene.add(road);
            
            // Add center line marking (thin strip)
            const marking = new THREE.Mesh(new THREE.BoxGeometry(roadLength - 0.4, 0.09, 0.05), lineMat);
            marking.position.set(startX + (cols * (plotWidth + roadWidth))/2 - plotWidth/2 - roadWidth/2, -0.01, yPos);
            scene.add(marking);
        }
        
        // Vertical roads
        for (let col = 0; col <= cols; col++) {
            const xPos = startX + col * (plotWidth + roadWidth) - plotWidth/2 - roadWidth/2;
            const roadLength = rows * (plotDepth + roadHeight);
            const road = new THREE.Mesh(new THREE.BoxGeometry(roadWidth, 0.08, roadLength), roadMat);
            road.position.set(xPos, -0.05, startZ + (rows * (plotDepth + roadHeight))/2 - plotDepth/2 - roadHeight/2);
            road.receiveShadow = true;
            scene.add(road);
            
            // add subtle dash line effect (small dotted line - optional)
            const dash = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.09, roadLength - 0.6), lineMat);
            dash.position.set(xPos, -0.01, startZ + (rows * (plotDepth + roadHeight))/2 - plotDepth/2 - roadHeight/2);
            scene.add(dash);
        }
        
        // outer boundary curb effect
        const boundaryMat = new THREE.MeshStandardMaterial({ color: 0x9c8e6e });
        const totalWidth = cols * (plotWidth + roadWidth);
        const totalDepth = rows * (plotDepth + roadHeight);
        const edgeOffset = 0.25;
        const curbHeight = 0.12;
        const edges = [
            { pos: [startX + totalWidth/2 - plotWidth/2 - roadWidth/2 + edgeOffset, -0.12, startZ - 0.6], size: [totalWidth + 1.2, curbHeight, 0.25] },
            { pos: [startX + totalWidth/2 - plotWidth/2 - roadWidth/2 + edgeOffset, -0.12, startZ + totalDepth + 0.35], size: [totalWidth + 1.2, curbHeight, 0.25] },
            { pos: [startX - 0.8, -0.12, startZ + totalDepth/2], size: [0.25, curbHeight, totalDepth + 1.2] },
            { pos: [startX + totalWidth + 0.55, -0.12, startZ + totalDepth/2], size: [0.25, curbHeight, totalDepth + 1.2] }
        ];
        edges.forEach(edge => {
            const curb = new THREE.Mesh(new THREE.BoxGeometry(...edge.size), boundaryMat);
            curb.position.set(edge.pos[0], edge.pos[1], edge.pos[2]);
            curb.receiveShadow = true;
            scene.add(curb);
        });
    }
    
    // Create all plots (3D boxes + CSS2D labels)
    function createPlots() {
        let plotCounter = 1;
        for (let row = 0; row < rows; row++) {
            for (let col = 0; col < cols; col++) {
                if (plotCounter > 100) break;
                const id = plotCounter;
                const plotData = plots[id];
                // Position calculation
                const x = startX + col * (plotWidth + roadWidth);
                const z = startZ + row * (plotDepth + roadHeight);
                const baseColor = getPlotColor(plotData);
                
                // Main plot mesh (slightly elevated)
                const geometry = new THREE.BoxGeometry(plotWidth, 0.2, plotDepth);
                const material = new THREE.MeshStandardMaterial({ color: baseColor, roughness: 0.4, metalness: 0.1 });
                const cube = new THREE.Mesh(geometry, material);
                cube.position.set(x, 0.0, z);
                cube.userData = { plotId: id, type: 'plot' };
                cube.castShadow = true;
                cube.receiveShadow = false;
                scene.add(cube);
                
                // Store references
                plotMeshes[id] = cube;
                plotMaterials[id] = material;
                
                // Add decorative border (thin frame)
                const edgesGeo = new THREE.EdgesGeometry(geometry);
                const wireframe = new THREE.LineSegments(edgesGeo, new THREE.LineBasicMaterial({ color: 0xefd9b0 }));
                cube.add(wireframe);
                
                // CSS2D Text Label
                const div = document.createElement('div');
                div.textContent = `${id}`;
                div.style.color = '#111';
                div.style.fontSize = '14px';
                div.style.fontWeight = 'bold';
                div.style.textShadow = '1px 1px 0px rgba(255,235,170,0.8)';
                div.style.background = 'rgba(245, 235, 190, 0.85)';
                div.style.padding = '2px 6px';
                div.style.borderRadius = '20px';
                div.style.border = '1px solid #c2a156';
                div.style.fontFamily = 'sans-serif';
                div.style.backdropFilter = 'blur(2px)';
                div.style.pointerEvents = 'none';
                const label = new CSS2DObject(div);
                label.position.set(x, 0.18, z);
                scene.add(label);
                plotLabelObjects[id] = label;
                
                plotCounter++;
            }
        }
    }
    
    // Update all plot colors based on current view mode
    function updateAllPlotColors() {
        for (let i = 1; i <= 100; i++) {
            if (plotMaterials[i]) {
                const newColor = getPlotColor(plots[i]);
                plotMaterials[i].color.setHex(newColor);
            }
        }
        // re-apply highlight for current selected
        highlightPlotById(currentSelectedId);
        updateLegendUI();
    }
    
    // Highlight selected plot (glow effect and border emphasis)
    function highlightPlotById(id) {
        // Reset previous highlight
        for (let i = 1; i <= 100; i++) {
            if (plotMeshes[i]) {
                plotMeshes[i].material.emissiveIntensity = 0;
                plotMeshes[i].material.emissive.setHex(0x000000);
                // reset scale if any
                plotMeshes[i].scale.set(1,1,1);
            }
        }
        if (plotMeshes[id]) {
            const mesh = plotMeshes[id];
            mesh.material.emissiveIntensity = 0.45;
            mesh.material.emissive.setHex(0xffaa55);
            // slight pop effect
            mesh.scale.set(1.02, 1.02, 1.02);
        }
    }
    
    // Update details panel based on selected plot ID
    function updateDetailsPanel(id) {
        const plot = plots[id];
        if (!plot) return;
        document.querySelector(".detail-title").innerHTML = `🏷️ PLOT #${plot.id}  |  ${plot.type}`;
        document.getElementById("detailSize").innerHTML = `${plot.size} (${plot.area})`;
        document.getElementById("detailPrice").innerHTML = plot.price;
        document.getElementById("detailType").innerHTML = `${plot.type} ${plot.type === "Gold" ? "⭐" : (plot.type === "Diamond" ? "💎" : "🔘")}`;
        document.getElementById("detailFacing").innerHTML = plot.facing;
        document.getElementById("detailArea").innerHTML = plot.area;
        showFloatingMessage(`📍 Plot ${id} | ${plot.status} | ${plot.type}`);
    }
    
    function selectPlotById(id) {
        if (id < 1 || id > 100) return;
        currentSelectedId = id;
        highlightPlotById(id);
        updateDetailsPanel(id);
        // center camera target smoothly (optional)
        if (plotMeshes[id]) {
            const targetPos = plotMeshes[id].position;
            controls.target.set(targetPos.x, 0, targetPos.z);
        }
    }
    
    // Raycaster for clicking plots
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2();
    
    function onCanvasClick(event) {
        const rect = renderer.domElement.getBoundingClientRect();
        mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
        
        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(plotMeshes.filter(m => m !== undefined));
        if (intersects.length > 0) {
            const hit = intersects[0].object;
            if (hit.userData.plotId) {
                const plotId = hit.userData.plotId;
                selectPlotById(plotId);
            }
        }
    }
    
    // Search and focus
    function searchAndFocus() {
        const input = document.getElementById("searchPlotInput").value.trim();
        let plotNum = parseInt(input, 10);
        if (isNaN(plotNum) || plotNum < 1 || plotNum > 100) {
            showFloatingMessage("❌ Enter valid plot number 1-100");
            return;
        }
        selectPlotById(plotNum);
        // additional: center camera on plot
        if (plotMeshes[plotNum]) {
            const pos = plotMeshes[plotNum].position;
            controls.target.set(pos.x, 0, pos.z);
            // also adjust camera distance a bit
            const offset = new THREE.Vector3(4, 5, 5);
            // optional but nice: keep orbit but smooth
            controls.update();
        }
        document.getElementById("searchPlotInput").value = plotNum;
    }
    
    // Legend update based on current mode
    function updateLegendUI() {
        const legendPanel = document.getElementById("legendPanel");
        if (currentViewMode === "status") {
            legendPanel.innerHTML = `
                <span><i class="badge" style="background:#6fbf4c;"></i> Available</span>
                <span><i class="badge" style="background:#d9534f;"></i> Sold</span>
                <span><i class="badge" style="background:#e6b422;"></i> Hold</span>
                <span style="margin-left:12px;">🎨 Status coloring active</span>
            `;
        } else {
            legendPanel.innerHTML = `
                <span><i class="badge" style="background:#FFD966;"></i> Gold</span>
                <span><i class="badge" style="background:#9ad7e8;"></i> Diamond</span>
                <span><i class="badge" style="background:#b0bec5;"></i> Silver</span>
                <span style="margin-left:12px;">💎 Type coloring active</span>
            `;
        }
    }
    
    // Toggle logic
    function setViewMode(mode) {
        currentViewMode = mode;
        updateAllPlotColors();
        const statusBtn = document.getElementById("statusToggleBtn");
        const typeBtn = document.getElementById("typeToggleBtn");
        if (mode === "status") {
            statusBtn.classList.add("active");
            typeBtn.classList.remove("active");
            showFloatingMessage("📊 Status view: Available / Sold / Hold");
        } else {
            typeBtn.classList.add("active");
            statusBtn.classList.remove("active");
            showFloatingMessage("💎 Type view: Gold / Diamond / Silver");
        }
    }
    
    // Floating toast
    let toastTimeout;
    function showFloatingMessage(msg) {
        let toast = document.querySelector(".toast-msg");
        if (!toast) {
            toast = document.createElement("div");
            toast.className = "toast-msg";
            document.body.appendChild(toast);
        }
        toast.innerText = msg;
        toast.style.opacity = "1";
        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => { toast.style.opacity = "0"; }, 2200);
    }
    
    // Google Maps
    document.getElementById("trackFromPanelBtn").addEventListener("click", () => {
        window.open("map-view.html", "_blank");
        showFloatingMessage("📍 Opening layout on Google Maps");
    });
    
    // Event listeners
    document.getElementById("statusToggleBtn").addEventListener("click", () => setViewMode("status"));
    document.getElementById("typeToggleBtn").addEventListener("click", () => setViewMode("type"));
    document.getElementById("searchBtn").addEventListener("click", searchAndFocus);
    document.getElementById("searchPlotInput").addEventListener("keypress", (e) => { if (e.key === "Enter") searchAndFocus(); });
    renderer.domElement.addEventListener("click", onCanvasClick);
    
    // Resize handler
    function onWindowResize() {
        const width = container.clientWidth;
        const height = container.clientHeight;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
        labelRenderer.setSize(width, height);
    }
    window.addEventListener("resize", onWindowResize);
    
    // Initialize scene
    function init() {
        buildRoads();
        createPlots();
        // default select plot 1
        setTimeout(() => {
            selectPlotById(1);
            controls.target.set(plotMeshes[1]?.position.x || 0, 0, plotMeshes[1]?.position.z || 0);
            controls.update();
        }, 100);
        updateLegendUI();
    }
    
    // Animation Loop
    function animate() {
        requestAnimationFrame(animate);
        controls.update(); // update if damping enabled
        renderer.render(scene, camera);
        labelRenderer.render(scene, camera);
    }
    
    init();
    animate();
    
    // small performance: ensure canvas container background matches
    renderer.domElement.style.display = 'block';
    labelRenderer.domElement.style.pointerEvents = 'none';
</script>
</body>
</html>