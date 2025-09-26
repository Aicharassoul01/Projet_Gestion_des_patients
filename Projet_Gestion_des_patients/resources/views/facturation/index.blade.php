<!DOCTYPE html>
<html>
<head>
    <title>Liste des Facturations</title>
</head>
<body>
    <h1>📄 Liste des Facturations</h1>

    <a class="button" href="{{ route('facturations.create') }}">➕ Ajouter un facture</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Patient ID</th>
            <th>Montant</th>
            <th>Date Facture</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        @foreach($facturations as $facturation)
            <tr>
                <td>{{ $facturation->id }}</td>
                <td>{{ $facturation->patient_id }}</td>
                <td>{{ $facturation->montant }}</td>
                <td>{{ $facturation->date_facture }}</td>
                <td>{{ $facturation->statut }}</td>
                <td>
                    <a href="{{ route('facturation.show', $facturation->id) }}">Voir</a> |
                    <a href="{{ route('facturation.edit', $facturation->id) }}">Modifier</a> |
                    <form action="{{ route('facturation.destroy', $facturation->id) }}" method="POST" style="display:inline;">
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
<!DOCTYPE html>
<html>
<head>
    <title>Liste des Médecins</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
