<?php 
    class Familia{
        //campos privados de clase
        private $idfamilia;
        private $nombre;
        private $descripcion;

       // metodos de encapsulamiento
       public function getIdFamilia(){
        return $this->idfamilia;
       
       }
       public function setIdFamilia($idfamilia){
        $this->idfamilia = $idfamilia;
       }
       //encapsulamiento nombre
       public function getNombre(){
        return $this->nombre;
    }
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    //encapsulamiento descripcion
    public function getDescripcion(){
        return $this->descripcion;
    }
    public function setDescripcion($descripcion){
        $this->descripcion = $descripcion;
    }
}

    ?>