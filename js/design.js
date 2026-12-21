const product = document.querySelector("#design-product");
const body = document.querySelector("#design-body");
const trim = document.querySelector("#design-trim");
const collar = document.querySelector("#design-collar");
const bottom = document.querySelector("#design-bottom");
const team = document.querySelector("#design-team");
const number = document.querySelector("#design-number");
const font = document.querySelector("#design-font");
const textColor = document.querySelector("#design-text");
const textSize = document.querySelector("#design-size");
const showFront = document.querySelector("#show-front-number");
const showBackName = document.querySelector("#show-back-name");
const showBackNumber = document.querySelector("#show-back-number");
const logoInput = document.querySelector("#design-logo");
const logoSize = document.querySelector("#design-logo-size");
const logoClear = document.querySelector("#design-logo-clear");
const logoImage = document.querySelector("#kit-logo");
const stage = document.querySelector("#kit-stage");
const orbit = document.querySelector("#kit-orbit");
const kitCanvas = document.querySelector("#kit-body");
let kitRotY = 0;
let kitRotX = 0;
let introFrame = 0;
let logoBitmap = null;
const zoomBox = document.querySelector("#kit-zoom");
const quote = document.querySelector("#design-quote");
const reset = document.querySelector("#design-reset");
const undoButton = document.querySelector("#design-undo");
const saveButton = document.querySelector("#design-save");
const status = document.querySelector("#design-status");
const bottomField = document.querySelector(".bottom-field");
const designer = document.querySelector("#designer");
const productName = document.querySelector("#designer-product-name");
const emptyPreview = document.querySelector("#designer-empty");
const continueDesign = document.querySelector("#design-continue");
const continueDraft = document.querySelector("#design-continue-draft");
const initialProduct = product ? product.value : "";
const draftKey = "shak-design-draft";
let step = designer ? designer.dataset.step || "product" : "product";

const kinds = {
  "soccer-uniforms": "soccer",
  "basketball-uniforms": "basketball",
  "cricket-uniforms": "cricket",
  "baseball-uniforms": "baseball",
  tracksuits: "tracksuit",
  "running-shorts": "shorts",
  hoodies: "hoodie",
  "polo-shirts": "polo",
};

const pants = new Set(["cricket-uniforms", "baseball-uniforms", "tracksuits"]);
const noBottom = new Set(["hoodies", "polo-shirts"]);
const zoneInputs = { body, trim, collar, bottom };

let design = "classic";
let logoData = "";
let logoName = "";
let zoom = window.innerWidth <= 980 ? 0.82 : 1.35;
let customZoom = false;
let activeZone = "body";
let history = [];
let applying = false;

function contrastInk(hex) {
  const value = String(hex || "").replace("#", "");
  if (value.length !== 6) return "#ffffff";
  const red = parseInt(value.slice(0, 2), 16);
  const green = parseInt(value.slice(2, 4), 16);
  const blue = parseInt(value.slice(4, 6), 16);
  return (red * 299 + green * 587 + blue * 114) / 1000 > 168 ? "#10243f" : "#ffffff";
}

function snapshot() {
  return {
    product: product.value,
    design,
    body: body.value,
    trim: trim.value,
    collar: collar.value,
    bottom: bottom.value,
    team: team.value,
    number: number.value,
    font: font.value,
    textColor: textColor.value,
    textSize: textSize.value,
    showFront: showFront.checked,
    showBackName: showBackName.checked,
    showBackNumber: showBackNumber.checked,
    logoData,
    logoName,
    logoSize: logoSize.value,
  };
}

function remember() {
  if (applying) return;
  history.push(snapshot());
  if (history.length > 30) history.shift();
}

function applyState(state) {
  applying = true;
  product.value = state.product;
  design = state.design;
  body.value = state.body;
  trim.value = state.trim;
  collar.value = state.collar;
  bottom.value = state.bottom;
  team.value = state.team;
  number.value = state.number;
  font.value = state.font;
  textColor.value = state.textColor;
  textSize.value = state.textSize;
  showFront.checked = state.showFront;
  showBackName.checked = state.showBackName;
  showBackNumber.checked = state.showBackNumber;
      logoData = state.logoData || "";
      logoName = state.logoName || "";
      logoBitmap = null;
      if (logoData) {
        logoBitmap = new Image();
        logoBitmap.onload = () => drawKit();
        logoBitmap.src = logoData;
      }
      logoSize.value = state.logoSize || "32";
  applying = false;
  updatePreview();
}

function drawKit() {
  if (!kitCanvas || !window.sgDrawKitBody || !stage) return;
  window.sgDrawKitBody(kitCanvas, {
    kind: stage.dataset.kind || "soccer",
    design,
    bottom: stage.dataset.bottom || "shorts",
    body: body.value,
    trim: trim.value,
    collar: collar.value,
    bottomColor: bottom.value,
    ink: textColor.value || contrastInk(body.value),
    font: font.value,
    numberSize: textSize.value,
    logoSize: logoSize.value,
    number: number.value || "10",
    team: team.value || "TEAM",
    showFront: showFront.checked,
    showBackName: showBackName.checked,
    showBackNumber: showBackNumber.checked,
    logo: logoBitmap,
    rotY: kitRotY,
    rotX: kitRotX,
  });
}

function rebuildDepth() {
  if (kitCanvas) return;
  if (!stage) return;
  stage.querySelectorAll(".kit-stack").forEach((stack) => stack.remove());
  stage.querySelectorAll(".garment").forEach((garment) => {
    if (getComputedStyle(garment).display === "none") return;
    const source = garment.querySelector(".face.front .kit-svg");
    if (!source) return;
    const stack = document.createElement("div");
    stack.className = "kit-stack";
    stack.setAttribute("aria-hidden", "true");
    for (let depth = -10; depth <= 10; depth += 2) {
      const slice = source.cloneNode(true);
      slice.querySelectorAll("[id]").forEach((node) => node.removeAttribute("id"));
      slice.style.transform = `translateZ(${depth}px)`;
      stack.append(slice);
    }
    garment.append(stack);
  });
}

let rotation = null;
if (stage && orbit && window.sgBindRotation) {
  rotation = window.sgBindRotation(stage, orbit, {
    rotY: 0,
    rotX: 0,
    lockX: false,
    transform: false,
    dragY: 0.42,
    dragX: -0.16,
    minX: -26,
    maxX: 26,
    onRotate(nextY, nextX) {
      kitRotY = nextY;
      kitRotX = nextX;
      drawKit();
    },
  });
  stage.addEventListener("pointerdown", () => {
    if (introFrame) cancelAnimationFrame(introFrame);
    introFrame = 0;
  });
}

function playIntroTurn() {
  if (!rotation || !stage || stage.hidden) return;
  if (introFrame) cancelAnimationFrame(introFrame);
  const started = performance.now();
  const from = -70;
  rotation.setRotation(from, 0);
  function step(now) {
    const t = Math.min(1, (now - started) / 1600);
    const eased = 1 - Math.pow(1 - t, 3);
    rotation.setRotation(from * (1 - eased), 0);
    introFrame = t < 1 ? requestAnimationFrame(step) : 0;
  }
  introFrame = requestAnimationFrame(step);
}

function showStatus(message) {
  if (!status) return;
  status.hidden = false;
  status.textContent = message;
}

function setStep(next) {
  step = next;
  if (designer) designer.dataset.step = next;
  document.querySelectorAll(".designer-step").forEach((panel) => {
    panel.hidden = panel.dataset.step !== next;
  });
  document.querySelectorAll("[data-step-label]").forEach((label) => {
    label.classList.toggle("active", label.dataset.stepLabel === next);
    label.classList.toggle("done", ["product", "design", "customize"].indexOf(label.dataset.stepLabel) < ["product", "design", "customize"].indexOf(next));
  });
  const ready = Boolean(product && product.value);
  if (emptyPreview) emptyPreview.hidden = ready;
  if (stage) stage.hidden = !ready;
  document.querySelectorAll(".designer-tools").forEach((tools) => {
    tools.hidden = !ready;
  });
  if (productName) {
    productName.textContent = ready ? product.options[product.selectedIndex].text : "Choose a product to begin.";
  }
  document.querySelectorAll(".product-choice").forEach((button) => {
    button.classList.toggle("active", button.dataset.product === product.value);
  });
  const actions = document.querySelector(".designer-actions");
  if (actions) actions.hidden = next !== "customize";
}

function updatePreview() {
  if (!stage || !product) return;
  if (!product.value) {
    setStep(step);
    return;
  }
  stage.dataset.kind = kinds[product.value] || "soccer";
  stage.dataset.bottom = pants.has(product.value) ? "pants" : "shorts";
  stage.dataset.design = design;
  stage.style.setProperty("--kit-body", body.value);
  stage.style.setProperty("--kit-trim", trim.value);
  stage.style.setProperty("--kit-collar", collar.value);
  stage.style.setProperty("--kit-bottom", bottom.value);
  stage.style.setProperty("--kit-ink", textColor.value || contrastInk(body.value));
  stage.style.setProperty("--kit-font", font.value);
  stage.style.setProperty("--kit-number-size", textSize.value + "px");
  stage.style.setProperty("--kit-logo-size", logoSize.value + "px");
  if (zoomBox) zoomBox.style.transform = `scale(${zoom})`;
  if (bottomField) bottomField.hidden = noBottom.has(product.value);
  const label = team.value || "TEAM";
  const digits = number.value || "00";
  const frontNumber = document.querySelector("#front-number");
  const backNumber = document.querySelector("#back-number");
  const backName = document.querySelector("#back-name");
  frontNumber.textContent = digits;
  backNumber.textContent = digits;
  backName.textContent = label;
  frontNumber.hidden = !showFront.checked || stage.dataset.kind === "shorts";
  backName.hidden = !showBackName.checked || stage.dataset.kind === "shorts";
  backNumber.hidden = !showBackNumber.checked || stage.dataset.kind === "shorts";
  if (logoImage) {
    if (logoData && stage.dataset.kind !== "shorts") {
      logoImage.hidden = false;
      logoImage.src = logoData;
    } else {
      logoImage.hidden = true;
      logoImage.removeAttribute("src");
    }
  }
  document.querySelector("#swatch-body").style.background = body.value;
  document.querySelector("#swatch-trim").style.background = trim.value;
  document.querySelector("#swatch-collar").style.background = collar.value;
  document.querySelector("#swatch-bottom").style.background = bottom.value;
  document.querySelectorAll(".design-choice[data-design]").forEach((button) => {
    button.classList.toggle("active", button.dataset.design === design);
  });
  const notes = [
    `Product: ${product.options[product.selectedIndex].text}`,
    `Design ${design}`,
    `Main ${body.value}`,
    `Second ${trim.value}`,
    `Collar ${collar.value}`,
    ...(noBottom.has(product.value) ? [] : [`Shorts or pants ${bottom.value}`]),
    `Name ${label}`,
    `Number ${digits}`,
    `Font ${font.options[font.selectedIndex].text}`,
    logoName ? `Logo ${logoName}. Attach the logo file on the quote form.` : "No logo selected",
  ].join(". ");
  quote.href = `/quote/?product=${encodeURIComponent(product.value)}&notes=${encodeURIComponent(notes)}`;
  rebuildDepth();
  drawKit();
}

document.querySelectorAll("[data-tab]").forEach((button) => {
  button.addEventListener("click", () => {
    document.querySelectorAll("[data-tab]").forEach((tab) => {
      const on = tab === button;
      tab.classList.toggle("active", on);
      tab.setAttribute("aria-selected", on ? "true" : "false");
    });
    document.querySelectorAll("[data-pane]").forEach((pane) => {
      pane.hidden = pane.dataset.pane !== button.dataset.tab;
    });
  });
});

document.querySelectorAll("[data-product]").forEach((button) => {
  button.addEventListener("click", () => {
    remember();
    product.value = button.dataset.product;
    setStep("design");
    updatePreview();
    playIntroTurn();
  });
});

document.querySelectorAll(".design-choice[data-design]").forEach((button) => {
  button.addEventListener("click", () => {
    remember();
    design = button.dataset.design;
    updatePreview();
  });
});

if (continueDesign) {
  continueDesign.addEventListener("click", () => {
    if (!product.value) return;
    setStep("customize");
  });
}

document.querySelectorAll("[data-goto]").forEach((button) => {
  button.addEventListener("click", () => {
    setStep(button.dataset.goto);
  });
});

document.querySelectorAll("[data-zone]").forEach((button) => {
  button.addEventListener("click", () => {
    activeZone = button.dataset.zone;
    document.querySelectorAll("[data-zone]").forEach((zone) => zone.classList.toggle("active", zone === button));
  });
});

document.querySelectorAll("[data-palette]").forEach((button) => {
  button.addEventListener("click", () => {
    const input = zoneInputs[activeZone];
    if (!input) return;
    remember();
    input.value = button.dataset.palette;
    updatePreview();
  });
});

document.querySelectorAll("[data-text-color]").forEach((button) => {
  button.addEventListener("click", () => {
    remember();
    textColor.value = button.dataset.textColor;
    updatePreview();
  });
});

[product, team, number, font, textSize, showFront, showBackName, showBackNumber, logoSize].forEach((field) => {
  field.addEventListener("input", () => {
    remember();
    updatePreview();
  });
});

if (logoInput) {
  logoInput.addEventListener("change", () => {
    const file = logoInput.files && logoInput.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
      remember();
      logoData = String(reader.result || "");
      logoName = file.name;
      logoBitmap = new Image();
      logoBitmap.onload = () => drawKit();
      logoBitmap.src = logoData;
      updatePreview();
    };
    reader.readAsDataURL(file);
  });
}

if (logoClear) {
  logoClear.addEventListener("click", () => {
    remember();
    logoData = "";
    logoName = "";
    logoBitmap = null;
    if (logoInput) logoInput.value = "";
    updatePreview();
  });
}

document.querySelectorAll("[data-zoom]").forEach((button) => {
  button.addEventListener("click", () => {
    customZoom = true;
    zoom = button.dataset.zoom === "in" ? Math.min(1.8, zoom + 0.15) : Math.max(0.7, zoom - 0.15);
    updatePreview();
  });
});

document.querySelectorAll("[data-rotate]").forEach((button) => {
  button.addEventListener("click", () => {
    if (!rotation || !rotation.getRotation) return;
    const current = rotation.getRotation();
    rotation.setRotation(current.rotY + Number(button.dataset.rotate), current.rotX);
  });
});

document.querySelectorAll("[data-kit-view]").forEach((button) => {
  button.addEventListener("click", () => {
    if (!rotation) return;
    rotation.setRotation(0, 0);
    zoom = window.innerWidth <= 980 ? 0.82 : 1.35;
    customZoom = false;
    updatePreview();
  });
});

window.addEventListener("resize", () => {
  if (!customZoom) {
    zoom = window.innerWidth <= 980 ? 0.82 : 1.35;
    if (zoomBox) zoomBox.style.transform = `scale(${zoom})`;
  }
  drawKit();
});

if (undoButton) {
  undoButton.addEventListener("click", () => {
    const previous = history.pop();
    if (!previous) {
      showStatus("Nothing to undo.");
      return;
    }
    applyState(previous);
    showStatus("Last change undone.");
  });
}

if (saveButton) {
  saveButton.addEventListener("click", () => {
    localStorage.setItem(draftKey, JSON.stringify(snapshot()));
    showStatus("Draft saved in this browser.");
  });
}

if (reset) {
  reset.addEventListener("click", () => {
    remember();
    applyState({
      product: "",
      design: "classic",
      body: "#10243f",
      trim: "#e10613",
      collar: "#e10613",
      bottom: "#10243f",
      team: "SHAK",
      number: "10",
      font: "Oswald, sans-serif",
      textColor: "#ffffff",
      textSize: "58",
      showFront: true,
      showBackName: true,
      showBackNumber: true,
      logoData: "",
      logoName: "",
      logoSize: "32",
    });
    if (rotation) rotation.setRotation(0, 0);
    zoom = window.innerWidth <= 980 ? 0.82 : 1.35;
    customZoom = false;
    updatePreview();
    setStep("product");
    showStatus("Designer reset.");
  });
}

if (continueDraft) {
  continueDraft.addEventListener("click", () => {
    try {
      const saved = JSON.parse(localStorage.getItem(draftKey) || "null");
      if (!saved || !saved.product) return;
      applyState(saved);
      setStep("customize");
      showStatus("Saved draft restored.");
    } catch (error) {
      showStatus("The saved draft could not be opened.");
    }
  });
  try {
    const saved = JSON.parse(localStorage.getItem(draftKey) || "null");
    continueDraft.hidden = !(saved && saved.product);
  } catch (error) {
    continueDraft.hidden = true;
  }
}

setStep(step);
updatePreview();
if (product && product.value) playIntroTurn();
