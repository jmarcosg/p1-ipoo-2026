<?php

include "Menu.php";
include "Pedido.php";

// Creamos al cliente WonderWoman para la mesa 5
$cliente1 = new Cliente("WonderWoman", 5);

// Creamos al menú y sus platos
$menu = new Menu();
$plato1 = new Plato("Pizza", 2500, 10);
$plato2 = new Plato("Hamburguesa", 1800, 5);
$plato3 = new Plato("Ensalada", 1200, 8);
// Agregamos estos platos al menú
$menu->agregarPlato($plato1);
$menu->agregarPlato($plato2);
$menu->agregarPlato($plato3);

// Creamos el pedido para WonderWoman
$pedido1 = new Pedido($cliente1);

// Buscamos al plato "Pizza" en el menú
// Si existe, le intentamos servir 3
$platoBuscado = $menu->buscarPlato("Pizza");
if ($platoBuscado != null) {
    $res = $pedido1->servirPlatoPedido($platoBuscado, 3);
    echo $res ? "Plato servido con exito \n" : "Plato no se pudo servir \n";
} else {
    echo "Plato no encontrado \n";
}

// Buscamos al plato "Hamburguesa" en el menú
// Si existe, le intentamos servir 6
$platoBuscado = $menu->buscarPlato("Hamburguesa");
if ($platoBuscado != null) {
    $res = $pedido1->servirPlatoPedido($platoBuscado, 6);
    echo $res ? "Plato servido con exito \n" : "Plato no se pudo servir \n";
} else {
    echo "Plato no encontrado \n";
}

// Buscamos al plato "Ensalada" en el menú
// Si existe, le intentamos servir 2
$platoBuscado = $menu->buscarPlato("Ensalada");
if ($platoBuscado != null) {
    $res = $pedido1->servirPlatoPedido($platoBuscado, 2);
    echo $res ? "Plato servido con exito \n" : "Plato no se pudo servir \n";
} else {
    echo "Plato no encontrado \n";
}

// Mostramos el pedido del cliente 1
echo "=== PEDIDO 1 === \n";
echo $pedido1 . "\n\n";

// Creamos al cliente Thor para la mesa 6
$cliente2 = new Cliente("Thor", 6);

// Creamos el pedido para Thor
$pedido2 = new Pedido($cliente2);

// Buscamos al plato "Pizza" en el menú
// Si existe, le intentamos servir 5
$platoBuscado = $menu -> buscarPlato("Pizza");
if ($platoBuscado != null) {
    $res = $pedido2 -> servirPlatoPedido($platoBuscado, 5);
    echo $res ? "Plato servido con exito \n" : "Plato no se pudo servir \n";
} else {
    echo "Plato no encontrado \n";
}

echo "=== PEDIDO 2 === \n";
echo $pedido2 . "\n\n";

echo "=== ESTADO FINAL MENU ===\n";
echo $menu;


// Si todo salió bien
// WonderWoman puede pedir 3 pizzas y 2 ensaladas, 6 hamburguesas no (solo hay 5)
// Thor puede pedir 5 pizzas (deja 2 en stock)

// Pedido 1 total = (3 * 2500) + (2 * 1200) = 7500 + 2400 = 9900
// Pedido 2 total = 5 * 2500 = 12500

// STOCK FINAL
// Pizza: 2
// Hamburguesa: 5
// Ensalada: 6
?>