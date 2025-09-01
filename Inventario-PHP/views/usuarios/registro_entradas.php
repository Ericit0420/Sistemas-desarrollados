<!DOCTYPE html>
<html lang="en">

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>



<?php require '../../includes/_db.php' ?>
<?php require '../../includes/_header.php' 



?>
<head>
    <!-- ... Otras etiquetas head ... -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- ... Otras etiquetas head ... -->
</head>

<div id= "content">
        <section>
        <div class="container mt-5">
<div class="row">
    
<div class="col-sm-12 mb-1">
<center><h1>Registro Entradas</h1></center>
<!-- <form method="POST" enctype="multipart/form-data">
    <input type="file" name="archivo" accept=".xls">
    <button type="submit" name="importar">Importar desde .xls</button>
</form> -->

<form method="POST" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <input type="text" name="busqueda" class="form-control bg-light border-0 small" placeholder="Buscar productos"
            aria-label="Search" aria-describedby="basic-addon2">
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
            <span class="material-icons">search</span>
            </button>
        </div>
    </div>
</form>

<form method="POST" class="form-inline">
            <div class="form-group mx-sm-3 mb-2">
                <label for="fecha" class="sr-only">Fecha</label>
                <input type="text" class="form-control" id="fecha" name="fecha" placeholder="Seleccionar fecha">
            </div>
            <button type="submit" class="btn btn-primary mb-2">Filtrar por fecha</button>
        </form>

<form method="POST" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <select name="destino" class="form-control bg-light border-0 small">
            <option value="Docentes">Docentes</option>
            <option value="opcion2">Opción 2</option>
        </select>
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
                <span class="material-icons">search</span>
            </button>
        </div>
    </div>
</form>

<form method="POST" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <select name="area" class="form-control bg-light border-0 small">
            <option value="Gesti?n Curricular">Gestion Curricular</option>
            <option value="Gesti?n Liderazgo">Liderazgo</option>
            <option value="Gesti?n Recursos">Recursos</option>
            <option value="Convivencia Escolar">Convivencia Escolar</option>
        </select>
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
                <span class="material-icons">search</span>
            </button>
        </div>
    </div>
</form>

<a href="registro_entradas.php"><input  class="btn btn-danger" type="button" value="Limpiar"></a>

    <a href="#"><input  class="btn btn-success" type="button" value="Generar .CSV"></a>
    
    <a href="#"><input  class="btn btn-danger" type="button" value="Generar .PDF"></a>
    <br>
    <br>



<table id="tabla"class="table table-striped table-hover">
<thead>

<tr>
<th>Codigo Operación</th>
<th>Fecha de registro</th>
<!-- <th>ID producto</th> -->
<th>Producto</th>
<th>Cantidad Agregada</th>
<th>Proveedor</th>
<th>Destino</th>
<th>Area</th>
<th>N° Factura</th>
<th>Precio</th>



</tr>

</thead>

<tbody>

<?php
    

if(isset($_POST['busqueda']) && !empty($_POST['busqueda'])){
$busqueda = $_POST['busqueda'];
$sql = "SELECT * FROM registro_suma WHERE producto LIKE '%$busqueda%'";
} 
elseif(isset($_POST['destino']) && !empty($_POST['destino'])){
    $busqueda = $_POST['destino'];
    $sql = "SELECT * FROM registro_suma WHERE destino LIKE '%$busqueda%'";
    }
elseif(isset($_POST['destino']) && !empty($_POST['destino'])){
        $busqueda = $_POST['destino'];
        $sql = "SELECT * FROM registro_suma WHERE destino LIKE '%$busqueda%'";
    } 
    elseif(isset($_POST['area']) && !empty($_POST['area'])){
        $busqueda = $_POST['area'];
        $sql = "SELECT * FROM registro_suma WHERE area LIKE '%$busqueda%'";
        
    } elseif(isset($_POST['fecha']) && !empty($_POST['fecha'])){
        $fecha = $_POST['fecha'];}


else {
$sql = "SELECT * FROM registro_suma";
}



 
$productos = mysqli_query($conexion, $sql);
if($productos -> num_rows > 0){
foreach($productos as $key => $row ){
                  
                    
?>

<!-- empieza la tabla-->
<tr>

<tr>
  <td class="<?php echo $row['categorias']; ?>"><?php echo $row['id']; ?></td>
  <td data-fecha="<?php echo $row['fecha']; ?>"><?php echo $row['fecha']; ?></td>
  <!-- <td data-idproducto="<?php echo $row['idproducto']; ?>"><?php echo $row['idproducto']; ?></td> -->
  <td data-producto="<?php echo $row['producto']; ?>"><?php echo $row['producto']; ?></td>
  <td data-nuevacantidad="<?php echo $row['nuevacantidad']; ?>"><?php echo $row['nuevacantidad']; ?></td>
  <td class="<?php echo $clase; ?>" data-proveedor="<?php echo $row['proveedor']; ?>"><?php echo $row['proveedor']; ?></td>
  <td data-destino="<?php echo $row['destino']; ?>"><?php echo $row['destino']; ?></td>
  <td data-area="<?php echo $row['area']; ?>"><?php echo $row['area']; ?></td>
  <td data-factura="<?php echo $row['factura']; ?>"><?php echo $row['factura']; ?></td>
  <td data-precio="<?php echo $row['precio']; ?>"><?php echo '$ '.$row['precio']; ?></td>
</tr>





</tr>


<?php
                      }
                    }
                        
else{

    ?>
    <tr class="text-center">
    <td colspan="4">No existe registros</td>
    </tr>
<?php
}
?>

</tbody>

</table>
</div>
</div>
</div>
</div>
        </section>


        <section>
            <div class= "container">
                <div class= "row">
                    <div class= "col-lg-9">
            </div>
        </section>
    </div>
    <?php require '../../includes/_footer.php' ?>
</html>
