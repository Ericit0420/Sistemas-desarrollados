<!DOCTYPE html>
<html lang="en">
<?php require '../../includes/_db.php' ?>
<?php require '../../includes/_header.php' ?>

<div id= "content">
        <section>
        <div class="container mt-5">
<div class="row">
<div class="col-sm-12 mb-3">
<center>
<br><br>
    <h1>Inventario 2023</h1>
    <br>
    <br><h3>Menú:</h3>

    <a href="index.php"><input  class="btn btn-primary" type="button" value="Todos los productos"></a>

    <a href="registro_entradas.php"><input  class="btn btn-success" type="button" value="Registro de Entradas"></a>

    <a href="#"><input  class="btn btn-danger" type="button" value="Registro de Salidas"></a>
</s><br>
    <br> 
    <a href="categorias.php"><input  class="btn btn-warning" type="button" value="Categorías"></a>
    <a href="#"><input  class="btn btn-secondary" type="button" value="Codigo de Barras"></a>
    <br><br>
    <a href="datos.php"><input  class="btn btn-info" type="button" value="Estadísticas por Destino"></a>
    <a href="datos2.php"><input  class="btn btn-info" type="button" value="Estadísticas por Area"></a>

    

    <br>
    <br>
    <br>

<!-- <button onclick="exportToPDF()">Exportar a PDF</button> -->
</div>
</center>
<div class="col-sm-12">
<div class="table-responsive">





        <section>
            <div class= "container">
                <div class= "row">
                    <div class= "col-lg-9">
            </div>
        </section>
    </div>
    <?php require '../../includes/_footer.php' ?>
</html>
