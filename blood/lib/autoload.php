<?php
//autoload
    spl_autoload_register( function ($classname){
        include "class/".$classname.".php";
    });
?>