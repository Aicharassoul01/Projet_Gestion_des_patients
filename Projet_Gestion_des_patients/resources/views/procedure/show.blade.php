<body>
    <div class="container">
        <h1>🔍 Détails de la Procédure</h1>

        <p><strong>ID :</strong> {{ $procedure->id }}</p>
        <p><strong>Patient :</strong> {{ $procedure->patient_id }}</p>
        <p><strong>Médecin :</strong> {{ $procedure->medecin_id }}</p>
        <p><strong>Nom de la Procédure :</strong> {{ $procedure->nom }}</p>
        <p><strong>Description :</strong> {{ $procedure->description }}</p>
        <p><strong>Date :</strong> {{ $procedure->date->format('d/m/Y') }}</p>

        <a href="{{ route('procedures.edit', $procedure->id) }}">✏️ Modifier</a>
        <a href="{{ route('procedures.index') }}">⬅️ Retour à la liste</a>
    </div>
</body>
