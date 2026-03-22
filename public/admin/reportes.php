<!doctype html>
<html lang="en">

    <head>
    
        <meta charset="utf-8">
        <title>Responsive Table | Foxia - Responsive Bootstrap 5 Admin Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
        <meta content="Themesbrand" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="assets/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet">
    
        <!-- Responsive Table css -->
        <link href="assets/libs/admin-resources/rwd-table/rwd-table.min.css" rel="stylesheet" type="text/css">
    
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">

        <style>
        .imprimir {
            font: 700 1em;
            color: #fff; background-color: #0e2834;
            border: 1px solid #f7c4a9;
            border-radius: 5px;
            cursor: pointer;
            width: 70%; /* ie */
            overflow: visible; /* ie */
            padding: 3px 8px 2px 6px; /* ie */
        }
        </style>
    
    </head>

    <body data-sidebar="colored">

    <?php include 'includes/header.php'; ?> 

            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">


                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                    <!-- <h4 class="card-title">Filtros</h4> 

                                    <select style="width: 250px;display: inline-block;margin-right: 20px;margin-top: 20px" class="form-select" id="slcEstado" onchange="filtros()">
                                        <option value="2">Reservas Pendientes</option>
                                        <option value='1'>Reservas Confirmadas</option>
                                        <option value="3">Reservas Canceladas</option>
                                    </select>-->

                                    <div style="width:300px;display:inline-block; margin-right:20px">
                                        <fieldset>
                                            <legend>Fechas de Compras</legend>
                                            <div style="width:120px;display:inline-block; margin-right:20px">
                                                <input onchange="filtros()" id="fi" type="text" class="form-control" placeholder="Fecha de Inicio" onfocus="(this.type='date')"/>
                                            </div>

                                            <div style="width:120px;display:inline-block; margin-right:20px">
                                                <input onchange="filtros()" id="ff" type="text" class="form-control" placeholder="Fecha de Fin" onfocus="(this.type='date')"/>
                                            </div>
                                        </fieldset>
                                    </div>
                                    

                                    <div style="width:300px;display:inline-block; margin-right:20px">
                                        <fieldset>
                                            <legend>Artículos</legend>
                                            <select onchange="filtros()" class="select2 form-control select2-multiple" multiple="multiple" multiple id="slcArt">
                                                <?php
                                                    include 'includes/conexion.php';
                                                    $mysqli->query("SET NAMES 'utf8'");
                                                    $query2="call buscarProductos()";
                                                    $result2 = $mysqli->query($query2);
                                                    
                                                    if ($result2->num_rows>0) {
                                                        while($row2 = $result2->fetch_array()) {
                                                            echo "<option value='$row2[idProducto]'>$row2[nombre]</option>";
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </fieldset>
                                    </div>

                                    <div style="width:300px;display:inline-block; margin-right:20px">
                                        <fieldset>
                                            <legend>Generar Reporte</legend>
                                            <button class="imprimir"><img style="margin-right: 20px;" src="assets/images/impresora.png" alt="x" />Imprimir</button>
                                        </fieldset>
                                        
                                    </div>

                                    <br /><br /><br /><br />
                                    <div id="listaReportes">
                                        <div class="table-rep-plugin">
                                            <div class="table-responsive mb-0" data-bs-pattern="priority-columns">
                                                <table id="tech-companies-1" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Artículo</th>
                                                            <th data-priority="6">Cantidad</th>
                                                            <th data-priority="1">Precio</th>
                                                            <th data-priority="3">Fecha</th>
                                                            <th data-priority="6">#Reserva</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                        

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                
                <footer class="footer text-center">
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

                <!-- Responsive Table js -->
        <script src="assets/libs/admin-resources/rwd-table/rwd-table.min.js"></script>

        <!-- Init js -->
        <script src="assets/js/pages/table-responsive.init.js"></script>

        <script src="assets/js/app.js"></script>

        <script>
		function filtros(){
			
	 		var fi = $("#fi").val();
            var ff = $("#ff").val();
            var art = $("#slcArt").val();

            var parametro = "estado=1";
            var camposVacios = 0;

            if(fi != ""){
                camposVacios = 1;
                parametro = parametro+"&fi="+fi;
            }

            if(ff != ""){
                camposVacios = 1;
                parametro = parametro+"&ff="+ff;
            }

            if(art != ""){
                camposVacios = 1;
                parametro = parametro+"&art="+art;
            }

			if(camposVacios == 1){
                $("#listaReportes").load("lista-dinamica-reportes.php?"+parametro);
            }else{
                $("#listaReportes").load("lista-dinamica-reportes.php?estado=5");
            }
			
			
            
	 	}

         $(document).ready(function(){
	    	
	    	$( ".imprimir" ).click(function() {


                var fi = $("#fi").val();
                var ff = $("#ff").val();
                var art = $("#slcArt").val();

                var parametro = "estado=1";
                var camposVacios = 0;

                if(fi != ""){
                    camposVacios = 1;
                    parametro = parametro+"&fi="+fi;
                }

                if(ff != ""){
                    camposVacios = 1;
                    parametro = parametro+"&ff="+ff;
                }

                if(art != ""){
                    camposVacios = 1;
                    parametro = parametro+"&art="+art;
                }

                if(camposVacios == 1){
                    window.open('reporte/reporteAdministrador.php?'+parametro, '_blank');
                }


            });
	    });
	
		</script>

    </body>
</html>
