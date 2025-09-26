<!DOCTYPE html>
<html>
<head>
    <title>Modifier médecin</title>
</head>
<body>
    <h1>Modifier médecin</h1>

    <form action="{{ route('medecins.update', $medecin->id) }}" method="POST">
        @csrf
        @method('PUT')

        Nom: <input type="text" name="nom" value="{{ $medecin->nom }}"><br><br>
        Prénom: <input type="text" name="prenom" value="{{ $medecin->prenom }}"><br><br>
        Spécialité: <input type="text" name="specialite" value="{{ $medecin->specialite }}"><br><br>
        Email: <input type="email" name="email" value="{{ $medecin->email }}"><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
