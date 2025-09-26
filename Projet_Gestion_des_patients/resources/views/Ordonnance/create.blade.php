<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle Ordonnance</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Créer ou modifier un Ordonnance</h1>

    <form action="{{ route('ordonnance.store') }}" method="POST">
        @csrf
        <label for="patient_id">Patient :</label>
        <input type="number" name="patient_id" id="patient_id" required><br>

        <label for="medecin_id">Médecin :</label>
        <input type="number" name="medecin_id" id="medecin_id" required><br>

        <label for="medicaments">Médicaments :</label>
        <input type="text" name="medicaments" id="medicaments" required><br>

        <label for="date">Date :</label>
        <input type="date" name="date" id="date" required><br>

        <button type="submit">Enregistrer</button>
        
        <button type="submit">modifier</button>
    </form>

    <a href="{{ route('ordonnance.index') }}">← Retour à la liste</a>
</body>
</html>
