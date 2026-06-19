<?php
    require_once '../../helper/isAuth.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./auth.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card">
                    <div class="card-header text-center">
                        <i class="bi bi-person-circle display-4 matricula-icon"></i>
                        <h3 class="mt-2">Iniciar Sesión</h3>
                        <p class="text-muted">Ingresa tus credenciales</p>
                    </div>
                    <div class="card-body p-4">
                        <div id="errorContainer" class="d-none"></div>

                        <form id="loginForm" autocomplete="off">
                            <input type="hidden" name="csrf_token" id="csrfToken">

                            <div class="mb-3">
                                <label for="correo" class="form-label fw-semibold">Correo Electronico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" class="form-control" id="correo" name="correo"
                                           placeholder="Tu correo" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control" id="password" name="password"
                                           placeholder="••••••••" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login text-white w-100" id="btnSubmit">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                            </button>
                        </form>
                        <a href="./register.php">Registrarse</a>
                    </div>
                </div>
                <p class="text-center text-white mt-3 opacity-75">
                    <small>&copy; 2026 Tu Sistema. Todos los derechos reservados.</small>
                </p>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const errorContainer = document.getElementById('errorContainer');
        const csrfInput = document.getElementById('csrfToken');
        const btnSubmit = document.getElementById('btnSubmit');
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        // Mostrar/ocultar contraseña
        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.classList.toggle('bi-eye-slash', !isPassword);
            toggleIcon.classList.toggle('bi-eye', isPassword);
        });

        function mostrarError(mensaje) {
            errorContainer.classList.remove('d-none');
            errorContainer.innerHTML = `
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>${mensaje}</div>
                </div>`;
        }

        function ocultarError() {
            errorContainer.classList.add('d-none');
        }

       

        // Enviar login (POST)
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            ocultarError();

            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Ingresando...';

            const formData = new FormData(form);
            const datos = Object.fromEntries(formData.entries());

            try {
                const res = await fetch('../../api/auth/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(datos)
                });

                const resultado = await res.json();

                if (res.ok && resultado.success) {
                    window.location.href = resultado.redirect;
                } else {
                    mostrarError(resultado.error || 'Error al iniciar sesión');
                }
            } catch (err) {
                console.error('Error de red:', err);
                mostrarError('Error de conexión. Inténtalo más tarde.');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Ingresar';
            }
        });
    </script>
</body>
</html>