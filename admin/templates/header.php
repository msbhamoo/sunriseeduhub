<?php
// Add dark mode toggle button
echo '<button class="mdc-icon-button material-icons" id="dark-mode-toggle" title="Toggle Dark Mode">dark_mode</button>';

// Add dark mode script
echo '<script>
    const darkModeToggle = document.getElementById("dark-mode-toggle");
    const body = document.body;

    // Check for dark mode preference in localStorage
    if (localStorage.getItem("dark-mode") === "enabled") {
        body.classList.add("dark-mode");
    }

    // Toggle dark mode
    darkModeToggle.addEventListener("click", () => {
        body.classList.toggle("dark-mode");
        if (body.classList.contains("dark-mode")) {
            localStorage.setItem("dark-mode", "enabled");
        } else {
            localStorage.setItem("dark-mode", "disabled");
        }
    });
</script>';