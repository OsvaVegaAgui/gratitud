<?php
//header('Content-Type: text/html; charset=iso-8859-1');
session_start();
ini_set('error_reporting',0);
include 'includes/conexion.php';

$where="";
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

$totalVentas=0;
	
?>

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
            <tbody>
                <?php

                
                $mysqli->query("SET NAMES 'utf8'");
                $query="SELECT 
                idReserva,
                codigo_reserva as codigo,
                id_productos,
                cantidades,
                precios_individuales,
                date_format(fecha_compra, '%d-%m-%Y') as fecha
                FROM reservas WHERE estado = $_REQUEST[estado] AND pagada = 1 $where";
                $result = $mysqli->query($query);
                
                if ($result->num_rows>0) {
                    while($row = $result->fetch_array()) {
                        
                        $arrayPro = explode("|",$row['id_productos']);
                        $arrayPre = explode("|",$row['precios_individuales']);
                        $arrayCanti = explode("|",$row['cantidades']);

                        for ($i=1; $i < count($arrayPro); $i++) { 

                            
                            
                            if($art > 0){
                                if($arrayPro[$i] == $art){
                                    $totalVentas=$totalVentas+intval($arrayPre[$i]);
                                    include 'includes/conexion.php';
                                    $mysqli->query("SET NAMES 'utf8'");
                                    $query1="call buscarProductosPaginaXid($art)";

                                    $result1 = $mysqli->query($query1);

                                    if ($result1->num_rows>0) {
                                        while($row1 = $result1->fetch_array()) {
                                            $nomProducto = $row1['nombre'];
                                        }
                                    }

                                    echo "<tr>
                                            <td>$nomProducto</td>
                                            <td>$arrayCanti[$i]</td>
                                            <td>₡".number_format($arrayPre[$i], 2, '.', ',')."</td>
                                            <td>$row[fecha]</td>
                                            <td>$row[codigo]</td>
                                        </tr>";
                                }
                            }else{
                                $totalVentas=$totalVentas+intval($arrayPre[$i]);
                                include 'includes/conexion.php';
                                $mysqli->query("SET NAMES 'utf8'");
                                $query1="call buscarProductosPaginaXid($arrayPro[$i])";
                                
                                $result1 = $mysqli->query($query1);

                                if ($result1->num_rows>0) {
                                    while($row1 = $result1->fetch_array()) {
                                        $nomProducto = $row1['nombre'];
                                    }
                                }

                                echo "<tr>
                                        <td>$nomProducto</td>
                                        <td>$arrayCanti[$i]</td>
                                        <td>₡".number_format($arrayPre[$i], 2, '.', ',')."</td>
                                        <td>$row[fecha]</td>
                                        <td>$row[codigo]</td>
                                    </tr>";
                            }
                            
                            
                        }
                       
                    }
                }
                                                            
                ?>

                <tr>
                    <td colspan="4" align="right"><h4>Total:</h4></td>
                    <td>₡<?php echo number_format($totalVentas, 2, '.', ',')?> </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>



        <!-- Responsive Table js -->
<script src="assets/libs/admin-resources/rwd-table/rwd-table.min.js"></script>

<!-- Init js -->
<script src="assets/js/pages/table-responsive.init.js"></script>


<script>
function cargarReserva(idR){
	$(".modal-body").load("datos-reservas.php?id="+idR)
}	

function cambiarEstado(idR,valor,campo){
	$.ajax({
		type: "GET",
		url: "ajax/reservas-ajax.php",
		dataType: 'json',
		data: { 'funcion':'actualizarEstado','id':idR,'estado':valor,'campo':campo
		},
		success: function(response) 
		{                       
			if (response == 'ok')
			{	
				window.location.replace('lista-reservas.php')
			}
			else 
			{ 
				alert(response);
			}  
		},
	});
}

function eliminar(id){

	bootbox.confirm({
		size: 'small',
		message: 'Realmente desea ELIMINAR esta reserva?',
		callback: function(result) { 
			
			if(result == true){

				$.ajax({
					type: "GET",
					url: "ajax/reservas-ajax.php",
					dataType: 'json',
					data: { 'funcion':'eliminarReserva',
					'id':id
					},
					success: function(response) 
					{                       
						if (response == 'ok')
						{	
						setTimeout( function() {window.location.replace('lista-reservas.php'); }, 1000);
						}
						else 
						{ 
							alert(response);
							
						}  
					},
				});
			}
		}
	});


}

 $(document).ready(function(){


	
});
</script>