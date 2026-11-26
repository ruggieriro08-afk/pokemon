<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Tabella Pokémon</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            margin: auto;
            background-color: white;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #2459a6;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #e6e6e6;
        }

        tr:hover {
            background-color: #cce0ff;
        }
    </style>
</head>
<body>

<h1>Elenco Pokémon</h1>

<?php

$file = fopen("pokemon (1).csv", "r");

if ($file !== false) {

    $pokemons = [];

    $intestazioni = fgetcsv($file, 0, ",", '"', "");

    while (($row = fgetcsv($file, 0, ",", '"', "")) !== false) {

        $pokemons[] = [
            "id" => (int) $row[0],
            "name" => (string) $row[1],
            "type1" => (string) $row[2],
            "type2" => (string) $row[3],
            "total" => (int) $row[4],
            "hp" => (int) $row[5],
            "attack" => (int) $row[6],
            "defense" => (int) $row[7],
            "sp_atk" => (int) $row[8],
            "sp_def" => (int) $row[9],
            "speed" => (int) $row[10],
            "generation" => (int) $row[11],
            "legendary" => $row[12] === "True"
        ];
    }

    fclose($file);

    echo "<table>";
    echo "<tr>";

    foreach ($intestazioni as $colonna) {
        echo "<th>" . htmlspecialchars($colonna) . "</th>";
    }

    echo "</tr>";

    foreach ($pokemons as $pokemon) {

        echo "<tr>";

        foreach ($pokemon as $valore) {

            if (is_bool($valore)) {
                $valore = $valore ? "True" : "False";
            }

            echo "<td>" . htmlspecialchars((string) $valore) . "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "Errore nell'apertura del file CSV.";
}

?>

</body>
</html>