document.addEventListener('DOMContentLoaded', () => {
  // =============================================
  // 1. FUNCIONALIDAD BÁSICA DEL LAYOUT ÚNICAMENTE
  // =============================================

  // --- Elementos del Layout Principal ---
  const toggleMenuBtn = document.getElementById('toggleMenuBtn');
  const sidebar = document.querySelector('.sidebar');
  const body = document.body;
  const userMenuBtn = document.getElementById('userMenuBtn');
  const userDropdown = document.getElementById('userDropdown');

  // Inicia con el menú abierto
  if (sidebar) {
    sidebar.classList.add('active');
    body.classList.remove('menu-closed');
    if (toggleMenuBtn) {
      toggleMenuBtn.setAttribute('aria-expanded', 'true');
    }
  }

  // Toggle del menú hamburguesa (SOLO para móviles)
  if (toggleMenuBtn) {
    toggleMenuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
      body.classList.toggle('menu-closed');
      toggleMenuBtn.setAttribute('aria-expanded', sidebar.classList.contains('active'));
    });
  }

  // Dropdown del usuario (SOLO para el perfil)
  if (userMenuBtn && userDropdown) {
    userMenuBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      userDropdown.classList.toggle('active');
    });

    // Cerrar dropdown al hacer clic fuera - CORREGIDO
    document.addEventListener('click', (event) => {
      if (userDropdown && !userDropdown.contains(event.target) && !userMenuBtn.contains(event.target)) {
        userDropdown.classList.remove('active');
      }
    });
  }

  // =============================================
  // 2. LÓGICA DE TABLAS Y FILTROS (AÑADIDO AQUÍ)
  // =============================================
  
  const rows = document.querySelectorAll('.tabla-consulta tbody tr');

  rows.forEach(row => {
    row.addEventListener('dblclick', function() {
      this.classList.toggle('highlighted-row');
    });
  });

});