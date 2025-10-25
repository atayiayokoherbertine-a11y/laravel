<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <title>Modifier Réparation</title>
</head>

<body class="bg-light py-5">
  <div class="container">
    <h2>Modifier la réparation</h2>
<form action="{{ route('save_reparation', $reparation->id) }}" method="POST">

      @csrf

      <div class="mb-3">
        <label>Véhicule</label>
        <select name="vehicule_id" class="form-select" required>
          @foreach($vehicules as $v)
            <option value="{{ $v->id }}" {{ $reparation->vehicule_id == $v->id ? 'selected' : '' }}>
              {{ $v->marque }} {{ $v->modele }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Technicien</label>
        <select name="technicien_id" class="form-select" required>
          @foreach($techniciens as $t)
            <option value="{{ $t->id }}" {{ $reparation->technicien_id == $t->id ? 'selected' : '' }}>
              {{ $t->nom }} {{ $t->prenom }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" value="{{ $reparation->date }}" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Durée main d'œuvre (heures)</label>
        <input type="number" name="duree_main_oeuvre" value="{{ $reparation->duree_main_oeuvre }}" class="form-control" step="0.1" required>
      </div>

      <div class="mb-3">
        <label>Objet de la réparation</label>
        <textarea name="objet_reparation" class="form-control" rows="3" required>{{ $reparation->objet_reparation }}</textarea>
      </div>

      <button type="submit" class="btn btn-primary">Mettre à jour</button>
      <a href="{{ route('liste_reparation') }}" class="btn btn-secondary">Annuler</a>
    </form>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
