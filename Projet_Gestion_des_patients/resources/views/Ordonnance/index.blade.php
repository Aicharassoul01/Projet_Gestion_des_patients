<!DOCTYPE html>
<html>
<head>
    <title>Liste des Ordonnances</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
 <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f0fff0; /* vert très clair */
    color: #333;
    padding: 20px;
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
    padding: 12px;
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
<body>
    <div class="container">
    <h1>💊 Liste des Ordonnances</h1>

    <a href="{{ route('ordonnance.create') }}">➕ Creer un Ordonnance</a>
      <a href="{{ route('ordonnance.create') }}">➕ modifier un Ordonnance</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Médecin</th>
                <th>Médicaments</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ordonnances as $ord)
                <tr>
                    <td>{{ $ord->id }}</td>
                    <td>{{ $ord->patient_id }}</td>
                    <td>{{ $ord->medecin_id }}</td>
                    <td>{{ $ord->medicaments }}</td>
                    <td>{{ $ord->date }}</td>
                    <td>
                        <a href="{{ route('ordonnance.show', $ord->id) }}">Voir</a> |
                        <a href="{{ route('ordonnance.edit', $ord->id) }}">Modifier</a> |
                        <form action="{{ route('ordonnance.destroy', $ord->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cette ordonnance ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
