<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Carros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            min-width: 300px;
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
            }
            to {
                transform: translateX(0);
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
            }
            to {
                transform: translateX(100%);
            }
        }

        .slide-out {
            animation: slideOutRight 0.3s ease-in forwards;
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
                Gestión de Carros
            </span>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Formulario -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 id="form-title">Registrar Nuevo Carro</h3>
            </div>
            <div class="card-body">
                <form id="formCarro" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="placa" class="form-label">Placa *</label>
                            <input type="text" class="form-control" id="placa" name="placa" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="marca" class="form-label">Marca *</label>
                            <input type="text" class="form-control" id="marca" name="marca" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="serie" class="form-label">Serie *</label>
                            <input type="text" class="form-control" id="serie" name="serie" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cilindraje" class="form-label">Cilindraje *</label>
                            <input type="text" class="form-control" id="cilindraje" name="cilindraje" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="modelo" class="form-label">Modelo *</label>
                            <input type="text" class="form-control" id="modelo" name="modelo" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="kilometraje" class="form-label">Kilometraje *</label>
                            <input type="number" class="form-control" id="kilometraje" name="kilometraje" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cedula_usuario" class="form-label">Cédula Usuario *</label>
                            <input type="text" class="form-control" id="cedula_usuario" name="cedula_usuario" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary" id="btnGuardar">
                            💾 Guardar
                        </button>
                        <button type="button" class="btn btn-secondary" id="btnCancelar" style="display: none;">
                            ✖ Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Buscador y Tabla -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3>Lista de Carros</h3>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" id="buscar" placeholder="Buscar...">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Placa</th>
                                <th>Marca</th>
                                <th>Serie</th>
                                <th>Cilindraje</th>
                                <th>Modelo</th>
                                <th>Kilometraje</th>
                                <th>Cédula Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyCarros">
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // URL base de la API
        const API_URL = '../controller/controllerCarr.php';
        let modoEdicion = false;
        let placaOriginal = '';
        let carrosData = [];

        // Cargar datos al iniciar
        document.addEventListener('DOMContentLoaded', () => {
            cargarCarros();
            configurarEventos();
        });

        // Configurar eventos
        function configurarEventos() {
            document.getElementById('formCarro').addEventListener('submit', guardarCarro);
            document.getElementById('btnCancelar').addEventListener('click', cancelarEdicion);
            document.getElementById('buscar').addEventListener('input', buscarCarros);
        }

        // Cargar todos los carros
        async function cargarCarros() {
            try {
                const response = await fetch(`${API_URL}?ruta=`);
                const data = await response.json();

                if (data.estado === 'ok') {
                    carrosData = data.datos;
                    mostrarCarros(carrosData);
                } else {
                    mostrarMensaje('Error al cargar los datos', 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error de conexión con el servidor', 'danger');
            }
        }

        // Mostrar carros en la tabla
        function mostrarCarros(carros) {
            const tbody = document.getElementById('tbodyCarros');
            tbody.innerHTML = '';

            if (carros.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4">No hay carros registrados</td></tr>';
                return;
            }

            carros.forEach(carro => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${carro.placa || 'N/A'}</strong></td>
                    <td>${carro.marca || 'N/A'}</td>
                    <td>${carro.serie || 'N/A'}</td>
                    <td>${carro.cilindraje || 'N/A'}</td>
                    <td>${carro.modelo || 'N/A'}</td>
                    <td>${carro.kilometraje ? parseInt(carro.kilometraje).toLocaleString() + ' km' : 'N/A'}</td>
                    <td>${carro.cedula_usuario || 'N/A'}</td>
                    <td>
                        <button class="btn btn-success btn-sm" onclick="editarCarro('${carro.placa}')">
                            ✏️ Editar
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="eliminarCarro('${carro.placa}')">
                            🗑️ Eliminar
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Guardar o actualizar carro
        async function guardarCarro(e) {
            e.preventDefault();

            const formData = new FormData(document.getElementById('formCarro'));
            const ruta = modoEdicion ? 'actualizar' : 'registrar';

            // Si estamos editando y la placa cambió, necesitamos enviar la placa original
            if (modoEdicion) {
                formData.set('placa', placaOriginal);
            }

            try {
                const response = await fetch(`${API_URL}?ruta=${ruta}`, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.estado === 'ok') {
                    mostrarMensaje(data.mensaje, 'success');
                    limpiarFormulario();
                    cargarCarros();
                } else {
                    mostrarMensaje(data.mensaje || 'Error al guardar', 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error de conexión con el servidor', 'danger');
            }
        }

        // Editar carro
        async function editarCarro(placa) {
            try {
                const response = await fetch(`${API_URL}?ruta=listarId&placa=${placa}`);
                const data = await response.json();

                if (data.estado === 'ok' && data.datos) {
                    const carro = data.datos;
                    
                    // Llenar el formulario
                    document.getElementById('placa').value = carro.placa;
                    document.getElementById('marca').value = carro.marca;
                    document.getElementById('serie').value = carro.serie;
                    document.getElementById('cilindraje').value = carro.cilindraje;
                    document.getElementById('modelo').value = carro.modelo;
                    document.getElementById('kilometraje').value = carro.kilometraje;
                    document.getElementById('cedula_usuario').value = carro.cedula_usuario;

                    // Deshabilitar el campo placa en modo edición
                    document.getElementById('placa').disabled = true;

                    // Cambiar a modo edición
                    modoEdicion = true;
                    placaOriginal = placa;
                    document.getElementById('form-title').textContent = 'Editar Carro';
                    document.getElementById('btnGuardar').innerHTML = '💾 Actualizar';
                    document.getElementById('btnCancelar').style.display = 'inline-block';

                    // Scroll al formulario
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    mostrarMensaje('No se pudo cargar el carro', 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error al cargar los datos', 'danger');
            }
        }

        // Eliminar carro
        async function eliminarCarro(placa) {
            if (!confirm(`¿Está seguro de eliminar el carro con placa ${placa}?`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('placa', placa);

                const response = await fetch(`${API_URL}?ruta=eliminar`, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.estado === 'ok') {
                    mostrarMensaje(data.mensaje, 'success');
                    cargarCarros();
                } else {
                    mostrarMensaje(data.mensaje || 'Error al eliminar', 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarMensaje('Error de conexión con el servidor', 'danger');
            }
        }

        // Cancelar edición
        function cancelarEdicion() {
            limpiarFormulario();
        }

        // Limpiar formulario
        function limpiarFormulario() {
            document.getElementById('formCarro').reset();
            document.getElementById('placa').disabled = false;
            modoEdicion = false;
            placaOriginal = '';
            document.getElementById('form-title').textContent = 'Registrar Nuevo Carro';
            document.getElementById('btnGuardar').innerHTML = '💾 Guardar';
            document.getElementById('btnCancelar').style.display = 'none';
        }

        // Buscar carros
        function buscarCarros(e) {
            const termino = e.target.value.toLowerCase().trim();

            if (termino === '') {
                mostrarCarros(carrosData);
                return;
            }

            const carrosFiltrados = carrosData.filter(carro => {
                return Object.values(carro).some(valor => 
                    String(valor).toLowerCase().includes(termino)
                );
            });

            mostrarCarros(carrosFiltrados);
        }

        // Mostrar mensaje de notificación
        function mostrarMensaje(mensaje, tipo) {
            // Remover alertas existentes
            const alertasAnteriores = document.querySelectorAll('.alert-notification');
            alertasAnteriores.forEach(alerta => alerta.remove());

            // Crear nueva alerta
            const alerta = document.createElement('div');
            alerta.className = `alert alert-${tipo} alert-dismissible fade show alert-notification`;
            alerta.innerHTML = `
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(alerta);

            // Auto-ocultar después de 5 segundos
            setTimeout(() => {
                alerta.classList.add('slide-out');
                setTimeout(() => alerta.remove(), 300);
            }, 5000);
        }
    </script>
</body>
</html>