<?php
ini_set('display_errors',1);
error_reporting(0);
header('Content-type: application/json');
include '../includes/conexion.php';
session_start();
$mysqli->query("SET NAMES 'utf8'");
	
	switch ($_REQUEST['funcion']){

		case'actualizarEstado'://MODIFICA UN TRANSPORTE
			if($_REQUEST['estado'] == 3){

				$mysqli->query("SET NAMES 'utf8'");
				$query="SELECT id_productos,cantidades FROM reservas WHERE idReserva = $_REQUEST[id]";
				$result = $mysqli->query($query);
				
				if ($result->num_rows>0) {
					while($row = $result->fetch_array()) {

						$arrayPro = explode("|",$row['id_productos']);
						$arrayCanti = explode("|",$row['cantidades']);

						for ($i=1; $i < count($arrayPro); $i++) {
							include '../includes/conexion.php';
							$query2="call buscarProductosPaginaXid($arrayPro[$i])";
							$result2 = $mysqli->query($query2);

							if ($result2->num_rows>0) {
								while($row2 = $result2->fetch_array()) {
									$nuevoInventario = intVal($row2['inventario']) + intVal($arrayCanti[$i]);
									include '../includes/conexion.php';
									$queryU = "UPDATE `productos` SET inventario = $nuevoInventario WHERE idProducto = $arrayPro[$i]";
									$mysqli->query($queryU) or die(json_encode("*".$mysqli->error.__LINE__));
								}
							}

						}

					}
					include '../includes/conexion.php';
					$queryInsert = "UPDATE `reservas` SET $_REQUEST[campo] = $_REQUEST[estado] WHERE idReserva = $_REQUEST[id]";
					$mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));

				}

			}else{
				$queryInsert = "UPDATE `reservas` SET $_REQUEST[campo] = $_REQUEST[estado] WHERE idReserva = $_REQUEST[id]";
				$mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			}
			exit(json_encode("ok"));
   		break;

        case'eliminarReserva'://MODIFICA UN TRANSPORTE

				$mysqli->query("SET NAMES 'utf8'");
				$query="SELECT id_productos,cantidades FROM reservas WHERE idReserva = $_REQUEST[id]";
				$result = $mysqli->query($query);
				
				if ($result->num_rows>0) {
					while($row = $result->fetch_array()) {

						$arrayPro = explode("|",$row['id_productos']);
						$arrayCanti = explode("|",$row['cantidades']);

						for ($i=1; $i < count($arrayPro); $i++) {
							include '../includes/conexion.php';
							$query2="call buscarProductosPaginaXid($arrayPro[$i])";
							$result2 = $mysqli->query($query2);

							if ($result2->num_rows>0) {
								while($row2 = $result2->fetch_array()) {
									$nuevoInventario = intVal($row2['inventario']) + intVal($arrayCanti[$i]);
									include '../includes/conexion.php';
									$queryU = "UPDATE `productos` SET inventario = $nuevoInventario WHERE idProducto = $arrayPro[$i]";
									$mysqli->query($queryU) or die(json_encode("*".$mysqli->error.__LINE__));
								}
							}

						}

					}
					include '../includes/conexion.php';
					$queryInsert = "DELETE FROM `reservas` WHERE idReserva = $_REQUEST[id]";
	        		$mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));

				}
			
			exit(json_encode("ok"));
   		break;

	}
	
?>