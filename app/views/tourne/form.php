
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie d'une tournée</title>
</head>
<body>

    <form method="POST" action="/tournee">
        <label>Date et heure de début :</label>
        <input type="datetime-local"
               name="date_debut"
               id="date_debut"
               required>
        <br>

        <label>Date et heure de fin :</label>
        <input type="datetime-local"
               name="date_fin"
               id="date_fin"
               required>
        <br>

        <label>Montant de recette :</label>
        <input type="number" name="recette" required>
        <br>

        <label>Montant de carburant (Ar) :</label>
        <input type="number" name="carburant" required>
        <br>


        <label>Choisir une moto :</label>
        <select name="moto" required>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= htmlspecialchars($moto['id_moto']) ?>">
                    <?= htmlspecialchars($moto['marque'] . ' ' . $moto['modele'] . ' (' . $moto['immatriculation'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
            <br>
            
        <label>Choisir une zone :</label>
        <select name="zone" required>
            <?php foreach ($zones as $zone): ?>
                <option value="<?= htmlspecialchars($zone['id_zone']) ?>">
                    <?= htmlspecialchars($zone['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br>
         <label>Choisir un dépot :</label>
        <select name="depot" required>
            <?php foreach ($depot as $depot): ?>
                <option value="<?= htmlspecialchars($depot['id_depot']) ?>">
                    <?= htmlspecialchars($depot['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br>
         <label>Choisir un livreur :</label>
        <select name="livreur" required>
            <?php foreach ($livreur as $livreur): ?>
                <option value="<?= htmlspecialchars($livreur['id_livreur']) ?>">
                    <?= htmlspecialchars($livreur['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>


            <br>
                <input type="submit" value="Enregistrer">
    </form>

    <script>
        const debut = document.getElementById('date_debut');
        const fin = document.getElementById('date_fin');

        debut.addEventListener('change', function() {
            fin.min = debut.value;
        });
    </script>

</body>
</html>
