<?php

require_once ("_db.php");


if(isset($_POST['accion'])){ 
    switch($_POST['accion']){

        case 'eliminar_producto':
            eliminar_producto();
        break;   

        case 'editar_producto':
        editar_producto();
        break;

        case 'insertar_productos':
        insertar_productos();
        break;

        case 'registro':
            registro();
        break;

        case 'sumar_producto':
            sumar_producto();
        break;

        case 'restar_producto':
            restar_producto();
        break;
    }
}

function insertar_productos(){

    global $conexion;
    extract($_POST);


    if (!empty($_FILES['foto']['tmp_name'])) {
        //variables donde se almacenan los valores de nuestra imagen
        $tamanoArchvio=$_FILES['foto']['size'];
        //se realiza la lectura de la imagen
        $imagenSubida=fopen($_FILES['foto']['tmp_name'], 'r');
        $binariosImagen=fread($imagenSubida,$tamanoArchvio);   
        //se realiza la consulta correspondiente para guardar los datos

        $imagenFin =mysqli_escape_string($conexion,$binariosImagen);
               
        $consulta="INSERT INTO productos (nombre, descripcion, color, cantidad, cantidad_min, categorias, imagen)
        VALUES ('$nombre', '$descripcion', '$color',0, $cantidad_min, '$categorias','$imagenFin')";
        mysqli_query($conexion, $consulta); 
    
        header("Location: ../views/usuarios/");
    } else {
        
        $consulta="INSERT INTO productos (nombre, descripcion, color, cantidad_min, categorias)
        VALUES ('$nombre', '$descripcion', '$color' ,$cantidad_min, '$categorias')";
        mysqli_query($conexion, $consulta); 
        header("Location: ../views/usuarios/");
    }
        
        
}
function editar_producto(){

    global $conexion;
    extract($_POST);

    if (!empty($_FILES['foto']['tmp_name'])) {
        //variables donde se almacenan los valores de nuestra imagen
        $tamanoArchvio=$_FILES['foto']['size'];
        //se realiza la lectura de la imagen
        $imagenSubida=fopen($_FILES['foto']['tmp_name'], 'r');
        $binariosImagen=fread($imagenSubida,$tamanoArchvio);   
        //se realiza la consulta correspondiente para guardar los datos

        $imagenFin =mysqli_escape_string($conexion,$binariosImagen);
               
        $consulta="UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', color = '$color', categorias = '$categorias', imagen = '$imagenFin' WHERE id = $id";
    } else {
        // Si no se cargó una nueva imagen
        $consulta = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', color = '$color', categorias = '$categorias' WHERE id = $id";
    }
    mysqli_query($conexion, $consulta);
    header("Location: ../views/usuarios/");
}
function eliminar_producto(){

    global $conexion;
    extract($_POST);
    $id = $_POST['id'];
    $consulta = "DELETE FROM productos WHERE id = $id";
    mysqli_query($conexion, $consulta);
    header("Location: ../views/usuarios/");
}

function registro(){
    global $conexion;
    extract($_POST);
    $consulta = "INSERT INTO registro (producto, cantidad_registrada, proveedor, factura)
    VALUES ('$producto', $cantidad_registrada, '$proveedor', '$factura')";
    mysqli_query($conexion, $consulta); 
    header("Location: ../views/usuarios/");
    //
}


function sumar_producto(){

    global $conexion;
    extract($_POST);
    $cont = $cantidad+$nuevacantidad;
    $consulta="UPDATE productos SET precio = '$precio', cantidad = '$cont' WHERE id = $id";
    $grafdes="INSERT INTO stats_destino (fecha, destino, acumulado) VALUES (NOW(), '$destino', '$precio')";
    $grafar="INSERT INTO stats_area (fecha, area, acumulado) VALUES (NOW(), '$area', '$precio')";

    $registro="INSERT INTO registro_suma (fecha, producto, nuevacantidad, proveedor, destino, area, factura, precio)
    VALUES (NOW(),'$nombre', $nuevacantidad, '$proveedor','$destino','$area', '$factura','$precio')";
    mysqli_query($conexion, $registro);
    mysqli_query($conexion, $consulta);
    mysqli_query($conexion, $grafdes);
    mysqli_query($conexion, $grafar);
    header("Location: ../views/usuarios/");
}

function restar_producto(){

    global $conexion;
    extract($_POST);
    
    $consulta="UPDATE productos SET cantidad = '$cantidad+$nueva' WHERE id = $id";
    mysqli_query($conexion, $consulta);
    header("Location: ../views/usuarios/");
}

?>