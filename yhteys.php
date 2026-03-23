<?php


$palvelin = "localhost";
$kayttaja = "root";
$salasana = "";
$tietokanta = "reseptileo";

$yhteys = new mysqli($palvelin, $kayttaja, $salasana, $tietokanta);

// Merkistö kuntoon (ääkköset toimii)
$yhteys->set_charset("utf8");

// Tarkistus (ei pakollinen koska mysqli_report käytössä)
if ($yhteys->connect_error) {
    die("Tietokantayhteys epäonnistui: " . $yhteys->connect_error);
}
?>