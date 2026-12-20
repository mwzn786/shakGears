const product = document.querySelector("#design-product");
const body = document.querySelector("#design-body");
const trim = document.querySelector("#design-trim");
const team = document.querySelector("#design-team");
const number = document.querySelector("#design-number");
const previewBody = document.querySelector("#preview-body");
const previewCollar = document.querySelector("#preview-collar");
const previewTeam = document.querySelector("#preview-team");
const previewNumber = document.querySelector("#preview-number");
const quote = document.querySelector("#design-quote");

function updatePreview() {
  if (!previewBody) return;
  previewBody.setAttribute("fill", body.value);
  previewCollar.setAttribute("fill", trim.value);
  previewTeam.textContent = team.value || "TEAM";
  previewNumber.textContent = number.value || "00";
  const notes = `Product: ${product.options[product.selectedIndex].text}. Jersey ${body.value}, trim ${trim.value}, team ${team.value}, number ${number.value}.`;
  quote.href = `/quote/?product=${encodeURIComponent(product.value)}&notes=${encodeURIComponent(notes)}`;
}

[product, body, trim, team, number].forEach((field) => {
  field.addEventListener("input", updatePreview);
});
updatePreview();
