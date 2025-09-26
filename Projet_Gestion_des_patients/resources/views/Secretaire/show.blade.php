<!DOCTYPE html>
<html>
<head>
    <title>Détails secrétaire</title>
</head>
<body>
    <h1>Détails de la secrétaire</h1>

    <p><strong>ID:</strong> {{ $secretaire->id }}</p>
    <p><strong>Nom:</strong> {{ $secretaire->nom }}</p>
    <p><strong>Prénom:</strong> {{ $secretaire->prenom }}</p>
    <p><strong>Email:</strong> {{ $secretaire->email }}</p>
    <p><strong>Téléphone:</strong> {{ $secretaire->telephone }}</p>

    <a href="{{ route('secretaire.index') }}">← Retour à la liste</a>
</body>
</html>
