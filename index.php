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

            echo "<table>";

            // Lettura delle intestazioni
            $intestazioni = fgetcsv($file, 0, ",", '"', "");

            echo "<tr>";

            foreach ($intestazioni as $colonna) {
                echo "<th>" . htmlspecialchars($colonna) . "</th>";
            }

            echo "</tr>";

            // Lettura dei dati
            while (($riga = fgetcsv($file, 0, ",", '"', "")) !== false) {

                echo "<tr>";

                foreach ($riga as $valore) {
                    echo "<td>" . htmlspecialchars($valore) . "</td>";
                }

                echo "</tr>";
            }

            echo "</table>";

            // Chiusura del file
            fclose($file);

        } else {
            echo "Errore nell'apertura del file CSV.";
        }
        ?>

    </body>
</html>