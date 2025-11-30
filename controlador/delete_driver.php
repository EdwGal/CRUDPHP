<?php
if(!empty($_GET['id'])){
    #include "../modelo/conexion.php";
    #include "modelo/conexion.php";
    $id=$_GET['id'];
    $sql=$conexion->query("DELETE FROM driver WHERE id_driver=$id");
    if($sql==true){
        #header("location: ../index.php");
        echo "<div class='alert alert-success'>Registro eliminado correctamente</div>";
    }else{
        echo "<div class='alert alert-danger'>Error al eliminar el registro</div>";
    }?>
<script>
    window.history.replaceState(null, null, window.location.pathname);
</script>

<?php }

?>

