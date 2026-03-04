<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ URL::asset('assets/css/cv.css') }}" type="text/css">
    <!-- Bootstrap 4.5 -->
  <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}" type="text/css" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Salisa  CV</title>
</head>
<body>
  <div class="container">
       @yield('contenu')
  </div>


</body>
</html>
