<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Botón flotante de cierre de sesión</title>
    <style>
        /* Estilos generales para el botón flotante */
        .logout-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .logout-btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #5a6fd6 0%, #6a3f8e 100%);
        }

        .logout-btn:active {
            transform: translateY(0px) scale(0.98);
        }

        /* Icono SVG para cerrar sesión */
        .logout-icon {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        /* Estilos para el texto del botón */
        .logout-text {
            display: inline-block;
        }

        /* Efecto de pulso para llamar la atención (opcional) */
        .logout-btn.pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
            }
        }

        /* Versión móvil - botón más compacto */
        @media (max-width: 768px) {
            .logout-btn {
                padding: 10px 16px;
                font-size: 14px;
            }
            
            .logout-text {
                display: none; /* Oculta el texto en móvil, solo muestra el ícono */
            }
            
            .logout-btn {
                border-radius: 50%;
                width: 50px;
                height: 50px;
                padding: 0;
            }
            
            .logout-icon {
                width: 24px;
                height: 24px;
            }
        }

        /* Estilos adicionales para el contenido de prueba */
        body {
            margin: 0;
            padding: 40px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        .content {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        p {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <!-- Botón flotante de cierre de sesión -->
    <div class="logout-container">
        <button class="logout-btn pulse" onclick="logOut()" aria-label="Cerrar sesión">
            <!-- Icono de salida (SVG) -->
            <svg class="logout-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
            </svg>
            <span class="logout-text">Cerrar Sesión</span>
        </button>
    </div>


    <script>
        function logOut() {
            // Mostrar feedback visual de carga
            const btn = document.querySelector('.logout-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Cerrando...';
            btn.style.opacity = '0.7';
            btn.disabled = true;

            fetch('../../api/auth/logOut.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '../../index.php';
                    } else {
                        // Si falla, restaurar el botón
                        btn.innerHTML = originalText;
                        btn.style.opacity = '1';
                        btn.disabled = false;
                        alert('Error al cerrar sesión. Inténtalo de nuevo.');
                    }
                })
                .catch(error => {
                    // En caso de error de red
                    btn.innerHTML = originalText;
                    btn.style.opacity = '1';
                    btn.disabled = false;
                    console.error('Error:', error);
                    alert('Error de conexión. Inténtalo de nuevo.');
                });
        }
    </script>
</body>
</html>