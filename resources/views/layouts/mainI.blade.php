<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Instructor - SENA</title>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/estilosI.css') }}">
  @stack('styles')
</head>
<body>

  <button id="toggleMenuBtn" class="menu-toggle" aria-controls="sidebar" aria-expanded="false" title="Alternar menú lateral">☰</button>

  <aside class="sidebar" id="sidebar">
    <h2 class="sidebar-title">Bienvenido</h2>
    <h2 class="sidebar-title">Instructor</h2>
    <div class="hola"></div>

    <nav aria-label="Menú Principal de la Aplicación">
  <ul id="menu">
    <li class="{{ Request::is('instructor/gestionar-asistencias') ? 'active' : '' }}">
      <a href="{{ route('instructor.gestionarAsistencias') }}" class="menu-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <span>Gestionar Asistencias</span>
      </a>
    </li>

    <li class="{{ Request::is('instructor/consultar-asistencias') ? 'active' : '' }}">
      <a href="{{ route('instructor.consultarAsistencias') }}" class="menu-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <span>Consultar Asistencias</span>
      </a>
    </li>

    <li class="{{ Request::is('instructor/novedades-aprendices') ? 'active' : '' }}">
  <a href="{{ route('instructor.novedadesAprendices') }}" class="menu-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <span>Novedades Aprendices</span>
        <span class="notification-badge" id="novedadesNotificationCount">0</span>
      </a>
    </li>

    <li class="{{ Request::is('instructor/generar-reportes') ? 'active' : '' }}">
      <a href="{{ route('instructor.generarReportes') }}" class="menu-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
          <line x1="16" y1="13" x2="8" y2="13"></line>
          <line x1="16" y1="17" x2="8" y2="17"></line>
          <polyline points="10 9 9 9 8 9"></polyline>
        </svg>
        <span>Generar Reportes</span>
      </a>
    </li>

    <li class="{{ Request::is('instructor/perfil') ? 'active' : '' }}">
      <a href="{{ route('instructor.perfil') }}" class="menu-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <span>Mi Perfil</span>
      </a>
    </li>
  </ul>
</nav>
    
    <div class="sidebar-footer">
      <div class="sidebar-logo">
        <span class="logo-text">secure</span>
        <span class="logo-highlight">Sab</span>
      </div>
    </div>
  </aside>

  <main class="main-content-wrapper">
    <header class="barra-superior">
      <div class="header-right">
        <div class="user-menu" id="userMenuBtn" role="button" aria-haspopup="true" aria-expanded="false">
          <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" alt="Foto de perfil del usuario" class="user-photo" />
          <span class="user-name">JC</span>
        </div>
        <div class="user-dropdown" id="userDropdown">
          <ul role="menu">
            <li role="menuitem" id="logoutBtn">Cerrar Sesión</li>
          </ul>
        </div>
      </div>
    </header>

    <section class="content-sections-container">
            @yield('contentA')
            @yield('contentI')
            @yield('contentC')
            @yield('contentN')

    </section>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="{{ asset('js/logicaI.js') }}"></script>
  @stack('scripts')
</body>
</html>