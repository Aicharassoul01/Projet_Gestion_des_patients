<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Créer un rendez-vous</title>
</head>
<body>
<h1>Ajouter ,Supprimer ou Modifier</h1>

@if ($errors->any())
    <div style="color:red">
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('rendez_vous.store') }}">
    @csrf
    <label>Patient ID :</label>
    <input type="number" name="patient_id" required><br>

    <label>Médecin ID :</label>
    <input type="number" name="medecin_id" required><br>

    <label>Date et Heure :</label>
    <input type="datetime-local" name="date_heure" required><br>

    <label>Motif :</label>
    <input type="text" name="motif" required><br>

    <button type="submit">Enregistrer</button>
    <button type="submit">Supprimer</button>
        <button type="submit">Modifier</button>

    <a href="{{ route('rendez_vous.index') }}">Annuler</a>
</form>
</body>
</html>
