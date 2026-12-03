<h1>Mensaje</h1>

<table class="table">
  <tr>
    <th>Nombre</th>
    <th>Email</th>
    <th>Asunto</th>
    <th>Mensajes</th>
  </tr>
  <?php foreach($mensajes as $mensaje): ?>
  <tr>
    <td><?= $mensaje['Nombre_completo']?></td>
    <td><?= $mensaje['email']?></td>
    <td><?= $mensaje['asunto']?></td>
    <td><?= $mensaje['mensaje']?></td>
  </tr>
  <?php endforeach; ?>

</table>
