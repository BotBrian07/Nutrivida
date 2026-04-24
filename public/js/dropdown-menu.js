/**
 * dropdown-menu.js - NutriVida
 * Lógica compartida para los menús desplegables de Secciones y Perfil.
 * Se usa en todas las vistas que tienen navbar con dropdowns.
 */
(function(){
  const btnMap = {
    'menuDropdownMobile': 'menuBtnMobile',
    'menuDropdownDesktop': 'menuBtnDesktop',
    'profileDropdownMobile': 'profileBtnMobile',
    'profileDropdownDesktop': 'profileBtnDesktop',
    'profileDropdown': 'profileBtn'
  };

  function closeAllDropdowns(exceptId = null) {
    document.querySelectorAll('.profile-dropdown.show').forEach(function(m){
      if (m.id !== exceptId) {
        m.classList.remove('show');
        const relatedBtnId = btnMap[m.id];
        const relatedBtn = relatedBtnId ? document.getElementById(relatedBtnId) : null;
        if (relatedBtn) relatedBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  function setupToggle(btnId, dropdownId) {
    const btn = document.getElementById(btnId);
    const menu = document.getElementById(dropdownId);
    if (!btn || !menu) return;

    btn.addEventListener('click', function(e){
      e.preventDefault();
      e.stopPropagation();
      
      const isCurrentlyOpen = menu.classList.contains('show');
      
      // Antes de abrir, cerramos los demás
      if (!isCurrentlyOpen) {
        closeAllDropdowns();
      }
      
      const isOpen = menu.classList.toggle('show');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    menu.addEventListener('click', function(e){
      e.stopPropagation();
    });
  }

  // Menú de secciones
  setupToggle('menuBtnMobile', 'menuDropdownMobile');
  setupToggle('menuBtnDesktop', 'menuDropdownDesktop');

  // Menú de perfil (solo existe en vistas logueadas)
  setupToggle('profileBtnMobile', 'profileDropdownMobile');
  setupToggle('profileBtnDesktop', 'profileDropdownDesktop');
  setupToggle('profileBtn', 'profileDropdown');

  // Cerrar todos los dropdowns al hacer clic fuera
  document.addEventListener('click', function(){
    closeAllDropdowns();
  });


  // Cerrar con Escape
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') {
      closeAllDropdowns();
    }
  });
})();

