<style>
.container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Titre principal */
.container h1 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
    font-size: 28px;
}

/* Bouton Ajouter */
.button {
    display: inline-block;
    padding: 10px 20px;
    margin-bottom: 20px;
    background-color: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.button:hover {
    background-color: #45a049;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: center;
}

table th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
}

table tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* Boutons actions */
table a {
    text-decoration: none;
    color: #2196F3;
    font-weight: 500;
    margin: 0 5px;
}

table a:hover {
    text-decoration: underline;
}

table button {
    padding: 5px 10px;
    background-color: #f44336;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

table button:hover {
    background-color: #d32f2f;
}
</style>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des secrétaires</title>
</head>
<body>
    <div class="container">
    <h1>📝 Liste des secrétaires</h1>

    <!-- Lien vers la création d'un secrétaire -->
    <a class="button" href="{{ route('secretaires.create') }}">➕ Nouveau secrétaire</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
        @foreach($secretaires as $secretaire)
            <tr>
                <td>{{ $secretaire->id }}</td>
                <td>{{ $secretaire->nom }}</td>
                <td>{{ $secretaire->prenom }}</td>
                <td>{{ $secretaire->email }}</td>
                <td>{{ $secretaire->telephone }}</td>
                <td>
                    <a href="{{ route('secretaires.show', $secretaire->id) }}">Voir</a> |
                    <a href="{{ route('secretaires.edit', $secretaire->id) }}">Modifier</a> |
                    <form action="{{ route('secretaires.destroy', $secretaire->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>

</body>
</html>
