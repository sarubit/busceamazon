import './bootstrap';
import 'flowbite';

document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("header>nav.fixed");
    const main = document.querySelector("main#main");

    if (header && main) {
        const adjustMainPadding = () => main.style.paddingTop = `${header?.offsetHeight}px`;

        adjustMainPadding();
        window.addEventListener("resize", adjustMainPadding);
    }
});