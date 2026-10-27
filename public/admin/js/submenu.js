// ========================================================================= //
// 1. OPEN / CLOSE SUBMENU (Dropdown Toggle)
// ========================================================================= //
document.querySelectorAll(".sidebar-list > li > a").forEach((trigger) => {
    trigger.addEventListener("click", function (e) {
        const submenu = this.parentElement.querySelector(".submenu");

        // ONLY prevent default and toggle if this link actually has a dropdown menu
        if (submenu) {
            e.preventDefault();
            submenu.classList.toggle("open");
        }
    });
});

// ========================================================================= //
// 2. RUN ON PAGE LOAD (Fix active submenu borders on refresh)
// ========================================================================= //
function initActiveSubmenus() {
    const activeSublinks = document.querySelectorAll(".submenu li a.active");

    activeSublinks.forEach(activeSublink => {
        const submenu = activeSublink.closest(".submenu");
        if (!submenu) return;

        // Force parent open
        submenu.classList.add("open");

        // Get ONLY links in THIS submenu
        const siblingLinks = Array.from(submenu.querySelectorAll("a"));
        
        // Find index relative to THIS submenu
        const activeIndex = siblingLinks.indexOf(activeSublink);

        // Add border_left_active to items above it
        for (let i = 0; i < activeIndex; i++) {
            siblingLinks[i].classList.add("border_left_active");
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
// 3. SUBMENU CLICK EVENT (Fix left borders when clicking child links)
// ========================================================================= //
const submenuLinks = document.querySelectorAll(".submenu li a");

submenuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
        const submenu = this.closest(".submenu");
        if (!submenu) return;

        // Remove classes from ALL submenus globally (so only 1 item is active at a time)
        document.querySelectorAll(".submenu li a").forEach((l) => {
            l.classList.remove("active");
            l.classList.remove("border_left_active");
        });

        // Set the clicked item to active
        this.classList.add("active");

        // Get ONLY links in THIS specific submenu
        const siblingLinks = Array.from(submenu.querySelectorAll("a"));
        
        // Find the correct index inside this submenu
        const activeIndex = siblingLinks.indexOf(this);

        // Add border_left_active to previous items in this submenu only
        for (let i = 0; i < activeIndex; i++) {
            siblingLinks[i].classList.add("border_left_active");
        }

        // Ensure this submenu stays open
        submenu.classList.add("open");
    });
});