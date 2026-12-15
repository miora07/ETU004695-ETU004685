<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le pourcentage</title>
</head>
<body>
    <form action="/pourcentage" method="post">
    <h1>Modifier:</h1>
    <p>Date debut : <input type="date" name="date_debut"></p>
    <p>Versement minimum : <input type="number" name="versementMinimum" min="1" value="10000"></p>
    <p>Taux reduit : <input type="number" name="reduit" min="1" value="8"></p>
    <p>Taux normal  : <input type="number" name="normal" min="1" value="25"></p>
    <input type="submit" value="Modifier">
    </form>
</body>
</html>