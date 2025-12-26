<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Feather Icons -->
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>

  @vite(['resources/css/styles.css', 'resources/js/app.js'])

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
      <div class="d-flex flex-column h-100">

       <!-- Logo -->
<a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center justify-content-center gap-2">
  <i data-feather="home" class="logo-icon"></i>
  <span>Real Estate</span>
</a>


        @if (auth()->user()->role == 'admin')
                    <ul class="nav flex-column flex-grow-1 mt-3">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
              <i data-feather="home"  class="menu-icon"></i> Dashboard
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.properties.index') ? 'active' : '' }}" href="{{ route('admin.properties.index') }}">
              <i data-feather="layers" class="menu-icon"></i> All Properties
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.properties.create') ? 'active' : '' }}" href="{{ route('admin.properties.create') }}">
              <i data-feather="plus-circle" class="menu-icon"></i> Add Property
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link " href="{{ route('admin.inquiries.index') }}">
              <i data-feather="mail" class="menu-icon"></i> Inquiries
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.profile.edit') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
              <i data-feather="user" class="menu-icon"></i> Profile
            </a>
          </li>
        </ul>

        {{-- for user --}}
          @else

           <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
              <i data-feather="home"  class="menu-icon"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
              <i data-feather="user" class="menu-icon"></i> Profile
            </a>
          </li>
        @endif


        <!-- Sign Out at Bottom -->
        <div class="p-3 border-top">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger w-100">Sign Out</button>
          </form>
        </div>

      </div>
    </nav>

    <!-- Top Navbar (Mobile Only) -->
    <header class="navbar navbar-light bg-dark shadow-sm d-md-none sticky-top">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
       <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
      </button>
      <span class="navbar-brand ms-2  text-white"><b>Real Estate</b></span>
    </header>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 main-content">
      @yield('content')
    </main>


  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  feather.replace();
</script>

@stack('scripts')
</body>
</html>