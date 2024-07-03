let mobileMenu = document.querySelector(".mobile-nav");
let primaryNav = document.querySelector("nav");

mobileMenu.addEventListener("click", function () {
  primaryNav.classList.toggle("toggled");
});
