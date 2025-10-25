<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <title>Liste des voitures</title>

  <style>
    body {
      background-color: #f8f9fa;
    }

    h1 {
      text-align: center;
      margin-top: 30px;
      color: #343a40;
    }

    .btn-custom {
      background-color: #0d6efd;
      color: white;
      border: none;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background-color: #0b5ed7;
      transform: scale(1.05);
    }

    .table-container {
      max-width: 90%;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    table {
      text-align: center;
    }

    thead {
      background-color: #0d6efd;
      color: white;
    }

    td,
    th {
      vertical-align: middle;
    }
  </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Garage Auto</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" href="">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href=""> Technicien</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="">Réparation</a>
          </li>
        </ul>
      </div>
    </div>
  </nav><br><br>
  <div class="container text-center mt-4">
    <h1>Liste des voitures</h1>
    <a href="{{ route('welcome') }}" class="btn btn-custom mt-3">page d' acceuil</a>
  </div>

  <div class="table-container">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Immatriculation</th>
          <th>Marque</th>
          <th>Modèle</th>
          <th>Couleur</th>
          <th>année</th>
          <th>Kilometrage</th>
          <th>Carrosserie</th>
          <th>Énergie</th>
          <th>Boîte</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($vehicules as $voiture)
        <tr>
          <td>{{ $voiture->id }}</td>
          <td>{{ $voiture->matriculation }}</td>
          <td>{{ $voiture->marque }}</td>
          <td>{{ $voiture->modele }}</td>
          <td>{{ $voiture->couleur }}</td>
          <td>{{ $voiture->année }}</td>
          <td>{{ $voiture->kilometrage }}</td>
          <td>{{ $voiture->carrosserie }}</td>
          <td>{{ $voiture->energie }}</td>
          <td>{{ $voiture->boite }}</td>
          <td>
            <a href="{{ route('modifier_vehicule', ['id' => $voiture->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
            <a href="{{ route('supprimer_vehicule', ['id' => $voiture->id]) }}" class="btn btn-danger btn-sm">Supprimer</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <script src="{{ asset('asset/js/bootstrap.min.js') }}"></script>
</body>

</html>
