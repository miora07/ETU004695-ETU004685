<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie Versement du Jour</title>
</head>
<body>
    <h1>Voir Versement du Jour </h1>
        <?php if ($versementJour != null && $versementJour != "..." ) {  ?>
        <p>Moto : <?=$versementJour['marque']?> <?=$versementJour['modele']?> </p>
        <p>Versement du jour :
            <?=$versementJour['versement_jour']?>

    <?php } else { ?>
    <form method="POST" action="/versementJour">
        <label>Date et heure de début :</label>
        <input type="date"
               name="date_debut"
               id="date_debut"
               required>
        <br>
            <label>Choisir une moto :</label>
        <select name="moto" required>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= htmlspecialchars($moto['id_moto']) ?>">
                    <?= htmlspecialchars($moto['marque'] . ' ' . $moto['modele'] . ' (' . $moto['immatriculation'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Voir versement du jour</button>
    </form>
    <?php } ?>

</body>
</html>