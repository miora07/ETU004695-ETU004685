<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie Versement Minimum</title>
</head>
<body>
    <h1>Saisie Versement Minimum</h1>
    <form method="POST" action="/versementMin">
        <label>Date et heure de début :</label>
        <input type="datetime-local"
               name="date_debut"
               id="date_debut"
               required>
        <br>
    <p>Montant du versement minimum : <input type="number" min="0" value="10000" name="versementMinimum"></p>
            <label>Choisir une moto :</label>
        <select name="moto" required>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= htmlspecialchars($moto['id_moto']) ?>">
                    <?= htmlspecialchars($moto['marque'] . ' ' . $moto['modele'] . ' (' . $moto['immatriculation'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>