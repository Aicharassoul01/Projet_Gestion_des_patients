<h1>✏️ Modifier la vue</h1>

<form action="{{ route('vuegestionmedicales.update', $vue->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom :</label><br>
    <input type="text" name="nom" value="{{ $vue->nom }}" required><br><br>

    <label>Description :</label><br>
    <textarea name="description">{{ $vue->description }}</textarea><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('vuegestionmedicales.index') }}">⬅ Retour à la liste</a>
