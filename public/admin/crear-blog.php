<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
  header('location: index.php');
}
ini_set('error_reporting',0);
include 'includes/conexion.php';

$query = "SELECT idBlog FROM blogs ORDER BY idBlog DESC LIMIT 1";
$result = $mysqli->query($query);
if($result->num_rows>0){
    $row = $result->fetch_array();
    $UltimoId=intval($row['idBlog'])+1;
}


?>

<!doctype html>
<html lang="en">

    <head>
    
        <meta charset="utf-8">
        <title>Crear Blogs</title>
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
                                        <h4 align="center" class="card-title">Formulario Crear Blogs</h4>
                                     
                     				</div> <!-- end card-body -->
                                </div>
                            </div> <!-- end col -->
                            
                            <div class="col-md-6">
                                <div class="card card-body">

                                                                       
                                    <div class="form-horizontal" action="">
                                		<div class="mb-3">
                                            <label class="form-label" for="txtNombre">TÍTULO DEL BLOG</label>
                                            <input type="text" class="form-control form-control-lg" id="txtNombre" value="" placeholder="Digite el titulo del blog">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="txtAutor">AUTOR DEL BLOG</label>
                                            <input type="text" class="form-control form-control-lg" id="txtAutor" value="" placeholder="Digite el autor del blog">
                                        </div>

                                        <div class="mb-3">
                                                <label class="form-label">FOTO PRINCIPAL DEL BLOG</label>
                                                <input id='archivo4' name='archivo4' type="file" class="filestyle" data-buttonname="btn-secondary">
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card card-body">

                                    <div class="mb-3">
                                            <label class="form-label" for="txtFecha">FECHA DE CREACIÓN DEL BLOG</label>
                                            <input type="date" class="form-control form-control-lg" id="txtFecha" value="">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="textDescCorta">DESCRIPCIÓN CORTA DEL BLOG</label>
                                        <textarea id="textDescCorta" class="form-control" rows="3" placeholder="Digite la descripción"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label" for="elmi">DESCRIPCIÓN LARGA DEL BLOG</label>
                                            <textarea id="elm1" name="area"></textarea>
                                        </div>
                     				</div> <!-- end card-body -->
                                </div>
                            </div> <!-- end col -->
                            
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                    	
                                        <div style="display: none" id="mensaje" class="alert alert-info" role="alert">
                                            <strong>Información</strong> almacenada satisfactoriamente.
                                        </div>
                                        
                                        <div align="center">
                                                <button class="btn btn-primary w-md waves-effect waves-light login crearBlog" type="submit">Guardar</button>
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
         $(document).ready(function(){
         
            $('.crearBlog').click(function() {
                var desLarga = tinymce.get("elm1").getContent();
                
                var inputFileImage4 = document.getElementById("archivo4");
                var file4 = inputFileImage4.files[0];
                
                var data = new FormData();

                data.append('funcion','crearBlog');
                data.append('archivo4',file4);
                data.append('nombre',$("#txtNombre").val());
                data.append('autor',$("#txtAutor").val());
                data.append('fecha',$("#txtFecha").val());
                data.append('descCorta',$("#textDescCorta").val());
                data.append('descLarga',desLarga);
                data.append('id',<?php echo $UltimoId; ?>);
                
                $.ajax({
                url: "ajax/blog-ajax.php",        // Url to which the request is send
                type: "POST",             // Type of request to be send, called as method
                data: data, 			  // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                contentType: false,       // The content type used when sending data to the server.
                cache: false,             // To unable request pages to be cached
                processData:false,        // To send DOMDocument or non processed data file it is set to false
                success: function(response2)   // A function to be called if request succeeds
                {
                    
                    if(response2=='ok'){	
                        $("#mensaje").show();
                        setTimeout( function() {window.location.replace('crear-blog.php'); }, 4000);
                    }
                    else 
                    {alert(response2)}  
                },
                });
    					 
					
					
		    });
	    	
	    });
		</script>

    </body>
</html>
