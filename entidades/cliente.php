<?php
class Cliente {

    private $idcliente;
    private $nombres;
    private $apellidos;
    private $dni;

    public function getIdCliente() {
        return $this->idcliente;
    }
    public function setIdCliente($id) {
        $this->idcliente = $id;
    }

    public function getNombres() {
        return $this->nombres;
    }
    public function setNombres($n) {
        $this->nombres = $n;
    }

    public function getApellidos() {
        return $this->apellidos;
    }
    public function setApellidos($a) {
        $this->apellidos = $a;
    }

    public function getDni() {
        return $this->dni;
    }
    public function setDni($d) {
        $this->dni = $d;
    }
}
?>
