<?php

include("conexion.php");
/*Esta sentencia incluye y evalua el archivo especifico 
  de la conexion a la base de datos del web site Agency VR */

if(isset($_POST['register'])){            
    if(
        strlen($_POST['name']) >= 1 &&  
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['email']) >= 1 && # Recolilamos la informacion del formulario HTML 
        strlen($_POST['message']) >= 1  # Verificamos la informacion ingresada por el usuario
    ){
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $message = trim($_POST['message']);
        /* Definimos las variables para recolectar los datos ingresados por el usuario
        depuramos los datos y los enviamos a la tabla de la base de datos llamada 'registro' en la 
        tabla 'datos'*/ 
        $consulta = "INSERT INTO datos(nombre, telefono, email, mensaje)
        VALUES ('$name', '$phone', '$email', '$message')";
        $resultado = mysqli_query($conex, $consulta);
        /* Hacemos uso de comandos Javascript para mostrar ventanas de alerta para informar 
        al usuario si su registro en la base de datos fue o no exitoso  en el formulario
        de la pagina web Agency_VR */
        if($resultado){
            ?>
            <script> window.alert('Tu registro fue exitoso');</script>
            <?php
            
            
        }else{
            ?>
            <script> window.alert('Ocurrio un error');</script>
            <?php
        }
    }else{
        ?>
        <script> window.alert('Faltan datos');</script>
        <?php
    }


}

?>