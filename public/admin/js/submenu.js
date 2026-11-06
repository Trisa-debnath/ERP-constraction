// ========================================================================= //
// 1. OPEN / CLOSE SUBMENU (Dropdown Toggle)
// ========================================================================= //
document.querySelectorAll(".sidebar-list > li > a").forEach((trigger) => {
    trigger.addEventListener("click", function (e) {
        const parentLi = this.parentElement;
        const submenu = parentLi.querySelector(".submenu");

        // ONLY prevent default and toggle if this link actually has a dropdown menu
        if (submenu) {
            e.preventDefault();
            const isOpen = submenu.classList.toggle("open");
            parentLi.classList.toggle("dropdown-open", isOpen);
            const chevron = this.querySelector(".dropdown-chevron");
            if (chevron) {
                chevron.classList.toggle("rotate-180", isOpen);
            }
        }
    });
});

// ========================================================================= //
// 2. RUN ON PAGE LOAD (Fix active submenu & chevron on refresh)
// ========================================================================= //
function initActiveSubmenus() {
    const activeSublinks = document.querySelectorAll(".submenu li a.active");

    activeSublinks.forEach(activeSublink => {
        const submenu = activeSublink.closest(".submenu");
        if (!submenu) return;

        // Force parent open
        submenu.classList.add("open");
        const parentLi = submenu.closest("li");
        if (parentLi) {
            parentLi.classList.add("dropdown-open");
            const chevron = parentLi.querySelector(".dropdown-chevron");
            if (chevron) {
                chevron.classList.add("rotate-180");
            }
        }
    });
}

// Run on load
document.addEventListener("DOMContentLoaded", initActiveSubmenus);
// Fallback if script loads late
if (document.readyState === "complete" || document.readyState === "interactive") {
    setTimeout(initActiveSubmenus, 1);
}

// ========================================================================= //
// 3. SUBMENU CLICK EVENT
// ========================================================================= //
const submenuLinks = document.querySelectorAll(".submenu li a");

submenuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
        const submenu = this.closest(".submenu");
        if (!submenu) return;

        // Remove active class from ALL submenus
        document.querySelectorAll(".submenu li a").forEach((l) => {
            l.classList.remove("active");
        });

        // Set the clicked item to active
        this.classList.add("active");

        // Ensure this submenu stays open
        submenu.classList.add("open");
        const parentLi = submenu.closest("li");
        if (parentLi) {
            parentLi.classList.add("dropdown-open");
            const chevron = parentLi.querySelector(".dropdown-chevron");
            if (chevron) {
                chevron.classList.add("rotate-180");
            }
        }
    });
});
