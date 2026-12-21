(function () {
  const SKIN = "#cbb6a6";

  function rgb(hex) {
    const value = String(hex || "#10243f").replace("#", "");
    if (value.length !== 6) return [16, 36, 63];
    return [parseInt(value.slice(0, 2), 16), parseInt(value.slice(2, 4), 16), parseInt(value.slice(4, 6), 16)];
  }

  function paint(hex, light) {
    const [red, green, blue] = rgb(hex);
    const tone = Math.max(0.42, Math.min(1.18, light));
    return `rgb(${Math.round(Math.min(255, red * tone))}, ${Math.round(Math.min(255, green * tone))}, ${Math.round(Math.min(255, blue * tone))})`;
  }

  function rotate(point, rotY, rotX) {
    const yaw = (rotY * Math.PI) / 180;
    const pitch = (rotX * Math.PI) / 180;
    const cy = Math.cos(yaw);
    const sy = Math.sin(yaw);
    const x1 = point.x * cy + point.z * sy;
    const z1 = -point.x * sy + point.z * cy;
    const cx = Math.cos(pitch);
    const sx = Math.sin(pitch);
    return {
      x: x1,
      y: point.y * cx - z1 * sx,
      z: point.y * sx + z1 * cx,
    };
  }

  function project(point, view) {
    const depth = 3.6;
    const scale = depth / (depth - point.z);
    return {
      x: view.cx + point.x * view.unit * scale,
      y: view.cy - point.y * view.unit * scale,
      z: point.z,
    };
  }

  function normalOf(a, b, c) {
    const ux = b.x - a.x;
    const uy = b.y - a.y;
    const uz = b.z - a.z;
    const vx = c.x - a.x;
    const vy = c.y - a.y;
    const vz = c.z - a.z;
    let nx = uy * vz - uz * vy;
    let ny = uz * vx - ux * vz;
    let nz = ux * vy - uy * vx;
    const length = Math.hypot(nx, ny, nz) || 1;
    return { x: nx / length, y: ny / length, z: nz / length };
  }

  function lightAt(normal) {
    const lambert = Math.max(0, normal.x * -0.38 + normal.y * 0.58 + normal.z * 0.72);
    return 0.58 + lambert * 0.52;
  }

  function torsoRings(kind) {
    if (kind === "basketball") {
      return [
        { y: 1.00, rx: 0.13, rz: 0.12 },
        { y: 0.88, rx: 0.28, rz: 0.17 },
        { y: 0.74, rx: 0.33, rz: 0.20 },
        { y: 0.58, rx: 0.315, rz: 0.19 },
        { y: 0.42, rx: 0.28, rz: 0.165 },
        { y: 0.26, rx: 0.245, rz: 0.145 },
        { y: 0.10, rx: 0.255, rz: 0.15 },
        { y: -0.04, rx: 0.275, rz: 0.155 },
      ];
    }
    if (kind === "tracksuit" || kind === "hoodie") {
      return [
        { y: 0.98, rx: 0.14, rz: 0.125 },
        { y: 0.86, rx: 0.31, rz: 0.18 },
        { y: 0.72, rx: 0.36, rz: 0.205 },
        { y: 0.54, rx: 0.335, rz: 0.195 },
        { y: 0.36, rx: 0.30, rz: 0.175 },
        { y: 0.16, rx: 0.275, rz: 0.16 },
        { y: -0.02, rx: 0.285, rz: 0.165 },
        { y: -0.16, rx: 0.30, rz: 0.168 },
      ];
    }
    return [
      { y: 0.99, rx: 0.12, rz: 0.115 },
      { y: 0.90, rx: 0.30, rz: 0.175 },
      { y: 0.76, rx: 0.35, rz: 0.22 },
      { y: 0.60, rx: 0.325, rz: 0.21 },
      { y: 0.44, rx: 0.28, rz: 0.18 },
      { y: 0.28, rx: 0.228, rz: 0.152 },
      { y: 0.12, rx: 0.262, rz: 0.152 },
      { y: -0.02, rx: 0.282, rz: 0.158 },
    ];
  }

  function patternColor(state, part, u, v) {
    const body = part === "bottom" ? state.bottomColor : state.body;
    const trim = state.trim;
    const design = state.design;
    const front = u < 0.07 || u > 0.93;
    const back = u > 0.43 && u < 0.57;
    const side = (u > 0.21 && u < 0.29) || (u > 0.71 && u < 0.79);
    if (part === "sleeve" && design === "contrast") return trim;
    if (part === "bottom") return body;
    if (design === "classic" && part === "torso" && side && v > 0.14 && v < 0.72) return trim;
    if (design === "hoops" && ((v > 0.34 && v < 0.46) || (v > 0.58 && v < 0.70))) return trim;
    if (design === "stripe" && (front || back) && part === "torso") return trim;
    if (design === "panels" && part === "torso" && ((u > 0.11 && u < 0.18) || (u > 0.82 && u < 0.89) || (u > 0.35 && u < 0.41) || (u > 0.59 && u < 0.65))) return trim;
    if (design === "fade" && v > 0.52) {
      const mix = Math.min(1, (v - 0.52) / 0.42);
      const from = rgb(body);
      const to = rgb(trim);
      return "#" + [0, 1, 2].map((index) => Math.round(from[index] + (to[index] - from[index]) * mix).toString(16).padStart(2, "0")).join("");
    }
    if (design === "contrast" && part === "torso" && v < 0.26 && (u < 0.2 || u > 0.8)) return trim;
    return body;
  }

  function basis(direction) {
    const length = Math.hypot(direction.x, direction.y, direction.z) || 1;
    const dir = { x: direction.x / length, y: direction.y / length, z: direction.z / length };
    const helper = Math.abs(dir.y) < 0.92 ? { x: 0, y: 1, z: 0 } : { x: 1, y: 0, z: 0 };
    let nx = dir.y * helper.z - dir.z * helper.y;
    let ny = dir.z * helper.x - dir.x * helper.z;
    let nz = dir.x * helper.y - dir.y * helper.x;
    const nLen = Math.hypot(nx, ny, nz) || 1;
    nx /= nLen;
    ny /= nLen;
    nz /= nLen;
    const bx = dir.y * nz - dir.z * ny;
    const by = dir.z * nx - dir.x * nz;
    const bz = dir.x * ny - dir.y * nx;
    return {
      dir,
      normal: { x: nx, y: ny, z: nz },
      binormal: { x: bx, y: by, z: bz },
    };
  }

  function pushQuad(quads, raw, colorAt, u, v, rotY, rotX) {
    const turned = raw.map((point) => rotate(point, rotY, rotX));
    let normal = normalOf(turned[0], turned[1], turned[2]);
    if (normal.z < 0) normal = { x: -normal.x, y: -normal.y, z: -normal.z };
    quads.push({
      points: turned,
      z: (turned[0].z + turned[1].z + turned[2].z + turned[3].z) / 4,
      color: colorAt(u, v, normal),
    });
  }

  function addRings(quads, rings, segments, colorAt, rotY, rotX) {
    for (let ring = 0; ring < rings.length - 1; ring += 1) {
      for (let step = 0; step < segments; step += 1) {
        const a0 = (step / segments) * Math.PI * 2;
        const a1 = ((step + 1) / segments) * Math.PI * 2;
        const point = (item, angle) => ({
          x: item.x + Math.sin(angle) * item.rx,
          y: item.y,
          z: item.z + Math.cos(angle) * item.rz,
        });
        pushQuad(
          quads,
          [point(rings[ring], a0), point(rings[ring], a1), point(rings[ring + 1], a1), point(rings[ring + 1], a0)],
          colorAt,
          (step + 0.5) / segments,
          (ring + 0.5) / (rings.length - 1),
          rotY,
          rotX
        );
      }
    }
  }

  function addChain(quads, joints, segments, colorAt, rotY, rotX) {
    for (let joint = 0; joint < joints.length - 1; joint += 1) {
      const start = joints[joint];
      const end = joints[joint + 1];
      const frame = basis({ x: end.x - start.x, y: end.y - start.y, z: end.z - start.z });
      for (let step = 0; step < segments; step += 1) {
        const a0 = (step / segments) * Math.PI * 2;
        const a1 = ((step + 1) / segments) * Math.PI * 2;
        const point = (item, angle) => ({
          x: item.x + (Math.cos(angle) * frame.normal.x + Math.sin(angle) * frame.binormal.x) * item.radius,
          y: item.y + (Math.cos(angle) * frame.normal.y + Math.sin(angle) * frame.binormal.y) * item.radius,
          z: item.z + (Math.cos(angle) * frame.normal.z + Math.sin(angle) * frame.binormal.z) * item.radius,
        });
        pushQuad(
          quads,
          [point(start, a0), point(start, a1), point(end, a1), point(end, a0)],
          colorAt,
          (step + 0.5) / segments,
          (joint + 0.5) / (joints.length - 1),
          rotY,
          rotX
        );
      }
    }
  }

  function drawQuad(ctx, quad, view) {
    const points = quad.points.map((point) => project(point, view));
    ctx.beginPath();
    ctx.moveTo(points[0].x, points[0].y);
    for (let index = 1; index < points.length; index += 1) ctx.lineTo(points[index].x, points[index].y);
    ctx.closePath();
    ctx.fillStyle = quad.color;
    ctx.fill();
    ctx.strokeStyle = quad.color;
    ctx.lineWidth = 0.7;
    ctx.stroke();
  }

  function chestAnchor(state, rotY, rotX, view, y, zSign) {
    const rings = torsoRings(state.kind);
    const ring = rings[3];
    const point = rotate({ x: 0, y, z: zSign * (ring.rz + 0.02) }, rotY, rotX);
    const left = rotate({ x: -0.14, y, z: zSign * ring.rz }, rotY, rotX);
    const right = rotate({ x: 0.14, y, z: zSign * ring.rz }, rotY, rotX);
    const facing = rotate({ x: 0, y: 0, z: zSign }, rotY, rotX).z;
    return {
      point: project(point, view),
      left: project(left, view),
      right: project(right, view),
      facing,
    };
  }

  function drawMark(ctx, anchor, text, size, color, font) {
    if (!text || anchor.facing < 0.32) return;
    const width = Math.hypot(anchor.right.x - anchor.left.x, anchor.right.y - anchor.left.y);
    if (width < 20) return;
    let angle = Math.atan2(anchor.right.y - anchor.left.y, anchor.right.x - anchor.left.x);
    if (anchor.right.x < anchor.left.x) angle += Math.PI;
    ctx.save();
    ctx.translate(anchor.point.x, anchor.point.y);
    ctx.rotate(angle);
    ctx.scale(Math.max(0.4, width / 92), 1);
    ctx.fillStyle = color;
    ctx.font = `700 ${size}px ${font || "Oswald, sans-serif"}`;
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(text, 0, 0);
    ctx.restore();
  }

  function drawLogo(ctx, anchor, image, size) {
    if (!image || !image.complete || !image.naturalWidth || anchor.facing < 0.38) return;
    const width = Math.hypot(anchor.right.x - anchor.left.x, anchor.right.y - anchor.left.y);
    let angle = Math.atan2(anchor.right.y - anchor.left.y, anchor.right.x - anchor.left.x);
    if (anchor.right.x < anchor.left.x) angle += Math.PI;
    const draw = Math.max(16, size * (width / 92));
    ctx.save();
    ctx.translate(anchor.point.x - width * 0.38, anchor.point.y - draw * 0.7);
    ctx.rotate(angle);
    ctx.drawImage(image, -draw / 2, -draw / 2, draw, draw);
    ctx.restore();
  }

  function sizeCanvas(canvas) {
    const ratio = Math.min(2, window.devicePixelRatio || 1);
    const width = Math.max(1, Math.round(canvas.clientWidth * ratio));
    const height = Math.max(1, Math.round(canvas.clientHeight * ratio));
    if (canvas.width !== width || canvas.height !== height) {
      canvas.width = width;
      canvas.height = height;
    }
    return ratio;
  }

  function armJoints(side, longSleeve) {
    const joints = [
      { x: side * 0.32, y: 0.78, z: 0.12, radius: 0.078 },
      { x: side * 0.355, y: 0.68, z: 0.14, radius: 0.072 },
      { x: side * 0.37, y: 0.58, z: 0.15, radius: 0.064 },
      { x: side * 0.375, y: 0.48, z: 0.145, radius: 0.056 },
      { x: side * 0.37, y: 0.28, z: 0.13, radius: 0.048 },
      { x: side * 0.36, y: 0.08, z: 0.11, radius: 0.04 },
      { x: side * 0.355, y: -0.02, z: 0.1, radius: 0.036 },
    ];
    if (longSleeve) {
      joints[1].radius = 0.074;
      joints[2].radius = 0.064;
    }
    return joints;
  }

  function draw(canvas, state) {
    if (!canvas) return;
    const ratio = sizeCanvas(canvas);
    const ctx = canvas.getContext("2d");
    if (!ctx) return;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    const width = canvas.clientWidth;
    const height = canvas.clientHeight;
    ctx.clearRect(0, 0, width, height);

    const kind = state.kind || "soccer";
    const view = {
      cx: width / 2,
      cy: height * (kind === "hoodie" || kind === "tracksuit" ? 0.5 : 0.53),
      unit: Math.min(width / 1.42, height / (kind === "hoodie" || state.bottom === "pants" ? 2.7 : 2.45)),
    };
    const rotY = state.rotY || 0;
    const rotX = state.rotX || 0;
    const quads = [];
    const segments = 36;
    const showTop = kind !== "shorts";
    const longSleeve = kind === "tracksuit" || kind === "hoodie";
    const bareArms = kind === "basketball";
    const showBottom = kind !== "hoodie" && kind !== "polo";
    const pants = state.bottom === "pants";

    ctx.fillStyle = "rgba(16, 36, 63, 0.1)";
    ctx.beginPath();
    ctx.ellipse(view.cx, height * 0.92, width * 0.2, 11, 0, 0, Math.PI * 2);
    ctx.fill();

    addChain(
      quads,
      [
        { x: 0, y: 0.98, z: 0, radius: 0.07 },
        { x: 0, y: 1.08, z: 0, radius: 0.074 },
        { x: 0, y: 1.16, z: 0, radius: 0.078 },
      ],
      16,
      (_u, _v, normal) => paint(SKIN, lightAt(normal)),
      rotY,
      rotX
    );

    if (showTop) {
      [-1, 1].forEach((side) => {
        const joints = armJoints(side, longSleeve);
        const skinJoints = bareArms ? joints : joints.slice(longSleeve ? 5 : 3);
        if (skinJoints.length > 1) {
          addChain(quads, skinJoints, 12, (_u, _v, normal) => paint(SKIN, lightAt(normal) * 0.97), rotY, rotX);
        }
      });
    }

    if (showBottom) {
      [-1, 1].forEach((side) => {
        addChain(
          quads,
          [
            { x: side * 0.1, y: -0.34, z: 0, radius: 0.058 },
            { x: side * 0.11, y: pants ? -0.7 : -0.52, z: 0.01, radius: 0.05 },
            { x: side * 0.11, y: pants ? -1.08 : -0.78, z: 0.01, radius: 0.044 },
          ],
          12,
          (_u, _v, normal) => paint(SKIN, lightAt(normal) * 0.95),
          rotY,
          rotX
        );
      });
    }

    if (showBottom) {
      addRings(
        quads,
        [
          { x: 0, y: -0.01, z: 0, rx: 0.25, rz: 0.168 },
          { x: 0, y: -0.12, z: 0.01, rx: 0.262, rz: 0.178 },
          { x: 0, y: -0.22, z: 0, rx: 0.246, rz: 0.168 },
        ],
        segments,
        (u, v, normal) => paint(patternColor(state, "bottom", u, v), lightAt(normal)),
        rotY,
        rotX
      );
      [-1, 1].forEach((side) => {
        const end = pants ? -1.02 : -0.48;
        addChain(
          quads,
          [
            { x: side * 0.11, y: -0.18, z: 0, radius: 0.112 },
            { x: side * 0.12, y: ( -0.18 + end) / 2, z: 0, radius: 0.1 },
            { x: side * 0.12, y: end, z: 0, radius: 0.092 },
          ],
          14,
          (_u, v, normal) => paint(patternColor(state, "bottom", side < 0 ? 0.22 : 0.78, v), lightAt(normal)),
          rotY,
          rotX
        );
      });
      addRings(
        quads,
        [
          { x: 0, y: 0.01, z: 0, rx: 0.258, rz: 0.158 },
          { x: 0, y: -0.05, z: 0, rx: 0.26, rz: 0.16 },
        ],
        segments,
        (_u, _v, normal) => paint(state.bottomColor, lightAt(normal) * 0.92),
        rotY,
        rotX
      );
    }

    if (showTop) {
      const rings = torsoRings(kind).map((ring) => ({ x: 0, z: 0, y: ring.y, rx: ring.rx, rz: ring.rz }));
      addRings(
        quads,
        rings,
        segments,
        (u, v, normal) => paint(patternColor(state, "torso", u, v), lightAt(normal)),
        rotY,
        rotX
      );
      if (!bareArms) {
        [-1, 1].forEach((side) => {
          const joints = armJoints(side, longSleeve);
          const sleeve = longSleeve ? joints.slice(0, 6) : joints.slice(0, 4);
          addChain(
            quads,
            sleeve.map((joint, index) => ({
              ...joint,
              radius: joint.radius + (index === sleeve.length - 1 ? 0.012 : 0.016),
            })),
            14,
            (_u, v, normal) => {
              const cuff = v > 0.78;
              const color = cuff || state.design === "contrast" ? state.trim : state.body;
              return paint(color, lightAt(normal) * (cuff ? 1 : 0.96));
            },
            rotY,
            rotX
          );
        });
      }
      addRings(
        quads,
        [
          { x: 0, y: 1.01, z: 0, rx: 0.128, rz: 0.122 },
          { x: 0, y: 0.94, z: 0.01, rx: 0.155, rz: 0.14 },
        ],
        segments,
        (_u, _v, normal) => paint(state.collar, lightAt(normal)),
        rotY,
        rotX
      );
      if (kind === "hoodie") {
        addRings(
          quads,
          [
            { x: 0, y: 1.18, z: -0.03, rx: 0.12, rz: 0.12 },
            { x: 0, y: 1.06, z: -0.04, rx: 0.17, rz: 0.16 },
            { x: 0, y: 0.94, z: -0.02, rx: 0.16, rz: 0.15 },
          ],
          18,
          (_u, _v, normal) => paint(state.body, lightAt(normal) * 0.94),
          rotY,
          rotX
        );
      }
    }

    quads.sort((a, b) => a.z - b.z);
    quads.forEach((quad) => drawQuad(ctx, quad, view));

    if (showTop) {
      const ink = state.ink || "#ffffff";
      const numberSize = Number(state.numberSize) || 58;
      if (state.showFront) drawMark(ctx, chestAnchor(state, rotY, rotX, view, 0.42, 1), state.number || "10", numberSize, ink, state.font);
      if (state.showBackName) drawMark(ctx, chestAnchor(state, rotY, rotX, view, 0.64, -1), state.team || "SHAK", Math.max(22, numberSize - 24), ink, state.font);
      if (state.showBackNumber) drawMark(ctx, chestAnchor(state, rotY, rotX, view, 0.40, -1), state.number || "10", numberSize + 4, ink, state.font);
      if (state.logo) drawLogo(ctx, chestAnchor(state, rotY, rotX, view, 0.68, 1), state.logo, Number(state.logoSize) || 32);
    }
  }

  window.sgDrawKitBody = draw;
})();
