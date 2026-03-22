<style>
   .col1{
      width:25%;;
   }

   .col2{
      width:25%;
   }
   
   .col3{
      width:100%;
   }
   
   .fila{
		width: 100%;
	}
	
	.centrado2 {
	   width:100%;
	}
   
</style>

<?php
$id = $_REQUEST['idR'];
include 'conexion.php';
$mysqli->query("SET NAMES 'utf8'");
$query="call buscarOrdenXid($id)";
$result = $mysqli->query($query);

if ($result->num_rows>0) {
   while($row = $result->fetch_array()) {
      $codigo= $row['codigo'];
      $productos = $row['id_productos'];
      $cantidades= $row['cantidades'];
      $precios = $row['precios_individuales'];
      $fecha = $row['fecha'];
      $metodo = $row['metodo_pago'];
      $cliente = $row['nom_cliente']." ".$row['apellido'];
      $telefono = $row['telefono'];
      $correo = $row['correo'];
      $tipoMetodo="Tarjeta";

      /*switch ($metodo) {
          case '1': $tipoMetodo="Tarjeta"; break;
          case '2': $tipoMetodo="Transferencia"; break;
          case '3': $tipoMetodo="Efectivo"; break;
          case '4': $tipoMetodo="Sinpe"; break;
      }*/

      $precioTotal = $row['precio_total'];
   
        $celular =preg_replace('/[^0-9]/', '', $telefono);
        
        echo"<h3 align='center'>Reserva #$codigo</h3><br/>";
        
        echo '<table class="centrado2" cellspacing="2" ><tr class="fila">';
        
            echo "
            <td class='col1'> <p><b>Cliente:</b>: <br/> $cliente</p></td>
            <td class='col1'> <p><b>Tel茅fono</b>: <br/> <a href='https://wa.me/$celular' target='_blank'>$telefono</a></p></td>
            <td class='col1'> <p><b>Correo</b>: <br/> <a href='mailto:$correo'>$correo</a></p></td>
            <td class='col1'> <p><b>Fecha Compra</b>: <br/> $row[fecha]</p></td>";
        
        echo '</tr></table>';

        echo "<hr/>";
        
        echo '<table class="centrado2" cellspacing="2" ><tr class="fila">';
        
            echo "
            <td class='col2'> <p><b>Provincia</b>: <br/> $row[provincia]</p></td>
            <td class='col2'> <p><b>Canton</b>: <br/> $row[canton]</p></td>
            <td class='col2'> <p><b>Distrito</b>: <br/> $row[distrito]</p></td>
            <td class='col2'> <p><b>C贸digo postal</b>: <br/> $row[codigo_postal]</p> </td>";
        
        echo '</tr></table>';
        
        echo '<table class="centrado2" cellspacing="2" ><tr class="fila">';
                echo "<td class='col3'><p><b>Direccion</b>: $row[direccion]</p></td>";
        echo '</tr></table>';
        
        echo '<table class="centrado2" cellspacing="2" ><tr class="fila">';
                echo "<td  class='col3'><p><b>Notas</b>: $row[notas]</p></td>";
        echo '</tr></table>';
        
        echo "<hr/>";
        
        $arrayPro = explode("|",$productos);
    $arrayPre = explode("|",$precios);
    $arrayCanti = explode("|",$cantidades);

    

    for ($i=1; $i < count($arrayPro); $i++) { 

        include 'conexion.php';
        $mysqli->query("SET NAMES 'utf8'");
        $query="call buscarProductosPaginaXid($arrayPro[$i])";
        $result = $mysqli->query($query);

        if ($result->num_rows>0) {
            while($row = $result->fetch_array()) {
                $nomProducto = $row['nombre'];
            }
        }
        
        echo "<p align='right'>$nomProducto <span> x $arrayCanti[$i]</span></p>";

       /* echo "<tr>
                <td style='width:80%;text-align:left;border-bottom:1px solid #E0E2E3'><p>$nomProducto <span> x $arrayCanti[$i]</span></p></td>
                <td style='width:20%;text-align:right;border-bottom:1px solid #E0E2E3'><span>₡".number_format($arrayPre[$i], 2, '.', ',')."</span></td>
            </tr>";*/
    }
        
        //echo "<p align='right'><b>Monto Total :</b>  &#162;".number_format($precioTotal, 2, '.', ',')."</p>";
    }
}
?>

<hr/>