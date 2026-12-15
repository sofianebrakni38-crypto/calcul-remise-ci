
<?php
require_once __DIR__ . '/../src/Remise.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>
    <h1>Calcul d'une remise de 10 %</h1>

    <form method="POST" action="">
        <label for="montant">Entrez un montant :</label>
        <input type="number" id="montant" name="montant"
               step="0.01" min="0" required>

        <button type="submit">Calculer</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST"
        && isset($_POST["montant"])
        && is_numeric($_POST["montant"])
        && $_POST["montant"] >= 0) {

        $montant = (float) $_POST["montant"];

        $objetRemise = new Remise();
        $resultat = $objetRemise->calcul($montant);

        echo "<h2>Résultat</h2>";
        echo "Montant initial : " . htmlspecialchars((string)$montant) . " €<br>";
        echo "Remise de 10 % : " . number_format($resultat, 2) . " €";
    }
    ?>
</body>
</html>
