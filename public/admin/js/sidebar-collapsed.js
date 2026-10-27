//============ sidebar collapsed ============//
const toggleBtn = document.querySelector(".sidebar-toggle-btn");
const sidebar = document.querySelector(".rs-sidebar-wrapper");
const closeBtn = document.querySelector(".sidebar_close_icon");
const backdrop = document.querySelector(".backdrop");

if (!sidebar || !backdrop || !toggleBtn || !closeBtn) {
    // Nothing to initialize on layouts/pages without sidebar controls.
} else {
    // ===== Load saved state ===== //
    function loadSidebarState() {
        const isCollapsed =
            localStorage.getItem("sidebar-collapsed") === "true";
        const isActive = localStorage.getItem("sidebar-active") === "true";

        // restore scroll position
        const scrollTop = localStorage.getItem("sidebar-scroll");
        if (scrollTop) {
            sidebar.scrollTop = parseInt(scrollTop);
        }

        if (window.innerWidth < 992) {
            if (isActive) {
                sidebar.classList.add("active");
                backdrop.classList.add("active");
            }
        } else {
            document.body.classList.remove("sidebar-collapsed");
            if (isCollapsed) {
                document.body.classList.add("sidebar-collapsed");
            }
        }
    }

    // ===== Save state ===== //
    function saveState() {
        localStorage.setItem(
            "sidebar-collapsed",
            document.body.classList.contains("sidebar-collapsed"),
        );
        localStorage.setItem(
            "sidebar-active",
            sidebar.classList.contains("active"),
        );

        //  save scroll position
        localStorage.setItem("sidebar-scroll", sidebar.scrollTop);
    }

    //  scroll save on scroll
    sidebar.addEventListener("scroll", () => {
        localStorage.setItem("sidebar-scroll", sidebar.scrollTop);
    });

    // ===== Auto behavior on resize/load ===== //
    function handleResponsiveSidebar() {
        if (window.innerWidth < 992) {
            document.body.classList.add("sidebar-collapsed");
            sidebar.classList.remove("active");
            backdrop.classList.remove("active");
        } else {
            sidebar.classList.remove("active");
            backdrop.classList.remove("active");
        }
    }

    // immediate init
    handleResponsiveSidebar();
    loadSidebarState();

    // window resize //
    window.addEventListener("resize", handleResponsiveSidebar);

    // ===== Toggle button click ===== //
    toggleBtn.addEventListener("click", () => {
        if (window.innerWidth < 992) {
            sidebar.classList.toggle("active");
            backdrop.classList.toggle("active");
        } else {
            document.body.classList.toggle("sidebar-collapsed");
        }

        saveState();
    });

    // ===== Close icon click ===== //
    closeBtn.addEventListener("click", () => {
        sidebar.classList.remove("active");
        backdrop.classList.remove("active");

        saveState();
    });

    // ===== Backdrop click ===== //
    backdrop.addEventListener("click", () => {
        sidebar.classList.remove("active");
        backdrop.classList.remove("active");

        saveState();
    });
}
