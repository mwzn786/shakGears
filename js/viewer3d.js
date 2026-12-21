(function () {
  function clamp(value, min, max) {
    return Math.max(min, Math.min(max, value));
  }

  function bindRotation(stage, target, options) {
    let dragging = false;
    let moved = false;
    let startX = 0;
    let startY = 0;
    let rotY = options.rotY || 0;
    let rotX = options.rotX || 0;
    let baseY = 0;
    let baseX = 0;

    function apply() {
      if (options.transform !== false) {
        target.style.transform = `rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg)`;
      }
      stage.dataset.rotY = String(Math.round(rotY));
      const facing = ((rotY % 360) + 360) % 360;
      stage.dataset.facing = (facing > 50 && facing < 130) || (facing > 230 && facing < 310) ? "side" : "flat";
      stage.style.setProperty("--tilt", String(Math.abs(Math.sin((rotY * Math.PI) / 180)).toFixed(3)));
      if (options.onRotate) options.onRotate(rotY, rotX);
    }

    function setRotation(nextY, nextX) {
      rotY = nextY;
      rotX = nextX == null ? rotX : nextX;
      apply();
    }

    stage.sgSetRotation = setRotation;
    stage.tabIndex = stage.tabIndex || 0;

    stage.addEventListener("pointerdown", (event) => {
      if (event.button != null && event.button !== 0) return;
      dragging = true;
      moved = false;
      startX = event.clientX;
      startY = event.clientY;
      baseY = rotY;
      baseX = rotX;
      stage.setPointerCapture(event.pointerId);
      stage.classList.add("dragging");
    });

    stage.addEventListener("pointermove", (event) => {
      if (!dragging) return;
      const dx = event.clientX - startX;
      const dy = event.clientY - startY;
      if (Math.hypot(dx, dy) > 6) moved = true;
      if (!moved) return;
      event.preventDefault();
      rotY = baseY + dx * (options.dragY == null ? 0.55 : options.dragY);
      if (options.maxY) rotY = clamp(rotY, -options.maxY, options.maxY);
      rotX = options.lockX ? 0 : clamp(baseX - dy * (options.dragX == null ? 0.22 : options.dragX), options.minX == null ? -18 : options.minX, options.maxX == null ? 18 : options.maxX);
      apply();
    });

    function endDrag() {
      dragging = false;
      stage.classList.remove("dragging");
    }

    stage.addEventListener("pointerup", endDrag);
    stage.addEventListener("pointercancel", endDrag);
    stage.addEventListener("click", (event) => {
      if (!moved) return;
      event.preventDefault();
      event.stopPropagation();
      moved = false;
    }, true);

    stage.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") {
        rotY -= 12;
        if (options.maxY) rotY = clamp(rotY, -options.maxY, options.maxY);
        apply();
        event.preventDefault();
      } else if (event.key === "ArrowRight") {
        rotY += 12;
        if (options.maxY) rotY = clamp(rotY, -options.maxY, options.maxY);
        apply();
        event.preventDefault();
      } else if (event.key === "ArrowUp") {
        rotX = clamp(rotX + 6, options.minX == null ? -18 : options.minX, options.maxX == null ? 18 : options.maxX);
        apply();
        event.preventDefault();
      } else if (event.key === "ArrowDown") {
        rotX = clamp(rotX - 6, options.minX == null ? -18 : options.minX, options.maxX == null ? 18 : options.maxX);
        apply();
        event.preventDefault();
      }
    });

    apply();
    return {
      setRotation,
      getRotation() {
        return { rotY, rotX };
      },
    };
  }

  function measureCard(card, img) {
    const width = img.offsetWidth;
    const height = img.offsetHeight;
    if (!width || !height) return;
    card.style.setProperty("--spin-w", width + "px");
    card.style.setProperty("--spin-h", height + "px");
  }

  function edgeColor(img) {
    try {
      const canvas = document.createElement("canvas");
      canvas.width = 8;
      canvas.height = 8;
      const context = canvas.getContext("2d");
      if (!context) return "#c5ced8";
      context.drawImage(img, 0, 0, 8, 8);
      const pixel = context.getImageData(1, 1, 1, 1).data;
      return `rgb(${Math.round(pixel[0] * 0.72)}, ${Math.round(pixel[1] * 0.72)}, ${Math.round(pixel[2] * 0.72)})`;
    } catch (error) {
      return "#c5ced8";
    }
  }

  document.querySelectorAll("img.spin-image").forEach((img) => {
    if (img.closest(".spin-stage")) return;
    const link = img.closest("a");
    const stage = document.createElement("div");
    stage.className = "spin-stage";
    const card = document.createElement("div");
    card.className = "spin-card";
    const back = img.cloneNode(true);
    back.classList.add("spin-back");
    back.removeAttribute("id");
    back.setAttribute("aria-hidden", "true");
    back.alt = "";
    img.draggable = false;
    back.draggable = false;
    ["left", "right", "top", "bottom"].forEach((side) => {
      const edge = document.createElement("span");
      edge.className = "spin-edge spin-edge-" + side;
      edge.setAttribute("aria-hidden", "true");
      card.append(edge);
    });
    stage.addEventListener("dragstart", (event) => event.preventDefault());
    if (link) {
      link.draggable = false;
      link.addEventListener("dragstart", (event) => event.preventDefault());
    }

    img.replaceWith(stage);
    card.prepend(img, back);
    const shadow = document.createElement("span");
    shadow.className = "spin-shadow";
    shadow.setAttribute("aria-hidden", "true");
    const hint = document.createElement("small");
    hint.className = "spin-hint";
    hint.textContent = "Drag to rotate";
    stage.append(card, shadow, hint);

    const fit = () => {
      measureCard(card, img);
      card.style.setProperty("--spin-edge", edgeColor(img));
    };
    if (img.complete) fit();
    else img.addEventListener("load", fit, { once: true });
    window.addEventListener("resize", fit);
    bindRotation(stage, card, { rotY: 0, rotX: 0, maxY: 58 });
  });

  window.sgBindRotation = bindRotation;
})();
