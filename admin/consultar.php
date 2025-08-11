<?php
$servidor="localhost";
$user="root";
$coneccion=mysqli_connect($servidor,$user);
$db=mysqli_select_db($coneccion,"log");
?>
 <link rel="stylesheet" href="../admin/admin.css">
<table border="1" class="table">
<thead>
<tr>
<th>ID</th>
<th>USUARIO</th>
<th>Correo</th>
</tr>
</thead>
<?php foreach($coneccion -> query("SELECT*FROM users")as $row){?>
<tr>
<td><?php echo $row ['id']?></td>
<td><?php echo $row ['usuario']?></td>
<td><?php echo $row ['email']?></td>
</tr>

<?php } ?>
</table>

<a href="../admin/admin.html" class="btn"> regresar