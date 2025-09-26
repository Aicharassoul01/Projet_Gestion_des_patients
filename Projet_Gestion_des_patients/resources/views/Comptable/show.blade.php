<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Comptable</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>Détails du Comptable</h1>

    <p><strong>ID :</strong> {{ $comptable->id }}</p>
    <p><strong>Nom :</strong> {{ $comptable->nom }}</p>
    <p><strong>Email :</strong> {{ $comptable->email }}</p>
    <p><strong>Téléphone :</strong> {{ $comptable->telephone }}</p>

    <a href="{{ route('comptable.index') }}" class="button">⬅️ Retour</a>
</div>
</body>
</html>
