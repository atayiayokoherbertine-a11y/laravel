<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset("asset/css/bootstrap.min.css") }}">
  <title>Document</title>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link active" aria-current="page" href="#      ">Voitures</a>
          <a class="nav-link" href="#">Techniciens</a>
          <a class="nav-link" href="#">Reparations</a>
          <a class="nav-link disabled" aria-disabled="true"></a>
        </div>
      </div>
    </div>
  </nav>
  <h1 class="text-center mb-4">bienvenu à votre garage</h1>
  <h1 class="text-center mb-4">Ajouter véhicule</h1>
  <div class="d-flex justify-content-center align-items-center vh-5">
    <a href="{{ route('Vehicules') }}" class="btn btn-primary mt-3">liste des voiture</a>
  </div>

  <div class="d-flex justify-content-center align-items-center vh-100">
    <form action="{{ route('enregistrer') }}" method="POST" class="p-4 border rounded shadow bg-white" style="width: 400px;">
      @csrf
      <h4 class="text-center mb-4">Enregistrement du véhicule</h4>

      <div class="mb-3">
        <label>immatriculation</label>
        <input type="text" name="matriculation" class="form-control">
      </div>

      <div class="mb-3">
        <label>Marque</label>
        <input type="text" name="marque" class="form-control">
      </div>

      <div class="mb-3">
        <label>Modèle</label>
        <input type="text" name="modele" class="form-control">
      </div>

      <div class="mb-3">
        <label>Couleur</label>
        <input type="text" name="couleur" class="form-control">
      </div>

      <div class="mb-3">
        <label>Année</label>
        <input type="number" name="annee" class="form-control">
      </div>

      <div class="mb-3">
        <label>Kilomètre</label>
        <input type="number" name="kilometre" class="form-control">
      </div>

      <div class="mb-3">
        <label>Carrosserie</label>
        <input type="text" name="carrosserie" class="form-control">
      </div>

      <div class="mb-3">
        <label>Énergie</label>
        <input type="text" name="energie" class="form-control">
      </div>

      <div class="mb-3">
        <label>Boîte</label>
        <input type="text" name="boite" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
    </form>
  </div>

  <script scr={{ asset("/asset/js/bootstrap.min.js") }}></script>
</body>

</html>