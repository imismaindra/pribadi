const root = document.documentElement;
const theme = document.querySelector("#themeToggle");
const menu = document.querySelector("#menuToggle");
const navigation = document.querySelector("#navigation");

function setupPortfolio() {
    if (!theme || !menu || !navigation) return;

    function syncTheme() {
        const dark = root.classList.contains("dark");
        theme.setAttribute("aria-pressed", String(dark));
        document.querySelector('meta[name="theme-color"]').content = dark ? "#131416" : "#fcf9f4";
    }

    theme.hidden = false;
    syncTheme();
    theme.addEventListener("click", () => {
        const dark = root.classList.toggle("dark");
        syncTheme();
        try {
            localStorage.setItem("portfolio-theme", dark ? "dark" : "light");
        } catch {
            // The toggle still works when storage is unavailable.
        }
    });

    function setMenu(open) {
        menu.setAttribute("aria-expanded", String(open));
        navigation.classList.toggle("open", open);
    }

    menu.hidden = false;
    root.classList.add("menu-ready");
    menu.addEventListener("click", () => setMenu(!navigation.classList.contains("open")));
    navigation.addEventListener("click", () => setMenu(false));
    document.addEventListener("click", event => {
        if (!event.target.closest("nav")) setMenu(false);
    });
    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && navigation.classList.contains("open")) {
            setMenu(false);
            menu.focus();
        }
    });
}

setupPortfolio();
