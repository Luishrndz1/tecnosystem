<?php
require_once __DIR__ . '/../Bd.php';
require_once __DIR__ . "/../../libservidorphp/devuelveJson.php";
session_start();
$bd = Bd::conexion();

if($_REQUEST){
    $datos = json_decode(file_get_contents('php://input'), true);
    $correo = $datos['correo'];
    $password = $datos['password'];
}

$usuarioBusca = $bd->prepare("SELECT * FROM ADMINS WHERE ADM_CORREO = :correo");
$usuarioBusca->execute([":correo" => $correo]);
$usuario = $usuarioBusca->fetch(PDO::FETCH_ASSOC);

///si no existe usuario amndar mensaje de correo incorreco
if($usuario === false){
    devuelveJson([
        'success'  => false,
        'message'  => 'Correo electronico incorrecto.',
    ]);
}

///if existe usuario revisar contraseña
if(!password_verify($password, $usuario["ADM_PASSWORD_HASH"])){
    devuelveJson([
        'success'  => false,
        'message'  => 'Contraseña.',
    ]);
}
//-inicia sesio o manda error de contraseña

$_SESSION['user']= formatUser($usuario);
devuelveJson([
    'success'  => true,
    'message'  => 'Acceso exitoso.',
    'redirect' => '../listar.php'  // Cambia según tu ruta de login
]);



function formatUser($usuario){
    return json_encode([
        'nombre'=>$usuario["ADM_NOMBRE"].' '.$usuario["ADM_APELLIDO_PATERNO"],
        'correo'=>$usuario["ADM_CORREO"],
        'rol'=>$usuario["ADM_ROL"],
    ]);
}
