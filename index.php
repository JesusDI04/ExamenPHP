<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        // creacian de las variables
        $nombre_alumno = "Jesús Domínguez Infante";
        $modulo = "Desarrollo Web en Entorno Servidor";
        $nota_media = 7.5;
        $es_matriculado = true;
        $ifila = 0;
        $icolumna = 0;

        // cadenas de texto
        echo "<h1> $nombre_alumno </h1>";
        echo "<h2> $modulo </h2>";

        // if de nota media
        "Mi nota media actual es : $nota_media"; 
        'Mi nota media actual es : $nota_media';
        if ($nota_media >= 9) {
        echo "Sobresaliente";}
        elseif ($nota_media >= 7){
        echo "Notable";}
        elseif ($nota_media >= 5){
        echo "Aprobado";}
        else {
        echo "Suspenso";}
        // if de nota matricula
        if ($es_matriculado) {
        echo "Estado: Alumno matriculado";}
        else {
            echo "Estado: Alumno pendiente de matricula";}
        
        // bucle while de filas 
        while ($ifila = 5) {
            echo "Fila numero: $ifila";
            $ifila++;
        } 


        ?>



</body>
</html>