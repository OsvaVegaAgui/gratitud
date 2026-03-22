<style>
	
	#ima{
		width: 20px;
	}
	
	.filaCabezas{
		background: #0e2834;
		color:white;
		cursor: pointer;
		width: 100%;
		font-size:16px;
		font-weight: bold;
		text-align: left;
		border: 1px solid #000;
	}

	.filaDatos{
		color:#000000;
		cursor: pointer;
		width: 100%;
		font-size:14px;
		/*padding-top: 10px;*/
		background: #FFFFFF;
	}

	.filaDatos2{
		background: #f2f2f2;
		color:#000000;
		cursor: pointer;
		width: 100%;
		font-size:14px;
		/*padding-top: 10px;*/
	}
	
	.filaReservador{
		background: #D7DBDD;
		color:#000000;
		cursor: pointer;
		width: 100%;
		font-size:14px;
		/*padding-top: 10px;*/
	}


	.celda1{
		width: 30%;
		text-align: left;
		padding: 8px;
	}
	.celda2{
		width: 20%;
		text-align:left;
		padding: 8px;
	}
	
	.celda3{
		width: 15%;
		padding: 8px;
		text-align:center;
	}
	.centrado {
	   /*padding: 30px;*/
	   /*font-size:20px;*/
	   width:100%;
	}
	
	.centrado2 {
	   width:100%;
	}
	
	.naranja{
		border-top: 3px double #922B21;
		border-bottom: 3px double #c6952e;
	}
	.texto{
		font-size:16px;
		line-height : 25px
	}
	
	.caja{
		width: 20px;
		height: 15px;
		border: 1px solid #333333;
	}
	
	.logoms{
	    width:250px;
	}
</style>
	
<?php
	session_start();
	ini_set('display_errors',1);
	error_reporting(0);
		

	$where="";
	$totalVentas=0;
	$art=0;

if(isset($_REQUEST['fi'])){
    $where= $where." AND fecha_compra >= '$_REQUEST[fi]'";
}

if(isset($_REQUEST['ff'])){
    $where= $where." AND fecha_compra <= '$_REQUEST[ff]'";
}

if(isset($_REQUEST['art'])){
    $art=$_REQUEST['art'];
}

?>

<div class='centrado' align="center">
	<h3 align="center">REPORTE DE VENTAS</h3>
	<img class="logoms" src='https://aspodologia.com/gratitudms/assets/img/logo/logo1.png' />
</div><br/><br/><br/>

<table class="centrado2" cellspacing="0" border="1">

<tr class='filaCabezas'>
	<td class='celda1' >Artículo</td>
	<td class='celda3' >Cantidad</td>
	<td class='celda2' >Precio</td>
	<td class='celda2' >Fecha</td>
	<td class='celda3' >#Reserva</td>
</tr>

<?php
	include '../includes/conexion.php';
	$mysqli->query("SET NAMES 'utf8'");
	$query="SELECT 
	idReserva,
	codigo_reserva as codigo,
	id_productos,
	cantidades,
	precios_individuales,
	date_format(fecha_compra, '%d-%m-%Y') as fecha
	FROM reservas WHERE estado = $_REQUEST[estado] AND pagada = 1 $where";
			
    $result = $mysqli->query($query) or die(json_encode("*".$mysqli->error.__LINE__));
    
    if ($result->num_rows>0) {
 
		while($row = $result->fetch_array()) {
				
			$arrayPro = explode("|",$row['id_productos']);
			$arrayPre = explode("|",$row['precios_individuales']);
			$arrayCanti = explode("|",$row['cantidades']);

			for ($i=1; $i < count($arrayPro); $i++) { 
			    $totalVentas=$totalVentas+intval($arrayPre[$i]);

				if($art > 0){
					if($arrayPro[$i] == $art){
						include '../includes/conexion.php';
						$mysqli->query("SET NAMES 'utf8'");
						$query1="call buscarProductosPaginaXid($art)";

						$result1 = $mysqli->query($query1);

						if ($result1->num_rows>0) {
							while($row1 = $result1->fetch_array()) {
								$nomProducto = $row1['nombre'];
							}
						}

						echo "<tr>
								<td class='celda1'>$nomProducto</td>
								<td class='celda3'>$arrayCanti[$i]</td>
								<td class='celda2'>".number_format($arrayPre[$i], 2, '.', ',')."</td>
								<td class='celda2'>$row[fecha]</td>
								<td class='celda3'>$row[codigo]</td>
							</tr>";
					}
				}else{
					include '../includes/conexion.php';
					$mysqli->query("SET NAMES 'utf8'");
					$query1="call buscarProductosPaginaXid($arrayPro[$i])";
					
					$result1 = $mysqli->query($query1);

					if ($result1->num_rows>0) {
						while($row1 = $result1->fetch_array()) {
							$nomProducto = $row1['nombre'];
						}
					}

					echo "<tr>
						<td class='celda1'>$nomProducto</td>
						<td class='celda3'>$arrayCanti[$i]</td>
						<td class='celda2'>".number_format($arrayPre[$i], 2, '.', ',')."</td>
						<td class='celda2'>$row[fecha]</td>
						<td class='celda3'>$row[codigo]</td>
					</tr>";
				}
				
				
			}
			
			
		}
	}
?>

                <tr>
                    <td colspan="4" align="right"><b>Total Ventas: </b></td>
                    <td><?php echo number_format($totalVentas, 2, '.', ',')?> </td>
                </tr>
</table>
