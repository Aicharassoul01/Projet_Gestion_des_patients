<!DOCTYPE html>
<html>
<head>
    <title>Modifier patient</title>
</head>
<body>
    <h1>Modifier patient</h1>

    <form action="{{ route('patients.update', $patient->id) }}" method="POST">
        @csrf
        @method('PUT')

        Nom: <input type="text" name="nom" value="{{ $patient->nom }}"><br><br>
        Prénom: <input type="text" name="prenom" value="{{ $patient->prenom }}"><br><br>
        Email: <input type="email" name="email" value="{{ $patient->email }}"><br><br>
        Téléphone: <input type="text" name="telephone" value="{{ $patient->telephone }}"><br><br>
        Adresse: <textarea name="adresse">{{ $patient->adresse }}</textarea><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
