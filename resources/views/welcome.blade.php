<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Garage - Accueil</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
</head>

<body>

  <!-- Navbar -->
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
  </nav>

  <!-- Contenu principal -->
  <div class="text-center mt-5 pt-5"
    style="
       background-image: url('/image.webp');
       background-size: cover;
       background-position: center;
       background-repeat: no-repeat;
       min-height: 100vh;
       color: white;
     ">

    <h1 class="mb-4">Bienvenue au <span class="text-primary">Garage Auto</span></h1>

    <div class="row justify-content-center mb-5">
      <div class="col-md-3 mb-2">
        <a href="{{ route('ajout') }}">
          <button class="btn btn-primary btn-lg w-75" style="max-width: 300px;"> Ajouter un véhicule</button>
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="{{ route('technicien') }}">
          <button class="btn btn-success btn-lg w-75" style="max-width: 300px;">Ajouter un technicien</button>
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="{{ route('reparation') }}">
          <button class="btn btn-warning btn-lg w-75" style="max-width: 300px;">Ajouter une réparation</button>
        </a>
      </div>
    </div>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Footer -->
  <footer class="bg-dark text-white text-center py-4 mt-5 shadow-lg">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-3">
          <h5 class="fw-bold text-primary">Garage Auto</h5>
          <p class="small mb-0">Votre partenaire de confiance pour l’entretien et la réparation de véhicules.</p>
        </div>

        <div class="col-md-4 mb-3">
          <h6 class="fw-bold text-uppercase">Navigation</h6>
          <ul class="list-unstyled small">
            <li><a href="/" class="text-white text-decoration-none">Accueil</a></li>
            <li><a href="{{ route('technicien') }}" class="text-white text-decoration-none">Techniciens</a></li>
            <li><a href="{{ route('reparation') }}" class="text-white text-decoration-none">Réparations</a></li>
          </ul>
        </div>

        <div class="col-md-4 mb-3">
          <h6 class="fw-bold text-uppercase">Contact</h6>
          <p class="small mb-1"><i class="bi bi-geo-alt-fill text-primary"></i> 123 Rue du Garage, Aneho</p>
          <p class="small mb-1"><i class="bi bi-telephone-fill text-primary"></i> +228 77 123 45 67</p>
          <p class="small"><i class="bi bi-envelope-fill text-primary"></i> contact@garageauto.sn</p>
        </div>
      </div>

      <hr class="border-secondary">

      <p class="small mb-0">&copy; {{ date('Y') }} <span class="text-primary">Garage Auto</span> — Tous droits réservés.</p>
    </div>
  </footer>

</body>

</html>