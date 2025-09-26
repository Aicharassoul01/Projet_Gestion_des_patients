<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Comptable</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>Ajouter un Comptable</h1>

    <form action="{{ route('comptables.store') }}" method="POST">
        @csrf
        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="telephone">Téléphone</label>
        <input type="text" name="telephone" id="telephone" required>

        <button type="submit" class="button">💾 Enregistrer</button>
    </form>
</div>
<h1>Role du Comptable</h1>
        <li><a href="{{ route('facturations.index') }}"><h3>Gestion des Facturations<h3></a></li>


</body>
</html>
