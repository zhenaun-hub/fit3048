document.addEventListener("DOMContentLoaded", function () {
    const url = new URL(window.location.href);
    const search = url.searchParams.get("search");
    const filter = url.searchParams.get("filter");
    const sort = url.searchParams.get("sort");

    if (search || (filter && filter !== "All") || sort) {
        const accordion = document.getElementById("stockAccordion");
        if (accordion) {
            accordion.style.display = "none";
        }
    }
});
