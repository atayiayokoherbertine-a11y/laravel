<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
    <title>Modifier véhicule</title>
</head>
<body class="bg-light py-5">
    <div class="container">
        <h1 class="text-center mb-4">Modification du véhicule</h1>

        <form action="{{ route('save_vehicule', ['id' => $vehicule->id]) }}" method="POST" class="p-4 border rounded bg-white shadow">
            @csrf

            <div class="mb-3">
                <label>Immatriculation</label>
                <input type="text" name="matriculation" class="form-control" value="{{ $vehicule->matriculation }}">
            </div>

            <div class="mb-3">
                <label>Marque</label>
                <input type="text" name="marque" class="form-control" value="{{ $vehicule->marque }}">
            </div>

            <div class="mb-3">
                <label>Modèle</label>
                <input type="text" name="modele" class="form-control" value="{{ $vehicule->modele }}">
            </div>

            <div class="mb-3">
                <label>Couleur</label>
                <input type="text" name="couleur" class="form-control" value="{{ $vehicule->couleur }}">
            </div>

            <div class="mb-3">
                <label>Année</label>
                <input type="number" name="annee" class="form-control" value="{{ $vehicule->annee }}">
            </div>

            <div class="mb-3">
                <label>Kilométrage</label>
                <input type="number" name="kilometrage" class="form-control" value="{{ $vehicule->kilometrage }}">
            </div>

            <div class="mb-3">
                <label>Carrosserie</label>
                <input type="text" name="carrosserie" class="form-control" value="{{ $vehicule->carrosserie }}">
            </div>

            <div class="mb-3">
                <label>Énergie</label>
                <input type="text" name="energie" class="form-control" value="{{ $vehicule->energie }}">
            </div>

            <div class="mb-3">
                <label>Boîte</label>
                <input type="text" name="boite" class="form-control" value="{{ $vehicule->boite }}">
            </div>

            <button type="submit" class="btn btn-primary w-100">Modifier</button>
        </form>
    </div>

    <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
