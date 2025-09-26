<!DOCTYPE html>
<html>
<head>
    <title>Modifier comptable</title>
</head>
<body>
    <h1>Modifier comptable</h1>

    <form action="{{ route('comptables.update', $comptable->id) }}" method="POST">
        @csrf
        @method('PUT')

        Nom : <input type="text" name="nom" value="{{ $comptable->nom }}"><br><br>
        Prénom : <input type="text" name="prenom" value="{{ $comptable->prenom }}"><br><br>
        Email : <input type="email" name="email" value="{{ $comptable->email }}"><br><br>
        Téléphone : <input type="text" name="telephone" value="{{ $comptable->telephone }}"><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
