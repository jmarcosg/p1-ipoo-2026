<?php

class Cliente {
    private string $nombre;
    private int $numeroMesa;

    public function __construct(string $nombre, int $numeroMesa) {
        $this->nombre = $nombre;
        $this->numeroMesa = $numeroMesa;
    }

    /**
     * Obtiene el nombre del cliente
     * @return string $nombre
     */
    public function getNombre() : string {
        return $this->nombre;
    }

    /**
     * Obtiene el numero de mesa del cliente
     * @return int $numeroMesa
     */
    public function getNumeroMesa() : int {
        return $this->numeroMesa;
    }
    
    /**
     * Establece el nombre del cliente
     * @param string $nombre
     */
    public function setNombre(string $nombre) {
        $this->nombre = $nombre;
    }

    /**
     * Establece el numero de mesa del cliente
     * @param int $numeroMesa
     */
    public function setNumeroMesa(int $numeroMesa) {
        $this->numeroMesa = $numeroMesa;
    }

    /**
     * Convierte el cliente a un string
     * @return string a mostrar
     */
    public function __toString() : string {
        return "Cliente: ".$this->getNombre()." - Numero de mesa: ".$this->getNumeroMesa(). "\n";
    }

}

?>