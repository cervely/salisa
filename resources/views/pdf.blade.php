<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>

  <h1>{{ $title }}</h1>

  <p> {{ $date }}</p>

  <p>
    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus amet rem consequatur suscipit,
    corrupti libero quia alias error molestias minus tempore accusamus, aut debitis ducimus ut reiciendis
    inventore facere officiis?
  </p>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Email</th>
    </tr>
    @foreach ($users as $user )
      <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->nom }}</td>
        <td>{{ $user->email }}</td>
      </tr>
    @endforeach

  </table>

</body>
</html>
