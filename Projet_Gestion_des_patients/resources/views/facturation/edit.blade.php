<!DOCTYPE html>
<html>
<head>
    <title>Modifier facturation</title>
</head>
<body>
    <h1>Modifier facturation</h1>

    <form action="{{ route('facturation.update', $facturation->id) }}" method="POST">
        @csrf
        @method('PUT')

        Nom : <input type="text" name="nom" value="{{ $facturation->nom }}"><br><br>
        Prénom : <input type="text" name="prenom" value="{{ $facturation->prenom }}"><br><br>
        Email : <input type="email" name="email" value="{{ $facturation->email }}"><br><br>
        Téléphone : <input type="text" name="telephone" value="{{ $facturation->telephone }}"><br><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
