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

const servicesTrack = document.querySelector("#services-track");
const servicesControls = document.querySelector(".services-controls");

if (servicesTrack && servicesControls) {
    const [previous, next] = servicesControls.querySelectorAll("button");
    const position = servicesControls.querySelector('[role="status"]');
    const count = servicesTrack.children.length;
    const currentSlide = () => Math.round(servicesTrack.scrollLeft / servicesTrack.clientWidth);

    function updateServicesControls() {
        const current = currentSlide();
        const label = `${current + 1} / ${count}`;
        if (position.textContent !== label) position.textContent = label;
        previous.setAttribute("aria-disabled", String(current === 0));
        next.setAttribute("aria-disabled", String(current === count - 1));
    }

    function moveService(direction) {
        const target = currentSlide() + direction;
        if (target >= 0 && target < count) {
            servicesTrack.scrollTo({ left: target * servicesTrack.clientWidth });
        }
    }

    servicesTrack.classList.add("is-slider");
    servicesControls.hidden = false;
    previous.addEventListener("click", () => moveService(-1));
    next.addEventListener("click", () => moveService(1));
    servicesTrack.addEventListener("scroll", updateServicesControls, { passive: true });
    window.addEventListener("resize", updateServicesControls);
    updateServicesControls();
}
