<!DOCTYPE html>
<html>
<head>
    <title> 📂 Liste des Rendez-Vous</title>
    <link rel="stylesheet" href="{{ asset('css/rendez_vous.css') }}">
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #e8f5e9; /* vert clair */
    color: #1b5e20; /* vert foncé */
    margin: 20px;
}

h1 {
    text-align: center;
    color: #2e7d32;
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
.button {
    display: inline-block;
    margin-bottom: 15px;
    padding: 10px 20px;
    background-color: #43a047;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.button:hover {
    background-color: #388e3c;
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #43a047;
    color: white;
}

tr:hover {
    background-color: #c8e6c9;
}

form button {
    background-color: #e53935;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 3px;
    cursor: pointer;
}

form button:hover {
    background-color: #c62828;
}

</style>
<body>
    <div class="container">
        <h1>📅 Liste des Rendez-Vous</h1>

        <a class="button" href="{{ route('rendez_vous.create') }}">➕ Ajouter un Rendez-Vous</a>
         <a class="button" href="{{ route('rendez_vous.create') }}">➕ Supprimer un Rendez-Vous</a>
         <a class="button" href="{{ route('rendez_vous.create') }}">➕ Modifier un Rendez-Vous</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date & Heure</th>
                    <th>Motif</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rendez_vous as $rdv)
                    <tr>
                        <td>{{ $rdv->id }}</td>
                        <td>{{ $rdv->patient_id }}</td>
                        <td>{{ $rdv->medecin_id }}</td>
                        <td>{{ $rdv->date_heure }}</td>
                        <td>{{ $rdv->motif }}</td>
                        <td>
                            <a href="{{ route('rendez_vous.show', $rdv->id) }}">Voir</a> |
                            <a href="{{ route('rendez_vous.edit', $rdv->id) }}">Modifier</a> |
                            <form action="{{ route('rendez_vous.destroy', $rdv->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce rendez-vous ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
</body>
</html>
