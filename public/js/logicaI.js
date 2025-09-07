document.addEventListener('DOMContentLoaded', () => {
  // --- Elementos del Layout Principal ---
  const toggleMenuBtn = document.getElementById('toggleMenuBtn');
  const sidebar = document.querySelector('.sidebar');
  const body = document.body;
  const userMenuBtn = document.getElementById('userMenuBtn');
  const userDropdown = document.getElementById('userDropdown');
  const logoutBtn = document.getElementById('logoutBtn');

  // =============================================
  // 1. FUNCIONALIDAD BÁSICA (MENÚ, PERFIL, ETC.)
  // =============================================

  // Inicia con el menú abierto
  if (sidebar) {
    sidebar.classList.add('active');
    body.classList.remove('menu-closed');
    toggleMenuBtn.setAttribute('aria-expanded', 'true');
  }

  // Toggle del menú hamburguesa
  if (toggleMenuBtn) {
    toggleMenuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
      body.classList.toggle('menu-closed');
      toggleMenuBtn.setAttribute('aria-expanded', sidebar.classList.contains('active'));
    });
  }

  // Dropdown del usuario
  if (userMenuBtn) {
    userMenuBtn.addEventListener('click', (event) => {
      event.stopPropagation();
      userDropdown.classList.toggle('active');
    });
  }

  // Cerrar dropdown al hacer clic fuera
  document.addEventListener('click', (event) => {
    if (userDropdown && !userDropdown.contains(event.target) && !userMenuBtn.contains(event.target)) {
      userDropdown.classList.remove('active');
    }
  });

  // Cerrar sesión
  if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      // Aquí irá la lógica de logout de Laravel
      console.log('Cerrar sesión');
    });
  }

  // Navegación entre secciones
  const mainMenuItems = document.querySelectorAll('#menu > li[data-section]');
  mainMenuItems.forEach(item => {
    item.addEventListener('click', () => {
      mainMenuItems.forEach(li => li.classList.remove('active'));
      item.classList.add('active');
      showSection(item.dataset.section + '-section');
      
      if (window.innerWidth <= 968) {
        sidebar.classList.remove('active');
        body.classList.add('menu-closed');
      }
    });
  });

  // =============================================
  // 2. FUNCIONALIDAD DE FILTRADO DE FICHAS (Básica)
  // =============================================

  function filtrarFichas() {
    const inputFicha = document.getElementById('input-ficha');
    const selectJornada = document.getElementById('select-jornada');
    const fichasCards = document.querySelectorAll('.ficha-card');
    
    if (!inputFicha || !selectJornada) return;

    const valorFicha = inputFicha.value.toLowerCase();
    const valorJornada = selectJornada.value;

    fichasCards.forEach(card => {
      const textoFicha = card.querySelector('h3').textContent.toLowerCase();
      const textoJornada = card.querySelector('p:last-child').textContent.split(': ')[1];
      
      const coincideFicha = textoFicha.includes(valorFicha);
      const coincideJornada = valorJornada === "" || textoJornada === valorJornada;

      card.style.display = (coincideFicha && coincideJornada) ? 'flex' : 'none';
    });
  }

  // Eventos para los filtros
  const inputFicha = document.getElementById('input-ficha');
  const selectJornada = document.getElementById('select-jornada');
  
  if (inputFicha && selectJornada) {
    inputFicha.addEventListener('input', filtrarFichas);
    selectJornada.addEventListener('change', filtrarFichas);
  }

  // =============================================
  // 3. FUNCIONALIDAD DE TABLA DE ASISTENCIA
  // =============================================

  function asignarEventosFichas() {
    const fichas = document.querySelectorAll('.ficha-card');
    
    fichas.forEach(ficha => {
      ficha.addEventListener('click', function() {
        const titulo = this.querySelector('h3');
        if (!titulo) return;
        
        const numeroFicha = titulo.textContent.replace('Ficha ', '').trim();
        mostrarTablaAsistencia(numeroFicha);
      });
    });
  }

  function mostrarTablaAsistencia(numeroFicha) {
    // Ocultar elementos
    document.getElementById('filtros-fichas').classList.add('hidden');
    document.getElementById('fichas-grid').classList.add('hidden');
    
    // Mostrar tabla
    document.getElementById('tabla-container').classList.add('visible');
    document.getElementById('ficha-seleccionada').textContent = numeroFicha;
    
    // Configurar fecha actual por defecto
    const fechaInput = document.getElementById('fecha-asistencia');
    const hoy = new Date();
    fechaInput.valueAsDate = hoy;
  }

  // Botón Volver
  const btnVolver = document.getElementById('btn-volver');
  if (btnVolver) {
    btnVolver.addEventListener('click', () => {
      document.getElementById('filtros-fichas').classList.remove('hidden');
      document.getElementById('fichas-grid').classList.remove('hidden');
      document.getElementById('tabla-container').classList.remove('visible');
    });
  }

  // =============================================
  // 4. FUNCIONALIDAD DE CONSULTA DE ASISTENCIAS
  // =============================================

  const modoFecha = document.getElementById('modo-fecha');
  const contenedorRango = document.getElementById('contenedor-rango');
  const contenedorFin = document.getElementById('contenedor-fin');
  const contenedorDia = document.getElementById('contenedor-dia');

  if (modoFecha && contenedorRango && contenedorFin && contenedorDia) {
    modoFecha.addEventListener('change', function() {
      if (this.value === 'rango') {
        contenedorRango.style.display = 'block';
        contenedorFin.style.display = 'block';
        contenedorDia.style.display = 'none';
      } else {
        contenedorRango.style.display = 'none';
        contenedorFin.style.display = 'none';
        contenedorDia.style.display = 'block';
      }
    });
  }

  // =============================================
  // FUNCIONES AUXILIARES
  // =============================================

  function showSection(sectionId) {
    document.querySelectorAll('.content-section').forEach(section => {
      section.classList.remove('active-section');
      section.style.display = 'none';
    });
    
    const activeSection = document.getElementById(sectionId);
    if (activeSection) {
      activeSection.classList.add('active-section');
      activeSection.style.display = 'block';
    }
  }

  // =============================================
  // INICIALIZACIÓN
  // =============================================
  
  // Mostrar sección inicial
  showSection('gestionar-asistencias-section');
  
  // Activar item del menú inicial
  const gestionarAsistenciasItem = document.querySelector('li[data-section="gestionar-asistencias"]');
  if (gestionarAsistenciasItem) {
    gestionarAsistenciasItem.classList.add('active');
  }

  // Asignar eventos a las fichas
  asignarEventosFichas();

  // Configurar filtro de aprendices
  const filtroNombre = document.getElementById('filtro-nombre');
  if (filtroNombre) {
    filtroNombre.addEventListener('input', function() {
      const textoBusqueda = this.value.toLowerCase();
      const filas = document.querySelectorAll('#tabla-body tr');

      filas.forEach(fila => {
        const nombre = fila.cells[1].textContent.toLowerCase();
        const documento = fila.cells[0].textContent.toLowerCase();
        const debeMostrar = nombre.includes(textoBusqueda) || documento.includes(textoBusqueda);
        
        fila.style.display = debeMostrar ? '' : 'none';
      });
    });
  }
});