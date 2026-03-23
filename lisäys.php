<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Yhteys tietokantaan
$yhteys = new mysqli("localhost", "root", "", "reseptileo");
$yhteys->set_charset("utf8");

$viesti = "";
$virhe = "";

// Lisäys
if (isset($_POST["lisaa"])) {
    $nimi = trim($_POST["aines"]);

    if ($nimi === "") {
        $virhe = "Anna ainesosan nimi.";
    } else {
        // Tarkistus
        $tarkistus = $yhteys->prepare("SELECT Aines_ID FROM aines WHERE Nimi = ?");
        $tarkistus->bind_param("s", $nimi);
        $tarkistus->execute();
        $tulos = $tarkistus->get_result();

        if ($tulos->num_rows > 0) {
            $virhe = "Ainesosa on jo olemassa.";
        } else {
            // Lisäys
            $lisays = $yhteys->prepare("INSERT INTO aines (Nimi) VALUES (?)");
            $lisays->bind_param("s", $nimi);
            $lisays->execute();

            $viesti = "Ainesosa lisätty.";
        }
    }
}

// Haetaan ainekset
$ainekset = $yhteys->query("SELECT Aines_ID, Nimi FROM aines ORDER BY Nimi ASC");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Ainekset</title>
</head>
<body>

<h1>Aineksien lisäys</h1>

<?php if ($viesti): ?>
    <p><?= htmlspecialchars($viesti) ?></p>
<?php endif; ?>

<?php if ($virhe): ?>
    <p><?= htmlspecialchars($virhe) ?></p>
<?php endif; ?>

<h2>Lisää uusi aines</h2>

<form method="post">
    <input type="text" name="aines">
    <button type="submit" name="lisaa">Lisää</button>
</form>

<hr>

<h2>Lisätyt ainekset</h2>

<?php if ($ainekset->num_rows > 0): ?>
    <?php while ($rivi = $ainekset->fetch_assoc()): ?>
        <p>
            ID: <?= htmlspecialchars($rivi["Aines_ID"]) ?> |
            Ainesosa: <?= htmlspecialchars($rivi["Nimi"]) ?>
        </p>
    <?php endwhile; ?>
<?php else: ?>
    <p>Ei vielä aineksia.</p>
<?php endif; ?>

</body>
</html>