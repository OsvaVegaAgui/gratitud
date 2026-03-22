<?php
ini_set('display_errors',1);
error_reporting(0);
header('Content-type: application/json');
include '../includes/conexion.php';
session_start();
$mysqli->query("SET NAMES 'utf8'");
	
	switch ($_REQUEST['funcion']){
		case'crearBlog'://CREA UN TRANSPORTE NUEVO
			
			$respuesta="";
			$id= $_REQUEST['id'];

			$micarpeta = "../fotos/fotos_blog/$id";
			if (!file_exists($micarpeta)) {
				mkdir($micarpeta, 0777, true);
			}

			$carpeta = "../fotos/fotos_blog/$id/";
			$carpeta2 = "fotos/fotos_blog/$id/";
			$uploadOk2 = 1;

			//INGRESA LA FOTO PRINCIPAL

			$target_file4 = $carpeta . basename($_FILES["archivo4"]["name"]);
			$destino5 = $carpeta2.$_FILES['archivo4']['name'];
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

                $queryInsert = 'call registrarBlog("'.$_REQUEST['nombre'].'","'.addslashes($_REQUEST['descCorta']).'","'.addslashes($_REQUEST['descLarga']).'","'.$destino5.'","'.$_REQUEST['autor'].'","'.$_REQUEST['fecha'].'")';
	            $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));

                $respuesta="ok";
			}

			exit(json_encode("$respuesta"));
   		break;

		case'editarBlog'://MODIFICA UN TRANSPORTE
			$queryInsert = 'call editarBlogs('.$_REQUEST['id'].',"'.$_REQUEST['nombre'].'","'.addslashes($_REQUEST['descCorta']).'","'.addslashes($_REQUEST['descLarga']).'","'.$_REQUEST['autor'].'","'.$_REQUEST['fecha'].'")';
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));

            exit(json_encode("ok"));
		
   		break;


		case'desactivarBlog'://MODIFICA UN TRANSPORTE
			$queryInsert = "UPDATE `blogs` SET activo = 0 WHERE idBlog = $_REQUEST[id]";
	        $mysqli->query($queryInsert) or die(json_encode("*".$mysqli->error.__LINE__));
			exit(json_encode("ok"));
		
   		break;
		

	}
	
?>