<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fb;
        }

        .card-register {
            max-width: 820px;
            margin: 48px auto;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        }

        .form-title {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <!-- NAV: volver al menú -->
    <nav class="navbar navbar-light bg-light mb-3">
        <div class="container">
            <a class="btn btn-outline-primary" href="menu.php">
                ← Volver al menú
            </a>
            <span class="navbar-text ms-auto">
                Registro de Personas
            </span>
        </div>
    </nav>

    <div class="container">
        <div class="card card-register">
            <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0 form-title"><i class="bi bi-person-plus-fill"></i> Registro de Personas</h4>
                    <small class="text-muted">Complete los datos para registrar una nueva persona</small>
                </div>
                <div>
                    <a href="../view/viewCar.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i>
                        Volver</a>
                </div>
            </div>
            <div class="card-body">
                <form action="../controller/controller.php?ruta=registrar" method="post" id="formRegistro" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="cedula" class="form-label">Cédula</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" placeholder="1015216274"
                                required>
                            <div class="invalid-feedback">La cédula es obligatoria.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="3106644876"
                                pattern="[0-9]{7,15}">
                            <div class="invalid-feedback">Ingrese un teléfono válido (sólo números).</div>
                        </div>

                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Gio" required>
                            <div class="invalid-feedback">El nombre es obligatorio.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Mejía"
                                required>
                            <div class="invalid-feedback">Los apellidos son obligatorios.</div>
                        </div>

                        <div class="col-12">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                placeholder="El Carmen, ciudad" required>
                            <div class="invalid-feedback">La dirección es obligatoria.</div>
                        </div>

                        <div class="col-12">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo"
                                placeholder="ejemplo@correo.com" required>
                            <div class="invalid-feedback">Ingrese un correo válido.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save2-fill"></i> Registrar</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-muted small">
                Los campos marcados con * son obligatorios.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Habilitar validación de Bootstrap
        (function () {
            'use strict'
            const form = document.getElementById('formRegistro');
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                }
            }, false);
        })();
    </script>
</body>

</html>