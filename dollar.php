<?php
//codigo backend

$url = "https://open.er-api.com/v6/latest/USD";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$tasa = $data['rates']['MXN'];
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $dolares = floatval($_POST['dolares']);
    $pesos = $dolares * $tasa;
    echo "El resultado muy uwu del dolar es" . $pesos;
    
}


?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>conversor de dolares a pesos</title>
    </head>
    <body>
        <h1>Conversor de Dolares a Pesos</h1>
        <from method="post" action="">
            <label for="dolares">cantidad de dolares:</label>
            <input type="number" id="dolares" name="dolares" required>
            <button type="submit"> convertir </button> 
            

        </from>

</body>
</html>
     
