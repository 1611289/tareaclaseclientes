<?php
require_once "../datos/DB.php";
require_once "../entidades/cliente.php";
require_once "../interfaces/IClientes.php";

class LCliente implements ICliente {

    public function cargar()
    {
        $db = new DB();
        $cn = $db->conectar();

        $sql = "SELECT * FROM cliente";
        $ps = $cn->prepare($sql);
        $ps->execute();

        $filas = $ps->fetchAll();
        $clientes = array();

        foreach ($filas as $f) {
            $cli = new Cliente();
            $cli->setIdCliente($f[0]);
            $cli->setNombres($f[1]);
            $cli->setApellidos($f[2]);
            $cli->setDni($f[3]);
            array_push($clientes, $cli);
        }

        return $clientes;
    }

    public function guardar(Cliente $cliente)
    {
        $db = new DB();
        $cn = $db->conectar();

        $sql = "INSERT INTO cliente (nombres, apellidos, dni)
                VALUES (:nom, :ape, :dni)";
        $ps = $cn->prepare($sql);
        $ps->bindParam(":nom", $cliente->getNombres());
        $ps->bindParam(":ape", $cliente->getApellidos());
        $ps->bindParam(":dni", $cliente->getDni());

        $ps->execute();
    }
}
