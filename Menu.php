<?php

//! CLASE YA ENTREGADA EN ENUNCIADO

class Menu {
    private array $platos;

    public function __construct($platos = []) {
        $this->platos = $platos;
    }

    /**
     * Obtiene los platos del menú
     * @return Plato $platos
     */
    public function getPlatos() {
        return $this->platos;
    }

    /**
     * Agrega un plato a la colección de platos del menú
     * @param Plato $plato
     */
    public function agregarPlato($plato) {
        $this->platos[] = $plato;
    }

    /**
     * Buscar un plato en la colección de platos cargados en el menú
     * @param string $nombre
     * @return Plato $platoEncontrado
     */
    public function buscarPlato($nombre) {
        $i = 0;
        $platoEncontrado = null;
        $cant = count($this->platos);

        while ($i < $cant && $platoEncontrado == null) {
            if (strtolower($this -> platos[$i] -> getNombre()) == strtolower($nombre)) {
                $platoEncontrado = $this -> platos[$i];
            }
            $i++;
        }
        return $platoEncontrado;
    }

    /**
     * Convierte el menú a un string
     * @return string a mostrar
     */
    public function __toString() {
        $texto = "MENÚ\n";
        foreach ($this -> platos as $plato) {
            $texto .= $plato."\n";
        }
        return $texto;
    }

}

?>