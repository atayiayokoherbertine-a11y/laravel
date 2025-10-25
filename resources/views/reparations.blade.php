<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter une Réparation</title>
  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
</head>

<body class="bg-light py-5">

  <div class="container">
    <h2>Ajouter une réparation</h2>

    {{--  Formulaire vers la route personnalisée --}}
    <form action="{{ route('enregistrer_reparation') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label>Véhicule</label>
        <select name="vehicule_id" class="form-select" required>
          <option value=""> Sélectionner </option>
          @foreach($vehicules as $v)
            <option value="{{ $v->id }}">{{ $v->marque }} {{ $v->modele }} ({{ $v->immatriculation }})</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Technicien</label>
        <select name="technicien_id" class="form-select" required>
          <option value="">Sélectionner </option>
          @foreach($techniciens as $t)
            <option value="{{ $t->id }}">{{ $t->nom }} {{ $t->prenom }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Durée main d'œuvre (minute)</label>
        <input type="number" name="duree_main_oeuvre" class="form-control" min="0" step="0.1" required>
      </div>

      <div class="mb-3">
        <label>Objet de la réparation</label>
        <textarea name="objet_reparation" class="form-control" rows="3" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="{{ route('liste_reparation') }}" class="btn btn-secondary">Annuler</a>
    </form>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
