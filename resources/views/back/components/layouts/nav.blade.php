<nav
class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
id="layout-navbar">
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
  <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
    <i class="bx bx-menu bx-md"></i>
  </a>
</div>

<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
  {{-- <!-- Search -->
  <div class="navbar-nav align-items-center">
    <div class="nav-item d-flex align-items-center">
      <i class="bx bx-search bx-md"></i>
      <input
        type="text"
        class="form-control border-0 shadow-none ps-1 ps-sm-2"
        placeholder="Search..."
        aria-label="Search..." />
    </div>
  </div>
  <!-- /Search --> --}}

  <ul class="navbar-nav flex-row align-items-center ms-auto">
    <!-- Place this tag where you want the button to render. -->
    <li class="nav-item lh-1 me-4">
      <a href="#">{{ Auth::user()->first_name .' '. Auth::user()->last_name }}</a
      >
    </li>

    <!-- User -->
    <li class="nav-item navbar-dropdown dropdown-user dropdown">
      <a
        class="nav-link dropdown-toggle hide-arrow p-0"
        href="javascript:void(0);"
        data-bs-toggle="dropdown">
        <div class="avatar avatar-online">
          <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">

        @include('back.components.navbar.user-menu-dropdown-user', ['route' => 'dashboard'])

        {{-- <li>
          <div class="dropdown-divider my-1"></div>
        </li> --}}

        {{-- @include('components.navbar.item-menu-dropdown-user', ['route' => 'dashboard', 'title' => 'Menu 1', 'icon' => 'bx bx-user']) --}}
        {{-- @include('components.navbar.item-menu-dropdown-user', ['route' => 'dashboard', 'title' => 'Menu 1', 'icon' => 'bx bx-cog']) --}}
        {{-- @include('components.navbar.item-menu-dropdown-user', ['route' => 'dashboard', 'title' => 'Menu 1', 'icon' => 'bx bx-credit-card', 'bgCount' => 8]) --}}

       
        <li>
          <div class="dropdown-divider my-1"></div>
        </li>
        @include('back.components.navbar.item-menu-dropdown-user', ['route' => 'logout', 'title' => 'Sair', 'icon' => 'bx bx-power-off'])
      </ul>
    </li>
    <!--/ User -->
  </ul>
</div>
</nav>

<!-- / Navbar --> 