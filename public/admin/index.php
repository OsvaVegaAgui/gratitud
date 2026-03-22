
<?php
$fechaactual = date('Y-m-d H:i:s');
?>
<!doctype html>
<html lang="en">

    <head>
    
        <meta charset="utf-8">
        <title>Login | Gratitud MS</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
        <meta content="Themesbrand" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon2.ico">
    
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">
    
    </head>

    <body background="assets/images/fondoadmin.jpg">

        <!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>

        <!-- Begin page -->
        <div ></div>
        <div class="account-pages mt-5 pt-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-5 col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="d-flex p-3" align='center'>
                                    <div style='width:100%'>
                                      <h2 class="font-size-22">Bienvenida</h2><br/>
                                        <a href="index.php" class="">
                                            <img src="assets/images/otras/logo.png" alt="" height="100" class="auth-logo logo-dark">
                                            <img src="assets/images/otras/logo.png" alt="" height="100" class="auth-logo logo-light">
                                        </a>
                                    </div>
                                    <!--
                                    <div class="ms-auto text-end">
                                        <h4 class="font-size-18">Bienvenido!</h4>
                                        <p class="text-muted mb-0">Ingresa tus datos.</p>
                                    </div>
                                    -->
                                </div>
                                <div class="p-3">
    
                                    <div class="form-horizontal">
    
                                        <div class="mb-3">
                                            <label class="form-label" for="username">Usuario</label>
                                            <input type="text" class="form-control" id="username" placeholder="Digite su usuario">
                                        </div>
    
                                        <div class="mb-3">
                                            <label class="form-label" for="userpassword">Contraseña</label>
                                            <input type="password" class="form-control" id="userpassword" placeholder="Digite su contraseña">
                                        </div>
    
                                        <div class="row mt-4" >
                                            <!-- <div class="col-sm-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="customControlInline">
                                                    <label class="form-check-label" for="customControlInline">
                                                        Remember me
                                                    </label>
                                                </div>
                                            </div> -->
                                            <div align="center">
                                                <button  style="background-color: #0e2834;"class="btn btn-primary w-md waves-effect waves-light login" type="submit">Log In</button>
                                            </div>
                                        </div>
    
                                    </div>
    
                                </div>
    
                            </div>
                        </div>
                        <div class="mt-5 text-center position-relative">
                            <p class="text-white-50"> © <script>document.write(new Date().getFullYear())</script>  Foxia. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</p>
                        </div>
    
                    </div>
                </div>
            </div>
        </div>

                             
        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <script src="assets/js/app.js"></script>
        
        <script type="text/javascript">
		 $(document).ready(function(){
		 		
		     $(".login").click(function() {
	 			var user = $("#username").val();
	 			var pass = $("#userpassword").val();
	 			
	 			$.ajax({
					type: "GET",
					url: "subir-fotos-ajax.php",
					dataType: 'json',
					data: { 'funcion':'login','usuario':user,'contra':pass},
					success: function(response) 
					{                       
					  if (response == 'ok')
					 {	
					 	window.location.replace("main.php");
					 }
					 else 
					 { 	
						 alert(response);
					 }  
					},
				});
	 		});
		   });
		</script>

    </body>
</html>
