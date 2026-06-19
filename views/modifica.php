<?php 
session_start();
require_once '../helper/notAuth.php'
?>
<!DOCTYPE html>
<html lang="es">

<head>

 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width">

 <title>Modificar</title>

 <script src="dompurify/purify.min.js"></script>
 <script type="module" src="libclienteweb/manejaErrores.js"></script>

 <style>
   /* ESTILOS ELEGANTES - SIN MODIFICAR EL CÓDIGO ORIGINAL */
   
   /* Reset y base */
   * {
     margin: 0;
     padding: 0;
     box-sizing: border-box;
   }

   body {
     font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, 'Roboto', sans-serif;
     background: linear-gradient(145deg, #f5f7fc 0%, #e9eef4 100%);
     min-height: 100vh;
     display: flex;
     align-items: center;
     justify-content: center;
     padding: 2rem 1.5rem;
     position: relative;
   }

   /* Efecto de fondo sutil */
   body::before {
     content: '';
     position: fixed;
     top: 0;
     left: 0;
     width: 100%;
     height: 100%;
     background: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.4) 0%, rgba(200,215,230,0.2) 90%);
     pointer-events: none;
     z-index: -1;
   }

   /* Tarjeta del formulario con efecto glassmorphism */
   form {
     background: rgba(255, 255, 255, 0.85);
     backdrop-filter: blur(16px);
     border-radius: 48px;
     padding: 2.5rem 2rem;
     max-width: 640px;
     width: 100%;
     box-shadow: 0 30px 50px -20px rgba(0,0,0,0.2),
                 0 2px 4px rgba(0,0,0,0.02),
                 inset 0 1px 0 rgba(255,255,255,0.8);
     border: 1px solid rgba(255,255,255,0.6);
     transition: all 0.3s ease;
     position: relative;
     overflow: hidden;
   }

   /* Decoración sutil del fondo del formulario */
   form::before {
     content: '';
     position: absolute;
     top: -10px;
     left: -10px;
     width: 140px;
     height: 140px;
     background: radial-gradient(circle, rgba(111,163,176,0.12) 0%, rgba(111,163,176,0) 70%);
     border-radius: 50%;
     pointer-events: none;
     z-index: -1;
   }

   form::after {
     content: '';
     position: absolute;
     bottom: -30px;
     right: -30px;
     width: 160px;
     height: 160px;
     background: radial-gradient(circle, rgba(200,215,230,0.2) 0%, rgba(200,215,230,0) 70%);
     border-radius: 50%;
     pointer-events: none;
     z-index: -1;
   }

   /* Título elegante */
   h1 {
     font-size: 2.2rem;
     font-weight: 600;
     letter-spacing: -0.5px;
     background: linear-gradient(135deg, #1e3c4c 0%, #2a5f6e 100%);
     -webkit-background-clip: text;
     background-clip: text;
     color: transparent;
     margin-bottom: 1rem;
     padding-bottom: 0.5rem;
     border-bottom: 3px solid rgba(42, 95, 110, 0.25);
     display: inline-block;
   }

   /* Enlace Cancelar - botón secundario */
   p:first-of-type {
     margin: 1rem 0 1.5rem 0;
   }

   a {
     text-decoration: none;
     font-weight: 500;
     background: transparent;
     padding: 0.6rem 1.6rem;
     border-radius: 40px;
     color: #5c7f8b;
     font-size: 0.95rem;
     transition: all 0.25s ease;
     display: inline-flex;
     align-items: center;
     gap: 0.5rem;
     border: 1px solid #cbdde6;
     backdrop-filter: blur(2px);
   }

   a::before {
     content: "←";
     font-size: 1rem;
     transition: transform 0.2s;
   }

   a:hover {
     background: rgba(255,255,255,0.6);
     border-color: #9bb7c4;
     color: #2a5f6e;
     transform: translateX(-3px);
     box-shadow: 0 4px 12px rgba(0,0,0,0.05);
   }

   /* Input oculto (id) - no visible pero preservado */
   input[type="hidden"] {
     display: none;
   }

   /* Grupo de campo (label + input) */
   .campo-row {
     margin-bottom: 1.2rem;
   }

   label {
     display: block;
     font-weight: 600;
     color: #1f3e48;
     margin-bottom: 0.5rem;
     font-size: 0.95rem;
     letter-spacing: 0.3px;
   }

   .required {
     color: #d9777b;
     margin-left: 4px;
     font-size: 0.85rem;
   }

   input {
     width: 100%;
     padding: 0.9rem 1.2rem;
     font-size: 1rem;
     font-family: inherit;
     border: 2px solid #e2e8f0;
     border-radius: 28px;
     background: white;
     transition: all 0.2s ease;
     color: #1e3c4c;
     font-weight: 450;
     outline: none;
     box-shadow: 0 1px 2px rgba(0,0,0,0.02);
   }

   input:focus {
     border-color: #6fa3b0;
     box-shadow: 0 0 0 4px rgba(42, 95, 110, 0.15);
     transform: translateY(-1px);
   }

   input:hover {
     border-color: #bdd3de;
   }

   input[value="Cargando…"] {
     color: #8ea9b5;
     font-style: italic;
   }

   /* Párrafo de obligatorio */
   .obligatorio-texto {
     font-size: 0.8rem;
     color: #b89393;
     margin: 0.5rem 0 1.5rem 0;
     padding-left: 0.5rem;
     letter-spacing: 0.2px;
     display: flex;
     align-items: center;
     gap: 5px;
   }

   .obligatorio-texto::before {
     content: "※";
     font-size: 0.8rem;
   }

   /* Grupo de botones */
   .botones-group {
     display: flex;
     gap: 1rem;
     margin-top: 0.5rem;
     flex-wrap: wrap;
   }

   /* Botón Guardar - primario */
   button[type="submit"] {
     background: linear-gradient(105deg, #2a5f6e 0%, #3c7e8f 100%);
     border: none;
     padding: 0.85rem 1.8rem;
     border-radius: 40px;
     color: white;
     font-weight: 600;
     font-size: 1rem;
     font-family: inherit;
     cursor: pointer;
     transition: all 0.25s ease;
     flex: 1;
     min-width: 120px;
     display: inline-flex;
     align-items: center;
     justify-content: center;
     gap: 0.6rem;
     box-shadow: 0 8px 18px rgba(42, 95, 110, 0.25);
     border: 1px solid rgba(255,255,255,0.2);
     letter-spacing: 0.5px;
   }

   button[type="submit"]::after {
     content: "→";
     font-size: 1rem;
     transition: transform 0.2s;
   }

   button[type="submit"]:hover {
     background: linear-gradient(105deg, #1e4a58 0%, #2e6b7c 100%);
     transform: translateY(-2px);
     box-shadow: 0 12px 22px rgba(42, 95, 110, 0.35);
   }

   /* Botón Eliminar - estilo delicado */
   #botonEliminar {
     background: transparent;
     border: 1.5px solid #d4a5a5;
     padding: 0.85rem 1.8rem;
     border-radius: 40px;
     color: #b16262;
     font-weight: 600;
     font-size: 1rem;
     font-family: inherit;
     cursor: pointer;
     transition: all 0.25s ease;
     flex: 1;
     min-width: 120px;
     display: inline-flex;
     align-items: center;
     justify-content: center;
     gap: 0.6rem;
     background: rgba(255,245,245,0.4);
     backdrop-filter: blur(2px);
   }

   #botonEliminar::before {
     content: "×";
     font-size: 1.2rem;
     font-weight: bold;
   }

   #botonEliminar:hover {
     background: #fff0f0;
     border-color: #c97e7e;
     color: #9e4a4a;
     transform: translateY(-2px);
     box-shadow: 0 6px 14px rgba(193, 110, 110, 0.2);
   }

   button:active {
     transform: translateY(1px);
   }

   /* Ajuste de márgenes para párrafos dentro del form */
   form p {
     margin-bottom: 0;
   }

   /* Animación suave al cargar */
   @keyframes gentleFade {
     from {
       opacity: 0;
       transform: scale(0.97);
     }
     to {
       opacity: 1;
       transform: scale(1);
     }
   }

   form {
     animation: gentleFade 0.4s ease-out;
   }

   /* Responsive */
   @media (max-width: 680px) {
     form {
       padding: 1.8rem 1.5rem;
       border-radius: 36px;
     }
     h1 {
       font-size: 1.8rem;
     }
     input {
       padding: 0.75rem 1rem;
       font-size: 0.95rem;
     }
     button[type="submit"], #botonEliminar {
       padding: 0.7rem 1.2rem;
       font-size: 0.9rem;
     }
     .botones-group {
       flex-direction: column;
       gap: 0.8rem;
     }
   }

   /* Efecto focus visible para accesibilidad */
   button:focus-visible, a:focus-visible, input:focus-visible {
     outline: 2px solid #2a5f6e;
     outline-offset: 2px;
   }

   /* Placeholder sutil */
   input::placeholder {
     color: #b9ced8;
     font-weight: 400;
   }

   /* Indicador de carga visual para el campo */
   input[value="Cargando…"] {
     background-color: #fafcfd;
     border-color: #d4e2e8;
   }

   /* Pequeño detalle hover en el formulario */
   form:hover {
     box-shadow: 0 32px 54px -18px rgba(0,0,0,0.25);
     transition: box-shadow 0.3s ease;
   }
 </style>

</head>

<body>

 <form id="formulario">

  <h1>Modificar</h1>

  <p><a href="/index.php">Cancelar</a></p>

  <input name="id" type="hidden">

  <p class="campo-row">
   <label>
    Nombre <span class="required">*</span>
    <input name="nombre" value="Cargando…" placeholder="Ingrese el nombre">
   </label>
  </p>

  <p class="campo-row">
   <label>
    Apellido Paterno <span class="required">*</span>
    <input name="apellido_paterno" value="Cargando…" placeholder="Ingrese el apellido paterno">
   </label>
  </p>

  <p class="campo-row">
   <label>
    Apellido Materno
    <input name="apellido_materno" value="Cargando…" placeholder="Ingrese el apellido materno">
   </label>
  </p>

  <p class="campo-row">
   <label>
    Matrícula <span class="required">*</span>
    <input name="matricula" value="Cargando…" placeholder="Ingrese la matrícula">
   </label>
  </p>

  <p class="campo-row">
   <label>
    Grupo <span class="required">*</span>
    <input name="grupo" value="Cargando…" placeholder="Ingrese el grupo">
   </label>
  </p>

  <p class="obligatorio-texto">Los campos marcados con * son obligatorios</p>

  <p class="botones-group">

   <button type="submit">Guardar</button>

   <button id="botonEliminar" type="button">
    Eliminar
   </button>

  </p>

 </form>

 <script type="module">

  import { descargaVista } from "/libclienteweb/descargaVista.js"
  import {
   configuraSubmitAccion
  } from "/libclienteweb/configuraSubmitAccion.js"
  import {
   configuraAccionElimina
  } from "/libclienteweb/configuraAccionElimina.js"

  // Obtiene los parámetros de la página.
  const params = new URLSearchParams(location.search)
  descargaDatos()

  async function descargaDatos() {
   if (params.size > 0) {
    await descargaVista("/api/usuarios-vista-modifica.php?" + params)
    configuraSubmitAccion(
     "/api/usuarios-modifica.php", formulario, "/index.php"
    )
    configuraAccionElimina(
     botonEliminar, "Confirma la eliminación", "/api/usuarios-elimina.php",
     formulario, "/index.php"
    )
   }
  }

 </script>

</body>

</html>