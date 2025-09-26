<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Médecin</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9; /* vert très clair */
            padding: 20px;
        }

        h1 {
            color: #2e7d32; /* vert foncé */
        }

        form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #388e3c;
        }

        a {
            display: inline-block;
            margin-bottom: 15px;
            color: #2e7d32;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Ajouter un Médecin</h1>

    <a href="{{ route('medecins.index') }}">⬅ Retour à la liste des médecins</a>

    <form action="{{ route('medecins.store') }}" method="POST">
        @csrf
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" required>

        <label for="specialite">Spécialité :</label>
        <input type="text" name="specialite" id="specialite" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" required>

        <label for="telephone">Téléphone :</label>
        <input type="tel" name="telephone" id="telephone" required>

        <button type="submit">Ajouter</button>
    </form>
     <h2>role du medecin </h2>
        <li><a href="{{ route('patients.index') }}"><h3>📋Consulter les Patients</h3></a></li>
        <li><a href="{{ route('rendez_vous.index') }}"><h3>📅Fixer les Rendez_vous</h3></a></li>
        <li><a href="{{ route('ordonnances.index') }}"><h3>💊Prinscrir des Ordonnances</h3></a></li>
           <li><a href="{{ route('dossiers.index') }}"><h3>📂 Acce aux Dossier_Medical</h3></a></li>
    
</body>
</html>
