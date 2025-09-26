<!DOCTYPE html>
<html>
<head>
    <title>Créer une facture</title>
</head>
<body>
<h1>Créer une Facture</h1>
<form method="POST" action="{{ route('facturations.store') }}">
    @csrf
    <label>Numéro:</label>
    <input type="text" name="numero"><br>
    
    <label>Date:</label>
    <input type="date" name="date_facturation"><br>
    
    <label>Montant:</label>
    <input type="text" name="montant"><br>
    
    <button type="submit">Enregistrer</button>
</form>
</body>
</html>
