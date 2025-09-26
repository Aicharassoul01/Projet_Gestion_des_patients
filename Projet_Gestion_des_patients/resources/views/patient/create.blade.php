<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un patient</title>
</head>
<body>
    <h1>Ajouter ou supprimer un patient</h1>
    <a href="{{ route('patients.index') }}">⬅ Retour à la liste des patients</a>

    <form action="{{ route('patients.store') }}" method="POST">
        @csrf
        Nom: <input type="text" name="nom"><br><br>
        Prénom: <input type="text" name="prenom"><br><br>
        Email: <input type="email" name="email"><br><br>
        Téléphone: <input type="text" name="telephone"><br><br>
        Adresse: <textarea name="adresse"></textarea><br><br>

        <button type="submit">Enregistrer</button>
        <button type="submit">supprimer</button>
    </form>
    <h2>Accès limité à son propre profil</h2>
    <li><a href="{{ route('rendez_vous.index') }}"><h3>📅Accès Rendez_vous</h3></a></li>
        <li><a href="{{ route('ordonnances.index') }}"><h3>💊Accès aux Ordonnances</h3></a></li>
           <li><a href="{{ route('dossiers.index') }}"><h3>📂 Accès aux Dossier_Medical</h3></a></li>
            <li><a href="{{ route('facturations.index') }}"><h3>Accès Facturations<h3></a></li>
        

    
</body>
</html>
