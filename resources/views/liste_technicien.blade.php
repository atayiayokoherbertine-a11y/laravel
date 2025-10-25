<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Techniciens</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <style>
    body { background-color: #f8f9fa; }
    h1 { text-align: center; margin-top: 30px; color: #343a40; }
    .btn-custom { background-color: #0d6efd; color: white; border: none; transition: 0.3s; }
    .btn-custom:hover { background-color: #0b5ed7; transform: scale(1.05); }
    .table-container {
      max-width: 90%;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    table { text-align: center; }
    thead { background-color: #0d6efd; color: white; }
    td, th { vertical-align: middle; }
  </style>
</head>
<body>

  {{-- ✅ Barre de navigation --}}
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

  <div class="container text-center mt-4">
    <h1>Liste des Techniciens</h1>
    <a href="{{ route('technicien') }}" class="btn btn-custom mt-3">Ajouter un Technicien</a>
  </div>

  {{-- ✅ Message de succès --}}
  @if(session('success'))
    <div class="alert alert-success text-center mt-3">
      {{ session('success') }}
    </div>
  @endif

  {{-- ✅ Tableau --}}
  <div class="table-container">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Spéciale</th>
          <th>Option</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($techniciens as $technicien)
          <tr>
            <td>{{ $technicien->nom }}</td>
            <td>{{ $technicien->prenom }}</td>
            <td>{{ $technicien->speciale }}</td>
            <td>
              <a href="{{ route('modifier_technicien', ['id' => $technicien->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
              <a href="{{ route('supprimer_technicien', ['id' => $technicien->id]) }}" class="btn btn-danger btn-sm"
                 onclick="return confirm('Voulez-vous vraiment supprimer ce technicien ?');">Supprimer</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-muted">Aucun technicien enregistré.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
