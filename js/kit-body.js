(function () {
  const SKIN = "#cbb6a6";

  function rgb(hex) {
    const value = String(hex || "#10243f").replace("#", "");
    if (value.length !== 6) return [16, 36, 63];
    return [parseInt(value.slice(0, 2), 16), parseInt(value.slice(2, 4), 16), parseInt(value.slice(4, 6), 16)];
  }

  function lining(hex) {
    const [red, green, blue] = rgb(hex);
    return `rgb(${Math.round(red * 0.42 + 150)}, ${Math.round(green * 0.42 + 156)}, ${Math.round(blue * 0.42 + 162)})`;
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
        { y: 1.00, rx: 0.15, rz: 0.132 },
        { y: 0.91, rx: 0.255, rz: 0.168 },
        { y: 0.80, rx: 0.325, rz: 0.195 },
        { y: 0.64, rx: 0.31, rz: 0.188 },
        { y: 0.46, rx: 0.278, rz: 0.164 },
        { y: 0.28, rx: 0.248, rz: 0.146 },
        { y: 0.10, rx: 0.256, rz: 0.15 },
        { y: -0.04, rx: 0.276, rz: 0.156 },
      ];
    }
    if (kind === "tracksuit" || kind === "hoodie") {
      return [
        { y: 1.00, rx: 0.152, rz: 0.136 },
        { y: 0.90, rx: 0.30, rz: 0.185 },
        { y: 0.72, rx: 0.36, rz: 0.205 },
        { y: 0.54, rx: 0.335, rz: 0.195 },
        { y: 0.36, rx: 0.30, rz: 0.175 },
        { y: 0.16, rx: 0.275, rz: 0.16 },
        { y: -0.02, rx: 0.285, rz: 0.165 },
        { y: -0.16, rx: 0.30, rz: 0.168 },
      ];
    }
    return [
      { y: 1.00, rx: 0.152, rz: 0.136 },
      { y: 0.92, rx: 0.275, rz: 0.20 },
      { y: 0.82, rx: 0.33, rz: 0.24 },
      { y: 0.72, rx: 0.342, rz: 0.25 },
      { y: 0.58, rx: 0.316, rz: 0.232 },
      { y: 0.42, rx: 0.276, rz: 0.20 },
      { y: 0.26, rx: 0.24, rz: 0.176 },
      { y: 0.10, rx: 0.264, rz: 0.154 },
      { y: -0.04, rx: 0.284, rz: 0.16 },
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

  function addRings(quads, rings, segments, colorAt, rotY, rotX, skip) {
    for (let ring = 0; ring < rings.length - 1; ring += 1) {
      for (let step = 0; step < segments; step += 1) {
        const u = (step + 0.5) / segments;
        const v = (ring + 0.5) / (rings.length - 1);
        if (skip && skip(u, v)) continue;
        const a0 = (step / segments) * Math.PI * 2;
        const a1 = ((step + 1) / segments) * Math.PI * 2;
        const point = (item, angle) => ({
          x: item.x + Math.sin(angle) * item.rx,
          y: item.y - Math.max(0, Math.cos(angle)) * (item.drop || 0),
          z: item.z + Math.cos(angle) * item.rz,
        });
        pushQuad(
          quads,
          [point(rings[ring], a0), point(rings[ring], a1), point(rings[ring + 1], a1), point(rings[ring + 1], a0)],
          colorAt,
          u,
          v,
          rotY,
          rotX
        );
      }
    }
  }

  function normalize(vector) {
    const length = Math.hypot(vector.x, vector.y, vector.z) || 1;
    return { x: vector.x / length, y: vector.y / length, z: vector.z / length };
  }

  function cross(a, b) {
    return {
      x: a.y * b.z - a.z * b.y,
      y: a.z * b.x - a.x * b.z,
      z: a.x * b.y - a.y * b.x,
    };
  }

  function rotateAround(vector, axis, angle) {
    const c = Math.cos(angle);
    const s = Math.sin(angle);
    const dot = vector.x * axis.x + vector.y * axis.y + vector.z * axis.z;
    const spun = cross(axis, vector);
    return {
      x: vector.x * c + spun.x * s + axis.x * dot * (1 - c),
      y: vector.y * c + spun.y * s + axis.y * dot * (1 - c),
      z: vector.z * c + spun.z * s + axis.z * dot * (1 - c),
    };
  }

  function chainFrames(joints) {
    const dirs = joints.map((joint, index) => {
      const prev = joints[Math.max(0, index - 1)];
      const next = joints[Math.min(joints.length - 1, index + 1)];
      return normalize({ x: next.x - prev.x, y: next.y - prev.y, z: next.z - prev.z });
    });
    const frames = [basis(dirs[0])];
    for (let index = 1; index < joints.length; index += 1) {
      const prev = frames[index - 1];
      const dir = dirs[index];
      let axis = cross(prev.dir, dir);
      const axisLen = Math.hypot(axis.x, axis.y, axis.z);
      let normal = prev.normal;
      if (axisLen > 1e-5) {
        axis = { x: axis.x / axisLen, y: axis.y / axisLen, z: axis.z / axisLen };
        const align = Math.max(-1, Math.min(1, prev.dir.x * dir.x + prev.dir.y * dir.y + prev.dir.z * dir.z));
        normal = rotateAround(prev.normal, axis, Math.acos(align));
      }
      const drift = normal.x * dir.x + normal.y * dir.y + normal.z * dir.z;
      normal = normalize({ x: normal.x - dir.x * drift, y: normal.y - dir.y * drift, z: normal.z - dir.z * drift });
      frames.push({ dir, normal, binormal: cross(dir, normal) });
    }
    return frames;
  }

  function addChain(quads, joints, segments, colorAt, rotY, rotX) {
    const frames = chainFrames(joints);
    for (let joint = 0; joint < joints.length - 1; joint += 1) {
      const start = joints[joint];
      const end = joints[joint + 1];
      for (let step = 0; step < segments; step += 1) {
        const a0 = (step / segments) * Math.PI * 2;
        const a1 = ((step + 1) / segments) * Math.PI * 2;
        const point = (item, frame, angle) => ({
          x: item.x + (Math.cos(angle) * frame.normal.x + Math.sin(angle) * frame.binormal.x) * item.radius,
          y: item.y + (Math.cos(angle) * frame.normal.y + Math.sin(angle) * frame.binormal.y) * item.radius,
          z: item.z + (Math.cos(angle) * frame.normal.z + Math.sin(angle) * frame.binormal.z) * item.radius,
        });
        pushQuad(
          quads,
          [point(start, frames[joint], a0), point(start, frames[joint], a1), point(end, frames[joint + 1], a1), point(end, frames[joint + 1], a0)],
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
      { x: side * 0.22, y: 0.86, z: 0.03, radius: 0.112 },
      { x: side * 0.34, y: 0.76, z: 0.045, radius: 0.102 },
      { x: side * 0.42, y: 0.64, z: 0.055, radius: 0.092 },
      { x: side * 0.46, y: 0.52, z: 0.055, radius: 0.084 },
      { x: side * 0.47, y: 0.40, z: 0.05, radius: 0.076 },
      { x: side * 0.46, y: 0.22, z: 0.04, radius: 0.058 },
      { x: side * 0.44, y: 0.04, z: 0.03, radius: 0.046 },
      { x: side * 0.43, y: -0.08, z: 0.02, radius: 0.04 },
    ];
    if (longSleeve) {
      joints[1].radius = 0.09;
      joints[2].radius = 0.08;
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
    const rotX = (state.rotX || 0) + 7;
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
        addChain(
          quads,
          [
            { x: side * 0.11, y: -0.2, z: 0, radius: 0.086 },
            { x: side * 0.12, y: end, z: 0, radius: 0.07 },
          ],
          12,
          (_u, _v, normal) => paint(lining(state.bottomColor), lightAt(normal) * 0.9),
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
      addRings(
        quads,
        rings.map((ring) => ({ ...ring, rx: ring.rx * 0.9, rz: ring.rz * 0.88 })),
        segments,
        (_u, _v, normal) => paint(lining(state.body), lightAt(normal) * 0.86),
        rotY,
        rotX
      );
      addRings(
        quads,
        [
          { x: 0, y: -0.02, z: 0, rx: 0.268, rz: 0.148 },
          { x: 0, y: -0.04, z: 0, rx: 0.246, rz: 0.136 },
        ],
        segments,
        (_u, _v, normal) => paint(lining(state.body), lightAt(normal) * 0.9),
        rotY,
        rotX
      );
      if (!bareArms) {
        [-1, 1].forEach((side) => {
          const joints = armJoints(side, longSleeve);
          const sleeve = longSleeve ? joints : joints.slice(0, 5);
          addChain(
            quads,
            sleeve.map((joint, index) => ({
              ...joint,
              radius: joint.radius + (index === sleeve.length - 1 ? 0.012 : 0.02),
            })),
            16,
            (_u, v, normal) => {
              const cuff = v > 0.78;
              const color = cuff || state.design === "contrast" ? state.trim : state.body;
              return paint(color, lightAt(normal) * (cuff ? 1 : 0.96));
            },
            rotY,
            rotX
          );
          addChain(
            quads,
            sleeve.map((joint) => ({ ...joint, radius: joint.radius * 0.74 })),
            14,
            (_u, _v, normal) => paint(lining(state.body), lightAt(normal) * 0.88),
            rotY,
            rotX
          );
          const cuff = sleeve[sleeve.length - 1];
          const cuffFrame = chainFrames(sleeve)[sleeve.length - 1];
          for (let step = 0; step < 16; step += 1) {
            const a0 = (step / 16) * Math.PI * 2;
            const a1 = ((step + 1) / 16) * Math.PI * 2;
            const mouth = (radius, angle) => ({
              x: cuff.x + (Math.cos(angle) * cuffFrame.normal.x + Math.sin(angle) * cuffFrame.binormal.x) * radius,
              y: cuff.y + (Math.cos(angle) * cuffFrame.normal.y + Math.sin(angle) * cuffFrame.binormal.y) * radius,
              z: cuff.z + (Math.cos(angle) * cuffFrame.normal.z + Math.sin(angle) * cuffFrame.binormal.z) * radius,
            });
            pushQuad(
              quads,
              [mouth(cuff.radius + 0.012, a0), mouth(cuff.radius + 0.012, a1), mouth(cuff.radius * 0.68, a1), mouth(cuff.radius * 0.68, a0)],
              (_u, _v, normal) => paint(lining(state.design === "contrast" ? state.trim : state.body), lightAt(normal) * 0.92),
              (step + 0.5) / 16,
              1,
              rotY,
              rotX
            );
          }
        });
      }
      addRings(
        quads,
        [
          { x: 0, y: 1.056, z: 0, rx: 0.148, rz: 0.13, drop: 0.03 },
          { x: 0, y: 1.008, z: 0.002, rx: 0.174, rz: 0.154, drop: 0.012 },
        ],
        segments,
        (_u, _v, normal) => paint(state.collar, lightAt(normal)),
        rotY,
        rotX
      );
      addRings(
        quads,
        [
          { x: 0, y: 1.054, z: 0, rx: 0.146, rz: 0.128, drop: 0.03 },
          { x: 0, y: 1.048, z: 0, rx: 0.12, rz: 0.106, drop: 0.026 },
        ],
        segments,
        (_u, _v, normal) => paint(state.collar, lightAt(normal) * 0.92),
        rotY,
        rotX
      );
      addRings(
        quads,
        [
          { x: 0, y: 1.046, z: 0, rx: 0.118, rz: 0.104, drop: 0.024 },
          { x: 0, y: 0.94, z: 0, rx: 0.128, rz: 0.112, drop: 0.01 },
        ],
        28,
        (_u, _v, normal) => paint(lining(state.body), lightAt(normal) * 0.78),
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
