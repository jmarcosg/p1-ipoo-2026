<?php

class Plato {
    private string $nombre;
    private float $precio;
    private int $stockDisponible;

    public function __construct($nombre, $precio, $stockDisponible) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stockDisponible = $stockDisponible;
    }

    /**
     * Obtiene el nombre del plato
     * @return string $nombre
     */
    public function getNombre() : string {
        return $this->nombre;
    }

    /**
     * Obtiene el precio del plato
     * @return float $precio
     */
    public function getPrecio() {
        return $this->precio;
    }

    /**
     * Obtiene el stock disponible del plato
     * @return int $stockDisponible
     */
    public function getStockDisponible() : int {
        return $this->stockDisponible;
    }
    
    /**
     * Establece el nombre del plato
     * @param string $nombre
     */
    public function setNombre(string $nombre) {
        $this->nombre = $nombre;
    }

    /**
     * Establece el precio del plato
     * @param float $precio
     */
    public function setPrecio(float $precio) {
        $this->precio = $precio;
    }

    /**
     * Establece el stock disponible del plato
     * @param int $stockDisponible
     */
    public function setStockDisponible(int $stockDisponible) {
        $this -> stockDisponible = $stockDisponible;
    }

    /**
     * Convierte el plato a un string
     * @return string a mostrar
     */
    public function __toString() : string {
        return "Plato: \nNombre: ".$this->getNombre()."\nPrecio: ".$this->getPrecio()."\nStock disponible: ".$this->getStockDisponible(). "\n";
    }

    /**
     * Sirve una cantidad de platos del plato
     * @param int $cantidad
     * @return bool $servido
     */
    public function servir(int $cantidad) {
        $servido = false;
        
        // Verifica que la cantidad a servir sea menor o igual al stock disponible y mayor a 0
        // Verifica que sea mayor a 0 porque si no, se puede sumar platos negativos (suma platos a stock)
        // Si se cumple, se resta la cantidad del stock disponible y se devuelve true
        //! ATENCION: verificar > 0 no era necesario, por lo que no resta puntos
        if ($cantidad <= $this->getStockDisponible() && $cantidad > 0) {
            $nuevoStock = $this->getStockDisponible() - $cantidad;
            $this->setStockDisponible($nuevoStock);
            $servido = true;
        }
        
        return $servido;
    }
    
}

?>