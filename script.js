
 function switchTab(tabId, button) {
    // Hide all sections
    document.querySelectorAll("main").forEach(tab => tab.style.display = "none");

    // Show selected section
    document.getElementById(tabId).style.display = "block";

    // Reset all buttons
    document.querySelectorAll("footer button").forEach(btn => btn.classList.remove("active"));

    // Mark clicked one active
    button.classList.add("active");
  }

  // Optional: Make Home active on load
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelector("footer button").classList.add("active");
  });