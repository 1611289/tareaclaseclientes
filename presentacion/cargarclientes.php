<?php
require_once "../entidades/Cliente.php";
require_once "../interfaces/IClientes.php";
require_once "../logica/LCliente.php";

$log = new LCliente();
$lista = $log->cargar();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Clientes</title>
</head>
<body>
    <div>
        <h1>Módulo de Clientes</h1>
        <hr>
        <a href="guardarclientes.php">Crear Nuevo</a>

        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>DNI</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($lista as $c){ ?>
                <tr>
                    <td><?= $c->getIdCliente() ?></td>
                    <td><?= $c->getNombres() ?></td>
                    <td><?= $c->getApellidos() ?></td>
                    <td><?= $c->getDni() ?></td>

                    <td><a href="modificarcliente.php?id=<?= $c->getIdCliente() ?>">Modificar</a></td>
                    <td><a href="borrarcliente.php?id=<?= $c->getIdCliente() ?>">Borrar</a></td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>
</body>
</html>
