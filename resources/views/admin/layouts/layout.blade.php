<!DOCTYPE html>
<html lang="fr" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Seigneur N">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="CRM de gestion d'immiration by Norc Tech">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="./images/favicon.png">
    <!-- Page Title  -->
    <title>Salisa | @yield('title')</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{URL::asset('admin/assets/css/dashlite.css?ver=2.9.0')}}">
    <link id="skin-default" rel="stylesheet" href="{{URL::asset('admin/assets/css/theme.css?ver=2.9.0')}}">
     <link rel="stylesheet" href="{{ URL::asset('assets/css/cv.css') }}" type="text/css">
</head>







<body class="nk-body bg-lighter npc-general has-sidebar ">

 <div class="nk-app-root">
    <!-- main @s -->
     <div class="nk-main ">
        <!-- sidebar @s -->
            <div class="nk-sidebar nk-sidebar-fixed is-dark " data-content="sidebarMenu">
                <div class="nk-sidebar-element nk-sidebar-head">
                    <div class="nk-menu-trigger">
                        <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a>
                        <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
                    </div>
                    <div class="nk-sidebar-brand">
                        <a href="{{route('accueil.compte')}}" class="logo-link nk-sidebar-logo" style="width:70%;">
                            {{-- <h2 style="color:white;">DDCID</h2> --}}
                            <img class="logo-light logo-img" src="{{ URL::asset('assets/img/logo1.png') }}" srcset="{{ URL::asset('assets/img/logo1.png') }}" alt="logo">
                            <img class="logo-dark logo-img" src=".{{ URL::asset('assets/img/logo1.png') }}" srcset="{{ URL::asset('assets/img/logo1.png') }}" alt="logo-dark">
                        </a>
                    </div>
                </div>
                <!-- .left Menu -->
                @include('admin.includes.menuleft')
                <!-- .left Menu -->
            </div>

        {{-- @include('includes.menuleft') --}}

       @yield('contenu')

      </div>
        <!-- main @e -->

  </div>

  @include('admin.modals.modal')

  <!-- JavaScript -->
    <script src="{{URL::asset('admin/assets/js/bundle.js?ver=2.9.0')}}"></script>
    <script src="{{URL::asset('admin/assets/js/scripts.js?ver=2.9.0')}}"></script>
    <script src="{{URL::asset('admin/assets/js/charts/gd-default.js?ver=2.9.0')}}"></script>


    <script src="{{URL::asset('admin/assets/js/libs/datatable-btns.js?ver=2.9.0')}}"></script>


</body>

</html>
