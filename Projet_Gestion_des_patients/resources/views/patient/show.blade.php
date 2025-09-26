<!DOCTYPE html>
<html>
<head>
    <title>Détails patient</title>
</head>
<body>
    <h1>Détails du patient</h1>

    <p><strong>ID:</strong> {{ $patient->id }}</p>
    <p><strong>Nom:</strong> {{ $patient->nom }}</p>
    <p><strong>Prénom:</strong> {{ $patient->prenom }}</p>
    <p><strong>Email:</strong> {{ $patient->email }}</p>
    <p><strong>Téléphone:</strong> {{ $patient->telephone }}</p>
    <p><strong>Adresse:</strong> {{ $patient->adresse }}</p>

    <a href="{{ route('patients.index') }}">← Retour à la liste</a>
</body>
</html>
