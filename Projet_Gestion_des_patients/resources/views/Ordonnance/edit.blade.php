<!DOCTYPE html>
<html>
<head>
    <title>Modifier Ordonnance</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Modifier l'Ordonnance #{{ $ordonnance->id }}</h1>

    <form action="{{ route('ordonnance.update', $ordonnance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="patient_id">Patient :</label>
        <input type="number" name="patient_id" id="patient_id" value="{{ $ordonnance->patient_id }}" required><br>

        <label for="medecin_id">Médecin :</label>
        <input type="number" name="medecin_id" id="medecin_id" value="{{ $ordonnance->medecin_id }}" required><br>

        <label for="medicaments">Médicaments :</label>
        <input type="text" name="medicaments" id="medicaments" value="{{ $ordonnance->medicaments }}" required><br>

        <label for="date">Date :</label>
        <input type="date" name="date" id="date" value="{{ $ordonnance->date }}" required><br>

        <button type="submit">Mettre à jour</button>
    </form>

    <a href="{{ route('ordonnance.index') }}">← Retour à la liste</a>
</body>
</html>
