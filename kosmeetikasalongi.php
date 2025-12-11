<?php
$file = "kosmeetikasalongi.json";
$data = json_decode(file_get_contents($file), true);

$otsi = strtolower($_GET['otsi'] ?? '');
$kuu  = $_GET['kuu'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Juuksuri- ja kosmeetikasalongi broneerimissüsteem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Kosmeetikasalongi broneerimissüsteem</h1>
</header>
<nav class="menu">
    <ul>
        <li><a href="kosmeetikasalongi.php">Broneerimissüsteem</a></li>
        <li><a href="lisamine.php">Lisa uus broneering</a></li>
    </ul>
</nav>

<h2>Otsing ja funktsioonid</h2>
<form method="get" action="">
    <label for="otsi">Otsi (nimi, salong, kuupäev):</label>
    <input type="text" id="otsi" name="otsi" value="<?= htmlspecialchars($otsi) ?>" oninput="this.form.submit()">
    <label for="kuu">Kuu:</label>
    <input type="month" name="kuu" value="<?= htmlspecialchars($kuu) ?>" onchange="this.form.submit()">
    <a href="kosmeetikasalongi.php" class="reset-btn">Tühista filtrid</a>
</form>

<table>
    <tr>
        <th>Salong</th>
        <th>Nimi</th>
        <th>Kuupäev</th>
        <th>Aeg</th>
        <th>Klient</th>
        <th>Telefon</th>
        <th>Teenus</th>
        <th>Makstud</th>
    </tr>
<?php
$tootajad = $data["Tootaja"] ?? [];
$ridu = [];

foreach ($tootajad as $tootaja) {
    $nimi = $tootaja["@attributes"]["nimi"];
    $salong = $tootaja["@attributes"]["salong"];
    $igapaevad = $tootaja["Igapaev"] ?? [];

    if (isset($igapaevad["@attributes"])) $igapaevad = [$igapaevad];

    foreach ($igapaevad as $paev) {
        $kuupaev = $paev["@attributes"]["kuupaev"];
        if ($kuu !== "" && strpos($kuupaev, $kuu) !== 0) continue;

        $aegad = $paev["Aeg"] ?? [];
        if (isset($aegad["@attributes"])) $aegad = [$aegad];

        foreach ($aegad as $aeg) {
            $aeg_attr = $aeg["@attributes"];
            $otsing_rida = strtolower($nimi . " " . $salong . " " . $kuupaev);
            if ($otsi && !str_contains($otsing_rida, $otsi)) continue;

            $ridu[] = [
                'salong' => $salong,
                'nimi' => $nimi,
                'kuupaev' => $kuupaev,
                'aeg' => $aeg_attr["aeg"] ?? '',
                'klient' => $aeg_attr["klient"] ?? '',
                'telefon' => $aeg_attr["telefon"] ?? '',
                'teenus' => $aeg_attr["teenus"] ?? '',
                'makstud' => $aeg_attr["makstud"] ?? '0'
            ];
        }
    }
}

function maksete_arvutamine(array $ridu): array {
    $makstud = count(array_filter($ridu, fn($r) => $r['makstud'] === '1'));
    $maksmata = count($ridu) - $makstud;
    return ['makstud' => $makstud, 'maksmata' => $maksmata];
}

if (empty($ridu)) {
    echo "<tr><td colspan='8' style='color:red;'>Tulemusi ei leitud.</td></tr>";
} else {
    foreach ($ridu as $r) {
        echo "<tr>
            <td>{$r['salong']}</td>
            <td>{$r['nimi']}</td>
            <td>{$r['kuupaev']}</td>
            <td>{$r['aeg']}</td>
            <td>{$r['klient']}</td>
            <td>{$r['telefon']}</td>
            <td>{$r['teenus']}</td>
            <td>" . ($r['makstud']=='1'?'Jah':'Ei') . "</td>
        </tr>";
    }

    $statistika = maksete_arvutamine($ridu);
    echo "<tr style='font-weight:bold; background-color:#f0f0f0;'>
            <td colspan='7'></td>
            <td>Makstud: {$statistika['makstud']}, Maksmata: {$statistika['maksmata']}</td>
          </tr>";
}
?>
</table>
<footer>
    <p>Valeria Allik &copy 2025</p>
</footer>
</body>
</html>
