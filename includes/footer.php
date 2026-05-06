</div> <!-- content -->
</div> <!-- main -->

<script>
/* Sidebar toggle */
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("collapsed");
    updateToggleIcon();
}

function updateToggleIcon() {
    const sidebar = document.getElementById("sidebar");
    const icon = document.getElementById("toggleIcon");

    if (!icon) return;

    icon.className = sidebar.classList.contains("collapsed")
        ? "fa-solid fa-angle-right"
        : "fa-solid fa-angle-left";
}

/* Menu click handling (SPA navigation) */
function bindMenuActions() {
    const menuItems = document.querySelectorAll(".menu-item[data-section]");

    menuItems.forEach((item) => {
        item.addEventListener("click", () => {

            // Active state
            menuItems.forEach(i => i.classList.remove("active"));
            item.classList.add("active");

            const section = item.dataset.section;

            // Call global renderSection (defined in page)
            if (typeof renderSection === "function") {
                renderSection(section);
            }
        });
    });
}

/* Initialize */
document.addEventListener("DOMContentLoaded", () => {
    bindMenuActions();
    updateToggleIcon();
});
</script>

</body>
</html>