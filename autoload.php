<?php

spl_autoload_register(function ($clase) { 
require __DIR__ . "/src/$clase.php"; 
});

/*
spl_autoload_register(function ($clase) { 
$ruta = __DIR__ . "/src/$clase.php";
require $ruta;
echo $clase . "<br>"; 
});
*/

?>