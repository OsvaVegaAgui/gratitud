<?php
//header('Content-Type: text/html; charset=iso-8859-1');
session_start();
ini_set('error_reporting',0);
include 'includes/conexion.php';
	
?>
<style>
input[type=checkbox] {
  transform: scale(2);
}
</style>

<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
    <thead>
        <tr>
            <th>#Reserva</th>
            <th>Cliente</th>
            <th>Teléfono</th>
			<th>Total</th>
            <th>Estado</th>
            <th>Impresión</th>
            <th>Datos</th>
			<th>Eliminar</th>
        </tr>
    </thead>
    <tbody>
    	<?php

		
    	$mysqli->query("SET NAMES 'utf8'");
		$query="SELECT * FROM reservas WHERE pagada = 1 AND estado = $_REQUEST[estado] ORDER BY idReserva DESC";
	    $result = $mysqli->query($query);
	    
	    if ($result->num_rows>0) {
			while($row = $result->fetch_array()) {
				$selected="";
				$selected2="";
				$celular =preg_replace('/[^0-9]/', '', $row['telefono']);
				echo "<tr>
					<td>$row[codigo_reserva]</td>
                    <td>$row[nom_cliente] $row[apellido]</td>
                    <td><a href='https://wa.me/$celular' target='_blank'>$row[telefono]</a></td>
                    <td>₡".number_format($row['precio_total'], 2, '.', ',')."</td>";
                    echo "<td>";
					if($_REQUEST['estado'] == 2){
						echo "<select onchange='cambiarEstado($row[idReserva],this.value,\"estado\")'>
								<option value='2'>Pendiente</option>
								<option value='1'>Confirmada</option>
						</select>";
					}else{
                        echo "Confirmada";
					}
                    echo "</td>";

                    echo "<td align='center'><a id='$row[idReserva]' class='imprimir btn btn-outline-secondary btn-sm eliminar' title='Edit'>
						<i class='fas fa-print'></i>
					</a></td>";


                    echo "<td align='center'><a onclick='cargarReserva($row[idReserva])' data-bs-toggle='modal' data-bs-target='#myModal' class='btn btn-outline-secondary btn-sm eliminar' title='Edit'>
						<i class='fas fa-file'></i>
					</a></td>
					
					<td align='center'><a onclick='eliminar($row[idReserva])' class='btn btn-outline-secondary btn-sm' title='Eliminar'>
						<i class='fas fa-trash-alt'></i>
					</a></td>";
				echo "</tr>";
			}
		}
	                                            	
    	?>
    </tbody>
</table>

<!-- sample modal content -->
<div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Required datatable js -->
<script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="assets/libs/jszip/jszip.min.js"></script>
<script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Responsive examples -->
<script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- Datatable init js -->
<script src="assets/js/pages/datatables.init.js"></script>

<script src="assets/js/bootbox.all.min.js"></script>


<script>

$( ".imprimir" ).click(function() {

    let id = $(this).attr("id");
  
    window.open('reporte/impresionVenta.php?idR='+id, '_blank');

});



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