<?php 
session_start();
require_once '../helper/notAuth.php'
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />

    <title>Acceso a base de datos</title>

    <script src="../dompurify/purify.min.js"></script>
    <script type="module" src="../libclienteweb/manejaErrores.js"></script>
    <link rel="stylesheet" href="../index.css" />
       
  </head>

  <body>
    <h1>Acceso a base de datos</h1>
    
    <p class="boton-agregar"><a href="agrega.php">Agregar</a></p>


 

    <ul id="lista">
      <li><progress max="100">Cargando…</progress></li>
    </ul>
    
    <script type="module">
      import { descargaVista } from "../libclienteweb/descargaVista.js";

      descargaVista("../api/usuarios-vista-index.php");
    </script>
     <?php include './components/butoon-log-out.php'?>
  </body>
</html>