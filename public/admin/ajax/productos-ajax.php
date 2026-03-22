<?php
ini_set('display_errors',1);
error_reporting(0);
header('Content-type: application/json');
include '../includes/conexion.php';
session_start();
$mysqli->query("SET NAMES 'utf8'");
	
	switch ($_REQUEST['funcion']){
		case'crearProducto'://CREA UN TRANSPORTE NUEVO
			
			$queryInsert = 'call registrarProducto("'.$_REQUEST['nombre'].'","'.addslashes($_REQUEST['descCorta']).'","'.addslashes($_REQUEST['descLarga']).'",'.$_REQUEST['inventario'].','.$_REQUEST['precio'].','.$_REQUEST['descuento'].',"'.$_REQUEST['video'].'")';
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			
			$query = "SELECT idProducto FROM productos ORDER BY idProducto DESC LIMIT 1";
 			$result = $mysqli->query($query);
			if($result->num_rows>0){
				$row = $result->fetch_array();
				$UltimoId=$row['idProducto'];
			}

            for ($i=0; $i < count($_REQUEST['categorias']); $i++) { 
				$idCat = $_REQUEST['categorias'][$i];
				$queryInsert2 = "call registrarProductoCategoria($UltimoId,$idCat)";
				$mysqli->query($queryInsert2) or die(json_encode("*".$mysqli->error.__LINE__));
			}

			exit(json_encode("$UltimoId"));
   		break;

		case'editarProducto'://MODIFICA UN TRANSPORTE
			$queryInsert = 'call modificarProducto('.$_REQUEST['id'].',"'.$_REQUEST['nombre'].'","'.addslashes($_REQUEST['descCorta']).'","'.addslashes($_REQUEST['descLarga']).'",'.$_REQUEST['inventario'].','.$_REQUEST['precio'].','.$_REQUEST['descuento'].',"'.$_REQUEST['video'].'")';
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			
			$query = "DELETE FROM productos_categorias WHERE id_producto = $_REQUEST[id]";
			$mysqli->query($query) or die(json_encode("*".$mysqli->error.__LINE__));

			if($_REQUEST['categorias'] != ''){
                for ($i=0; $i < count($_REQUEST['categorias']); $i++) { 
					$idCat = $_REQUEST['categorias'][$i];
					$queryInsert2 = "call registrarProductoCategoria($_REQUEST[id],$idCat)";
					$mysqli->query($queryInsert2) or die(json_encode("*".$mysqli->error.__LINE__));
				}
            }


			exit(json_encode("$_REQUEST[id]"));
		
   		break;

		case'actualizarDatos'://MODIFICA UN TRANSPORTE
			$queryInsert = "UPDATE `productos` SET $_REQUEST[campo] = $_REQUEST[valor] WHERE idProducto = $_REQUEST[idP]";
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			exit(json_encode("ok"));
		
   		break;

		case'desactivarProducto'://MODIFICA UN TRANSPORTE
			$queryInsert = "UPDATE `productos` SET activo = 0 WHERE idProducto = $_REQUEST[id]";
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			exit(json_encode("ok"));
		
   		break;
		
	
	}
	
?>