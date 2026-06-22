<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tarea = $_POST["texto"];
    if (isset($tarea) && !empty($tarea)) {
        echo "Se añadió " . htmlspecialchars($tarea);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de tareas</title>
</head>
<body>
    <h2>Gestor de tareas</h2>

    <div></div>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <input type="text" name="texto" id="texto" placeholder="Añadir nueva tarea">
        <button type="submit">Añadir</button>
    </form>
</body>
</html>