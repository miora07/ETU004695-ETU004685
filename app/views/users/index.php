<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
</head>
<body>

    <h1>Liste des utilisateurs</h1>

    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Telephone</th>
        </tr>

        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['nom']) ?></td>
                <td><?= htmlspecialchars($u['prenom']) ?></td>
                <td><?= htmlspecialchars($u['telephone']) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
