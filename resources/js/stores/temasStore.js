import { defineStore } from "pinia";

export const useTemasStore = defineStore("temas", {
    state: () => ({
        temas: [], // Aquí se almacenará el ranking
        darkFavicon: "/media/favicon/flee_dark.png",
        lightFavicon: "/media/favicon/flee_light.png",
    }),
    actions: {
        // Función para actualizar el favicon
        setFavicon(theme) {
            const faviconLink = document.querySelector("link[rel='icon']");
            if (faviconLink) {
                const icon = theme === "dark" ? this.darkFavicon : this.lightFavicon;
                const newIcon = icon + "?v=" + new Date().getTime();  // Agregar un parámetro único
                faviconLink.href = newIcon;
            } else {
                console.error("[ERROR] No se encontró ningún elemento <link rel='icon'>.");
            }
        },
        
        initTheme() {
            if (typeof window !== "undefined" && window.matchMedia) {
                const mediaQuery = window.matchMedia("(prefers-color-scheme: dark)");
                const initialTheme = mediaQuery.matches ? "dark" : "light";
                this.setFavicon(initialTheme);

                // Detectar cambios en el tema de color y actualizar favicon
                mediaQuery.addEventListener("change", (e) => {
                    const newTheme = e.matches ? "dark" : "light";
                    this.setFavicon(newTheme);
                });
            } else {
                console.error("[ERROR] matchMedia no está disponible.");
            }
        }
    },
});
