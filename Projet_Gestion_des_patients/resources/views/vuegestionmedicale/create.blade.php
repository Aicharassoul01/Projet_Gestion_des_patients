<h1>➕ Créer une nouvelle vue</h1>

<form action="{{ route('vuegestionmedicales.store') }}" method="POST">
    @csrf
    <label>Nom :</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('vuegestionmedicales.index') }}">⬅ Retour à la liste</a>

