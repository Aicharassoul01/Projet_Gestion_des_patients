<!DOCTYPE html>
<html>
<head>
    <title>Modifier secrétaire</title>
</head>
<body>
    <h1>Modifier secrétaire</h1>

    <form action="{{ route('secretaire.update', $secretaire->id) }}" method="POST">
        @csrf
        @method('PUT')

        Nom: <input type="text" name="nom" value="{{ $secretaire->nom }}"><br><br>
        Prénom: <input type="text" name="prenom" value="{{ $secretaire->prenom }}"><br><br>
        Email: <input type="email" name="email" value="{{ $secretaire->email }}"><br><br>
        Téléphone: <input type="text" name="telephone" value="{{ $secretaire->telephone }}"><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
