<?php

$id = $_GET['id'];
require_once ("../../includes/_db.php");
$consulta = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $consulta);
$productos = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="en">
<?php require '../../includes/_db.php' ?>
<?php require '../../includes/_header.php' ?>

<body>

<div class="container">
    <header>
    <center><h1>Editar Productos</h1></center>
</header>
    <div class="col-sm-6 offset-3 mt-5">
        <form action="../../includes/_functions.php" method="POST"  enctype="multipart/form-data" >
            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="id" class="form-label">ID producto: <b> <?php echo $productos ['id']; ?> </b></label>
                        
                    </div>
                </div>    
            
            <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text"  id="nombre" name="nombre" value="<?php echo $productos ['nombre']; ?>" class="form-control" required>
                    </div>
                </div>
                

                
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripcion *</label>
                        <input type="text"  id="descripcion" name="descripcion" value="<?php echo $productos ['descripcion']; ?>" class="form-control" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="color" class="form-label">Color *</label>
                        <input type="text"  id="color" name="color" value="<?php echo $productos ['color']; ?>"  class="form-control" required>
                    </div>
                </div>

            <div class="col-sm-6">
                <div class="mb-3">
                    <!-- <label for="precio" class="form-label">Precio *</label> 
                    <input type="number"  id="precio" name="precio"  value="<?php echo $productos ['precio']; ?>" class="form-control" required> -->
            </div>
        </div>
    </div>

<div class="row">
<div class="col-sm-6">
<div class="mb-3">

</div>
</div>

<div class="col-sm-6">

<div class="mb-3">

</div>


</div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="mb-3">
            <label for="categorias" class="form-label">Categorias *</label>
            <select name="categorias" id="categorias"  class="form-control" required>
                <option value=<?php echo $productos ['categorias']; ?> selected><?php echo $productos ['categorias']; ?></option>
                <option value="electronica">Electronica</option>
                <option value="muebles">Muebles</option>
                <option value="aseo">Aseo</option>
                <option value="libreria">Librería</option>
                <option value="asesoria">Asesorías y charlas</option>
                <option value="servicios">Servicios Externos</option>
                <option value="herramientas">Herramientas</option>
                <option value="software">Software</option>
                <option value="deportes">deportes</option>
                <option value="otros">Otros</option>

            </select>
        </div>   
    </div>
</div>
<div class="mb-3">
<div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <input type="file" class="form-control-file"  name="foto" id="foto">
            </div>
        </div>
    </div>
</div>

<div class="mb-3">
<input type="hidden" name="accion" value="editar_producto">
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
<button type="submit" class="btn btn-success">Guardar</button>
<button href="../" class="btn btn-reset">Cancelar</button>

</div>
</form>
</div>
</div>
</body>
<?php require '../../includes/_footer.php' ?>
</html>