<?php
include("conexion.php");

if($_POST) {
    $nombre=$_POST["nombre"];
    $cargo=$_POST["cargo"];
    $salario=$_POST["salario"];
    $fecha=$_POST["fecha"];
    $sql= "INSERT INTO empleado (nombre,cargo,salario,fecha_ingreso)
        VALUES ('$nombre','$cargo','$salario','$fecha')";
    mysqli_query($conexion,$sql);
    header("Location: index.ph");
}
?>
<h2>Nuevo Empleado</h2>
<form action="POST">
  Nombre: <input type="text" name="nombre" required><br>
  Cargo : <input type="text" name="cargo" required><br>
  Salario: <input type="text" name="aalario" required><br>
  Fecha Ingreso: <input type="text" name="fecha" required><br>
  <button type="submit">Guardar</button>
</form>