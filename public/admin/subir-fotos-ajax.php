<?php
session_start();
ini_set('display_errors',1);
error_reporting(0);
header('Content-type: application/json');
include 'includes/conexion.php';
// include('conexion.php');
$mysqli->query("SET NAMES 'utf8'");

	switch ($_REQUEST['funcion']){

		case'login'://CREA LAS COOKIES DEL SISTEMA
			$annoActual = date("Y");
			$query = "call buscarUsuariosAdmin('$_REQUEST[usuario]','$_REQUEST[contra]')";
 			$result = $mysqli->query($query);
			if($result->num_rows>0){
			   
				$row = $result->fetch_array();
				$_SESSION["idUsuario"]=$row['idUsuariosSistema'];
				$_SESSION["tipoUsuario"]=$row['id_tipo_usuario'];
				$_SESSION["nombreUsuario"]=$row['nombre']." ".$row['apellidos'];
				// setcookie("tipoUsuario", "$row[tipo]", time() + (60 * 60 * 24 * 2), '/');
				exit(json_encode("ok"));
			}else{
				exit(json_encode("Datos Incorrectos"));
			}
   		break;

		case 'agregarFotosProducto':


			$respuesta="";
			$id= $_REQUEST['id'];

			$micarpeta = "fotos/fotos_productos/$id";
			if (!file_exists($micarpeta)) {
				mkdir($micarpeta, 0777, true);
			}

			$carpeta = "fotos/fotos_productos/$id/";
			$uploadOk2 = 1;

			//INGRESA LA FOTO PRINCIPAL

			$target_file4 = $carpeta . basename($_FILES["archivo4"]["name"]);
			$destino5 = $carpeta.$_FILES['archivo4']['name'];
			$nomFile4 = $_FILES['archivo4']['name'];

			if ($_FILES["archivo4"]["size"] > 15000000) {
			    $respuesta= "Lo sentimos, el archivo $nomFile4 es demasiado grande. Tamaño máximo admitido: 15 MB";
			    $uploadOk2 = 0;
			}else{
				if (move_uploaded_file($_FILES["archivo4"]["tmp_name"], $target_file4)) {
				} 
				else { $uploadOk2 = 0; $respuesta= "Lo sentimos, hubo un error subiendo el archivo."; }
			}

			// Check if $uploadOk is set to 0 by an error
			if ($uploadOk2 != 0) {

				$mysqli->query("SET NAMES 'utf8'");
				$queryInsert = "call registrarFotosProducto($id,'$destino5',1)";
				$mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			}


			//INICIA INGRES DEL RESTO DE LAS FOTOS
			$conteo = count($_FILES["archivos"]["name"]);
			for ($i = 0; $i < $conteo; $i++) {

				$uploadOk = 1;
			
				$target_file4 = $carpeta . basename($_FILES["archivos"]["name"][$i]);
				
				$destino4 = $carpeta.$_FILES['archivos']['name'][$i];
				$nomFile4 = $_FILES['archivos']['name'][$i];
		
				if ($_FILES["archivos"]["size"][$i] > 15000000) {
					$respuesta= "Lo sentimos, el archivo $nomFile4 es demasiado grande. Tamaño máximo admitido: 15 MB";
					$uploadOk = 0;
				}else{
					if (move_uploaded_file($_FILES["archivos"]["tmp_name"][$i], $target_file4)) {
						$valoresInsertArchivos .=",'$destino4'";
					} 
					else { $uploadOk = 0; $respuesta= "Lo sentimos, hubo un error subiendo el archivo."; }
				}
					
					
				// Check if $uploadOk is set to 0 by an error
				if ($uploadOk != 0) {
					$mysqli->query("SET NAMES 'utf8'");
					$queryInsert = "call registrarFotosProducto($id,'$destino4',0)";
					$mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
				
				$respuesta= "ok";
				}
			
			}
			
			
			exit(json_encode($respuesta));

		break;
		
	}
	
?>