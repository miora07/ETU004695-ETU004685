<!-- <?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?> -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie d'une tournée</title>
</head>
<body>

    <form method="POST">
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

        <?php
echo "Le formulaire fonctionne !";
        ?>

        <label>Choisir une moto :</label>
        <select name="moto" required>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= htmlspecialchars($moto['id_moto']) ?>">
                    <?= htmlspecialchars($moto['marque'] . ' ' . $moto['modele'] . ' (' . $moto['immatriculation'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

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
