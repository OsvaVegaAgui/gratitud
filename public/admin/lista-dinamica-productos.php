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
            <th>Producto</th>
            <th>Categoria</th>
            <th>Precio</th>
			<th>Inventario</th>
            <th>Descuento</th>
            <th>Editar</th>
			<th>Eliminar</th>
        </tr>
    </thead>
    <tbody>
    	<?php

		
    	$mysqli->query("SET NAMES 'utf8'");
		$query="call buscarProductos()";
	    $result = $mysqli->query($query);
	    
	    if ($result->num_rows>0) {
			while($row = $result->fetch_array()) {
				echo "<tr>
					<td>$row[nombre]</td><td>";

                    include 'includes/conexion.php';
                    $query2="call buscarCategoriasXIdProducto($row[idProducto])";
                    $result2 = $mysqli->query($query2);
                    
                    if ($result2->num_rows>0) {
                        while($row2 = $result2->fetch_array()) {
                            echo "$row2[nom_categoria]";
                        }
                    }

                    echo "</td><td><input onchange='actualizarDatos($row[idProducto],\"precio\",\"p-\")' id='p-$row[idProducto]' style='width:100px' type='number' value='$row[precio]' /></td>
                    <td><input onchange='actualizarDatos($row[idProducto],\"inventario\",\"i-\")' id='i-$row[idProducto]' style='width:80px' type='number' value='$row[inventario]' /></td>
                    <td><input onchange='actualizarDatos($row[idProducto],\"descuento\",\"d-\")' id='d-$row[idProducto]' style='width:80px' type='number' value='$row[descuento]' /></td>
					<td align='center'><a href='editar-producto.php?id=$row[idProducto]' target='_blank' class='btn btn-outline-secondary btn-sm eliminar' title='Edit'>
						<i class='fas fa-edit'></i>
					</a></td>
					
					<td align='center'><a onclick='eliminar($row[idProducto])' class='btn btn-outline-secondary btn-sm' title='Eliminar'>
						<i class='fas fa-trash-alt'></i>
					</a></td>";
				echo "</tr>";
			}
		}
	                                            	
    	?>
    </tbody>
</table>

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
function actualizarDatos(idP,campo,idInput){
     var nuevo = $("#"+idInput+idP).val();

	 $.ajax({
		type: "GET",
		url: "ajax/productos-ajax.php",
		dataType: 'json',
		data: { 'funcion':'actualizarDatos','idP':idP,'campo':campo,'valor':nuevo
		},
		success: function(response) 
		{                       
			if (response == 'ok')
			{	
			//setTimeout( function() {window.location.replace('lista-pacientes.php'); }, 1000);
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
		message: 'Realmente desea ELIMINAR este producto?',
		callback: function(result) { 
			

			if(result == true){

				$.ajax({
					type: "GET",
					url: "ajax/productos-ajax.php",
					dataType: 'json',
					data: { 'funcion':'desactivarProducto',
					'id':id
					},
					success: function(response) 
					{                       
						if (response == 'ok')
						{	
						setTimeout( function() {window.location.replace('lista-productos.php'); }, 1000);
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