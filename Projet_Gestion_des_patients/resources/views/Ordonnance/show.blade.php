<!DOCTYPE html>
<html>
<head>
    <title>Détails de l'Ordonnance</title>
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
        .card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card p {
            margin: 10px 0;
        }
        a.button {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #43a047;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.button:hover {
            background-color: #388e3c;
        }
    </style>
</head>
<body>
    <h1>Détails de l'Ordonnance</h1>

    <div class="card">
        <p><strong>ID :</strong> {{ $ordonnance->id }}</p>
        <p><strong>Patient :</strong> {{ $ordonnance->patient_id }}</p>
        <p><strong>Diagnostic :</strong> {{ $ordonnance->diagnostic }}</p>
        <p><strong>Traitement :</strong> {{ $ordonnance->traitement ?? 'N/A' }}</p>
        <p><strong>Notes :</strong> {{ $ordonnance->notes ?? 'N/A' }}</p>
        <p><strong>Date d'ouverture :</strong> {{ $ordonnance->date_ouverture }}</p>

        <a class="button" href="{{ route('ordonnance.index') }}">🔙 Retour à la liste</a>
    </div>
</body>
</html>
