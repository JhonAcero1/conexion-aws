<?php
include("conexion.php");    

$id=$_GET["id"];
$empleado=mysqli_fetch_assoc(
    mysqli_query($conexion,"SELECT*FROM empleado WHERE id=$id")
);
if($_POST) {
    $nombre=$_POST['nombre'];
    $cargo=$_POST['cargo'];
    $salario=$_POST['salario'];
    $fecha=$_POST['fecha'];
    $sql="UPDATE empleados SET
          nombre='$nombre',
          cargo='$cargo',
          salario='$salario',
          fecha_ingreso='$fecha',
          WHERE id=$id";
    mysqli_query($conexion, $sql);
    header("Location: index.php");

}
?>

<h2>Editar Empleado</h2>
<form action="POST">
  Nombre: <input type="text" name="nombre" value="<?=$empleado['nombre']?>"><br>
  Cargo : <input type="text" name="cargo" value="<?=$empleado['cargo']?>"><br>
  Salario: <input type="text" name="aalario" value="<?=$empleado['salario']?>"><br>
  Fecha Ingreso: <input type="text" name="fecha" value="<?=$empleado['fecha_ingreso']?>"><br>
  <button type="submit">Guardar</button>
</form>