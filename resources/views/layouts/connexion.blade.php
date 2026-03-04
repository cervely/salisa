<!DOCTYPE html>
<html lang="fr" class="h-100">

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

  <title>Salisa - @yield('title')</title>
  <!-- favicon -->
  <link rel="shortcut icon" href="{{URL::asset('assets/img/icone.png')}}" type="image/x-icon" />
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

  <!-- js for Brwoser -->
  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body class="signup_full">

  {{-- section contenu --}}
  @yield('contenu')



  {{-- section js --}}
  @include('includes.js')


</body>

</html>
