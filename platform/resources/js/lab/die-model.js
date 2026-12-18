/**
 * Ștanță ilustrativă, procedurală: ștanță progresivă de perforare + decupare pe un set cu patru coloane.
 * Model ORIGINAL, demonstrativ — nu reprezintă un produs FEPO real și nu este o simulare validată.
 *
 * Unități interne: milimetri (rădăcina este scalată cu 0.01 → 1 unitate de scenă = 100 mm).
 * Axe: X = direcția de avans a benzii, Y = axa cursei presei, Z = lățimea benzii.
 *
 * API de stare (toate idempotente, fără animație proprie):
 *   setExplode(0..1) · setWireframeMix(0..1) · setStroke(phase 0..1, cycle = Infinity)
 *   setSection(bool) · highlight(key|null) · setStripFeed(0..1) · setPartPresent(0..1)
 */
import * as THREE from 'three';
import { mergeGeometries } from 'three/examples/jsm/utils/BufferGeometryUtils.js';

export const SCALE = 0.01;
export const PITCH = 56;
export const STROKE = 50;

/** Ordinea = numerotarea reperelor în interfață. */
export const COMPONENT_KEYS = [
    'lower_shoe', 'die_plate', 'stock_guides', 'strip', 'guide_pillars', 'guide_bushings', 'stripper',
    'springs', 'punches', 'punch_holder', 'backing_plate', 'upper_shoe', 'shank', 'part',
];

/** Momentele ciclului (fracțiuni din 0..1) — folosite și de interfață pentru indicatorul de fază. */
export const PHASES = [
    { key: 'feed', from: 0.0, to: 0.08 },
    { key: 'descend', from: 0.08, to: 0.30 },
    { key: 'clamp', from: 0.30, to: 0.40 },
    { key: 'cut', from: 0.40, to: 0.52 },
    { key: 'retract', from: 0.52, to: 0.74 },
    { key: 'advance', from: 0.74, to: 0.92 },
    { key: 'part', from: 0.92, to: 1.0 },
];
const HIT = 0.44;

// ── cote (mm) ────────────────────────────────────────────────────────────────
const Y = {
    par0: 0, par1: 50,
    ls0: 50, ls1: 95,
    dp0: 95, dp1: 127,
    stripT: 2.5,
    rail1: 133,
    tipOpen: 172,
    holder0: 234, holder1: 262,
    back1: 272,
    us1: 317,
    shank1: 380,
    pillarTop: 262,
};
const STRIPPER = { top: 196, main0: 174, nose0: 168 };
const CONTACT = STRIPPER.nose0 - (Y.dp1 + Y.stripT); // cursa până la contactul plăcii de desprindere cu banda
const SPRING_LEN = Y.holder0 - STRIPPER.top;
const ST1 = -PITCH / 2, ST2 = PITCH / 2; // stațiile 1 (perforare) și 2 (decupare)
const HOLE_Z = 22, HOLE_R = 5;
const PART = { w: 40, d: 80, r: 7 };
const PILLARS = [[-165, -115], [165, -115], [-165, 115], [165, 115]];
const SPRINGS = [[-95, -56], [0, -58], [95, -56], [-95, 56], [0, 58], [95, 56]];
const BOLTS = [[-52, -70], [52, -70], [-52, 70], [52, 70]];
export const SECTION_Z = HOLE_Z; // planul de secțiune trece prin axa unui poanson de perforare

const EXPLODE = { // deplasare pe Y la explodare completă + întârziere (eșalonare)
    lower_shoe: [0, 0], guide_pillars: [0, 0], die_plate: [36, 0.30], stock_guides: [64, 0.27], strip: [92, 0.24], part: [92, 0.24],
    stripper: [122, 0.20], springs: [158, 0.17], punches: [184, 0.14], punch_holder: [244, 0.10], backing_plate: [280, 0.07],
    guide_bushings: [296, 0.05], upper_shoe: [340, 0.03], shank: [396, 0],
};
const UPPER = ['upper_shoe', 'shank', 'backing_plate', 'punch_holder', 'punches', 'guide_bushings', 'springs'];

const BRAND = { navy: 0x050568, blue: 0x0e4fc1, violet: 0x800ee4, cyan: 0x0fe2e8 };
const GHOST = new THREE.Color(0x0a1330);
const LINE = new THREE.Color(0x38b6ff);
const LINE_HL = new THREE.Color(BRAND.cyan);

const MATS = {
    ground: { color: 0xc6ccd4, metalness: 1, roughness: 0.34, env: 1.0, streak: true },
    shoe: { color: 0xaab1bb, metalness: 1, roughness: 0.44, env: 0.95, streak: true },
    tool: { color: 0x858c96, metalness: 1, roughness: 0.3, env: 1.0, streak: true },
    polished: { color: 0xdde1e6, metalness: 1, roughness: 0.2, env: 1.1 },
    bronze: { color: 0xb5905a, metalness: 1, roughness: 0.36, env: 1.0 },
    oxide: { color: 0x17191d, metalness: 0.85, roughness: 0.48, env: 0.8 },
    spring: { color: 0xb9962a, metalness: 0.15, roughness: 0.5, env: 0.7 },
    sheet: { color: 0xe3e7ec, metalness: 1, roughness: 0.26, env: 1.05, streak: true },
};

// ── utilitare ────────────────────────────────────────────────────────────────
const clamp01 = (t) => Math.min(1, Math.max(0, t));
const lerp = (a, b, t) => a + (b - a) * t;
const smooth = (t) => { t = clamp01(t); return t * t * (3 - 2 * t); };
const seg = (p, a, b) => clamp01((p - a) / (b - a));

function rrPath(path, cx, cz, w, d, r) {
    const x = cx - w / 2, y = -cz - d / 2;
    path.moveTo(x + r, y);
    path.lineTo(x + w - r, y);
    path.absarc(x + w - r, y + r, r, -Math.PI / 2, 0, false);
    path.lineTo(x + w, y + d - r);
    path.absarc(x + w - r, y + d - r, r, 0, Math.PI / 2, false);
    path.lineTo(x + r, y + d);
    path.absarc(x + r, y + d - r, r, Math.PI / 2, Math.PI, false);
    path.lineTo(x, y + r);
    path.absarc(x + r, y + r, r, Math.PI, Math.PI * 1.5, false);
    return path;
}
const rrShape = (cx, cz, w, d, r) => rrPath(new THREE.Shape(), cx, cz, w, d, r);
const rrHole = (cx, cz, w, d, r) => rrPath(new THREE.Path(), cx, cz, w, d, r);
const circHole = (cx, cz, r) => { const p = new THREE.Path(); p.absarc(cx, -cz, r, 0, Math.PI * 2, false); return p; };
const circShape = (cx, cz, r) => { const p = new THREE.Shape(); p.absarc(cx, -cz, r, 0, Math.PI * 2, false); return p; };

/** Extrudare pe Y (y0..y1) a unui contur definit în planul XZ, cu teșitură opțională. */
function extrudeY(shape, y0, y1, bevel = 0, curveSegments = 20) {
    const g = new THREE.ExtrudeGeometry(shape, {
        depth: y1 - y0 - 2 * bevel, bevelEnabled: bevel > 0, bevelThickness: bevel, bevelSize: bevel, bevelOffset: -bevel,
        bevelSegments: 1, curveSegments,
    });
    g.translate(0, 0, bevel);
    g.rotateX(-Math.PI / 2);
    g.translate(0, y0, 0);
    const uv = g.attributes.uv;
    for (let i = 0; i < uv.count; i++) uv.setXY(i, uv.getX(i) / 110, uv.getY(i) / 110);
    return g;
}
function plate(cx, cz, w, d, y0, y1, { r = 3, bevel = 1.2, holes = [] } = {}) {
    const s = rrShape(cx, cz, w, d, r);
    s.holes.push(...holes);
    return extrudeY(s, y0, y1, bevel);
}
/** Corp de revoluție din perechi [raza, y]. */
function lathe(points, cx = 0, cz = 0, segments = 40) {
    const g = new THREE.LatheGeometry(points.map(([r, y]) => new THREE.Vector2(r, y)), segments);
    g.translate(cx, 0, cz);
    return g;
}
const cyl = (cx, cz, r, y0, y1, ch = 0.8, segments = 32) => lathe([[0, y0], [r - ch, y0], [r, y0 + ch], [r, y1 - ch], [r - ch, y1], [0, y1]], cx, cz, segments);
function merge(list) {
    const flat = list.map((g) => {
        const n = g.index ? g.toNonIndexed() : g;
        for (const k of Object.keys(n.attributes)) if (!['position', 'normal', 'uv'].includes(k)) n.deleteAttribute(k);
        return n;
    });
    return flat.length === 1 ? flat[0] : mergeGeometries(flat, false);
}

function streakTexture() {
    const n = 256, data = new Uint8Array(n * n * 4);
    let seed = 7;
    const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    for (let y = 0; y < n; y++) {
        const row = 0.8 + rnd() * 0.2;
        for (let x = 0; x < n; x++) {
            const v = Math.round(255 * Math.min(1, row - 0.05 + rnd() * 0.1));
            const i = (y * n + x) * 4;
            data[i] = data[i + 1] = data[i + 2] = v; data[i + 3] = 255;
        }
    }
    const t = new THREE.DataTexture(data, n, n, THREE.RGBAFormat);
    t.wrapS = t.wrapT = THREE.RepeatWrapping;
    t.magFilter = THREE.LinearFilter; t.minFilter = THREE.LinearMipmapLinearFilter; t.generateMipmaps = true;
    t.anisotropy = 4; t.needsUpdate = true;
    return t;
}
function hatchTexture() {
    const n = 64, data = new Uint8Array(n * n * 4);
    for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) {
        const on = ((x + y) % 16) < 3;
        const i = (y * n + x) * 4;
        data[i] = data[i + 1] = data[i + 2] = on ? 70 : 255; data[i + 3] = 255;
    }
    const t = new THREE.DataTexture(data, n, n, THREE.RGBAFormat);
    t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(36, 36);
    t.magFilter = THREE.LinearFilter; t.minFilter = THREE.LinearMipmapLinearFilter; t.generateMipmaps = true;
    t.colorSpace = THREE.SRGBColorSpace; t.needsUpdate = true;
    return t;
}

/** Cursa culisoului (mm) în funcție de faza ciclului. */
export function ramTravel(p) {
    if (p < 0.08) return 0;
    if (p < 0.30) return CONTACT * smooth(seg(p, 0.08, 0.30));
    if (p < 0.40) return lerp(CONTACT, CONTACT + 4, seg(p, 0.30, 0.40));
    if (p < 0.50) return lerp(CONTACT + 4, STROKE, Math.sin(seg(p, 0.40, 0.50) * Math.PI / 2));
    if (p < 0.52) return STROKE;
    if (p < 0.74) return STROKE * (1 - smooth(seg(p, 0.52, 0.74)));
    return 0;
}

export function createDieModel({ shadows = true, edges = true } = {}) {
    const root = new THREE.Group();
    root.name = 'illustrative_stamping_die';
    root.scale.setScalar(SCALE);

    const groups = {};
    const records = []; // { mat, def, key }
    const lineMats = {}; // key → LineBasicMaterial
    const meshes = []; // pentru selecție (raycast)
    const matCache = new Map();
    const streak = streakTexture();
    const clipPlane = new THREE.Plane(new THREE.Vector3(0, 0, -1), SECTION_Z * SCALE);
    const state = { explode: 0, wire: 0, phase: 0, cycle: Infinity, section: false, highlight: null, feed: 1, present: 0 };

    for (const key of COMPONENT_KEYS) {
        const g = new THREE.Group();
        g.name = key; g.userData.key = key;
        groups[key] = g; root.add(g);
    }

    function material(key, type) {
        const id = key + ':' + type;
        if (matCache.has(id)) return matCache.get(id);
        const def = MATS[type];
        const mat = new THREE.MeshStandardMaterial({
            color: def.color, metalness: def.metalness, roughness: def.roughness, envMapIntensity: def.env,
            roughnessMap: def.streak ? streak : null,
        });
        mat.userData.type = type;
        records.push({ mat, def, key, base: new THREE.Color(def.color) });
        matCache.set(id, mat);
        return mat;
    }
    function lineMaterial(key) {
        if (!lineMats[key]) lineMats[key] = new THREE.LineBasicMaterial({ color: LINE, transparent: true, opacity: 0, depthWrite: false });
        return lineMats[key];
    }
    function add(key, geom, type, { parent = null, edgeAngle = 28, lines = null } = {}) {
        const mesh = new THREE.Mesh(geom, material(key, type));
        mesh.name = key; mesh.userData.key = key;
        mesh.castShadow = shadows; mesh.receiveShadow = shadows;
        (parent || groups[key]).add(mesh);
        meshes.push(mesh);
        if (edges) {
            const eg = lines || new THREE.EdgesGeometry(geom, edgeAngle);
            const ls = new THREE.LineSegments(eg, lineMaterial(key));
            ls.userData.helper = true; ls.visible = false; ls.renderOrder = 200;
            ls.raycast = () => {};
            mesh.add(ls); mesh.userData.lines = ls;
        }
        return mesh;
    }

    // ── partea inferioară ─────────────────────────────────────────────────────
    add('lower_shoe', merge([
        plate(0, 0, 400, 300, Y.ls0, Y.ls1, { r: 4, bevel: 2, holes: [circHole(ST1, -HOLE_Z, 9), circHole(ST1, HOLE_Z, 9), rrHole(ST2, 0, 52, 92, 8)] }),
        plate(-150, 0, 56, 320, Y.par0, Y.par1, { r: 2, bevel: 2 }),
        plate(150, 0, 56, 320, Y.par0, Y.par1, { r: 2, bevel: 2 }),
    ]), 'shoe');
    add('lower_shoe', merge([[-185, 0], [185, 0], [0, -135], [0, 135]].map(([x, z]) => cyl(x, z, 6.5, Y.ls1 - 7, Y.ls1 - 1.5, 0.6, 20))), 'oxide');

    add('die_plate', plate(0, 0, 240, 170, Y.dp0, Y.dp1, {
        r: 3, bevel: 1.2,
        holes: [circHole(ST1, -HOLE_Z, HOLE_R + 0.35), circHole(ST1, HOLE_Z, HOLE_R + 0.35), rrHole(ST2, 0, PART.w + 0.7, PART.d + 0.7, PART.r + 0.35)],
    }), 'tool');
    add('die_plate', merge([[-108, 0], [108, 0]].map(([x, z]) => cyl(x, z, 5, Y.dp1 - 6, Y.dp1 + 0.3, 0.5, 20))), 'polished');

    const railScrews = [];
    for (const z of [-66, 66]) for (const x of [-96, -32, 32, 96]) railScrews.push(cyl(x, z, 4.6, Y.rail1 - 4, Y.rail1 + 0.6, 0.5, 18));
    add('stock_guides', merge([
        plate(0, -66, 240, 31, Y.dp1, Y.rail1, { r: 1.5, bevel: 0.8 }),
        plate(0, 66, 240, 31, Y.dp1, Y.rail1, { r: 1.5, bevel: 0.8 }),
        // prelungirea de intrare a ghidajelor (susține banda înainte de stația 1)
        plate(-146, 0, 52, 163, Y.dp1 - 8, Y.dp1, { r: 2, bevel: 0.8 }),
    ]), 'ground');
    add('stock_guides', merge(railScrews), 'oxide');

    const pillarGeo = [], collarGeo = [];
    for (const [x, z] of PILLARS) {
        pillarGeo.push(lathe([[0, Y.ls0 + 4], [16, Y.ls0 + 4], [16, Y.pillarTop - 2.5], [13.5, Y.pillarTop], [0, Y.pillarTop]], x, z, 40));
        collarGeo.push(lathe([[16, Y.ls1], [27, Y.ls1], [27, Y.ls1 + 24], [25, Y.ls1 + 26], [19, Y.ls1 + 26], [19, Y.ls1 + 31], [16, Y.ls1 + 31]], x, z, 40));
    }
    add('guide_pillars', merge(pillarGeo), 'polished');
    add('guide_pillars', merge(collarGeo), 'ground');

    // ── partea superioară ─────────────────────────────────────────────────────
    const bush = [];
    for (const [x, z] of PILLARS) {
        const body = circShape(x, z, 23); body.holes.push(circHole(x, z, 16.2));
        const flange = circShape(x, z, 30); flange.holes.push(circHole(x, z, 16.2));
        bush.push(extrudeY(body, Y.back1 - 46, Y.back1 - 8, 1, 28), extrudeY(flange, Y.back1 - 8, Y.back1, 0.8, 28));
    }
    add('guide_bushings', merge(bush), 'bronze');

    const usScrews = [[-92, -62], [92, -62], [-92, 62], [92, 62], [0, -62], [0, 62]];
    const usDowels = [[-62, 0], [62, 0]];
    add('upper_shoe', plate(0, 0, 400, 300, Y.back1, Y.us1, {
        r: 4, bevel: 2,
        holes: [...PILLARS.map(([x, z]) => circHole(x, z, 16.6)), ...usScrews.map(([x, z]) => circHole(x, z, 8.5)), ...BOLTS.map(([x, z]) => circHole(x, z, 9))],
    }), 'shoe');
    add('upper_shoe', merge(usScrews.map(([x, z]) => cyl(x, z, 7.6, Y.us1 - 14, Y.us1 - 4, 0.7, 20))), 'oxide');
    add('upper_shoe', merge(usDowels.map(([x, z]) => cyl(x, z, 5, Y.us1 - 8, Y.us1 + 0.3, 0.5, 20))), 'polished');

    add('shank', lathe([[0, Y.us1], [30, Y.us1], [30, Y.us1 + 7], [28, Y.us1 + 9], [20, Y.us1 + 9], [20, Y.us1 + 30], [17.5, Y.us1 + 33], [17.5, Y.us1 + 41],
        [20, Y.us1 + 44], [20, Y.shank1 - 2.5], [17.5, Y.shank1], [0, Y.shank1]], 0, 0, 48), 'polished');

    add('backing_plate', plate(0, 0, 240, 170, Y.holder1, Y.back1, { r: 3, bevel: 1 }), 'tool');

    const boltHoles = BOLTS.map(([x, z]) => circHole(x, z, 5.6));
    add('punch_holder', merge([
        plate(0, 0, 240, 170, Y.holder0, Y.holder1 - 6, {
            r: 3, bevel: 1.2,
            holes: [circHole(ST1, -HOLE_Z, 7.15), circHole(ST1, HOLE_Z, 7.15), rrHole(ST2, 0, PART.w + 0.3, PART.d + 0.3, PART.r), ...boltHoles],
        }),
        plate(0, 0, 240, 170, Y.holder1 - 6, Y.holder1, {
            r: 3, bevel: 1.2,
            holes: [circHole(ST1, -HOLE_Z, 9.7), circHole(ST1, HOLE_Z, 9.7), rrHole(ST2, 0, PART.w + 6.4, PART.d + 6.4, PART.r + 3), ...boltHoles],
        }),
    ]), 'ground');

    const punchGeo = [];
    for (const z of [-HOLE_Z, HOLE_Z]) {
        punchGeo.push(lathe([[0, Y.tipOpen], [HOLE_R, Y.tipOpen], [HOLE_R, Y.tipOpen + 26], [7, Y.tipOpen + 31], [7, Y.holder1 - 6], [9.5, Y.holder1 - 6], [9.5, Y.holder1], [0, Y.holder1]], ST1, z, 32));
        // căutătorii (piloți) montați în poansonul de decupare: intră în găurile perforate la pasul anterior
        punchGeo.push(lathe([[0, Y.tipOpen - 8.5], [2.2, Y.tipOpen - 7.5], [HOLE_R - 0.3, Y.tipOpen - 3.5], [HOLE_R - 0.3, Y.tipOpen + 0.5], [0, Y.tipOpen + 0.5]], ST2, z, 24));
    }
    punchGeo.push(extrudeY(rrShape(ST2, 0, PART.w, PART.d, PART.r), Y.tipOpen, Y.holder1 - 6, 0, 16));
    punchGeo.push(extrudeY(rrShape(ST2, 0, PART.w + 6, PART.d + 6, PART.r + 3), Y.holder1 - 6, Y.holder1, 0, 16));
    add('punches', merge(punchGeo), 'tool', { edgeAngle: 35 });

    const stripperHoles = () => [circHole(ST1, -HOLE_Z, HOLE_R + 0.6), circHole(ST1, HOLE_Z, HOLE_R + 0.6), rrHole(ST2, 0, PART.w + 1.2, PART.d + 1.2, PART.r + 0.6)];
    add('stripper', merge([
        plate(0, 0, 240, 170, STRIPPER.main0, STRIPPER.top, { r: 3, bevel: 1.2, holes: stripperHoles() }),
        plate(0, 0, 236, 97, STRIPPER.nose0, STRIPPER.main0, { r: 1.5, bevel: 0.8, holes: stripperHoles() }),
    ]), 'ground');
    // șuruburi cu umăr: limitează cursa plăcii de desprindere și o țin suspendată sub placa port-poanson
    add('stripper', merge(BOLTS.flatMap(([x, z]) => [cyl(x, z, 5, STRIPPER.top - 4, Y.back1 + 12, 0.5, 20), cyl(x, z, 8, Y.back1 + 12, Y.back1 + 21, 0.8, 20)])), 'oxide');

    // arcuri: originea sus (fața inferioară a plăcii port-poanson), se comprimă prin scalare pe Y
    const springPivot = new THREE.Group();
    springPivot.position.y = Y.holder0;
    groups.springs.add(springPivot);
    {
        const turns = 6.25, R = 10.5, wire = 2.7;
        class Helix extends THREE.Curve {
            getPoint(t, target = new THREE.Vector3()) {
                const a = t * turns * Math.PI * 2;
                return target.set(Math.cos(a) * R, -wire - t * (SPRING_LEN - 2 * wire), Math.sin(a) * R);
            }
        }
        const tube = new THREE.TubeGeometry(new Helix(), Math.round(turns * 22), wire, 8, false);
        const pts = new Helix().getPoints(Math.round(turns * 18));
        const lp = [];
        for (let i = 0; i < pts.length - 1; i++) lp.push(pts[i].x, pts[i].y, pts[i].z, pts[i + 1].x, pts[i + 1].y, pts[i + 1].z);
        const tubes = [], lpos = [];
        for (const [x, z] of SPRINGS) {
            tubes.push(tube.clone().translate(x, 0, z));
            for (let i = 0; i < lp.length; i += 3) lpos.push(lp[i] + x, lp[i + 1], lp[i + 2] + z);
        }
        const lg = new THREE.BufferGeometry();
        lg.setAttribute('position', new THREE.Float32BufferAttribute(lpos, 3));
        add('springs', merge(tubes), 'spring', { parent: springPivot, lines: lg });
    }

    // ── banda și piesa ────────────────────────────────────────────────────────
    const SLOT_MIN = -7, SLOT_MAX = 5, STRIP_W = 100, SLOT_W = PITCH + 0.3;
    const slotShape = (holes) => { const s = rrShape(0, 0, SLOT_W, STRIP_W, 0.01); s.holes.push(...holes); return extrudeY(s, 0, Y.stripT, 0, 16); };
    const slotGeo = {
        plain: slotShape([]),
        pierced: slotShape([circHole(0, -HOLE_Z, HOLE_R), circHole(0, HOLE_Z, HOLE_R)]),
        blanked: slotShape([rrHole(0, 0, PART.w + 0.3, PART.d + 0.3, PART.r)]),
    };
    // rosturile dintre segmente nu sunt muchii reale: le eliminăm din desenul de muchii
    const slotEdges = {};
    for (const k of Object.keys(slotGeo)) {
        const e = new THREE.EdgesGeometry(slotGeo[k], 28), src = e.attributes.position.array, keep = [];
        for (let i = 0; i < src.length; i += 6) {
            const seam = Math.abs(Math.abs(src[i]) - SLOT_W / 2) < 0.02 && Math.abs(Math.abs(src[i + 3]) - SLOT_W / 2) < 0.02 && Math.abs(src[i] - src[i + 3]) < 0.01;
            if (!seam) keep.push(...src.slice(i, i + 6));
        }
        slotEdges[k] = new THREE.BufferGeometry();
        slotEdges[k].setAttribute('position', new THREE.Float32BufferAttribute(keep, 3));
    }
    const stripInner = new THREE.Group();
    stripInner.position.y = Y.dp1;
    groups.strip.add(stripInner);
    const slots = [];
    for (let i = SLOT_MIN; i <= SLOT_MAX; i++) {
        const m = add('strip', slotGeo.plain, 'sheet', { parent: stripInner, lines: slotEdges.plain });
        m.userData.slot = i; m.userData.kind = 'plain';
        slots.push(m);
    }
    const feeder = add('strip', (() => { const g = slotShape([]); g.scale(2, 1, 1); return g; })(), 'sheet', { parent: stripInner, lines: new THREE.BufferGeometry() });
    feeder.position.x = (SLOT_MIN - 1) * PITCH + PITCH; // capăt fix spre derulator
    feeder.position.y = -0.02;

    const partShape = rrShape(0, 0, PART.w, PART.d, PART.r);
    partShape.holes.push(circHole(0, -HOLE_Z, HOLE_R), circHole(0, HOLE_Z, HOLE_R));
    const partMesh = add('part', extrudeY(partShape, 0, Y.stripT, 0.3, 20), 'sheet');
    partMesh.material.transparent = false;
    const slugGeo = cyl(0, 0, HOLE_R - 0.1, 0, Y.stripT, 0.2, 18);
    const slugs = [-HOLE_Z, HOLE_Z].map((z) => {
        const m = new THREE.Mesh(slugGeo, material('strip', 'sheet'));
        m.userData.key = 'strip'; m.userData.z = z; m.castShadow = shadows; m.raycast = () => {};
        groups.strip.add(m); return m;
    });

    // ── secțiune: capace cu hașură prin tehnica stencil ───────────────────────
    let caps = null;
    function buildCaps() {
        caps = { stencils: [], planes: [] };
        const hatch = hatchTexture();
        const base = { depthWrite: false, depthTest: false, colorWrite: false, stencilWrite: true, stencilFunc: THREE.AlwaysStencilFunc, clippingPlanes: [clipPlane] };
        const backMat = new THREE.MeshBasicMaterial({ ...base, side: THREE.BackSide, stencilFail: THREE.IncrementWrapStencilOp, stencilZFail: THREE.IncrementWrapStencilOp, stencilZPass: THREE.IncrementWrapStencilOp });
        const frontMat = new THREE.MeshBasicMaterial({ ...base, side: THREE.FrontSide, stencilFail: THREE.DecrementWrapStencilOp, stencilZFail: THREE.DecrementWrapStencilOp, stencilZPass: THREE.DecrementWrapStencilOp });
        const planeGeo = new THREE.PlaneGeometry(14, 14);
        const bb = new THREE.Box3();
        let order = 1;
        const byMat = new Map();
        for (const mesh of meshes) {
            if (mesh.userData.key === 'springs') continue;
            mesh.geometry.computeBoundingBox();
            bb.copy(mesh.geometry.boundingBox);
            if (bb.min.z > SECTION_Z + 1 || bb.max.z < SECTION_Z - 1) continue;
            if (!byMat.has(mesh.material)) byMat.set(mesh.material, []);
            byMat.get(mesh.material).push(mesh);
        }
        for (const [mat, list] of byMat) {
            for (const mesh of list) {
                for (const sm of [backMat, frontMat]) {
                    const s = new THREE.Mesh(mesh.geometry, sm);
                    s.userData.helper = true; s.renderOrder = order; s.raycast = () => {};
                    mesh.add(s); caps.stencils.push(s);
                }
            }
            const def = MATS[mat.userData.type];
            const pm = new THREE.MeshStandardMaterial({
                color: new THREE.Color(def.color).multiplyScalar(0.5).lerp(new THREE.Color(0x24408a), 0.3), metalness: 0, roughness: 0.9, envMapIntensity: 0.35, map: hatch,
                stencilWrite: true, stencilRef: 0, stencilFunc: THREE.NotEqualStencilFunc,
                stencilFail: THREE.ReplaceStencilOp, stencilZFail: THREE.ReplaceStencilOp, stencilZPass: THREE.ReplaceStencilOp,
            });
            const plane = new THREE.Mesh(planeGeo, pm);
            plane.position.set(0, 4, SECTION_Z * SCALE - 0.0005);
            plane.userData.helper = true; plane.renderOrder = order + 0.5; plane.raycast = () => {};
            plane.onAfterRender = (renderer) => renderer.clearStencil();
            caps.planes.push(plane);
            order += 1;
        }
        // planele stau în spațiul scenei (rădăcina e scalată) → le atașăm unui grup cu scală inversă
        const holder = new THREE.Group();
        holder.scale.setScalar(1 / SCALE);
        holder.userData.helper = true;
        for (const p of caps.planes) holder.add(p);
        root.add(holder);
        caps.holder = holder;
    }

    // ── aplicarea stării ──────────────────────────────────────────────────────
    const tmpC = new THREE.Color();
    function applyLook() {
        const w = state.wire, hl = state.highlight;
        for (const r of records) {
            const isHl = hl && r.key === hl;
            const dim = hl && !isHl ? 0.5 : 1;
            tmpC.copy(r.base).multiplyScalar(dim);
            r.mat.color.copy(tmpC).lerp(GHOST, w);
            r.mat.metalness = lerp(r.def.metalness, 0, w);
            r.mat.roughness = lerp(r.def.roughness, 1, w);
            r.mat.envMapIntensity = lerp(r.def.env * (dim < 1 ? 0.7 : 1), 0, w);
            r.mat.emissive.setHex(isHl ? BRAND.blue : 0x060c22);
            r.mat.emissiveIntensity = isHl ? lerp(0.32, 0.5, w) : w * 0.9;
        }
        for (const key of Object.keys(lineMats)) {
            const m = lineMats[key], isHl = hl === key;
            m.opacity = isHl ? 1 : w * (hl ? 0.45 : 0.85);
            m.color.copy(isHl ? LINE_HL : LINE);
        }
        for (const mesh of meshes) if (mesh.userData.lines) mesh.userData.lines.visible = lineMats[mesh.userData.key].opacity > 0.01;
    }

    function explodeOffset(key) {
        const [dist, delay] = EXPLODE[key];
        return dist * smooth((state.explode * 1.3 - delay) / 1.0);
    }

    function applyPose() {
        const p = state.phase, cycle = state.cycle;
        const d = ramTravel(p);
        const dStrip = Math.min(d, CONTACT);
        for (const key of COMPONENT_KEYS) {
            let y = explodeOffset(key);
            if (UPPER.includes(key)) y -= d;
            else if (key === 'stripper') y -= dStrip;
            groups[key].position.y = y;
        }
        springPivot.scale.y = (SPRING_LEN - (d - dStrip)) / SPRING_LEN;

        // banda
        const hit = p >= HIT;
        const adv = PITCH * smooth(seg(p, 0.74, 0.92));
        const feedX = -(1 - smooth(state.feed)) * 560;
        groups.strip.visible = state.feed > 0.001;
        stripInner.position.x = feedX;
        const lastSlot = Math.min(SLOT_MAX, -1 + cycle);
        for (const m of slots) {
            const i = m.userData.slot;
            m.visible = i <= lastSlot;
            if (!m.visible) continue;
            const kind = i <= -2 ? 'plain' : i === -1 ? (hit ? 'pierced' : 'plain') : i === 0 ? (hit ? 'blanked' : 'pierced') : 'blanked';
            if (m.userData.kind !== kind) {
                m.userData.kind = kind; m.geometry = slotGeo[kind];
                if (m.userData.lines) m.userData.lines.geometry = slotEdges[kind];
            }
            let sx = 1, cx = (i + 0.5) * PITCH + adv;
            if (i === SLOT_MAX && cycle > SLOT_MAX + 1) { sx = Math.max(0.0001, 1 - adv / PITCH); cx = i * PITCH + adv + sx * PITCH / 2; }
            m.scale.x = sx; m.position.x = cx;
        }
        feeder.visible = state.feed > 0.001;

        // deșeurile de la perforare
        const tip = Y.tipOpen - d;
        const fall = seg(p, 0.52, 0.62);
        for (const s of slugs) {
            s.visible = hit && p < 0.62 && state.feed > 0.5;
            s.position.set(ST1, p < 0.52 ? Math.min(Y.dp1, tip - Y.stripT) : lerp(Y.dp1 - 5 - Y.stripT, 0, fall * fall), s.userData.z);
        }

        // piesa
        const g = groups.part;
        let visible = false, px = ST2, py = 0.6, pz = 0, rx = 0, sc = 1;
        const REST_Z = 222;
        if (cycle >= 1 && hit) {
            visible = true;
            if (p < 0.52) py = Math.min(Y.dp1, tip - Y.stripT);
            else if (p < 0.62) py = lerp(Y.dp1 - 5 - Y.stripT, 0.6, fall * fall);
            else pz = REST_Z * smooth(seg(p, 0.62, 0.82));
        } else if (cycle >= 2 && p < 0.2) {
            visible = true; pz = REST_Z; sc = 1 - smooth(seg(p, 0.08, 0.2));
        }
        if (state.present > 0 && visible) {
            const t = smooth(state.present);
            px = lerp(px, 0, t); py = lerp(py, 150, t); pz = lerp(pz, 235, t);
            rx = t * Math.PI * 0.5; sc *= lerp(1, 1.5, t);
        }
        partMesh.visible = visible && sc > 0.01 && state.feed > 0.5;
        partMesh.position.set(px, py + (state.present > 0 ? 0 : explodeOffset('part') * (pz > 1 || py < 90 ? 0 : 1)), pz);
        partMesh.rotation.set(rx, 0, state.present * 0.35 * Math.sin(rx));
        partMesh.scale.setScalar(Math.max(sc, 0.0001));
        g.position.y = 0;
    }

    function applySection() {
        const on = state.section;
        if (on && !caps) buildCaps();
        const planes = on ? [clipPlane] : [];
        for (const r of records) { r.mat.clippingPlanes = planes; r.mat.needsUpdate = true; }
        for (const k of Object.keys(lineMats)) { lineMats[k].clippingPlanes = planes; lineMats[k].needsUpdate = true; }
        if (caps) {
            for (const s of caps.stencils) s.visible = on;
            caps.holder.visible = on;
        }
    }

    applyLook(); applyPose();

    const api = {
        root, groups, meshes, keys: COMPONENT_KEYS, phases: PHASES, state, clipPlane,
        setExplode(v) { v = clamp01(v); if (v !== state.explode) { state.explode = v; applyPose(); } return api; },
        setWireframeMix(v) { v = clamp01(v); if (v !== state.wire) { state.wire = v; applyLook(); } return api; },
        setStroke(phase, cycle = state.cycle) {
            phase = clamp01(phase);
            if (phase !== state.phase || cycle !== state.cycle) { state.phase = phase; state.cycle = cycle; applyPose(); }
            return api;
        },
        setStripFeed(v) { v = clamp01(v); if (v !== state.feed) { state.feed = v; applyPose(); } return api; },
        setPartPresent(v) { v = clamp01(v); if (v !== state.present) { state.present = v; applyPose(); } return api; },
        setSection(on) { on = !!on; if (on !== state.section) { state.section = on; applySection(); } return api; },
        highlight(key) { key = COMPONENT_KEYS.includes(key) ? key : null; if (key !== state.highlight) { state.highlight = key; applyLook(); } return api; },
        /** Indexul fazei curente (0..6). */
        phaseIndex(p = state.phase) { for (let i = PHASES.length - 1; i >= 0; i--) if (p >= PHASES[i].from) return i; return 0; },
        /** Poziția în scenă a unei ancore date în mm (poziția asamblată, matriță deschisă); urmărește explodarea și cursa. */
        anchorWorld(key, anchor, out = new THREE.Vector3()) {
            const g = groups[key];
            if (key === 'part' && partMesh.visible) return partMesh.getWorldPosition(out);
            return out.set(anchor[0], anchor[1] + (g ? g.position.y : 0), anchor[2]).multiplyScalar(SCALE).add(root.position);
        },
        /** Cheia componentei lovite de o rază (pentru selecție cu mouse/atingere). */
        pick(raycaster) {
            const hits = raycaster.intersectObjects(meshes, false);
            for (const h of hits) {
                if (!h.object.visible || !h.object.parent.visible) continue;
                if (state.section && h.point.z > SECTION_Z * SCALE + root.position.z + 1e-4) continue;
                return { key: h.object.userData.key, point: h.point, distance: h.distance };
            }
            return null;
        },
        dispose() {
            root.traverse((o) => { if (o.geometry) o.geometry.dispose(); });
            for (const r of records) r.mat.dispose();
            for (const k of Object.keys(lineMats)) lineMats[k].dispose();
            streak.dispose();
        },
    };
    return api;
}
