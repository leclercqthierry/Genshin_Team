/**
 * Initialise les aperçus d'image pour tous les champs de type "file" sur la page.
 *
 * Ce script attend que le DOM soit entièrement chargé, puis :
 * - Sélectionne tous les éléments `<input type="file">`
 * - Crée dynamiquement un conteneur d'aperçu avec une image
 * - Affiche l'image sélectionnée si elle est de type image
 * - Cache l'aperçu si le fichier n'est pas une image
 */
document.addEventListener("DOMContentLoaded", () => {
    // Sélectionne tous les inputs file de la page
    document.querySelectorAll('input[type="file"]').forEach((input) => {
        // Crée un élément pour l'aperçu si besoin
        let preview = document.createElement("div");
        preview.style.display = "none";
        preview.style.width = "100%";

        let img = document.createElement("img");
        img.style.maxWidth = "120px";
        img.style.marginBottom = "8px";
        img.className = "js-image-preview";

        preview.appendChild(img);
        input.parentNode.insertBefore(preview, input);

        input.addEventListener("change", function () {
            const file = this.files && this.files[0];
            if (file && file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    preview.style.display = "flex";
                    preview.style.justifyContent = "center";
                };
                reader.readAsDataURL(file);
            } else {
                img.src = "";
                preview.style.display = "none";
            }
        });
    });
});
