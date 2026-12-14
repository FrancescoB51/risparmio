<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Inserimento dati</h1>
    <form method="post" action="risparmio.php">
        <label>Inserisci stipendio mensile:</label><br>
        <input type="number" placeholder="Stipendio" name="stipendio"><br>
        <label>Inserisci spese mensili:</label><br>
        <input type="number" placeholder="Risparmio"name="risparmio"><br>
        <label>Inserisci l'obbiettivo di risparmio</label><br>
        <input type="number" placeholder="Obbiettivo"name="obbiettivo"><br><br>
        <button type="submit">Invia</button>
    </form>
</body>
</html>

<?php 

    $stipendio=$_POST["stipendio"];
    $spese=$_POST["spese"];
    $risparmi=$_POST["risparmio"];
    $obbiettivo=$_POST["obbiettivo"];
    $totale_accumulato=0;
    $mancanza=0;
    $avanzato=0;

    for ($mese=0; $mese<5; $mese++) { 
        //$stipendio=1000;
        //$spese=450;
        $risparmi=$stipendio-$spese;
        $totale_accumulato=$totale_accumulato+$risparmi;
    }

    $mancanza=$obbiettivo-$totale_accumulato;
    $avanzato=$totale_accumulato-$obbiettivo;

    if($totale_accumulato==$obbiettivo){
        echo("Hai raggiunto l'obbiettivo di risparmio!");
    }elseif($totale_accumulato<$obbiettivo){
        echo("Non hai raggiunto l'obbiettivo e ti mancano ".$mancanza."€");
    }else{
        echo("Hai superato la soglia dell'obbietivo e ti avanzano ".$avanzato."€");
    }


?>
