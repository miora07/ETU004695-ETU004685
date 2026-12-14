<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
    <label>Date et heure de début :</label>
    <input
        type="datetime-local"
        name="date_debut"
        required
    >
    <br>
    <label>Date et heure de fin :</label>
    <input
        type="datetime-local"
        name="date_fin"
        required
    >
    <br>
    <label>Montant de recette:</label>
    <input type="number"
    name="recette"
    required>
    <br>
    <label>Montant de carburant (Ar) :</label>
    <input
        type="number"
        name="carburant"
        required
    >
</form>
</body>
</html>