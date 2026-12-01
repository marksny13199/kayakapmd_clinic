$(function () {
    $("#hide-sidebar").on("click", function () {
        // Detailed Comment: Keep the new aria-expanded state in sync with the sidebar's visible/hidden state
        const $toggle = $(this);
        const sidebar = $("#admin_sidebar");
        const isExpanded = $toggle.attr("aria-expanded") === "true";

        $toggle.attr("aria-expanded", isExpanded ? "false" : "true");

        if (sidebar.hasClass("d-flex")) {
            sidebar.removeClass("d-flex").addClass("d-none");
        } else {
            sidebar.removeClass("d-none").addClass("d-flex");
        }
    });
});