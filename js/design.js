const product = document.querySelector("#design-product");
const body = document.querySelector("#design-body");
const trim = document.querySelector("#design-trim");
const bottom = document.querySelector("#design-bottom");
const team = document.querySelector("#design-team");
const number = document.querySelector("#design-number");
const stage = document.querySelector("#kit-stage");
const orbit = document.querySelector("#kit-orbit");
const quote = document.querySelector("#design-quote");
const reset = document.querySelector("#design-reset");
const bottomField = document.querySelector(".bottom-field");
const initialProduct = product ? product.value : "";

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

function contrastInk(hex) {
  const value = String(hex || "").replace("#", "");
  if (value.length !== 6) return "#ffffff";
  const red = parseInt(value.slice(0, 2), 16);
  const green = parseInt(value.slice(2, 4), 16);
  const blue = parseInt(value.slice(4, 6), 16);
  return (red * 299 + green * 587 + blue * 114) / 1000 > 168 ? "#10243f" : "#ffffff";
}

function rebuildDepth() {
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
      slice.removeAttribute("aria-hidden");
      slice.querySelectorAll("[id]").forEach((node) => node.removeAttribute("id"));
      slice.style.transform = `translateZ(${depth}px)`;
      stack.append(slice);
    }
    garment.append(stack);
  });
}

let rotation = null;
if (stage && orbit && window.sgBindRotation) {
  rotation = window.sgBindRotation(stage, orbit, { rotY: 0, rotX: 0, lockX: false });
}

function updatePreview() {
  if (!stage) return;
  stage.dataset.kind = kinds[product.value] || "soccer";
  stage.dataset.bottom = pants.has(product.value) ? "pants" : "shorts";
  stage.style.setProperty("--kit-body", body.value);
  stage.style.setProperty("--kit-trim", trim.value);
  stage.style.setProperty("--kit-bottom", bottom.value);
  stage.style.setProperty("--kit-ink", contrastInk(body.value));
  stage.style.setProperty("--kit-bottom-ink", contrastInk(bottom.value));
  if (bottomField) bottomField.hidden = noBottom.has(product.value);
  const label = team.value || "TEAM";
  const digits = number.value || "00";
  document.querySelector("#front-number").textContent = digits;
  document.querySelector("#back-number").textContent = digits;
  document.querySelector("#back-name").textContent = label;
  const notes = [
    `Product: ${product.options[product.selectedIndex].text}`,
    `Main ${body.value}`,
    `Trim ${trim.value}`,
    `Shorts or pants ${bottom.value}`,
    `Name ${label}`,
    `Number ${digits}`,
  ].join(". ");
  quote.href = `/quote/?product=${encodeURIComponent(product.value)}&notes=${encodeURIComponent(notes)}`;
  rebuildDepth();
}

[product, body, trim, bottom, team, number].forEach((field) => {
  field.addEventListener("input", updatePreview);
});

document.querySelectorAll("[data-color-for]").forEach((group) => {
  group.addEventListener("click", (event) => {
    const button = event.target.closest("button[data-color]");
    if (!button) return;
    const input = document.querySelector("#" + group.dataset.colorFor);
    if (!input) return;
    input.value = button.dataset.color;
    input.dispatchEvent(new Event("input", { bubbles: true }));
  });
});

document.querySelectorAll("[data-kit-view]").forEach((button) => {
  button.addEventListener("click", () => {
    if (!rotation) return;
    const view = button.dataset.kitView;
    if (view === "back") rotation.setRotation(180, 4);
    else if (view === "side") rotation.setRotation(68, 6);
    else rotation.setRotation(0, 0);
  });
});

if (reset) {
  reset.addEventListener("click", () => {
    product.value = initialProduct;
    body.value = "#10243f";
    trim.value = "#e10613";
    bottom.value = "#10243f";
    team.value = "SHAK";
    number.value = "10";
    if (rotation) rotation.setRotation(0, 0);
    updatePreview();
  });
}

updatePreview();
