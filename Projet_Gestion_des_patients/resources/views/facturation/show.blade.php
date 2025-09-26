<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du facturation</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>Détails du facturation</h1>

    <p><strong>ID :</strong> {{ $facturation->id }}</p>
    <p><strong>Nom :</strong> {{ $facturation->nom }}</p>
    <p><strong>Email :</strong> {{ $facturation->email }}</p>
    <p><strong>Téléphone :</strong> {{ $facturation->telephone }}</p>

    <a href="{{ route('facturation.index') }}" class="button">⬅️ Retour</a>
</div>
</body>
</html>
