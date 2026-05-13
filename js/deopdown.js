document.addEventListener("DOMContentLoaded", () => {
  const dropdowns = Array.from(document.querySelectorAll("li.dropdown"));

  function closeAll(except = null) {
    dropdowns.forEach((d) => {
      if (d !== except) d.classList.remove("open");
    });
  }

  dropdowns.forEach((dropdown) => {
    const toggle = dropdown.querySelector("a.dropdown-toggle, a"); // top-level link
    if (!toggle) return;

    toggle.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      const willOpen = !dropdown.classList.contains("open");
      closeAll(dropdown);
      dropdown.classList.toggle("open", willOpen);
    });
  });

  // Close when clicking anywhere else
  document.addEventListener("click", () => closeAll());

  // Close on ESC
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeAll();
  });
});
