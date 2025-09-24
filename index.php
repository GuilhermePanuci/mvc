<?php

use generic\Controller;

include "generic/Autoload.php";


if (isset($_GET["param"])) {
    $controller = new Controller();
    $controller->verificarChamadas($_GET["param"]);
}