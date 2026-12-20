const card = document.querySelector(".jersey-card");

if (card && window.matchMedia("(pointer: fine)").matches) {
  const reset = () => {
    card.style.transform = "rotateX(0deg) rotateY(0deg)";
  };

  card.addEventListener("pointermove", (event) => {
    const bounds = card.getBoundingClientRect();
    const x = (event.clientX - bounds.left) / bounds.width - 0.5;
    const y = (event.clientY - bounds.top) / bounds.height - 0.5;
    card.style.transform = `rotateX(${(-y * 14).toFixed(2)}deg) rotateY(${(x * 16).toFixed(2)}deg)`;
  });

  card.addEventListener("pointerleave", reset);
}
