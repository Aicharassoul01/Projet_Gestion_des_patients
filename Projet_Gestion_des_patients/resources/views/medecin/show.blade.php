<!DOCTYPE html>
<html>
<head>
    <title>Détails du médecin</title>
</head>
<body>
    <h1>Détails du médecin</h1>

    <p><strong>ID:</strong> {{ $medecin->id }}</p>
    <p><strong>Nom:</strong> {{ $medecin->nom }}</p>
    <p><strong>Prénom:</strong> {{ $medecin->prenom }}</p>
    <p><strong>Spécialité:</strong> {{ $medecin->specialite }}</p>
    <p><strong>Email:</strong> {{ $medecin->email }}</p>

    <a href="{{ route('medecins.index') }}">← Retour à la liste</a>
</body>
</html>
