<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier un Technicien</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
</head>

<body class="bg-light py-5">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Garage Auto</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="{{ route('liste_technicien') }}">Techniciens</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('technicien') }}">Ajouter</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <br><br><br>

  <div class="container">
    <h1 class="text-center mb-4">Modifier un Technicien</h1>

    {{-- Formulaire de modification --}}
    <form action="{{ route('save_technicien', ['id' => $technicien->id]) }}" method="POST" class="p-4 bg-white shadow rounded">
      @csrf

      <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" id="nom" name="nom" class="form-control" value="{{ $technicien->nom }}" required>
      </div>

      <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" id="prenom" name="prenom" class="form-control" value="{{ $technicien->prenom }}" required>
      </div>

      <div class="mb-3">
        <label for="specialite" class="form-label">Spécialité</label>
        <input type="text" id="specialite" name="specialite" class="form-control" value="{{ $technicien->specialite }}" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Enregistrer les modifications</button>
    </form>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
