document.addEventListener('DOMContentLoaded', () => {
    // --- Selectores de elementos del layout principal ---
    const toggleMenuBtn = document.getElementById('toggleMenuBtn');
    const sidebar = document.querySelector('.sidebar');
    const body = document.body;
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    const logoutBtn = document.getElementById('logoutBtn');

    // Inicia con el menú abierto
    if (sidebar) {
        sidebar.classList.add('active');
        body.classList.remove('menu-closed');
        toggleMenuBtn.setAttribute('aria-expanded', 'true');
    }

    // --- Selectores para la sección de Radicar Solicitud ---
    const selectMotivo = document.getElementById('descripcionSolicitud');
    const otrasJustificacionesGroup = document.getElementById('otrasJustificacionesGroup');
    const otrasJustificacionesInput = document.getElementById('otrasJustificaciones');
    const competenciaJustificacionInput = document.getElementById('competenciaJustificacion');

    // ** Lógica para mostrar la primera sección de contenido por defecto **
    // Esto asegura que la página no se vea en blanco al cargar.
    const firstContentSection = document.querySelector('.content-section');
    if (firstContentSection) {
        firstContentSection.classList.add('active-section');
    }

    // Función que muestra un campo de texto extra si la opción "Otras" es seleccionada
    function mostrarOtrasJustificaciones() {
        if (selectMotivo && otrasJustificacionesGroup && otrasJustificacionesInput) {
            if (selectMotivo.value === 'Otras') {
                otrasJustificacionesGroup.style.display = 'block';
                otrasJustificacionesInput.setAttribute('required', 'true');
            } else {
                otrasJustificacionesGroup.style.display = 'none';
                otrasJustificacionesInput.removeAttribute('required');
                otrasJustificacionesInput.value = '';
            }
        }
    }

    // Listener para el cambio en el select
    if (selectMotivo) {
        selectMotivo.addEventListener('change', mostrarOtrasJustificaciones);
    }

    // Configuración del botón de toggle del menú
    if (toggleMenuBtn) {
        toggleMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            body.classList.toggle('menu-closed');
            // Actualiza el atributo aria-expanded para accesibilidad
            toggleMenuBtn.setAttribute('aria-expanded', sidebar.classList.contains('active'));
        });
    }

    // Menú de usuario (dropdown)
    if (userMenuBtn) {
        userMenuBtn.addEventListener('click', (event) => {
            event.stopPropagation(); // Evita que el clic se propague al documento y cierre el menú inmediatamente
            userDropdown.classList.toggle('active');
        });
    }

    // Cerrar el dropdown del usuario si se hace clic fuera
    document.addEventListener('click', (event) => {
        if (userDropdown && !userDropdown.contains(event.target) && !userMenuBtn.contains(event.target)) {
            userDropdown.classList.remove('active');
        }
    });

    // Lógica de cerrar sesión
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            // Para evitar errores en este entorno, solo se mostrará un mensaje en la consola.
            console.log('Funcionalidad de Logout pendiente de implementar en el backend');
        });
    }

    // Inicializar Select2 en el campo de competencia para selección múltiple
    if (typeof $ !== 'undefined' && $.fn.select2 && $(competenciaJustificacionInput).length) {
        $(competenciaJustificacionInput).select2({
            placeholder: "Seleccione una o más competencias",
            allowClear: true
        });
    }
});
