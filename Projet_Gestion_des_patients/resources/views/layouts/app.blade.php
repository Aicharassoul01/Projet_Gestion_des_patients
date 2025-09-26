<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Cabinet Médical')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px;
            flex-shrink: 0;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin: 10px 0;
            padding: 8px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
            background: #ecf0f1;
        }
        header nav ul {
            display: flex;
            gap: 15px;
            list-style: none;
            padding-left: 0;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>📌 Menu</h3>
        <a href="{{ route('patients.index') }}">🧑 Patients</a>
        <a href="{{ route('rendez_vous.index') }}">📅 Rendez-vous</a>
        <a href="{{ route('ordonnance.index') }}">📜 Ordonnances</a>
        <a href="{{ route('dossiers.index') }}">📂 Dossiers médicaux</a>
        <a href="{{ route('secretaire.index') }}">👩‍💼 Secrétaires</a>
        <a href="{{ route('comptable.index') }}">💰 Comptables</a>
        <a href="{{ route('medecin.index') }}">🩺 Médecins</a>
        <a href="{{ route('facturations.index') }}">Gestion des Facturations</a>
           
           
    </div>

    <!-- Contenu principal -->
    <div class="content">
        <!-- Menu horizontal pour les vues dynamiques -->
        <header>
            <nav>
                <ul>
                    <li><a class="btn btn-primary" href="{{ route('vues.afficher', 'patients-actifs') }}">Patients Actifs</a></li>
                    <li><a class="btn btn-success" href="{{ route('vues.afficher', 'rendez-vous-parmedecin') }}">Rendez-vous par Médecin</a></li>
                    <li><a class="btn btn-info" href="{{ route('vues.afficher', 'historique-ordonnances') }}">Historique Ordonnances</a></li>
                </ul>
            </nav>
        </header>

        <!-- Zone de contenu dynamique -->
        @yield('content')
    </div>
</body>
</html>
