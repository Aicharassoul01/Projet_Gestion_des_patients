<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabinet Médical</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        /* Style général */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: rgba(144, 161, 158, 0.11);
        }

        h1 {
            text-align: center;
            padding: 25px;
            color: #333;
        }

        /* Menu principal */
        nav {
            background: #4caf50;
            padding: 35px 0;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav ul li {
            margin: 0 10px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Cartes */
        .cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px auto;
            max-width: 1200px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            width: 250px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card h2 {
            margin: 10px 0;
            font-size: 18px;
            color: #4caf50;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .card a {
            text-decoration: none;
            color: #4caf50;
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h1>Bienvenue au Cabinet Médical !</h1>

    <!-- Menu principal -->
    

    <!-- Cartes -->
    <div class="cards">
         <div class="card">
            <a href="{{ route('patients.index') }}">👤 Patients</a>
            </div>
                
           <div class="card">
         <a href="{{ route('secretaires.index') }}">📝 Secrétaires</a>
         </div>
        <div class="card">
            <a href="{{ route('comptables.index') }}">💰 Comptables</a>
            </div>
        <div class="card">
            <h2><a href="{{ route('vuegestionmedicales.index') }}">📊 Les Vues</a></h2>
        </div>
        <div class="card">
            <h2><a href="{{ route('triggers.index') }}">⚡ Voir les Triggers</a></h2>
        </div>
        <div class="card">
            <h2><a href="{{ route('procedures.index') }}">🛠️ Voir les Procédures</a></h2>
        </div>
    </div>

</body>
</html>
