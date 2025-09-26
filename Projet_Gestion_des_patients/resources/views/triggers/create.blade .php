<!-- resources/views/procedures/create.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle Procédure</title>
</head>
<body>
<h1>➕ Créer une nouvelle Procédure</h1>

<form action="{{ route('procedures.store') }}" method="POST">
    @csrf
    <div>
        <label>Patient ID :</label>
        <input type="number" name="patient_id" value="{{ old('patient_id') }}" required>
        @error('patient_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Médecin ID :</label>
        <input type="number" name="medecin_id" value="{{ old('medecin_id') }}" required>
        @error('medecin_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Nom de la procédure :</label>
        <input type="text" name="nom" value="{{ old('nom') }}" required>
        @error('nom') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Description :</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Date :</label>
        <input type="date" name="date" value="{{ old('date') }}" required>
        @error('date') <div>{{ $message }}</div> @enderror
    </div>

    <button type="submit">Créer</button>
</form>

<a href="{{ route('procedures.index') }}">🔙 Retour à la liste</a>
</body>
</html>
