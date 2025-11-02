document.addEventListener("DOMContentLoaded", function () {
    // Smooth scrolling
    const links = document.querySelectorAll('a[href^="#"]');
    for (let link of links) {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
          target.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      });
    }
  
    // Accordion toggle
    document.querySelectorAll(".accordion-header").forEach(header => {
      header.addEventListener("click", () => {
        const item = header.parentElement;
        const content = header.nextElementSibling;
    
        document.querySelectorAll(".accordion-item").forEach(i => {
          if (i !== item) {
            i.classList.remove("open");
            i.querySelector(".accordion-content").classList.remove("open");
          }
        });
    
        item.classList.toggle("open");
        content.classList.toggle("open");
      });
    });    
    
  
    // Scroll to top button logic
    const scrollBtn = document.getElementById("scrollTopBtn");
    if (scrollBtn) {
      window.addEventListener("scroll", () => {
        if (window.scrollY > 400) {
          scrollBtn.style.display = "block";
        } else {
          scrollBtn.style.display = "none";
        }
      });
  
      scrollBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    }
  });

  const revealElements = document.querySelectorAll('.reveal');

  function revealOnScroll() {
    revealElements.forEach(el => {
      const rect = el.getBoundingClientRect().top;
      const windowHeight = window.innerHeight - 80;
      if (rect < windowHeight) {
        el.classList.add('visible');
      }
    });
  }
  
  document.addEventListener('scroll', revealOnScroll);
  revealOnScroll(); // вызвать сразу при загрузке
  