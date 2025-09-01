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
    <center><h1>Añadir Stock de Producto</h1></center>
    </header>
    <div class="col-sm-6 offset-3 mt-5">
        <form action="../../includes/_functions.php" method="POST"  enctype="multipart/form-data" >
                <div class="row">
                    <div class="col-sm-6">
                        
                        <div class="mb-3">
                            <label for="id" class="form-label">ID producto: <b> <?php echo $productos ['id']; ?> </b></label><br>

                            <label for="nombre" class="form-label">Nombre: <b></b></label>
                            <input type="text"  id="nombre" name="nombre"  value="<?php echo $productos ['nombre']; ?>" class="form-control" readonly>
                        </div>
                    </div>    
                
                    <div class="col-sm-6">
                    <div class="mb-3">
                            
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion:<b> <?php echo $productos ['descripcion']; ?></b></label><br>
                            <label for="color" class="form-label">Color <b><?php echo $productos ['color']; ?></b></label>

                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                        </div>
                    </div>

                </div>
        
            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad actual: <b></b></label>
                        <input type="number"  id="cantidad" name="cantidad"  value="<?php echo $productos ['cantidad']; ?>" class="form-control" readonly>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="mb-3">

                    </div>
                </div>
                
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3">
                        
                    <label for="proveedor" class="form-label">Proveedor <b>**</b></label>
                        <input type="text"  id="proveedor" name="proveedor"  value="" class="form-control" required>
                    </div>
                </div>
                
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Precio Unitario: <b>**</b></label>
                        <input type="number"  id="precio" name="precio"  value="<?php echo $productos ['precio']; ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="nuevacantidad" class="form-label">Stock a agregar: <b>**</b></label>
                        <input type="number"  id="nuevacantidad" name="nuevacantidad"  value="<?php echo $productos ['nuevacantidad']; ?>" class="form-control" required>
                    </div>
                    <div class="row">
                    <div class="col-sm-12">
                        <div class="mb-3">
                            <label for="area" class="form-label">Area que genera el gasto *</label>
                            <select type="text"name="area" id="area" class="form-control" required>
                                <option value="recursos">Gestión Recursos</option>
                                <option value="curricular">Gestión Curricular</option>
                                <option value="liderazgo">Gestión Liderazgo</option>
                                <option value="conv-escolar">Gestión convivencia escolar</option>                                    
                            </select>
                        </div>   
                    </div>
                    <div class="col-sm-12">
                        <div class="mb-3">
                            <label for="destino" class="form-label">Destino *</label>
                            <select name="destino" id="destino" class="form-control" required>                                    
                                <option value="establecimiento">Establecimiento</option>
                                <option value="com-educativa">Comunidad educativa</option>
                                <option value="biblioteca">Biblioteca</option>
                                <option value="sep">SEP</option>
                                <option value="direccion">Dirección</option>
                                <option value="coor-academica">Coordinacion academica</option>
                                <option value="informatica">Infomatica</option>
                                <option value="audio">Audiovisuales</option>
                                <option value="fotocopiadora">Fotocopiadora</option>
                                <option value="docentes">Docentes</option>
                                <option value="estudiantes">Estudiantes</option>
                                <option value="parvulo">Parvulo</option>
                                <option value="pre-kinder">Pre-Kinder</option>
                                <option value="kinder">Kinder</option>
                                <option value="1basico">1° basicos</option>
                                <option value="2basico">2° basicos</option>
                                <option value="3basico">3° basicos</option>
                                <option value="4basico">4° basicos</option>
                                <option value="5basico">5° basicos</option>
                                <option value="6basico">6° basicos</option>
                                <option value="7basico">7° basicos</option>
                                <option value="8basico">8° basicos</option>
                                <option value="1medio">1° medios</option>
                                <option value="2medio">2° medios</option>
                                <option value="3medio">3° medios</option>
                                <option value="4medio">4° medios</option>
                                <option value="sala-profesores">Sala de Profesores</option>                           
                            </select>
                        </div>   
                    </div>
                </div>
                    
                    <div class="mb-3">
                        <label for="factura" class="form-label">N° Factura <b>**</b></label>
                        <input type="number"  id="factura" name="factura"  value="" class="form-control" required>
                    </div>

                </div>
                <div class="col-sm-6">
                     
                </div>
            </div>
               
            <div class="mb-3">
                
                <input type="hidden" name="accion" value="sumar_producto">
                <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                <button type="submit" class="btn btn-success">+ STOCK</button>
                <button href="../" class="btn btn-reset">Cancelar</button>
                        </div>
        </form>
    </div>
</div>
</body>
<?php require '../../includes/_footer.php' ?>
</html>