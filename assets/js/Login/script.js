const bgImages = Array.from(document.querySelectorAll('[id^="bg-image"]'));
let current = 0;
function nextBg() {
  bgImages.forEach((img, i) => img.classList.toggle("d-none", i !== current));
  current = (current + 1) % bgImages.length;
  setTimeout(nextBg, 4000);
}
nextBg();
document.querySelectorAll(".needs-validation").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
      const err = document.getElementById("Labelerror");
      if (err) err.remove();
    }
    form.classList.add("was-validated");
  });
});
function uppercase(el) {
  el.value = el.value.toUpperCase();
}
