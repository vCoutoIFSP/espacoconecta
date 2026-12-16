document.addEventListener("DOMContentLoaded", () => {
  // Menu mobile acessível
  const toggleBtn = document.querySelector(".menu-toggle");
  const navLinks = document.querySelector(".nav-links");

  if (toggleBtn && navLinks) {
    toggleBtn.addEventListener("click", () => {
      const aberto = navLinks.classList.toggle("aberta");
      toggleBtn.setAttribute("aria-expanded", String(aberto));
    });

    navLinks.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        navLinks.classList.remove("aberta");
        toggleBtn.setAttribute("aria-expanded", "false");
      });
    });
  }

  // Animação suave ao rolar a página
  const elementos = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && elementos.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visivel");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    elementos.forEach((el) => observer.observe(el));
  } else {
    elementos.forEach((el) => el.classList.add("visivel"));
  }
});
