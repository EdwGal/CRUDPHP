<?php
$id_conductor = $_GET['id'];
include "modelo/conexion.php";
$sql= $conexion->query("SELECT * FROM driver WHERE id_driver= $id_conductor");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/646ac4fad6.js" crossorigin="anonymous"></script>
</head>
<body>
     <form class="col-4 p-3 m-auto" method="POST">
        <div class="alert alert-primary text-center text-secondary">Modificar Conductores</div>
        <input type="text" name="id" value="<?= $_GET["id"] ?>"> 
        <?php
        include "controlador/update_driver.php";
        while ($datos = $sql->fetch_object()) {?>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Numero de Licencia</label>
                <input type="text" class="form-control" name="licencia" value="<?= $datos->numlicencia_driver ?>">    
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nombre del Conductor</label>
                <input type="text" class="form-control" name="nombre"  value="<?= $datos->nombre_driver ?>">    
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">numero de DNI</label>
                <input type="text" class="form-control" name="numdni"  value="<?= $datos->numdni_driver ?>">    
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Categoria de Licencia</label>
                <input type="text" class="form-control" name="Categoria"  value="<?= $datos->categoria_driver ?>">    
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Fecha de expericacion</label>
                <input type="date" class="form-control" name="expiracion"  value="<?= $datos->fech_exp_lic ?>">    
            </div>
            
            <div class="mb-3 form-check">
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">Check me out</label>
            </div>
        <?php }

        ?>
       
        <button type="submit" class="btn btn-primary" name="btn_update" value="ok">Modificar Conductor</button>
    </form>
</body>
</html>