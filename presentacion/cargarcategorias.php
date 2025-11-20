<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
         <h1>Módulo de Categorias</h1>
         <hr>
         <a href="guardarcategorias.php">Crear Nuevo</a>
         <?php
             require_once "../entidades/Categoria.php";
             require_once "../interfaces/ICategoria.php";
             require_once "../logica/LCategoria.php";
             $log= new LCategoria();
             $categoria=$log->cargar();
         ?>
         <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Id Familia</th>
                     <th>Modificar</th>
                      <th>Borrar</th>
                    
             </tr>
    </thead>
    <tbody>
       <?php 
       foreach($categoria as $ca):
     ?>
     <tr>
        <td><?= $ca->getIdCategoria() ?></td>
        <td><?= $ca->getNombre()?></td>
        <td><?= $ca->getIdFamilia() ?></td>

        <td><a href="modificarcategorias.php">Modificar</a></td>
         <td><a href="borrarcategorias.php?idcat=<?= $ca ->getIdCategoria() ?>">Borrar</a></td>
     </tr>
     <?php endforeach; 
        
       ?>
    </tbody>
    </table>
   </div>

</body>
</html>