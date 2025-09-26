<!DOCTYPE html>
<html>
<head>
    <title>Liste des Vues</title>
</head>
<body>
<h1>📋 Liste des Vues de la Gestion Médicale</h1>

            <li><a href="{{ route('patients.index') }}"><h2>👤Patients Actifs</h2></a></li>
            <li><a href="{{ route('rendez_vous.index') }}"><h2>📅Rendez_vous par Médecin </h2></a></li>
            <li><a href="{{ route('ordonnances.index') }}"><h2>💊 Ordonnances des Historiques</h2></a></li>
            

<a class="button" href="{{ route('vuegestionmedicales.create') }}">➕ Créer une nouvelle vue</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    @foreach($vues as $vue)
        <tr>
            <td>{{ $vue->id }}</td>
            <td>{{ $vue->nom }}</td>
            <td>{{ $vue->description }}</td>
            <td>
                <a href="{{ route('vuegestionmedicales.show', $vue->id) }}">Voir</a> |
                <a href="{{ route('vuegestionmedicales.edit', $vue->id) }}">Modifier</a> |
                <form action="{{ route('vuegestionmedicales.destroy', $vue->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>


</body>
</html>
 <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9; /* vert très clair */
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
        }

        a.button {
            display: inline-block;
            margin-bottom: 15px;
            background-color: #4caf50;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        a.button:hover {
            background-color: #388e3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #a5d6a7; /* vert clair pour l'entête */
            color: #2e7d32;
        }

        tr:hover {
            background-color: #c8e6c9;
        }

        form {
            display: inline;
        }

        form button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #c62828;
        }

        a.action-link {
            color: #2e7d32;
            margin-right: 5px;
            text-decoration: none;
        }

        a.action-link:hover {
            text-decoration: underline;
        }
    </style>