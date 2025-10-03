<?php

define('PIEDRA1', "&#x1F91C;");
define('PIEDRA2', "&#x1F91B;");
define('TIJERAS', "&#x1F596;");
define('PAPEL', "&#x1F91A;");

function juegoPTp() {
    $opciones = ['Piedra', 'Papel', 'Tijera'];
    return $opciones[array_rand($opciones)];
}

$resultado = "";

$player1 = juegoPTp();
$player2 = juegoPTp();

if( $player1 === $player2 ) {
    $resultado = "Empate";

} elseif ($player1 === "Piedra" && $player2 === "Tijera" ||
          $player1 === "Papel" && $player2 === "Piedra" ||
          $player1 === "Tijera" && $player2 === "Papel") {
            $resultado = "Jugador 1 wins!";

} else {
    $resultado = "Jugador 2 wins!";
}

$jugador1emoji = $player1 === "Piedra" ? PIEDRA1 : ($player1 == "Papel" ? PAPEL : TIJERAS);
$jugador2emoji = $player2 === "Piedra" ? PIEDRA2 : ($player2 == "Papel" ? PAPEL : TIJERAS);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piedra papel tijera</title>
    <link rel="stylesheet" href="css/sytles.css">
</head>
<body>
    <p>Refresh</p>
    <br>
    <div>
        <div>
            <h2>Jugador 1</h2>
            <h1><?php echo $jugador1emoji; ?></h1>
        </div>
        <div>
            <h2>Jugador 2</h2>
            <h1><?php echo $jugador2emoji; ?></h1>
        </div>
        <div> 
            <h1><?php echo $resultado?></h1>
        </div>
    </div>
</body>
</html>