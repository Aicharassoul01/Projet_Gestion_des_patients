<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle secrétaire</title>
</head>
<body>
    <h1>Ajouter une secrétaire</h1>

    <form action="{{ route('secretaires.store') }}" method="POST">
        @csrf
        Nom: <input type="text" name="nom"><br><br>
        Prénom: <input type="text" name="prenom"><br><br>
        Email: <input type="email" name="email"><br><br>
        Téléphone: <input type="text" name="telephone"><br><br>

        <button type="submit">Enregistrer</button>
    </form>
    <h2>role du secretaire </h2>
        <a href="{{ route('rendez_vous.index') }}"><h3>📞 Gestion RDV</h3></a>
         <a href="{{ route('patients.index') }}"><h3>📧 Coordonnées Patients</h3></a>
    
</body>
</html>
