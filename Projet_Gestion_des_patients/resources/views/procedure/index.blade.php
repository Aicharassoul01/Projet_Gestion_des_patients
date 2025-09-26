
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
<body>
    <div class="container">
        <h1>📝 Liste des Procédures</h1>
            <a href="{{ route('patients.index') }}"><h2>👤Ajouter un patient</h2></a>
            <a href="{{ route('rendez_vous.index') }}"><h2>📅Planifier un Rendez_vous</h2></a>
            <a href="{{ route('facturations.index') }}"><h2>📄Facturer une consultation </h2></a>
        <a class="button" href="{{ route('procedures.create') }}">➕ Nouvelle Procédure Stockées</a>
        

        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Nom de la procédure</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($procedures as $proc)
                    <tr>
                        <td>{{ $proc->id }}</td>
                        <td>{{ $proc->patient_id }}</td>
                        <td>{{ $proc->medecin_id }}</td>
                        <td>{{ $proc->nom }}</td>
                        <td>{{ $proc->description }}</td>
                        <td>{{ $proc->date }}</td>
                        <td>
                            <a href="{{ route('procedures.show', $proc->id) }}">Voir</a> |
                            <a href="{{ route('procedures.edit', $proc->id) }}">Modifier</a> |
                            <form action="{{ route('procedures.destroy', $proc->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cette procédure ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
