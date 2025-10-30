<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <h1>Actualizar</h1>
    <form action="../controller/controller.php?ruta=actualizar" method="post">
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">cedula</label>
            <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Cedula" name="cedula">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="exampleFormControlTextarea1" name="nombre"></input>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Apellidos</label>
            <input type="text" class="form-control" id="exampleFormControlTextarea1" name="apellidos"></input>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Direccion</label>
            <input type="text" class="form-control" id="exampleFormControlTextarea1" name="direccion"></input>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Telefono</label>
            <input type="text" class="form-control" id="exampleFormControlTextarea1" name="telefono"></input>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Correo</label>
            <input type="email" class="form-control" id="exampleFormControlTextarea1" name="correo"></input>
        </div>
        <button type="submit">Actualizar</button>

    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>