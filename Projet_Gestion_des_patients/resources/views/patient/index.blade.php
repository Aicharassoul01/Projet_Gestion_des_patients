<!DOCTYPE html>
<html>
<head>
    <title>📂 Liste des Patients</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f0fff0; /* vert très clair */
    color: #333;
    padding: 1px;
}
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

h1 {
    color: #2e7d32; /* vert foncé */
    text-align: center;
}

a {
    text-decoration: none;
    color: #ffffff;
    background-color: #4caf50; /* vert moyen */
    padding: 6px 12px;
    border-radius: 5px;
    margin-right: 5px;
    transition: background-color 0.3s;
}

a:hover {
    background-color: #388e3c; /* vert plus foncé */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    background-color: #ffffff;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: left;
}

th {
    background-color: #a5d6a7; /* vert clair */
    color: #1b5e20; /* vert foncé pour le texte */
}

tr:nth-child(even) {
    background-color: #e8f5e9; /* vert très clair pour les lignes paires */
}

button {
    background-color: #f44336; /* rouge pour supprimer */
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #d32f2f;
}

form label {
    display: inline-block;
    width: 120px;
    margin-top: 10px;
}

form input, form select {
    padding: 6px;
    margin-top: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

form button {
    margin-top: 15px;
    background-color: #4caf50;
}

form button:hover {
    background-color: #388e3c;
}

    </style>
</head>
<body>
    <div class="container">
    <h1>👤 Liste des Patients</h1>
    <a href="{{ route('patients.create') }}">➕ Ajouter un Patient</a>
     <a href="{{ route('patients.create') }}">➕ supprimer un Patient</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
            @foreach($patients as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td>{{ $patient->nom }}</td>
                    <td>{{ $patient->prenom }}</td>
                    <td>{{ $patient->email }}</td>
                    <td>{{ $patient->telephone }}</td>
                    <td>
                        <a href="{{ route('patients.show', $patient->id) }}">Voir</a> |
                        <a href="{{ route('patients.edit', $patient->id) }}">Modifier</a> |
                        <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce patient ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
   
</div>

</body>
</html>
