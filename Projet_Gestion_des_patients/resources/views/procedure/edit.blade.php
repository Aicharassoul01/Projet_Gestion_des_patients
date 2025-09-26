<body>
    <div class="container">
        <h1>✏️ Modifier la Procédure</h1>

        <form action="{{ route('procedures.update', $procedure->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label for="patient_id">Patient :</label>
                <input type="number" name="patient_id" id="patient_id" value="{{ old('patient_id', $procedure->patient_id) }}" required>
                @error('patient_id')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="medecin_id">Médecin :</label>
                <input type="number" name="medecin_id" id="medecin_id" value="{{ old('medecin_id', $procedure->medecin_id) }}" required>
                @error('medecin_id')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="nom">Nom de la Procédure :</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $procedure->nom) }}" required>
                @error('nom')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="description">Description :</label>
                <textarea name="description" id="description">{{ old('description', $procedure->description) }}</textarea>
                @error('description')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="date">Date :</label>
                <input type="date" name="date" id="date" value="{{ old('date', $procedure->date->format('Y-m-d')) }}" required>
                @error('date')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <button type="submit">Mettre à jour</button>
                <a href="{{ route('procedures.index') }}">Annuler</a>
            </div>
        </form>
    </div>
</body>
