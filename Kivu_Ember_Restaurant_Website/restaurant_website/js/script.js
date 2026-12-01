document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".nav-toggle");
  const nav = document.querySelector(".main-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(open));
    });
  }

  // Menu search and category filtering work together.
  const search = document.getElementById("menuSearch");
  const filterButtons = document.querySelectorAll(".filter-btn");
  const menuItems = document.querySelectorAll(".menu-item");
  const noResults = document.getElementById("noResults");
  let activeCategory = "all";

  function filterMenu() {
    const term = (search?.value || "").trim().toLowerCase();
    let visible = 0;
    menuItems.forEach(item => {
      const matchesCategory = activeCategory === "all" || item.dataset.category === activeCategory;
      const matchesSearch = item.dataset.name.includes(term) || item.textContent.toLowerCase().includes(term);
      const show = matchesCategory && matchesSearch;
      item.hidden = !show;
      if (show) visible++;
    });
    if (noResults) noResults.hidden = visible !== 0;
  }
  search?.addEventListener("input", filterMenu);
  filterButtons.forEach(button => button.addEventListener("click", () => {
    filterButtons.forEach(b => b.classList.remove("active"));
    button.classList.add("active");
    activeCategory = button.dataset.filter;
    filterMenu();
  }));

  // Client-side validation improves feedback; PHP validates again on the server.
  const reservationForm = document.getElementById("reservationForm");
  reservationForm?.addEventListener("submit", event => {
    const dateInput = reservationForm.querySelector('[name="reservation_date"]');
    if (dateInput && dateInput.value < new Date().toISOString().slice(0, 10)) {
      event.preventDefault();
      alert("Please choose today or a future date.");
      dateInput.focus();
    }
  });
});
