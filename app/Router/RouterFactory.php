<?php

declare(strict_types=1);

namespace App\Router;

use Nette\Application\Routers\RouteList;
use Nette\Application\Routers\Route;

final class RouterFactory
{
    public static function createRouter(): RouteList
    {
        $router = new RouteList();

        // API routes
        $router->addRoute('api/products', 'Api:products');
        $router->addRoute('api/product/<id>', 'Api:product');
        $router->addRoute('api/categories', 'Api:categories');
        $router->addRoute('api/search', 'Api:search');

        // Admin routes
        $router->addRoute('admin/orders/detail/<id>', 'Admin:orderDetail');
        $router->addRoute('admin/orders/update-status/<id>/<status>', 'Admin:updateOrderStatus');
        $router->addRoute('admin/orders[/<status>]', 'Admin:orders');
        $router->addRoute('admin/edit/<id>', 'Admin:edit');
        $router->addRoute('admin/create', 'Admin:create');
        $router->addRoute('admin/delete/<id>', 'Admin:delete');
        $router->addRoute('admin', 'Admin:default');

        // Sign in/out routes
        $router->addRoute('sign/in', 'Sign:in');
        $router->addRoute('sign/out', 'Sign:out');

        // Public routes
        $router->addRoute('product/<slug>', 'Product:detail');
        $router->addRoute('cart/update-quantity/<id>/<quantity>', 'Cart:updateQuantity');
        $router->addRoute('cart/remove/<id>', 'Cart:remove');
        $router->addRoute('cart/add/<id>/<name>/<price>', 'Cart:add');
        $router->addRoute('cart', 'Cart:default');
        $router->addRoute('checkout', 'Checkout:default');
        $router->addRoute('<presenter>/<action>[/<id>]', 'Homepage:default');

        return $router;
    }
}
