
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
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Dossiers Médicaux</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>📂 Liste des Dossiers Médicaux</h1>

    <!-- Bouton pour créer un nouveau dossier -->
    <a class="button" href="{{ route('dossiermedical.create') }}">➕ Nouveau Dossier</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Diagnostic</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
                <tr>
                    <td>{{ $dossier->id }}</td>
                    <td>{{ $dossier->patient }}</td>
                    <td>{{ $dossier->diagnostic }}</td>
                    <td>{{ $dossier->date }}</td>
                    <td>
                        <a href="{{ route('dossiermedical.show', $dossier->id) }}">Voir</a>
                        <a href="{{ route('dossiermedical.edit', $dossier->id) }}">Modifier</a>
                        <!-- Si tu veux supprimer directement -->
                        <form action="{{ route('dossiermedical.destroy', $dossier->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce dossier ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun dossier trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
