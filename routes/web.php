<?php
// URL: index.php?r=<path>
return [
    ''                => ['GET',  'HomeController', 'index'],
    'api/products'    => ['GET',  'ProductController', 'index'],
    'api/me'          => ['GET',  'AuthController', 'me'],
    'api/register'    => ['POST', 'AuthController', 'register'],
    'api/login'       => ['POST', 'AuthController', 'login'],
    'api/logout'      => ['POST', 'AuthController', 'logout'],
    'api/cart'        => ['GET',  'CartController', 'show'],
    'api/cart/add'    => ['POST', 'CartController', 'add'],
    'api/cart/update' => ['POST', 'CartController', 'update'],
    'api/cart/remove' => ['POST', 'CartController', 'remove'],
    'api/cart/clear'  => ['POST', 'CartController', 'clear'],
    'api/checkout'    => ['POST', 'OrderController', 'checkout'],
    'api/newsletter'  => ['POST', 'NewsletterController', 'subscribe'],
];
