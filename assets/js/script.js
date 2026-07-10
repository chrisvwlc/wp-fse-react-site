document.addEventListener("DOMContentLoaded", function () {
    // Check if the URL has an anchor (e.g., #section-id)
    if (window.location.hash) {
        // Find the element that matches the anchor
        const target = document.querySelector(window.location.hash);
        if (target) {
            // Add the highlight class
            target.classList.add("highlight");

            // Remove the highlight class after 3 seconds
            setTimeout(() => {
                target.classList.remove("highlight");
            }, 2000);
        }
    }
});