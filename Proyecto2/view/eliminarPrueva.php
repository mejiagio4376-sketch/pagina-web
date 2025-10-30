<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <h1>Eliminar</h1>
    <form action="../controller/controller.php?ruta=eliminar" method="post">
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">cedula</label>
            <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Cedula" name="cedula">
        </div>
             <button type="submit">Eliminar</button>
        </form>

        </body>
        </html>