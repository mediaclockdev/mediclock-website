/* ============================================================
   hero-3d.js — the homepage hero's 3D background (LOCAL TEST, 16 Dec 2026)
   From holographic_3d_hero_background.html: a holographic wireframe that
   holds and morphs sphere -> stacked layers -> polyhedron -> sphere on a
   seamless 24 s loop, drawn with three.js (r128).
   Changed for the site:
   - drawn inside the hero (.hn-hero-3d), sized to it, not the window
   - three.js is fetched once the page has first appeared (speed), from
     our own server (assets/js/vendor/three.min.js), not a CDN
   - runs only while the hero is on screen and the tab is in front
   - readers who ask for less motion get one still frame (the sphere)
   - phones: the object sits behind the text, larger and further right
   Switched on by 'hero_3d' => true in data/home-new/home.php.
   ============================================================ */
(function () {
  "use strict";

  const mount = document.querySelector(".hn-hero-3d-canvas");
  if (!mount) return;
  // const THREE_SRC = "https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js";
  /* our own copy (assets/js/vendor/three.min.js, r128, the same file as
     cdnjs's), so the 3D never depends on another site being up. hero.php
     gives its address (with the site's version stamp) in data-three. */
  const THREE_SRC = mount.getAttribute("data-three") || "/assets/js/vendor/three.min.js";
  const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;

  // =========================================================================
  // CONFIGURATION & TIMING (as the original)
  // =========================================================================
  const VERTEX_COUNT = 280; // shared by all 3 shapes
  const LOOP_DURATION = 24.0; // seamless loop, seconds
  const HOLD_DURATION = 4.6; // hold each shape
  const MORPH_DURATION = 3.4; // morph between shapes (3 × 8 s = 24 s)

  const PALETTE = {
    brightTeal: 0x7fd8ef,
    midTeal: 0x58c4dd,
    mutedTeal: 0x3d8ea8,
    blueGrey: 0x3a6b8a,
    deepBlueGrey: 0x24526e,
  };

  function mulberry32(seed) {
    return function () {
      let t = (seed += 0x6d2b79f5);
      t = Math.imul(t ^ (t >>> 15), t | 1);
      t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  function easeInOutQuint(t) {
    const x = Math.max(0, Math.min(1, t));
    return x < 0.5 ? 16 * x * x * x * x * x : 1 - Math.pow(-2 * x + 2, 5) / 2;
  }

  // =========================================================================
  // SHAPE 1: NETWORKED HOLOGRAPHIC SPHERE
  // =========================================================================
  function buildSphereData(THREE, count) {
    const rand = mulberry32(104729);
    const positions = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const intensities = new Float32Array(count);
    const pts = [];
    const goldenAngle = Math.PI * (3 - Math.sqrt(5));
    const radius = 1.48;

    for (let i = 0; i < count; i++) {
      let r;
      if (i >= Math.floor(count * 0.82)) r = radius * (0.62 + rand() * 0.3);
      else r = radius * (0.97 + rand() * 0.03);
      const yNorm = 1 - (i / (count - 1)) * 2;
      const ringRadius = Math.sqrt(Math.max(0, 1 - yNorm * yNorm));
      const theta = goldenAngle * i + (rand() - 0.5) * 0.14;
      const x = Math.cos(theta) * ringRadius * r;
      const y = yNorm * r;
      const z = Math.sin(theta) * ringRadius * r;
      positions[i * 3] = x;
      positions[i * 3 + 1] = y;
      positions[i * 3 + 2] = z;
      pts.push(new THREE.Vector3(x, y, z));
      const isHub = i % 10 === 0 && i < count * 0.82;
      sizes[i] = isHub ? 1.55 + rand() * 0.45 : 0.45 + rand() * 0.45;
      intensities[i] = isHub ? 1.0 : 0.42 + rand() * 0.25;
    }

    const primaryEdges = [];
    const secondaryEdges = [];
    const edgeSet = new Set();
    function addEdge(a, b, arr) {
      const key = a < b ? a + "_" + b : b + "_" + a;
      if (!edgeSet.has(key)) {
        edgeSet.add(key);
        arr.push(a, b);
      }
    }
    for (let i = 0; i < count; i++) {
      const neighbors = [];
      for (let j = 0; j < count; j++) {
        if (i === j) continue;
        const d = pts[i].distanceToSquared(pts[j]);
        if (d < 0.42) neighbors.push({ idx: j, d });
      }
      neighbors.sort((a, b) => a.d - b.d);
      const maxLinks = i % 10 === 0 ? 5 : 3;
      for (let k = 0; k < Math.min(maxLinks, neighbors.length); k++) addEdge(i, neighbors[k].idx, primaryEdges);
    }
    for (let i = 0; i < count * 0.82; i += 10) {
      for (let j = i + 20; j < count * 0.82; j += 30) {
        const dist = pts[i].distanceTo(pts[j]);
        if (dist > 1.35 && dist < 2.65) addEdge(i, j, secondaryEdges);
      }
    }
    return { positions, sizes, intensities, primaryEdges, secondaryEdges };
  }

  // =========================================================================
  // SHAPE 2: STACKED ROUNDED-SQUARE (SQUIRCLE) LAYERS
  // =========================================================================
  function buildStackedLayersData(THREE, count) {
    const rand = mulberry32(223344);
    const positions = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const intensities = new Float32Array(count);
    const primaryEdges = [];
    const secondaryEdges = [];
    const layers = 4,
      outerPerLayer = 32,
      innerPerLayer = 24,
      webPerLayer = 14;
    const yOffsets = [1.02, 0.34, -0.34, -1.02];

    function sampleSquircle(angle, halfSize, exponent) {
      const c = Math.cos(angle),
        s = Math.sin(angle);
      return {
        x: Math.sign(c) * Math.pow(Math.abs(c), 2 / exponent) * halfSize,
        z: Math.sign(s) * Math.pow(Math.abs(s), 2 / exponent) * halfSize,
      };
    }
    const tiltQuat = new THREE.Quaternion().setFromEuler(new THREE.Euler(0.42, 0.35, -0.14, "YXZ"));
    const tmpVec = new THREE.Vector3();
    let cursor = 0;

    for (let l = 0; l < layers; l++) {
      const y = yOffsets[l];
      const outerStart = cursor;
      for (let i = 0; i < outerPerLayer; i++) {
        const p = sampleSquircle((i / outerPerLayer) * Math.PI * 2, 1.32, 4.6);
        tmpVec.set(p.x, y, p.z).applyQuaternion(tiltQuat);
        positions[cursor * 3] = tmpVec.x;
        positions[cursor * 3 + 1] = tmpVec.y;
        positions[cursor * 3 + 2] = tmpVec.z;
        const isAccent = i % 8 === 0;
        sizes[cursor] = isAccent ? 0.95 : 0.35;
        intensities[cursor] = isAccent ? 0.85 : 0.32;
        primaryEdges.push(cursor, outerStart + ((i + 1) % outerPerLayer));
        cursor++;
      }
      const innerStart = cursor;
      for (let i = 0; i < innerPerLayer; i++) {
        const p = sampleSquircle((i / innerPerLayer) * Math.PI * 2, 1.14, 4.4);
        tmpVec.set(p.x, y, p.z).applyQuaternion(tiltQuat);
        positions[cursor * 3] = tmpVec.x;
        positions[cursor * 3 + 1] = tmpVec.y;
        positions[cursor * 3 + 2] = tmpVec.z;
        sizes[cursor] = 0.3;
        intensities[cursor] = 0.28;
        primaryEdges.push(cursor, innerStart + ((i + 1) % innerPerLayer));
        cursor++;
      }
      const layerWebPts = [];
      for (let i = 0; i < webPerLayer; i++) {
        const x = (rand() - 0.5) * 1.75;
        const z = (rand() - 0.5) * 1.75;
        const yJitter = y + (rand() - 0.5) * 0.06;
        tmpVec.set(x, yJitter, z).applyQuaternion(tiltQuat);
        positions[cursor * 3] = tmpVec.x;
        positions[cursor * 3 + 1] = tmpVec.y;
        positions[cursor * 3 + 2] = tmpVec.z;
        const isBright = i % 3 === 0;
        sizes[cursor] = isBright ? 1.25 : 0.65;
        intensities[cursor] = isBright ? 0.92 : 0.5;
        layerWebPts.push({ idx: cursor, v: tmpVec.clone() });
        cursor++;
      }
      for (let i = 0; i < layerWebPts.length; i++) {
        for (let j = i + 1; j < layerWebPts.length; j++) {
          if (layerWebPts[i].v.distanceTo(layerWebPts[j].v) < 0.95) secondaryEdges.push(layerWebPts[i].idx, layerWebPts[j].idx);
        }
        secondaryEdges.push(layerWebPts[i].idx, innerStart + ((i * 2) % innerPerLayer));
      }
    }
    for (let l = 0; l < layers - 1; l++) {
      const baseA = l * 70,
        baseB = (l + 1) * 70;
      for (let k = 0; k < 4; k++) secondaryEdges.push(baseA + k * 8, baseB + k * 8);
    }
    return { positions, sizes, intensities, primaryEdges, secondaryEdges };
  }

  // =========================================================================
  // SHAPE 3: FACETED GEOMETRIC POLYHEDRON (GEODESIC ICOSAHEDRON)
  // =========================================================================
  function buildPolyhedronData(THREE, count) {
    const rand = mulberry32(998877);
    const positions = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const intensities = new Float32Array(count);
    const primaryEdges = [];
    const secondaryEdges = [];

    const icoGeo = new THREE.IcosahedronGeometry(1.52, 1);
    const posAttr = icoGeo.attributes.position;
    const uniqueVerts = [];
    const vertMap = new Map();
    const indexList = [];
    function getVertIndex(x, y, z) {
      const key = x.toFixed(3) + "_" + y.toFixed(3) + "_" + z.toFixed(3);
      if (vertMap.has(key)) return vertMap.get(key);
      const idx = uniqueVerts.length;
      uniqueVerts.push(new THREE.Vector3(x, y, z));
      vertMap.set(key, idx);
      return idx;
    }
    for (let i = 0; i < posAttr.count; i++) indexList.push(getVertIndex(posAttr.getX(i), posAttr.getY(i), posAttr.getZ(i)));

    const edgePairs = [];
    const edgeSet = new Set();
    function recordEdge(a, b) {
      const key = a < b ? a + "_" + b : b + "_" + a;
      if (!edgeSet.has(key)) {
        edgeSet.add(key);
        edgePairs.push([a, b]);
      }
    }
    for (let i = 0; i < indexList.length; i += 3) {
      recordEdge(indexList[i], indexList[i + 1]);
      recordEdge(indexList[i + 1], indexList[i + 2]);
      recordEdge(indexList[i + 2], indexList[i]);
    }
    for (let i = 0; i < uniqueVerts.length; i++) {
      const v = uniqueVerts[i];
      positions[i * 3] = v.x;
      positions[i * 3 + 1] = v.y;
      positions[i * 3 + 2] = v.z;
      sizes[i] = i < 12 ? 1.85 : 1.35;
      intensities[i] = i < 12 ? 1.0 : 0.88;
    }
    for (let i = 0; i < edgePairs.length; i++) primaryEdges.push(edgePairs[i][0], edgePairs[i][1]);
    for (let i = 0; i < uniqueVerts.length; i++) {
      for (let j = i + 1; j < uniqueVerts.length; j++) {
        const dist = uniqueVerts[i].distanceTo(uniqueVerts[j]);
        if (dist > 1.55 && dist < 2.25 && (i + j) % 5 === 0) secondaryEdges.push(i, j);
      }
    }
    let cursor = uniqueVerts.length;
    const innerRadius = 0.82;
    const innerStart = cursor;
    for (let i = 0; i < 12 && cursor < count; i++) {
      const v = uniqueVerts[i].clone().normalize().multiplyScalar(innerRadius);
      positions[cursor * 3] = v.x;
      positions[cursor * 3 + 1] = v.y;
      positions[cursor * 3 + 2] = v.z;
      sizes[cursor] = 0.85;
      intensities[cursor] = 0.65;
      secondaryEdges.push(cursor, i);
      cursor++;
    }
    for (let i = 0; i < 12; i++) {
      for (let j = i + 1; j < 12; j++) {
        const a = innerStart + i,
          b = innerStart + j;
        const va = new THREE.Vector3(positions[a * 3], positions[a * 3 + 1], positions[a * 3 + 2]);
        const vb = new THREE.Vector3(positions[b * 3], positions[b * 3 + 1], positions[b * 3 + 2]);
        if (va.distanceTo(vb) < 1.05) secondaryEdges.push(a, b);
      }
    }
    let edgeIdx = 0;
    while (cursor < count) {
      const pair = edgePairs[edgeIdx % edgePairs.length];
      const t = 0.25 + (edgeIdx % 3) * 0.25;
      const va = uniqueVerts[pair[0]],
        vb = uniqueVerts[pair[1]];
      positions[cursor * 3] = va.x + (vb.x - va.x) * t;
      positions[cursor * 3 + 1] = va.y + (vb.y - va.y) * t;
      positions[cursor * 3 + 2] = va.z + (vb.z - va.z) * t;
      sizes[cursor] = 0.28 + rand() * 0.22;
      intensities[cursor] = 0.3;
      cursor++;
      edgeIdx++;
    }
    icoGeo.dispose();
    return { positions, sizes, intensities, primaryEdges, secondaryEdges };
  }

  // soft glow behind the object (drawn, no image file)
  function createAmbientGlowTexture(THREE) {
    const size = 256;
    const canvas = document.createElement("canvas");
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext("2d");
    const grad = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    grad.addColorStop(0.0, "rgba(88, 196, 221, 0.22)");
    grad.addColorStop(0.35, "rgba(61, 142, 168, 0.10)");
    grad.addColorStop(0.7, "rgba(36, 82, 110, 0.03)");
    grad.addColorStop(1.0, "rgba(1, 7, 13, 0.0)");
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, size, size);
    const tex = new THREE.CanvasTexture(canvas);
    tex.needsUpdate = true;
    return tex;
  }

  // =========================================================================
  // THE SCENE
  // =========================================================================
  function initHeroScene(THREE) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);
    camera.position.set(0, 0, 10);
    camera.lookAt(0, 0, 0);

    let renderer;
    try {
      renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: "high-performance" });
    } catch (err) {
      return; // no WebGL: the hero keeps its plain dark background
    }
    renderer.setClearColor(0x000000, 0);
    mount.appendChild(renderer.domElement);

    const heroGroup = new THREE.Group();
    scene.add(heroGroup);

    const glowSprite = new THREE.Sprite(
      new THREE.SpriteMaterial({
        map: createAmbientGlowTexture(THREE),
        color: PALETTE.midTeal,
        transparent: true,
        opacity: 0.72,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
      }),
    );
    glowSprite.scale.set(4.4, 4.4, 1);
    heroGroup.add(glowSprite);

    const morphGroup = new THREE.Group();
    heroGroup.add(morphGroup);

    const shape1 = buildSphereData(THREE, VERTEX_COUNT);
    const shape2 = buildStackedLayersData(THREE, VERTEX_COUNT);
    const shape3 = buildPolyhedronData(THREE, VERTEX_COUNT);

    const currentPositions = new Float32Array(VERTEX_COUNT * 3);
    const currentSizes = new Float32Array(VERTEX_COUNT);
    const currentIntensities = new Float32Array(VERTEX_COUNT);
    currentPositions.set(shape1.positions);
    currentSizes.set(shape1.sizes);
    currentIntensities.set(shape1.intensities);

    // glowing nodes
    const pointsGeo = new THREE.BufferGeometry();
    pointsGeo.setAttribute("position", new THREE.BufferAttribute(currentPositions, 3));
    pointsGeo.setAttribute("aSize", new THREE.BufferAttribute(currentSizes, 1));
    pointsGeo.setAttribute("aIntensity", new THREE.BufferAttribute(currentIntensities, 1));
    const pointsMat = new THREE.ShaderMaterial({
      uniforms: {
        uPixelRatio: { value: 1 },
        uCoreColor: { value: new THREE.Color(PALETTE.brightTeal) },
        uHaloColor: { value: new THREE.Color(PALETTE.mutedTeal) },
      },
      vertexShader: [
        "attribute float aSize;",
        "attribute float aIntensity;",
        "uniform float uPixelRatio;",
        "varying float vIntensity;",
        "varying float vDepth;",
        "void main() {",
        "  vIntensity = aIntensity;",
        "  vec4 mvPosition = modelViewMatrix * vec4(position, 1.0);",
        "  vDepth = clamp((-mvPosition.z - 7.2) / 5.2, 0.0, 1.0);",
        "  float depthScale = mix(1.08, 0.72, vDepth);",
        "  gl_PointSize = aSize * 15.0 * uPixelRatio * depthScale * (10.0 / -mvPosition.z);",
        "  gl_Position = projectionMatrix * mvPosition;",
        "}",
      ].join("\n"),
      fragmentShader: [
        "uniform vec3 uCoreColor;",
        "uniform vec3 uHaloColor;",
        "varying float vIntensity;",
        "varying float vDepth;",
        "void main() {",
        "  vec2 uv = gl_PointCoord - vec2(0.5);",
        "  float dist = length(uv);",
        "  if (dist > 0.5) discard;",
        "  float core = smoothstep(0.18, 0.0, dist);",
        "  float halo = pow(clamp(1.0 - dist * 2.0, 0.0, 1.0), 2.6);",
        "  vec3 color = mix(uHaloColor, uCoreColor, core * 0.85);",
        "  float depthFade = mix(1.0, 0.42, vDepth);",
        "  float alpha = (halo * 0.62 + core * 0.55) * vIntensity * depthFade;",
        "  gl_FragColor = vec4(color, alpha);",
        "}",
      ].join("\n"),
      transparent: true,
      blending: THREE.AdditiveBlending,
      depthWrite: false,
    });
    morphGroup.add(new THREE.Points(pointsGeo, pointsMat));

    // one wireframe per shape, cross-faded
    function createLineSystem(edgeIndices, colorHex, baseOpacity) {
      const linePositions = new Float32Array(edgeIndices.length * 3);
      const geo = new THREE.BufferGeometry();
      geo.setAttribute("position", new THREE.BufferAttribute(linePositions, 3));
      const mat = new THREE.LineBasicMaterial({
        color: colorHex,
        transparent: true,
        opacity: baseOpacity,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
      });
      const mesh = new THREE.LineSegments(geo, mat);
      morphGroup.add(mesh);
      return { mesh, geo, mat, edgeIndices, linePositions, baseOpacity };
    }
    const s1Primary = createLineSystem(shape1.primaryEdges, PALETTE.midTeal, 0.34);
    const s1Secondary = createLineSystem(shape1.secondaryEdges, PALETTE.blueGrey, 0.16);
    const s2Primary = createLineSystem(shape2.primaryEdges, PALETTE.brightTeal, 0.56);
    const s2Secondary = createLineSystem(shape2.secondaryEdges, PALETTE.mutedTeal, 0.2);
    const s3Primary = createLineSystem(shape3.primaryEdges, PALETTE.midTeal, 0.48);
    const s3Secondary = createLineSystem(shape3.secondaryEdges, PALETTE.blueGrey, 0.19);
    const allLineSystems = [s1Primary, s1Secondary, s2Primary, s2Secondary, s3Primary, s3Secondary];

    function updateLinePositions(sys) {
      if (sys.mat.opacity <= 0.002) {
        sys.mesh.visible = false;
        return;
      }
      sys.mesh.visible = true;
      const edges = sys.edgeIndices,
        dst = sys.linePositions,
        src = currentPositions;
      for (let i = 0, len = edges.length; i < len; i++) {
        const vIdx = edges[i] * 3,
          dIdx = i * 3;
        dst[dIdx] = src[vIdx];
        dst[dIdx + 1] = src[vIdx + 1];
        dst[dIdx + 2] = src[vIdx + 2];
      }
      sys.geo.attributes.position.needsUpdate = true;
    }

    // size and place: to the hero, not the window
    function updateLayout() {
      const w = Math.max(1, mount.clientWidth);
      const h = Math.max(1, mount.clientHeight);
      const aspect = w / h;
      camera.aspect = aspect;
      camera.updateProjectionMatrix();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      renderer.setPixelRatio(dpr);
      renderer.setSize(w, h, false);
      pointsMat.uniforms.uPixelRatio.value = dpr;

      const visibleHeight = 2 * Math.tan(THREE.MathUtils.degToRad(camera.fov) / 2) * camera.position.z;
      const visibleWidth = visibleHeight * aspect;
      const phone = w < 768;
      /* (was: phones 70% from the left, radius min(h × 0.2, w × 0.38);
         desktop radius min(h × 0.22, w × 0.145), as the original)
         desktop: ~73% from the left, clear of the text, and bigger
         (16 Dec: "make it bigger in desktop");
         phones: centred behind the text, a little bigger */
      const targetScreenX = phone ? 0.5 : aspect < 1.0 ? 0.66 : 0.73;
      heroGroup.position.set((targetScreenX - 0.5) * visibleWidth, 0, 0);
      const targetRadius = phone
        ? Math.min(visibleHeight * 0.23, visibleWidth * 0.43)
        : Math.min(visibleHeight * 0.3, visibleWidth * 0.19);
      heroGroup.scale.setScalar(targetRadius / 1.52);
    }

    function blendShapes(fromShape, toShape, t) {
      const invT = 1 - t;
      const pA = fromShape.positions,
        pB = toShape.positions,
        sA = fromShape.sizes,
        sB = toShape.sizes,
        iA = fromShape.intensities,
        iB = toShape.intensities;
      for (let i = 0; i < VERTEX_COUNT; i++) {
        const idx3 = i * 3;
        currentPositions[idx3] = pA[idx3] * invT + pB[idx3] * t;
        currentPositions[idx3 + 1] = pA[idx3 + 1] * invT + pB[idx3 + 1] * t;
        currentPositions[idx3 + 2] = pA[idx3 + 2] * invT + pB[idx3 + 2] * t;
        currentSizes[i] = sA[i] * invT + sB[i] * t;
        currentIntensities[i] = iA[i] * invT + iB[i] * t;
      }
      pointsGeo.attributes.position.needsUpdate = true;
      pointsGeo.attributes.aSize.needsUpdate = true;
      pointsGeo.attributes.aIntensity.needsUpdate = true;
    }

    // draws the scene at a point in the 24 s loop
    function drawAt(elapsed) {
      const loopTime = elapsed % LOOP_DURATION;
      const loopPhase = loopTime / LOOP_DURATION;
      morphGroup.rotation.y = loopPhase * Math.PI * 2;
      morphGroup.rotation.x = Math.sin(loopPhase * Math.PI * 2) * 0.08;

      const segLen = HOLD_DURATION + MORPH_DURATION;
      const stageIndex = Math.floor(loopTime / segLen);
      const stageTime = loopTime - stageIndex * segLen;
      const shapes = [shape1, shape2, shape3];
      const from = shapes[stageIndex],
        to = shapes[(stageIndex + 1) % 3];
      const w = [0, 0, 0];
      if (stageTime < HOLD_DURATION) {
        blendShapes(from, to, 0);
        w[stageIndex] = 1;
      } else {
        const t = easeInOutQuint((stageTime - HOLD_DURATION) / MORPH_DURATION);
        blendShapes(from, to, t);
        w[stageIndex] = 1 - t;
        w[(stageIndex + 1) % 3] = t;
      }
      s1Primary.mat.opacity = s1Primary.baseOpacity * w[0];
      s1Secondary.mat.opacity = s1Secondary.baseOpacity * w[0];
      s2Primary.mat.opacity = s2Primary.baseOpacity * w[1];
      s2Secondary.mat.opacity = s2Secondary.baseOpacity * w[1];
      s3Primary.mat.opacity = s3Primary.baseOpacity * w[2];
      s3Secondary.mat.opacity = s3Secondary.baseOpacity * w[2];
      for (let i = 0; i < allLineSystems.length; i++) updateLinePositions(allLineSystems[i]);
      renderer.render(scene, camera);
    }

    updateLayout();
    if ("ResizeObserver" in window) {
      new ResizeObserver(() => {
        updateLayout();
        if (!running) drawAt(elapsed);
      }).observe(mount);
    } else {
      window.addEventListener("resize", updateLayout);
    }

    // still frame for readers who ask for less motion (the sphere, turned a little)
    let elapsed = 1.2;
    let running = false;
    if (reduced) {
      drawAt(elapsed);
      mount.classList.add("is-on");
      return;
    }

    // time only moves while it plays, so pausing and resuming never jumps
    let last = 0;
    let onScreen = true;
    function frame(now) {
      if (!running) return;
      if (last) elapsed += Math.min(0.1, (now - last) / 1000);
      last = now;
      drawAt(elapsed);
      requestAnimationFrame(frame);
    }
    function sync() {
      const want = onScreen && !document.hidden;
      if (want && !running) {
        running = true;
        last = 0;
        requestAnimationFrame(frame);
      } else if (!want) {
        running = false;
      }
    }
    if ("IntersectionObserver" in window) {
      new IntersectionObserver((entries) => {
        onScreen = entries[0].isIntersecting;
        sync();
      }).observe(mount);
    }
    document.addEventListener("visibilitychange", sync);
    drawAt(elapsed);
    mount.classList.add("is-on"); // fades in (home-new.css)
    sync();
  }

  function loadThree() {
    if (window.THREE) return initHeroScene(window.THREE);
    const s = document.createElement("script");
    s.src = THREE_SRC;
    s.async = true;
    s.fetchPriority = "low"; // never ahead of the page's own files
    s.onload = () => window.THREE && initHeroScene(window.THREE);
    document.head.appendChild(s);
  }
  /* (was: three.js only after the whole page had loaded, then 0.2 s more:
     on the live site that waits for Tag Manager and every tracking script,
     so the 3D showed 2–3 s late)
  if (document.readyState === "complete") setTimeout(loadThree, 200);
  else window.addEventListener("load", () => setTimeout(loadThree, 200), { once: true }); */
  /* (tried 16 Dec: starting as soon as the page first appeared. The 3D
     showed sooner, but the phone speed score fell from ~95 to ~75, because
     Google counts the hero paragraph as the page's main content, and
     three.js then arrived ahead of it.)
     now: as soon as the browser reports that paragraph (or the headline)
     drawn on screen, with no fixed wait (backups below). */
  let started = false;
  function start() {
    if (started) return;
    started = true;
    setTimeout(loadThree, 0);
  }
  const main = document.querySelector(".hn-hero-lead, .hn-hero-title");
  const canTell =
    main && "PerformanceObserver" in window && (PerformanceObserver.supportedEntryTypes || []).includes("largest-contentful-paint");
  if (canTell) {
    const watch = new PerformanceObserver((list) => {
      if (list.getEntries().some((e) => e.element && e.element.closest(".hn-hero-copy"))) {
        watch.disconnect();
        start();
      }
    });
    watch.observe({ type: "largest-contentful-paint", buffered: true });
  }
  /* backups: browsers report nothing for a page opened in a background
     tab, and some can't report at all: then the page loaded + 0.2 s (as
     before), and never later than 3 s */
  if (document.readyState === "complete") setTimeout(start, 200);
  else window.addEventListener("load", () => setTimeout(start, 200), { once: true });
  setTimeout(start, 3000);
})();
