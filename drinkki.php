<?php
include_once("yhteys.php");
include_once("naviAdmin.php");
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lisää resepti</title>
</head>
<body>

<h2>Lisää drinkkiresepti</h2>

<form action="lisääDrinkki.php" method="post">
    <input type="text" name="nimi" placeholder="Nimi" required>
    <br><br>

    <input type="text" name="juomalaji" placeholder="Juomalaji">
    <br><br>

    <table id="taulu">
        <tr>
            <th>Raaka-aine</th>
            <th>Raaka-aineen määrä</th>
            <th>Toiminto</th>
        </tr>
        <tr>
            <td>
                <select name="aines1">
                    <?php
                    $haku = "SELECT * FROM aines";
                    $tulos = $yhteys->query($haku);

                    if ($tulos && $tulos->num_rows > 0) {
                        while ($rivi = $tulos->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($rivi['Aines_ID']) . "'>" . htmlspecialchars($rivi['Nimi']) . "</option>";
                        }
                    } else {
                        echo "<option value=''>Ei aineksia</option>";
                    }
                    ?>
                </select>
            </td>
            <td>
                <input type="text" name="ainesMaara1" placeholder="Ainesmäärä" required>
            </td>
            <td>
                <button type="button">Lisää rivi</button>
            </td>
        </tr>
    </table>

    <br>
    <button type="submit" name="tallenna">Tallenna resepti</button>
</form>

</body>
</html>