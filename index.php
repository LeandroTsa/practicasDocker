<?php

//validaciones: 
// "isset" corrobora que exista
//"!empty" que no este vacio
// "trim" corta los espacios del inicio y fin del string

/*

if(isset($_post["nombre"]) &&
(!empty(trim($_post["nombre"]) ?? '')){
if(preg_match('/[a-z-A-Z]$/', $post_["nombre"]))
echo "nombre valido"
}elseif{
echo "no valido"
}else{
    echo "requerido"
}

*/

    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $edad = trim($_POST["edad"]);
    $correo = trim($_POST["email"]);
    $date = trim($_POST["date"]);
    $rubro = trim($_POST["rubro"]);
    $especializacion = trim($_POST["especiaizacion"]);

    if(isset($_POST["nombre"]) && (!empty($nombre)) ?? ''){
if(!preg_match("/^a-zA-z $/",$nombre )){
    echo 'nombre valido';
}else{
    echo 'nombre no valido';
} 
    }else{
        echo 'campo vacio';
    };

    if(!preg_match("/^[\w\.-]+@[\w\.-]+\.\w{2,4}$", $correo)){
        echo "Correo correcto"; 
    }else{
        echo "Correo invalido";
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<form action="./table/registros.dat" method = 'POST'>

        <label for="">nombre</label>
        <input type="text" name = "nombre" required pattern="[A-Za-z\s]+">

        <label for="">apellido</label>
        <input type="text" name = "apellido" required pattern="[A-Za-z\s]+">

        <label for="">edad</label>
        <input type="number" name = "edad" required pattern = "[0-9]+">

        <label for="">correo electronico</label>
        <input type="email" name = "correo" pattern= "^[\w\.-]+@[\w\.-]+\.\w{2,4}"><br>

        <label for=""> fecha nacimiento</label>
        <input type="date" name = "date">

        <label for="">especializacion</label>
        <input type="radio" name = "rubro" value = "JavaScript">
        <input type="radio" name = "rubro" value = "C++">
        <input type="radio" name = "rubro" value = "PHP">
        <input type="radio" name = "rubro" value = "COBOL">

<button type = "submit">Enviar formulario</button>


</form>

</body>
</html>