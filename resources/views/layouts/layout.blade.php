<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Salisa la plateforme qui transforme vos CV en un clique" />
  <meta name="keywords"
    content="Norc Tech Group" />
  <meta name="author" content="Norc Tech | Seigneur N" />

  <title>Salisa - @yield('title') </title>
  <!-- favicon -->
  <link rel="shortcut icon" href="{{URL::asset('assets/img/icone.png')}}" type="image/x-icon" />
    {{-- font awesome --}}
  {{-- <link rel="stylesheet" href="{{ URL::asset('assets/css/font-awesome.min.css') }}" type="text/css" /> --}}
  <!-- Bootstrap 4.5 -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}" type="text/css" />
  <!-- animate -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/animate.css') }}" type="text/css" />
  <!-- Swiper -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/swiper.min.css') }}" />
  <!-- aos -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/aos.css') }}" type="text/css" />
  <!-- icons -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/icons.css') }}" type="text/css" />
  <!-- main css -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/main.css') }}" type="text/css" />
  <!-- normalize -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/normalize.css') }}" type="text/css" />

  {{-- style Css personnel --}}
  <link rel="stylesheet" href="{{ URL::asset('assets/css/style.css') }}" type="text/css" />


  <!-- js for Brwoser -->
  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
  <div id="wrapper">
      <div id="content">
      <!-- Start header -->

        {{-- section header --}}
        @include('includes.header')


        {{-- secction contenu de la page --}}
          @yield('contenu')

        {{-- section footer --}}

        @include('includes.footer')

        <!-- Video Modal -->
        <div class="modal mdll_video fade" id="mdllVideo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
          aria-hidden="true">
          <!-- Close -->
          <button type="button" class="close bbt_close ripple_circle" data-dismiss="modal" aria-label="Close">
            <i class="tio clear"></i>
          </button>
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                  <iframe class="embed-responsive-item" src="" id="video" allowscriptaccess="always"
                    allow="autoplay"></iframe>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Back to top with progress indicator-->
        <div class="prgoress_indicator">
          <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
          </svg>
        </div>



        <!-- Start Section Loader -->
        {{-- <section class="loading_overlay">
          <div class="loader_logo">
            <img class="logo" src="{{ URL::asset('assets/img/logo1.png') }}" />
          </div>
        </section> --}}
    <!-- End. Loader -->

    </div>
    <!-- [id] content -->

  </div>
  <!-- End. wrapper -->


  {{-- section js --}}
  @include('includes.js')

</body>

</html>
