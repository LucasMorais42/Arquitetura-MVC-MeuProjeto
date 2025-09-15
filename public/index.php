<?php
//Indica que será carregado apenas 1 unica vez, isso que o require_once faz
require_once '../app/Core/Router.php';

//Criando uma instancia do Router
$router = new Router();
$router -> run(); //chamando o método run
