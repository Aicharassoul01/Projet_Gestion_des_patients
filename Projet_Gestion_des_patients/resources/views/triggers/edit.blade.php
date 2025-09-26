<!-- resources/views/procedures/edit.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Modifier Procédure</title>
</head>
<body>
<h1>✏️ Modifier la Procédure #{{ $procedure->id }}</h1>

<form action="{{ route('procedures.update', $procedure->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Patient ID :</label>
        <input type="number" name="patient_id" value="{{ old('patient_id', $procedure->patient_id) }}" required>
        @error('patient_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Médecin ID :</label>
        <input type="number" name="medecin_id" value="{{ old('medecin_id', $procedure->medecin_id) }}" required>
        @error('medecin_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Nom de la procédure :</label>
        <input type="text" name="nom" value="{{ old('nom', $procedure->nom) }}" required>
        @error('nom') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Description :</label>
        <textarea name="description">{{ old('description', $procedure->description) }}</textarea>
        @error('description') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Date :</label>
        <input type="date" name="date" value="{{ old('date', $procedure->date->format('Y-m-d')) }}" required>
        @error('date') <div>{{ $message }}</div> @enderror
    </div>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('procedures.index') }}">🔙 Retour à la liste</a>
</body>
</html>
