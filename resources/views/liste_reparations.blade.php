<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des réparations</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .table-container {
      max-width: 90%;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    thead {
      background-color: #0d6efd;
      color: white;
    }
  </style>
</head>
<body>

<div class="container table-container">
  <h2 class="text-center">Liste des réparations</h2>

  @if(session('success'))
      <div class="alert alert-success mt-3">{{ session('success') }}</div>
  @endif

  <a href="{{ route('reparation') }}" class="btn btn-success mb-3">Nouvelle réparation</a>

  <table class="table table-bordered">
      <thead>
          <tr>
              <th>#</th>
              <th>Véhicule</th>
              <th>Technicien</th>
              <th>Date</th>
              <th>Durée (h)</th>
              <th>Objet</th>
              <th>Actions</th>
          </tr>
      </thead>
      <tbody>
          @forelse($reparations as $r)
              <tr>
                  <td>{{ $r->id }}</td>
                  <td>{{ $r->vehicule->marque ?? '' }} {{ $r->vehicule->modele ?? '' }}</td>
                  <td>{{ $r->technicien->nom ?? '' }}</td>
                  <td>{{ $r->date }}</td>
                  <td>{{ $r->duree_main_oeuvre }}</td>
                  <td>{{ $r->objet_reparation }}</td>
                  <td>
                      <a href="{{ route('modifier_reparation', $r->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                      <a href="{{ route('supprimer_reparation', $r->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette réparation ?')">Supprimer</a>
                  </td>
              </tr>
          @empty
              <tr>
                  <td colspan="7" class="text-center">Aucune réparation trouvée.</td>
              </tr>
          @endforelse
      </tbody>
  </table>
</div>

<script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
