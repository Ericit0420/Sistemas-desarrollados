<!DOCTYPE html>
<html lang="en">

<?php require '../../includes/_db.php' ?>
<?php require '../../includes/_header.php' ?>

<div id= "content">
        <section>
        <div class="container mt-5">
<div class="row">

<div class="col-sm-12 mb-3">
<center><h1>Productos</h1></center>

<a href="producto_agregar.php"><input  class="btn btn-primary" type="button" value="Agregar producto"></a>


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
<a href="index.php"><input  class="btn btn-danger" type="button" value="Limpiar"></a>





<!-- <button onclick="exportToPDF()">Exportar a PDF</button> -->
</div>
<div class="col-sm-12">
  <div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
    <tr>
    <th>Codigo</th>
    <th>Nombre</th>
    <th>Descripcion</th>
    <th>Color</th>
    <th>Precio</th>
    <th>Cantidad</th>
    <th>Cantidad minima</th>
    <th>Categorias</th>
    <th>Imagen</th>
    <th>Acciones</th>
  </tr>

</thead>

<tbody>


<?php

if(isset($_POST['busqueda']) && !empty($_POST['busqueda'])){
  $busqueda = $_POST['busqueda'];
  $sql = "SELECT * FROM productos WHERE nombre LIKE '%$busqueda%'";
} else {
  $sql = "SELECT * FROM productos";
}

$productos = mysqli_query($conexion, $sql);
if($productos -> num_rows > 0){
foreach($productos as $key => $row ){
  
?>


<!--funcion y estilos para celdas en error-->
<?php

if ($row['cantidad'] <= $row['cantidad_min']) {
  $color = '#F78E8E';
  $clase = 'problema';
} else {
  $clase = 'correcto';
}
}
}
// ...




// $sql = "SELECT * FROM productos";
// $productos = mysqli_query($conexion, $sql);
if($productos -> num_rows > 0){
foreach($productos as $key => $row ){
?>
<!--funcion y estilos para celdas en error-->
<?php

if ($row['cantidad'] <= $row['cantidad_min']) {
  $color = '#F78E8E';
  $clase = 'problema';
} else {
  $clase = 'correcto';
}
 
// ...

?>
<style>
      .problema{
        background-color: <?php echo $color?>;
        color: #000000;
    }
</style>
<!-- empieza la tabla-->
<tr>
<td <?php echo  'class="'.$row['categorias'] .'"'; ?>><?php echo $row['id']; ?></td>
<td><?php echo $row['nombre']; ?></td>
<td><?php echo $row['descripcion']; ?></td>
<td><?php echo $row['color']; ?></td>
<td><?php echo $row['precio']; ?>$</td>



<td <?php echo  'class="'.$clase .'"'; ?>><?php echo $row['cantidad']; ?></td>
<td><?php echo $row['cantidad_min']; ?></td>


<td><?php echo $row['categorias']; ?></td>
<td><img width="100" src="data:image;base64,<?php echo base64_encode($row['imagen']);  ?>" ></td>

<td>
  
 
  
  <a href="sumar.php?id=<?php echo $row['id']?>"><input  class="btn btn-success" type="button" value="Sumar Stock"></a>
  <br>
  
  <a href="restar.php?id=<?php echo $row['id']?>"><input  class="btn btn-danger" type="button" value="Restar Stock"></a><br>
  <a href="producto_editar.php?id=<?php echo $row['id']?>"><input  class="btn btn-warning" type="button" value="Editar"></a>
  <a href="producto_eliminar.php?id=<?php echo $row['id']?>">
    <div">
    Eliminar
    </div>
  </a>
</td>
</tr>


<?php
}
}else{

    ?>
    <tr class="text-center">
    <td colspan="4">No existe registros</td>
    </tr>

    <?php
}?>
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
