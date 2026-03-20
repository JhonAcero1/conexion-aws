<?php

include "conexion.php";
$resuldato = mysqli_query($conexion,"SELECT*FROM empleados")
?>
<h2>
  Lista de empleado
</h2>
<a href="crear.php">Nuevo empleado</a>
<br>
<table border="1" cellpadding="5">
  <tr>
  <th>ID</th>
  <th>Nombre</th>
  <th>Cargo</th>
  <th>Salario</th>
  <th>Fecha</th>
  <th>Acciones</th>
  </tr>
  <?php while ($fila = mysqli_fetch_assoc($resuldato)) { ?>
  <tr>
    <td><?= $fila['id'] ?></td>
    <td><?= $fila['nombre'] ?></td>
    <td><?= $fila['cargo'] ?></td>
    <td><?= $fila['salario'] ?></td>
    <td><?= $fila['fecha_ingreso'] ?></td>
    <td>
      <a href="editar.php?id=<?=$fila['id']?>">Editar</a>
      <a href="eliminar.php?id=<?=$fila['id']?>" onclick="return confirm('¿Eliminar empleado?')">Eliminar</a>

    </td>
  </tr>
  <?php } ?>
  
</table>

