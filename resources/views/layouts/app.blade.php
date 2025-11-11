<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="en">

<head>
  <base href="{{ url('/') }}">

  <title>@yield('title', config('app.name'))</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="J Angga Wijaya | YoPrint | Laravel Coding Project">
  <meta name="keywords" content="J Angga Wijaya, YoPrint, Laravel Coding Project">
  <meta name="author" content="J Angga Wijaya">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="index, follow">
  <meta name="googlebot" content="index, follow">
  <meta name="google" content="notranslate">
  <meta charset="utf-8" />
  <meta content="follow, index" name="robots" />
  <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport" />
  <link href="https://www.yoprint.com/icon.svg?1ab47b06b54323c1" rel="apple-touch-icon" sizes="180x180" />
  <link href="https://www.yoprint.com/icon.svg?1ab47b06b54323c1" rel="icon" sizes="32x32" type="image/png" />
  <link href="https://www.yoprint.com/icon.svg?1ab47b06b54323c1" rel="icon" sizes="16x16" type="image/png" />
  <link href="https://www.yoprint.com/icon.svg?1ab47b06b54323c1" rel="shortcut icon" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="{{ asset('assets/vendors/apexcharts/apexcharts.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="antialiased flex h-full text-base text-foreground bg-background [--header-height:78px]">
  <!-- Theme Mode Script -->
  <script>
    const defaultThemeMode = 'light'; // light|dark|system
    let themeMode;

    if (document.documentElement) {
      if (localStorage.getItem('kt-theme')) {
        themeMode = localStorage.getItem('kt-theme');
      } else if (
        document.documentElement.hasAttribute('data-kt-theme-mode')
      ) {
        themeMode =
          document.documentElement.getAttribute('data-kt-theme-mode');
      } else {
        themeMode = defaultThemeMode;
      }

      if (themeMode === 'system') {
        themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches
          ? 'dark'
          : 'light';
      }

      document.documentElement.classList.add(themeMode);
    }
  </script>

  <!-- Page Content Wrapper -->
  <div class="flex grow flex-col in-data-kt-[sticky-header=on]:pt-(--header-height)">
    <!-- Header -->
    <header class="flex items-center transition-[height] shrink-0 bg-background h-(--header-height)"
      data-kt-sticky="true"
      data-kt-sticky-class="transition-[height] fixed z-10 top-0 left-0 right-0 shadow-xs backdrop-blur-md bg-background/70 border border-border"
      data-kt-sticky-name="header" data-kt-sticky-offset="100px" id="header">
      <div class="kt-container-fixed flex lg:justify-between items-center gap-2.5">
        <!-- Logo -->
        <div class="flex items-center gap-1 lg:w-[400px] grow lg:grow-0">
          <button class="kt-btn kt-btn-icon kt-btn-ghost -ms-2.5 lg:hidden" data-kt-drawer-toggle="#navbar">
            <i class="ki-filled ki-menu"></i>
          </button>
          <div class="flex items-center gap-2">

            <h3 class="text-mono text-lg font-medium hidden md:block">J Angga Wijaya</h3>
          </div>
        </div>
        <!-- End of Logo -->

        <!-- Topbar -->
        <div class="flex items-center gap-2 lg:gap-3.5 lg:w-[400px] justify-end">
          <div class="flex items-center gap-2 me-0.5"></div>
        </div>
      </div>
    </header>
    <!-- End of Header -->
    <!-- Navbar -->
    <div
      class="bg-muted hidden lg:flex lg:items-stretch border-y border-input lg:mb-10 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
      data-kt-drawer="true"
      data-kt-drawer-class="kt-drawer kt-drawer-start fixed z-10 top-0 bottom-0 w-full me-5 max-w-[250px] p-5 lg:p-0 overflow-auto"
      id="navbar">
      <div class="kt-container-fixed lg:flex lg:flex-wrap lg:justify-between lg:items-center gap-2 px-0 lg:px-7.5">
        <div class="kt-menu items-stretch flex-col lg:flex-row gap-5 lg:gap-7.5 grow lg:grow-0" data-kt-menu="true"
          id="mega_menu">
          @foreach($menuItems ?? [] as $item)
            <div class="kt-menu-item {{ $item['isActive'] ? 'active' : '' }}">
              <a class="kt-menu-link lg:py-3.5 border-b border-b-transparent kt-menu-item-active:border-b-mono text-foreground kt-menu-item-hover:text-mono kt-menu-item-active:text-mono kt-menu-item-here:border-b-mono kt-menu-item-here:text-mono"
                href="{{ $item['url'] }}">
                @if(isset($item['icon']))
                  <i class="{{ $item['icon'] }} me-2"></i>
                @endif
                <span class="kt-menu-title font-medium text-foreground text-sm">{{ $item['title'] }}</span>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
    <!-- End of Navbar -->

    <!-- Content -->
    <div class="container-fixed w-full flex px-0">
      <main class="flex flex-col grow" id="content" role="content">
        <div class="kt-container-fixed">
          <!-- Your Content Goes Here -->
          @yield('content') <!-- This is where the page content will be injected -->
        </div>
      </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="kt-container-fixed">
        <div class="flex flex-col md:flex-row justify-center md:justify-between items-center gap-3 py-5">
          <div class="flex order-2 md:order-1 gap-2 font-normal text-sm">
            <span class="text-muted-foreground">2025©</span>
            <a class="text-secondary-foreground hover:text-primary" href="https://www.yoprint.com">YoPrint - Laravel
              Coding Project.</a>
          </div>

        </div>
      </div>
    </footer>
  </div>
  <!-- Scripts -->
  <script src="{{ asset('assets/js/core.bundle.js') }}"></script>
  <script src="{{ asset('assets/vendors/ktui/ktui.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/js/widgets/general.js') }}"></script><!-- Include DataTables -->


  <!-- End of Scripts -->

</body>

</html>