const shades = document.querySelectorAll(".jaam-shade");
const mainImage = document.getElementById("jaam-mainImage");
const shadeCode = document.getElementById("jaam-shadeCode");
const shadeColour = document.getElementById("jaam-shadeColour");

shades.forEach(shade => {
    shade.addEventListener("click", () => {

        // Change image
        const img = shade.getAttribute("data-img");
        mainImage.src = img;

        // Change shade code
        const code = shade.getAttribute("data-code");
        shadeCode.textContent = code;

        // Change shade colour
        const colour = shade.getAttribute("data-colour");
        shadeColour.textContent = colour;

        // Active border
        shades.forEach(s => s.classList.remove("active"));
        shade.classList.add("active");
    });
});