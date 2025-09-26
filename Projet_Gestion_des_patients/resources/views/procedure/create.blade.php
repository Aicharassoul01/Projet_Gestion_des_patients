<!-- resources/views/procedures/create.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle Procédure</title>
</head>
<body>
    <h1>➕ Ajouter une Procédure</h1>

    <form action="{{ route('procedures.store') }}" method="POST">
        @csrf
        <label for="patient_id">Patient ID :</label>
        <input type="number" name="patient_id" required><br><br>

        <label for="medecin_id">Médecin ID :</label>
        <input type="number" name="medecin_id" required><br><br>

        <label for="nom">Nom de la procédure :</label>
        <input type="text" name="nom" required><br><br>

        <label for="description">Description :</label>
        <textarea name="description"></textarea><br><br>

        <label for="date">Date :</label>
        <input type="date" name="date" required><br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <a href="{{ route('procedures.index') }}">⬅ Retour à la liste</a>
</body>
</html>
