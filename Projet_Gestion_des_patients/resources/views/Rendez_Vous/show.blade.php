<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rendez-vous #{{ $rendez_vous->id }}</title>
</head>
<body>
<h1>Détails du rendez-vous #{{ $rendez_vous->id }}</h1>

<ul>
    <li><strong>Patient ID :</strong> {{ $rendez_vous->patient_id }}</li>
    <li><strong>Médecin ID :</strong> {{ $rendez_vous->medecin_id }}</li>
    <li><strong>Date et Heure :</strong> {{ \Illuminate\Support\Carbon::parse($rendez_vous->date_heure)->format('d/m/Y H:i') }}</li>
    <li><strong>Motif :</strong> {{ $rendez_vous->motif }}</li>
</ul>

<a href="{{ route('Rendez_Vous.edit', $rendez_vous) }}">Modifier</a> |
<a href="{{ route('Rendez_Vous.index') }}">← Retour</a>
</body>
</html>
