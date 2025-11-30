<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD EN PHP</title>
<!--CSS ONLY-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/646ac4fad6.js" crossorigin="anonymous"></script>

  
</head>
<body>
    <script>
    function confirmar(){
        return confirm('¿Estas seguro de eliminar este registro?');
    }
    </script>

<div class="alert alert-primary text-center p-3">MANTENIMIENTO DE CONDUCTORES con GITHUB</div>
<div class="container-fluid row">
    <form class="col-4 p-3 small" method="POST">
        <h6 class="alert alert-primary text-center text-secondary">Registro de Conductores</h6>
        <?php
        include "modelo/conexion.php";
        include "controlador/registro_conductor.php";
        include "controlador/delete_driver.php";
        ?>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Numero de Licencia</label>
            <input type="text" class="form-control" name="licencia">    
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nombre del Conductor</label>
            <input type="text" class="form-control" name="nombre">    
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">numero de DNI</label>
            <input type="text" class="form-control" name="numdni">    
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Categoria de Licencia</label>
            <input type="text" class="form-control" name="Categoria">    
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Fecha de expericacion</label>
            <input type="date" class="form-control" name="expiracion">    
        </div>
        
        <div class="mb-3 form-check">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary" name="btnregistrar" value="ok">Registrar</button>
    </form>
    <div class="col-8 p-4">
        <table class="table table-striped table-bordered table-responsive small table-hover">
            <thead class="bg-primary">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nro Licencia</th>
                    <th scope="col">Nombres</th>
                    <th scope="col">DNI</th>
                    <th scope="col">cCategoria</th>
                    <th scope="col">Fec Vencimiento</th>
                    <th scope="col">Operacion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "modelo/conexion.php";
                $sql= $conexion->query("SELECT * FROM driver");
                while ($datos = $sql->fetch_object()){?>
                <tr>
                    <td><?= $datos->id_driver ?></td>
                    <td><?= $datos->numlicencia_driver ?></td>
                    <td><?= $datos->nombre_driver ?></td>
                    <td><?= $datos->numdni_driver ?></td>
                    <td><?= $datos->categoria_driver ?></td>
                    <td><?= $datos->fech_exp_lic ?></td>
                    <td>
                        <a href="modificar_conductor.php?id=<?= $datos->id_driver ?>" class="btn btn-small btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="index.php?id=<?= $datos->id_driver ?>" onclick="return confirmar()" class="btn btn-small btn-danger"> <i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php }
                ?>             
            </tbody>
        </table>
    </div>
</div>
<!--JAVASCRIPT BUNDLE WITH POPPER-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
