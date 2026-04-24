/**
 * pagina-inicio.js - NutriVida
 * Funciones específicas de Inicio.php e Index.php:
 * AOS, navbar scroll, smooth scroll, tarjetas diseñadores, formulario contacto.
 */

// ==========================================
// INICIALIZACIÓN DE AOS (Animaciones al scroll)
// ==========================================
if (typeof AOS !== 'undefined') {
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    mirror: false
  });
}

// ==========================================
// NAVBAR SCROLL EFFECT
// ==========================================
const navbar = document.querySelector('.navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  });
}

// ==========================================
// SMOOTH SCROLL PARA ENLACES INTERNOS
// ==========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const targetId = this.getAttribute('href');
    if (targetId === '#' || targetId === '') return;

    const targetSection = document.querySelector(targetId);
    if (targetSection) {
      e.preventDefault();
      window.scrollTo({
        top: targetSection.offsetTop - 70,
        behavior: 'smooth'
      });
    }
  });
});

// ==========================================
// FORMULARIO DE CONTACTO
// ==========================================
const contactForm = document.getElementById('contact-form');
if (contactForm) {
  contactForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const name = document.getElementById('name').value;
    if (typeof NV !== 'undefined') {
      NV.success(`Gracias ${name}! Tu mensaje ha sido recibido y te contactaremos pronto.`);
    } else {
      alert(`Gracias ${name}! Tu mensaje ha sido recibido y te contactaremos pronto.`);
    }
    contactForm.reset();
  });
}

// ==========================================
// TARJETAS DE DISEÑADORES (hover effect)
// ==========================================
document.addEventListener('DOMContentLoaded', function () {
  const designerCards = document.querySelectorAll('.designer-card');
  designerCards.forEach(card => {
    const overlay = card.querySelector('.card-img-overlay');
    if (!overlay) return;

    card.addEventListener('mouseenter', function () {
      overlay.classList.remove('opacity-0');
      overlay.classList.add('opacity-100');
    });

    card.addEventListener('mouseleave', function () {
      overlay.classList.remove('opacity-100');
      overlay.classList.add('opacity-0');
    });
  });

  // ==========================================
  // LÓGICA DE CONTACTO Y WHATSAPP (POPUP)
  // ==========================================
  const contactBtn = document.getElementById("contact");
  if (contactBtn) {
    contactBtn.onclick = function () {
      document.getElementById("recuadro").style.display = "flex";
      document.getElementById("msg").style.display = "block";
    };
  }

  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      const form = e.target;
      const data = new FormData(form);

      try {
        const response = await fetch("https://formspree.io/f/mldzlbpb", {
          method: "POST",
          body: data,
          headers: { "Accept": "application/json" }
        });
        if (response.ok) {
          form.reset();
          if (typeof NV !== 'undefined') {
            NV.success('¡Mensaje enviado correctamente!');
          } else {
            alert('¡Mensaje enviado correctamente!');
          }
          setTimeout(() => {
            cerrarMsg();
          }, 2500);
        } else {
          if (typeof NV !== 'undefined') {
            NV.error('Error al enviar. Intenta de nuevo.');
          } else {
            alert('Error al enviar. Intenta de nuevo.');
          }
        }
      } catch (error) {
        if (typeof NV !== 'undefined') {
          NV.error('Error de conexión.');
        } else {
          alert('Error de conexión.');
        }
      }
    });
  }
});

function cerrarMsg() {
  const recuadro = document.getElementById("recuadro");
  const msg = document.getElementById("msg");
  if (recuadro) recuadro.style.display = "none";
  if (msg) msg.style.display = "none";
}
