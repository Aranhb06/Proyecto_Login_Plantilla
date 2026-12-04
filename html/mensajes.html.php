<h1>Mensaje</h1>
<table class="table">
  <tr>
    <th>Nombre</th>
    <th>Email</th>
    <th>Asunto</th>
    <th>Mensajes</th>
  </tr>
  <?php foreach($mensajes as $mensaje): ?>
  <tr class="<?= $mensaje['visto'] ? 'table-success' : '' ?>">
    <td><?= htmlspecialchars($mensaje['Nombre_completo'])?></td>
    <td><?= $mensaje['email']?></td>
    <td><?= $mensaje['asunto']?></td>
    <td><?= htmlspecialchars($mensaje['mensaje'])?></td>
  </tr>
  <?php endforeach; ?>

</table>

