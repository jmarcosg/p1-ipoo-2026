<?php
include "Plato.php";

class PlatoPedido {
    private Plato $plato;
    private int $cantidad;

    public function __construct(Plato $plato, int $cantidad) {
        $this->plato = $plato;
        $this->cantidad = $cantidad;
    }

    /**
     * Obtiene el plato del pedido
     * @return Plato $plato
     */
    public function getPlato() : Plato {
        return $this->plato;
    }

    /**
     * Obtiene la cantidad del plato del pedido
     * @return int $cantidad
     */
    public function getCantidad() : int {
        return $this->cantidad;
    }

    /**
     * Establece el plato del pedido
     * @param Plato $plato
     */
    public function setPlato(Plato $plato) {
        $this->plato = $plato;
    }

    /**
     * Establece la cantidad del plato pedido
     * @param int $cantidad
     */
    public function setCantidad($cantidad) : int {
        $this->cantidad = $cantidad;
    }

    /**
     * Convierte el plato pedido a un string
     * @return string a mostrar
     */
    public function __toString() {
        return "El nombre del plato es ".$this->getPlato()-> getNombre()."\nCantidad pedida: ".$this->getCantidad(). "\n";
    }
}

?>