<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.4.0
* @link https://tabler.io
* Copyright 2018-2025 The Tabler Authors
* Copyright 2018-2025 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Dashboard - Tabler - Premium and Open Source dashboard template with responsive and high quality UI.</title>
    <!-- BEGIN PAGE LEVEL STYLES -->
    <link href="/assets/libs/jsvectormap/dist/jsvectormap.css?1756745708" rel="stylesheet" />
    <!-- END PAGE LEVEL STYLES -->
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="/assets/css/tabler.css?1756745708" rel="stylesheet" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <!-- BEGIN PLUGINS STYLES -->
    <link href="/assets/css/tabler-flags.css?1756745708" rel="stylesheet" />
    <link href="/assets/css/tabler-socials.css?1756745708" rel="stylesheet" />
    <link href="/assets/css/tabler-payments.css?1756745708" rel="stylesheet" />
    <link href="/assets/css/tabler-vendors.css?1756745708" rel="stylesheet" />
    <link href="/assets/css/tabler-marketing.css?1756745708" rel="stylesheet" />
    <link href="/assets/css/tabler-themes.css?1756745708" rel="stylesheet" />
    {{-- <link rel="stylesheet" href="/assets/css/style.css"> --}}
    <link rel="stylesheet" href="/assets/libs/webix.css">
    <link rel="stylesheet" href="/assets/libs/webix.min.css">
    <!-- END PLUGINS STYLES -->
    <!-- BEGIN DEMO STYLES -->
    {{-- <link href="./preview/css/demo.css?1756745708" rel="stylesheet" /> --}}
    <!-- END DEMO STYLES -->
    <!-- BEGIN CUSTOM FONT -->
    <style>
      @import url("https://rsms.me/inter/inter.css");
    </style>
    <!-- END CUSTOM FONT -->
  </head>
  <body class="layout-fluid">
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="/assets/js/tabler-theme.min.js?1756745708"></script>
    <!-- END GLOBAL THEME SCRIPT -->
    <div class="page">

      <!--  BEGIN SIDEBAR  -->
        @include('layouts.sidebar')
      <!--  END SIDEBAR  -->

      <div class="page-wrapper">

        <!-- BEGIN PAGE HEADER -->
        @include('layouts.header')
        <!-- END PAGE HEADER -->

        <!-- BEGIN PAGE BODY -->
        <div class="page-body">
          <div class="container-xl">
            @yield('content')
          </div>
        </div>
        <!-- END PAGE BODY -->

        <!--  BEGIN FOOTER  -->
        <footer class="footer footer-transparent d-print-none">
         @include('layouts.footer')
        </footer>
        <!--  END FOOTER  -->

      </div>
    </div>

    <!-- BEGIN PAGE LIBRARIES -->
    <script src="/assets/libs/apexcharts/dist/apexcharts.min.js?1756745708" defer></script>
    <script src="/assets/libs/jsvectormap/dist/jsvectormap.min.js?1756745708" defer></script>
    <script src="/assets/libs/jsvectormap/dist/maps/world.js?1756745708" defer></script>
    <script src="/assets/libs/jsvectormap/dist/maps/world-merc.js?1756745708" defer></script>
    <!-- END PAGE LIBRARIES -->
    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="/assets/libs/jquery-3.7.1.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="/assets/js/tabler.min.js?1756745708" defer></script>
    <script src="/assets/libs/underscore.js"></script>
    {{-- <script src="/assets/libs/backbone.js"></script> --}}
    {{-- <script src="/assets/libs/webix.min.js"></script> --}}
    <script src="/assets/libs/webix.js"></script>

  </body>
</html>
