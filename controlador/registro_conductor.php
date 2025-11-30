<?php
if (!empty($_POST['btnregistrar'])) {
    if(!empty($_POST['licencia']) and !empty($_POST['nombre']) and !empty($_POST['numdni']) and !empty($_POST['Categoria']) and !empty($_POST['expiracion'])) {
       $licencia = $_POST['licencia'];
       $nombre = $_POST['nombre'];
       $numdni = $_POST['numdni'];
       $Categoria = $_POST['Categoria'];
       $expiracion = $_POST['expiracion'];
       
       $sql = $conexion->query("INSERT INTO driver (numlicencia_driver, nombre_driver, numdni_driver, categoria_driver, fech_exp_lic) VALUES ('$licencia', '$nombre', '$numdni', '$Categoria', '$expiracion')");
         if($sql==true){
              echo '<div class="alert alert-success">Usuario registrado correctamente</div>';
            }else{
              echo '<div class="alert alert-danger">Error al registrar el usuario</div>';
            }
    } else {
        echo '<div class="alert alert-warning">Debe llenar todos los campos</div>';
    }

}    
?>