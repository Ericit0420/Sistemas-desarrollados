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
    <center><h1>Restar Stock de Producto</h1></center>
    </header>
    <div class="col-sm-6 offset-3 mt-5">
        <form action="../../includes/_functions.php" method="POST"  enctype="multipart/form-data" >
                <div class="row">
                    <div class="col-sm-6">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre: <b><?php echo $productos ['nombre']; ?></b></label>
                        </div>
                    </div>    
                
                    <div class="col-sm-6">
                    <div class="mb-3">
                            <label for="id" class="form-label">ID producto: <b> <?php echo $productos ['id']; ?> </b></label>
                            
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion:<b> <?php echo $productos ['descripcion']; ?></b></label>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="color" class="form-label">Color <b><?php echo $productos ['color']; ?></b></label>
                        </div>
                    </div>

                </div>
        
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad a restar</label>
                        <input type="number"  id="cantidad" name="cantidad"  value="<?php echo $productos ['cantidad']; ?>" class="form-control" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        
                        <label for="color" class="form-label">Foto: <b><img width="100" height="100" src="data:image;base64,<?php echo base64_encode($productos ['imagen']);  ?>" ></b></label>
                    </div>   
                </div>
            </div>

            
               
            <div class="mb-3">
                <input type="hidden" name="accion" value="restar_producto">
                <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                <button type="submit" class="btn btn-danger">- STOCK</button>
                <button href="../" class="btn btn-reset">Cancelar</button>
            </div>
        </form>
    </div>
</div>
</body>
<?php require '../../includes/_footer.php' ?>
</html>