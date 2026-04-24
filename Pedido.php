<?php
include "Cliente.php";
include "PlatoPedido.php";

class Pedido {
    private Cliente $cliente; // trabajamos con la clase Cliente
    private array $platosPedidos; // trabajamos con la coleccion de objetos de la clase PlatoPedido

    public function __construct(Cliente $cliente, array $platosPedidos = []) {
        $this->cliente = $cliente;
        $this->platosPedidos = $platosPedidos; // inicializamos la coleccion de la clase PlatoPedido
    }   

    /**
     * Obtiene el cliente del pedido
     * @return Cliente $cliente
     */
    public function getCliente() : Cliente {
        return $this->cliente;
    }

    /**
     * Obtiene los platos pedidos del pedido
     * @return array $platosPedidos
     */
    public function getPlatosPedidos() : array {
        return $this->platosPedidos;
    }

    /**
     * Establece el cliente del pedido
     * @param Cliente $cliente
     */
    public function setCliente(Cliente $cliente) {
        $this->cliente = $cliente;
    }

    /**
     * Establece los platos pedidos del pedido
     * @param array $platosPedidos
     */
    public function setPlatosPedidos(array $platosPedidos) {
        $this->platosPedidos = $platosPedidos;
    }

    /**
     * Convierte el pedido a un string
     * @return string a mostrar
     */
    public function __toString() : string {
        $cadena = $this->getCliente(); 
        foreach ($this->getPlatosPedidos() as $platoPedido) {
            $cadena .= $platoPedido;
        }
        $cadena .= "El total del pedido es de ".$this->calcularTotalPedido()." pesos". "\n";
        return $cadena;
    }

    /**
     * Calcula el total del pedido a partir de los platos pedidos
     * @return float $total
     */
    public function calcularTotalPedido() : float {
        $total = 0;
        
        // Recorremos la colección de platos pedidos para calcular el total final
        foreach ($this -> getPlatosPedidos() as $platoPedido) {
            // Dos caminos, este en una sola línea (menos visual, más simple)
            $total += $platoPedido->getPlato()->getPrecio() * $platoPedido->getCantidad();
            
            // O sino, como dejo comentado aquí debajo (más visual)
            // $plato = $platoPedido->getPlato();
            // $total += $plato->getPrecio() * $platoPedido->getCantidad();
        }
        
        return $total;
    }

    /**
     * Realiza el servir un plato pedido
     * @param Plato $plato
     * @param int $cantidad
     * @return boolean $platoPedidoServido
     */
    public function servirPlatoPedido($plato, $cantidad) {
        $platoPedidoServido = false;
        
        // Esta validación es para prevenir que no nos ingrese algo nulo y nos tire error luego
        //! ATENCION: validacion no necesaria, no baja puntos
        if ($plato != null) {
            // Guardamos el valor de si se pudo servir el plato
            $platoPedidoServido = $plato->servir($cantidad); // delegación
            
            // Si se pudo servir, entonces lo guardamos en el array de platos pedidos
            if ($platoPedidoServido) {
                $nuevoPlatoPedido = new PlatoPedido($plato, $cantidad);
                $this->platosPedidos[] = $nuevoPlatoPedido;
            }
        }

        return $platoPedidoServido;
    }
}

?>