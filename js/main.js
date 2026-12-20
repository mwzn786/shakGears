const toggle = document.querySelector(".nav-toggle");
const nav = document.querySelector(".site-nav");

if (toggle && nav) {
  toggle.addEventListener("click", () => {
    const open = nav.classList.toggle("open");
    toggle.setAttribute("aria-expanded", String(open));
  });
}

const canTilt =
  window.matchMedia("(pointer: fine)").matches &&
  !window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (canTilt) {
  document.querySelectorAll(".card, .hero-card, .panel:not(.product-panel), .step").forEach((element) => {
    element.classList.add("tilt");

    element.addEventListener("pointermove", (event) => {
      const bounds = element.getBoundingClientRect();
      const x = (event.clientX - bounds.left) / bounds.width - 0.5;
      const y = (event.clientY - bounds.top) / bounds.height - 0.5;
      element.style.transform = `perspective(900px) rotateX(${(-y * 10).toFixed(2)}deg) rotateY(${(x * 12).toFixed(2)}deg) translateY(-4px)`;
    });

    element.addEventListener("pointerleave", () => {
      element.style.transform = "";
    });
  });
}

const form = document.querySelector("[data-quote-form]");
const result = document.querySelector("[data-quote-result]");

if (form && result) {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const data = new FormData(form);
    const required = ["name", "organization", "email", "product", "country"];
    const missing = required.filter((field) => !String(data.get(field) || "").trim());

    if (missing.length) {
      result.hidden = false;
      result.textContent = "Please complete your name, organization, email, country, and product.";
      return;
    }

    const summary = [
      `Name: ${data.get("name")}`,
      `Organization: ${data.get("organization")}`,
      `Role: ${data.get("role") || "Not specified"}`,
      `Email: ${data.get("email")}`,
      `Country: ${data.get("country")}`,
      `Product: ${data.get("product")}`,
      `Quantity: ${data.get("quantity") || "Not specified"}`,
      `Colors or notes: ${data.get("notes") || "None"}`,
    ].join("\n");

    result.hidden = false;
    result.innerHTML = "";
    const heading = document.createElement("strong");
    heading.textContent = "Quote request prepared.";
    const note = document.createElement("p");
    note.textContent =
      "A business inbox is not connected to this form yet, so the request was not emailed. Copy this summary and keep it until Shak Gears contact details are added.";
    const pre = document.createElement("pre");
    pre.textContent = summary;
    result.append(heading, note, pre);
  });
}
