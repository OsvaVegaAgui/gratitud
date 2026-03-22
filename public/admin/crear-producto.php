<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
  header('location: index.php');
}
ini_set('error_reporting',0);
include 'includes/conexion.php';
?>

<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Crear Productos</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
        <meta content="Themesbrand" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon2.ico">
    	
    	<link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="assets/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet">
    	
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">
    </head>

    <body data-sidebar="colored">

   <?php include 'includes/header.php'; ?>                


            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                     
					<div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 align="center" class="card-title">Formulario Crear Producto</h4>
                                     
                     				</div> <!-- end card-body -->
                                </div>
                            </div> <!-- end col -->
                            
                            <div class="col-md-6">
                                <div class="card card-body">

                                                                       
                                    <div class="form-horizontal" action="">
                                		<div class="mb-3">
                                            <label class="form-label" for="txtNombre">NOMBRE DEL PRODUCTO</label>
                                            <input type="text" class="form-control form-control-lg" id="txtNombre" value="" placeholder="Digite el nombre del producto">
                                        </div>
									
                                        <div class="mb-3">
                                            <label id="lblCategorias" class="form-label" for="slcRegionOrigen">CATEGORIA DEL PRODUCTO</label>
                                            <select class="select2 form-control select2-multiple" multiple="multiple" multiple data-placeholder="Seleccione las categorías" id="slcCategorias">
                                                <?php
                                                    include 'includes/conexion.php';
                                                    $mysqli->query("SET NAMES 'utf8'");
                                                    $query2="call cargarTodasCategoriasProductos()";
                                                    $result2 = $mysqli->query($query2);
                                                    
                                                    if ($result2->num_rows>0) {
                                                        while($row2 = $result2->fetch_array()) {
                                                            echo "<option value='$row2[idCategoriaProducto]'>$row2[nom_categoria]</option>";
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="txtVideo">VIDEO DEL PRODUCTO</label>
                                            <input type="url" class="form-control form-control-lg" id="txtVideo" value="" placeholder="Digite el link">
                                        </div>

                                        <div class="mb-3">
                                                <label id="lblFp" class="form-label">FOTO PRINCIPAL DEL PRODUCTO</label>
                                                <input id='archivo4' name='archivo4' type="file" class="filestyle" data-buttonname="btn-secondary">
                                        </div>

                                        <div class="mb-3">
                                                <label id="lblFs" class="form-label">FOTOS DEL PRODUCTO</label>
                                                <input id='archivo5' name='archivo5' type="file" class="filestyle" data-buttonname="btn-secondary" multiple>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card card-body">

                                    <div class="mb-3">
                                            <label class="form-label" for="txtInventario">CANTIDAD EN INVENTARIO</label>
                                            <input type="number" class="form-control form-control-lg" id="txtInventario" value="" placeholder="Digite la cantidad en inventario">
                                    </div>

                                    <div class="mb-3">
                                            <label class="form-label" for="txtPrecio">PRECIO DEL PRODUCTO</label>
                                            <input type="number" class="form-control form-control-lg" id="txtPrecio" value="" placeholder="Digite el precio del producto">
                                    </div>

                                    <div class="mb-3">
                                            <label class="form-label" for="txtDescuento">DESCUENTO DEL PRODUCTO</label>
                                            <input type="number" class="form-control form-control-lg" id="txtDescuento" value="0" placeholder="Digite el descuento del producto">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="textDescCorta">DESCRIPCIÓN CORTA DEL PRODUCTO</label>
                                        <textarea id="textDescCorta" class="form-control" rows="3" placeholder="Digite la descripción"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="elmi">DESCRIPCIÓN LARGA DEL PRODUCTO</label>
                                            <textarea id="elm1" name="area"></textarea>
                                        </div>
                     				</div> <!-- end card-body -->
                                </div>
                            </div> <!-- end col -->
                            
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                    	
                                        <div style="display: none;display: none" id="mensaje" class="alert alert-info" role="alert">
                                            <strong>Información</strong> almacenada satisfactoriamente.
                                        </div>
                                        
                                        <div style="text-align:center;display: none;" id="cargando">
                                            <img src="assets/images/cargando.gif" height="50px">
                                        </div>
                                        
                                        <div align="center">
                                                <button class="btn btn-primary w-md waves-effect waves-light login crearProducto" type="submit">Guardar</button>
                                        </div>
                                     
                     				</div> <!-- end card-body -->
                                </div>
                            </div> <!-- end col -->
                            
                    </div> <!-- end row -->
                           
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <footer style='left:0px' class="footer text-center">
                    © <script>document.write(new Date().getFullYear())</script> Foxia <span class="d-none d-sm-inline-block"> - Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand.</span>
                </footer>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div data-simplebar class="h-100">
                <div class="rightbar-title px-3 py-4">
                    <a href="javascript:void(0);" class="right-bar-toggle float-end">
                        <i class="mdi mdi-close noti-icon"></i>
                    </a>
                    <h5 class="m-0">Settings</h5>
                </div>

                <!-- Settings -->
                <hr class="mt-0">
                <h6 class="text-center mb-0">Choose Layouts</h6>

                <div class="p-4">
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch">
                        <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.css">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox"  id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>
            
            
                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

                             
        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        
        <script src="assets/libs/select2/js/select2.min.js"></script>
        <script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="assets/libs/spectrum-colorpicker2/spectrum.min.js"></script>
        <script src="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <script src="assets/libs/admin-resources/bootstrap-filestyle/bootstrap-filestyle.min.js"></script>
        <script src="assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>
    
        <script src="assets/js/pages/form-advanced.init.js"></script>

        <!--tinymce js-->
        <script src="assets/libs/tinymce/tinymce.min.js"></script>

        <!-- init js -->
        <script src="assets/js/pages/form-editor.init.js"></script>

        <script src="assets/js/app.js"></script>
        
        <script>
        
        const $inputArchivos = document.querySelector("#archivo5");

         $(document).ready(function(){
         	
         	$('.tipoTransporte').change(function() {
         		
         		if($(this).val() == 2){
         			$("#txtHorario").val("Anytime");
         		}else{
         			$("#txtHorario").val("");
         		}
         		
		 		
		    });
	    	
	    	$('.crearProducto').click(function(e) {

                e.preventDefault(); 

                var desLarga = tinymce.get("elm1").getContent();
                const archivosParaSubir = $inputArchivos.files;

                var camposVacios=0;

                if($("#slcCategorias").val() == ""){$("#lblCategorias").css("color","red"); camposVacios=1;
                }else{$("#lblCategorias").css("color","#212529")}

                if($("#archivo5").val() == ""){$("#lblFs").css("color","red");camposVacios=1;
                }else{$("#lblFs").css("color","#212529")}

                if($("#archivo4").val() == ""){$("#lblFp").css("color","red");camposVacios=1;
                }else{$("#lblFp").css("color","#212529")}

                const $btn = $(this); // AGREGADO

                if(camposVacios==0){

                   $btn.prop('disabled', true).hide(); // AGREGADO
                  $("#mensaje").hide();               // AGREGADO
                  $("#cargando").show();              // AGREGADO

                    $.ajax({
                        type: "POST",
                        url: "ajax/productos-ajax.php",
                        dataType: 'json',
                        data: { 'funcion':'crearProducto',
                        'nombre':$("#txtNombre").val(),
                        'categorias':$("#slcCategorias").val(),
                        'inventario':$("#txtInventario").val(),
                        'precio':$("#txtPrecio").val(),
                        'video':$("#txtVideo").val(),
                        'descuento':$("#txtDescuento").val(),
                        'descCorta':$("#textDescCorta").val(),
                        'descLarga':desLarga
                        },
                        success: function(response) 
                        {
                        
                            if (response != '')
                            {
                                if ($('#archivo4').val()) { 
                                    var inputFileImage4 = document.getElementById("archivo4");
                                    var file4 = inputFileImage4.files[0];
                                    
                                    var data = new FormData();

                                    for (const archivo of archivosParaSubir) {
                                        data.append("archivos[]", archivo);
                                    }
                                    data.append('funcion','agregarFotosProducto');
                                    data.append('archivo4',file4);
                                    data.append('id',response);
                                    
                                    $.ajax({
                                        url: "subir-fotos-ajax.php",        // Url to which the request is send
                                        type: "POST",             // Type of request to be send, called as method
                                        data: data, 			  // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                                        contentType: false,       // The content type used when sending data to the server.
                                        cache: false,             // To unable request pages to be cached
                                        processData:false,        // To send DOMDocument or non processed data file it is set to false
                                        success: function(response2)   // A function to be called if request succeeds
                                        {
                                            
                                            if(response2=='ok'){	
                                                // AGREGADO: Finalización correcta -> ocultar cargando, mostrar botón, mostrar mensaje y refrescar
                                                $("#cargando").hide();               // AGREGADO
                                                $btn.show().prop('disabled', false); // AGREGADO
                                                $("#mensaje").fadeIn();              // AGREGADO
                                                setTimeout( function() {window.location.replace('crear-producto.php'); }, 4000);
                                            }
                                            else {
                                                alert(response2);
                                                // AGREGADO: En error, restaurar UI
                                                $("#cargando").hide();               // AGREGADO
                                                $btn.show().prop('disabled', false); // AGREGADO
                                            }
                                        },

                                        error: function(xhr, status, err){ // AGREGADO
                                            alert("Error al subir las fotos: " + (err || status)); // AGREGADO
                                            $("#cargando").hide();               // AGREGADO
                                            $btn.show().prop('disabled', false); // AGREGADO
                                        }


                                    });
                                }else{
                                    // AGREGADO: Si no hay archivo4, cerrar flujo igual
                                    $("#cargando").hide();               // AGREGADO
                                    $btn.show().prop('disabled', false); // AGREGADO
                                    $("#mensaje").fadeIn();              // AGREGADO
                                    setTimeout( function() {window.location.replace('crear-producto.php'); }, 4000);
                                }
                            
                            }
                            else 
                            { 
                                // El archivo devolvio un error muestrelo
                                alert("Ocurrió un problema creando el producto."); // AGREGADO
                                // AGREGADO: Restaurar UI en caso de respuesta vacía
                                $("#cargando").hide();               // AGREGADO
                                $btn.show().prop('disabled', false); // AGREGADO
                                
                            }  
                        },

                        error: function(xhr, status, err){ // AGREGADO
                            alert("Error en la solicitud: " + (err || status)); // AGREGADO
                            $("#cargando").hide();               // AGREGADO
                            $btn.show().prop('disabled', false); // AGREGADO
                        }
                    }); 
                }else{
                    alert("Campos Requeridos en Blanco");
                    // AGREGADO: Asegurar que el cargando no quede visible y el botón vuelva si hubo validación fallida
                    $("#cargando").hide();               // AGREGADO
                    $btn.show().prop('disabled', false); // AGREGADO
                }
		    });
	    	
	    });
		</script>
    </body>
</html>
