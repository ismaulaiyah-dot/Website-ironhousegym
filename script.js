document.addEventListener('DOMContentLoaded', function() {
  // DROPDOWN HOVER
  document.querySelectorAll(".dropdown").forEach(dropdown => {
    const menu = dropdown.querySelector(".dropdown-menu");
    if (!menu) return; // jika tidak ada dropdown-menu, skip

    dropdown.addEventListener("mouseenter", () => {
      menu.style.display = "block";
    });

    dropdown.addEventListener("mouseleave", () => {
      menu.style.display = "none";
    });
  });

  // TAHUN OTOMATIS FOOTER
  const yearEl = document.getElementById("year");
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  // EFEK ANIMASI FOOTER
  const footer = document.querySelector(".footer");
  if (footer) {
    window.addEventListener("load", () => {
      footer.classList.add("show");
    });
  }

  // TOMBOL PELAJARI LEBIH LANJUT
  const learnBtn = document.getElementById("learn-more-btn");
  const infoSection = document.getElementById("bulking-info");

  if (learnBtn && infoSection) {
    learnBtn.addEventListener("click", () => {
      const isHidden = infoSection.classList.contains("hidden");

      if (isHidden) {
        infoSection.classList.remove("hidden");
        setTimeout(() => {
          infoSection.classList.add("show");
          // scroll ke section dengan smooth behavior
          window.scrollTo({
            top: infoSection.offsetTop - 50,
            behavior: "smooth"
          });
        }, 50);
        learnBtn.textContent = "Sembunyikan";
      } else {
        infoSection.classList.remove("show");
        setTimeout(() => {
          infoSection.classList.add("hidden");
        }, 500);
        learnBtn.textContent = "Pelajari Lebih Lanjut";
      }
    });
  }
});
