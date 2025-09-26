<!-- resources/views/procedures/show.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Détails Procédure</title>
</head>
<body>
<h1>🔍 Détails de la Procédure #{{ $procedure->id }}</h1>

<ul>
    <li><strong>Patient ID :</strong> {{ $procedure->patient_id }}</li>
    <li><strong>Médecin ID :</strong> {{ $procedure->medecin_id }}</li>
    <li><strong>Nom :</strong> {{ $procedure->nom }}</li>
    <li><strong>Description :</strong> {{ $procedure->description }}</li>
    <li><strong>Date :</strong> {{ $procedure->date->format('d/m/Y') }}</li>
</ul>

<a href="{{ route('procedures.index') }}">🔙 Retour à la liste</a>
<a href="{{ route('procedures.edit', $procedure->id) }}">✏️ Modifier</a>
</body>
</html>
