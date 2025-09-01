<!DOCTYPE html>
<html lang="es-MX">
<?php require '../../includes/_db.php' ?>
<?php require '../../includes/_header.php' ?>
<body>

<div class="container">
<header>
<center><h1>Nuevo Producto</h1></center>
</header>
    <div class="col-sm-10 offset-0 mt-5">
        <form action="../../includes/_functions.php" method="POST"  enctype="multipart/form-data">

        <div class="row">
            <div class="col-sm-6">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text"  id="nombre" name="nombre" class="form-control" required>
                </div>
            </div>
    

            <div class="col-sm-6">
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripcion *</label>
                    <input type="text"  id="descripcion" name="descripcion" class="form-control" required >
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="mb-3">
                    <label for="color" class="form-label">Color *</label>
                    <input type="text"  id="color" name="color" class="form-control" required>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="mb-3">
                    <label for="cantidad" class="form-label">Cantidad minima *</label>
                    <input type="number"  id="cantidad_min" name="cantidad_min" class="form-control" value="1" required> 
                </div>
            </div>
        </div>


    
        <div class="row">
            <div class="col-sm-12">
                <div class="mb-3">
                    <label for="categorias" class="form-label">Categorias *</label>
                    <select name="categorias" id="categorias" class="form-control" required>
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
                    <input type="file" class="form-control-file" name="foto" id="foto">
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
    <input type="hidden" name="accion" value="insertar_productos">
    <button type="submit" class="btn btn-success">Guardar</button>
    <button class="btn btn-cancel">cancelar</button>


    </div>
</form>


</div>
</div>
</body>
<?php require '../../../includes/_footer.php' ?>
</html>