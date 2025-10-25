<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un Technicien</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <style>
    body { background-color: #f8f9fa; }
    h1 { text-align: center; margin-top: 30px; color: #343a40; }
    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
          <li class="nav-item"><a class="nav-link" href="{{ route('liste_technicien') }}">Techniciens</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('technicien') }}">Ajouter</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <br><br><br>

  {{-- ✅ Formulaire d’ajout --}}
  <div class="form-container">
    <h1>Ajouter un Technicien</h1>

    {{-- Message de succès --}}
    @if(session('success'))
      <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Message d’erreur --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('enregistrer_technicien') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" placeholder="Entrez le nom du technicien" required>
      </div>

      <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" name="prenom" id="prenom" class="form-control" placeholder="Entrez le prénom du technicien" required>
      </div>

      <div class="mb-3">
        <label for="speciale" class="form-label">Spéciale</label>
        <input type="text" name="speciale" id="speciale" class="form-control" placeholder="Entrez la spécialité du technicien" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-custom px-4">Enregistrer</button>
      </div>
    </form>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
