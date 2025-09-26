<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier rendez-vous #{{ $rendez_vous->id }}</title>
</head>
<body>
<h1>Modifier rendez-vous #{{ $rendez_vous->id }}</h1>

@if ($errors->any())
    <div style="color:red">
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('Rendez_Vous.update', $rendez_vous) }}">
    @csrf
    @method('PUT')

    <label>Patient ID :</label>
    <input type="number" name="patient_id" value="{{ old('patient_id', $rendez_vous->patient_id) }}" required><br>

    <label>Médecin ID :</label>
    <input type="number" name="medecin_id" value="{{ old('medecin_id', $rendez_vous->medecin_id) }}" required><br>

    <label>Date et Heure :</label>
    <input type="datetime-local" name="date_heure" value="{{ old('date_heure', \Illuminate\Support\Carbon::parse($rendez_vous->date_heure)->format('Y-m-d\TH:i')) }}" required><br>

    <label>Motif :</label>
    <input type="text" name="motif" value="{{ old('motif', $rendez_vous->motif) }}" required><br>

    <button type="submit">Mettre à jour</button>
    <a href="{{ route('Rendez_Vous.index') }}">Annuler</a>
</form>
</body>
</html>
