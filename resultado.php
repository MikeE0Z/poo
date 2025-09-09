<!DOCTYPE html>
<?php
   //incluimos el archivo encargado de mostrar los productos
   require ("devuelve_producto.php");

   //Creamos una instancia de la  clase devuelve productos

     $personas = new DevuelveProductos();

     $array_personas=$personas->get_personas();
?>
<html>

<head>
    <title>Hello!</title>
</head>

<body>

<?php

 //recorremos el array
           //la variable elemento contendrá los índices
 foreach($array_personas as $elemento)
 {

     echo"<table><tr><td>";
     echo $elemento['id']."</td><td>";
      echo $elemento['nombre']."</td><td>";
       echo $elemento['apellidos']."</td><td>";
        echo $elemento['telefono']."</td><td>";
           echo $elemento['correo']."</td><td></<tr> </table>";

            echo "<br>";
             echo "<br>";


 }
?>


</body>
</html>