<?php
// Menú principal para navegar entre las vistas
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel - Proyecto2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .nav-brand { font-weight: 600; letter-spacing: .3px; }
        .hero { margin-top: 32px; margin-bottom: 32px; }
        .card-option { cursor: pointer; transition: transform .12s ease, box-shadow .12s ease; }
        .card-option:hover { transform: translateY(-4px); box-shadow: 0 8px 26px rgba(15,23,42,0.08); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand nav-brand" href="menu.php">Proyecto2</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="viewCar.php">Gestión de Carros</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="view.php">Registro de Personas</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container hero">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="display-6">Panel de administración</h1>
            <p class="lead text-muted">Navega entre las secciones del proyecto: administra carros o registra personas.</p>
            <div class="d-flex gap-2">
                <a href="viewCar.php" class="btn btn-primary">Ir a Gestión de Carros</a>
                <a href="view.php" class="btn btn-outline-primary">Ir a Registro de Personas</a>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="icon" width="72" height="72" class="me-2">
        </div>
    </div>

    <hr class="my-4">

    <div class="row g-4">
        <div class="col-md-6">
            <a href="viewCar.php" class="text-decoration-none text-dark">
                <div class="card card-option">
                    <div class="card-body">
                        <h5 class="card-title">Gestión de Carros</h5>
                        <p class="card-text text-muted mb-0">Listar, crear, editar y eliminar carros.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-end">
                        <small class="text-primary">Abrir →</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="view.php" class="text-decoration-none text-dark">
                <div class="card card-option">
                    <div class="card-body">
                        <h5 class="card-title">Registro de Personas</h5>
                        <p class="card-text text-muted mb-0">Formulario bonito con validación para registrar usuarios.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-end">
                        <small class="text-primary">Abrir →</small>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<footer class="border-top py-3">
    <div class="container d-flex justify-content-between">
        <small class="text-muted">Proyecto2 • <?= date('Y') ?></small>
        <small class="text-muted">Localhost</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>