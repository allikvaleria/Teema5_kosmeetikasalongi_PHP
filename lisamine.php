<?php
$file = "kosmeetikasalongi.json";

if(isset($_POST['submit'])){
    unset($_POST['submit']);
    $newdata = [
        "@attributes" => [
            "nimi" => $_POST['nimi'],
            "salong" => $_POST['salong']
        ],
        "Igapaev" => [
            "@attributes" => [
                "kuupaev" => $_POST['kuupaev']
            ],
            "Aeg" => [
                "@attributes" => [
                    "aeg" => $_POST['aeg'],
                    "klient" => $_POST['klient'],
                    "telefon" => $_POST['telefon'],
                    "teenus" => $_POST['teenus'],
                    "makstud" => $_POST['makstud'] ?? '0'
                ]
            ]
        ]
    ];
    $data = json_decode(file_get_contents($file), true);

    if(!isset($data["Tootaja"])) $data["Tootaja"] = [];
    $data["Tootaja"][] = $newdata;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $teade = "<p style='color:green;'>Broneering edukalt lisatud!</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lisa broneering</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Lisa broneering</h1>
</header>
<nav class="menu">
    <ul>
        <li><a href="kosmeetikasalongi.php">Broneerimissüsteem</a></li>
        <li><a href="lisamine.php">Lisa uus broneering</a></li>
    </ul>
</nav>
<div class="lisamine">
    <h2>Uue broneeringu lisamine</h2>
    <?php if(isset($teade)) echo $teade; ?>
    <form action="" method="post">
        <label>Salong:</label>
        <input type="text" name="salong" required>
        <label>Nimi (meistri nimi):</label>
        <input type="text" name="nimi" required>
        <label>Kuupäev:</label>
        <input type="date" name="kuupaev" required>
        <label>Aeg:</label>
        <input type="time" name="aeg" required>
        <label>Klient:</label>
        <input type="text" name="klient" required>
        <label>Telefon:</label>
        <input type="text" name="telefon" required>
        <label>Teenus:</label>
        <input type="text" name="teenus" required>
        <label>Makstud (1 = Jah, 0 = Ei):</label>
        <input type="number" name="makstud" min="0" max="1" value="0" required>
        <input type="submit" name="submit" value="Lisa broneering">
    </form>
</div>
<footer>
    <p>Valeria Allik &copy 2025</p>
</footer>
</body>
</html>
