<?php
include 'includes/conexion.php';
$mysqli->query("SET NAMES 'utf8'");
$query="call buscarOrdenXid($_REQUEST[id])";
$result = $mysqli->query($query);

if ($result->num_rows>0) {
   while($row = $result->fetch_array()) {
      $codigo= $row['codigo'];
      $productos = $row['id_productos'];
      $cantidades= $row['cantidades'];
      $precios = $row['precios_individuales'];
        $nombresPers = $row['nombres_personalizados'];
      $fecha = $row['fecha'];
      $metodo = $row['metodo_pago'];
      $cliente = $row['nom_cliente']." ".$row['apellido'];
      $telefono = $row['telefono'];
      $correo = $row['correo'];

      switch ($metodo) {
          case '1': $tipoMetodo="Tarjeta"; break;
          case '2': $tipoMetodo="Transferencia"; break;
          case '3': $tipoMetodo="Efectivo"; break;
          case '4': $tipoMetodo="Sinpe"; break;
      }

      $precioTotal = $row['precio_total'];
   
        $celular =preg_replace('/[^0-9]/', '', $telefono);
        echo"<h3 align='center'>Reserva #$codigo</h3><br/>
        <div style='width:46%;margin-right:20px;display:inline-block'> <p><b>Cliente:</b>: <br/> $cliente</p></div>
        <div style='width:48%;display:inline-block'> <p><b>Teléfono</b>: <br/> <a href='https://wa.me/$celular' target='_blank'>$telefono</a></p></div>

        <div style='width:46%;margin-right:20px;display:inline-block'> <p><b>Correo</b>: <br/> <a href='mailto:$correo'>$correo</a></p></div>
        <div style='width:48%;display:inline-block'><p><b>Medio de Pago</b>: <br/> $tipoMetodo</p> </div>

        <hr/>

        <div style='width:46%;margin-right:20px;display:inline-block'> <p><b>Canton</b>: <br/> $row[canton]</p></div>
        <div style='width:48%;display:inline-block'> <p><b>Distrito</b>: <br/> $row[distrito]</p></div>

        <div style='width:46%;margin-right:20px;display:inline-block'> <p><b>Fecha de compra</b>: <br/> $row[fecha]</p></div>
        <div style='width:48%;display:inline-block'><p><b>Código postal</b>: <br/> $row[codigo_postal]</p> </div>
        
        <p><b>Direccion</b>: $row[direccion]</p>
        <p><b>Notas</b>: $row[notas]</p>
        ";

    }
}
?>

<hr/>
<table style='width:100%'>
    <tr>
        <th style='width:80%;text-align:left;border-bottom:1px solid #E0E2E3;padding-bottom:20px'>Producto</th>
        <th style='width:20%;text-align:right;border-bottom:1px solid #E0E2E3;padding-bottom:20px'>Total</th>
    </tr>

    <?php
    $arrayPro = explode("|",$productos);
    $arrayPre = explode("|",$precios);
    $arrayCanti = explode("|",$cantidades);
    $arrayNombres = explode("|", (string)$nombresPers);

    for ($i = 1; $i < count($arrayPro); $i++) { 

        include 'includes/conexion.php';
        $mysqli->query("SET NAMES 'utf8'");
        $query  = "call buscarProductosPaginaXid($arrayPro[$i])";
        $result = $mysqli->query($query);

        $nomProducto = '';

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_array()) {
                $nomProducto = $row['nombre'];
            }
        }

        // Cantidad y total ya vienen de los arrays
        $cantidadItem = $arrayCanti[$i];
        $precioItem   = $arrayPre[$i];

        // Nombre personalizado alineado por posición
        $nombrePersItem = '';
        if (isset($arrayNombres[$i])) {
            $nombrePersItem = trim($arrayNombres[$i]);
        }

        // Texto a mostrar si hay personalización
        $textoPersonalizacion = '';
        if ($nombrePersItem !== '') {
            $nombreHTML = htmlspecialchars($nombrePersItem, ENT_QUOTES, 'UTF-8');
            $textoPersonalizacion = "<br><b style='color:#BD844C'>Portada personalizada: {$nombreHTML}</b>";
        }

        echo "<tr>
                <td style='width:80%;text-align:left;border-bottom:1px solid #E0E2E3'>
                    <p>$nomProducto <span> x $cantidadItem</span>{$textoPersonalizacion}</p>
                </td>
                <td style='width:20%;text-align:right;border-bottom:1px solid #E0E2E3'>
                    <span>₡" . number_format($precioItem, 2, '.', ',') . "</span>
                </td>
            </tr>";
    }


    
    ?>
    <tr>
        <td style='width:80%;text-align:right;border-bottom:1px solid #E0E2E3;padding-top:20px'><h4 style="padding-right:20px">Gran Total</h4></td>
        <td style='width:20%;text-align:right;border-bottom:1px solid #E0E2E3;padding-top:20px'><h4>₡<?php echo number_format($precioTotal, 2, '.', ',')?></h4></td>
    </tr>
    
</table>