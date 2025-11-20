<?php 
    require_once '../datos/DB.php';
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
   class LFamilia implements IFamilia{
    public function cargar()
    {
        $db=new DB();//declaramos nuestra instancia DB para consumir el metodo conectar
        $cn=$db->conectar();//obtenemos la conexion retorna nuestro metodo
        $sql="select * from familia";//consulta a ejecutar
        $ps=$cn->prepare($sql);//preparamos la query
        $ps->execute();//ejecutamos la query
        $filas=$ps->fetchAll();//obtenemos tods las filas de ejecucion
        $familias=array();//declaramos una lista de tamaño dinamico
        foreach($filas as $f){//iteramos nuestras filas
            $fam=new Familia();//declaramos un objeto de tipo familia para setearle nuestra familia
            $fam->setIdFamilia($f[0]);
            $fam->setNombre($f[1]);
            $fam->setDescripcion($f[2]);
            array_push($familias,$fam);//agregamos nuestro objeto de la familia seteada a nuestra lista familias
        }
        return $familias;//devolvemos el listado de familias poblado
    }
    public function guardar(Familia $familia)
    {
      $db=new DB();
      $cn=$db->conectar();
      $sql= "insert into familia (nombre, descripcion) values (:nom, :des)";
      $ps=$cn->prepare($sql);
      $ps=$cn->prepare($sql);
      $ps->bindParam(":nom",$familia->getNombre());
      $ps->bindParam(":des",$familia->getDescripcion());
      $ps->execute();
    }

   }