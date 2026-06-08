<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_GET['action'] ?? '';

// Obtener todos los estudiantes
if ($action === 'get_estudiantes') {
    $sql = "SELECT * FROM estudiantes ORDER BY nombre_completo ASC";
    $result = $conn->query($sql);
    $estudiantes = [];
    while ($row = $result->fetch_assoc()) {
        $estudiantes[] = $row;
    }
    echo json_encode($estudiantes);
}

// Obtener deméritos de un estudiante
elseif ($action === 'get_demeritos') {
    $id_estudiante = $_GET['id_estudiante'] ?? 0;
    $sql = "SELECT * FROM demeritos WHERE id_estudiante = $id_estudiante ORDER BY fecha DESC";
    $result = $conn->query($sql);
    $demeritos = [];
    while ($row = $result->fetch_assoc()) {
        $demeritos[] = $row;
    }
    echo json_encode($demeritos);
}

// Obtener redenciones de un estudiante
elseif ($action === 'get_redenciones') {
    $id_estudiante = $_GET['id_estudiante'] ?? 0;
    $sql = "SELECT * FROM redenciones WHERE id_estudiante = $id_estudiante ORDER BY fecha DESC";
    $result = $conn->query($sql);
    $redenciones = [];
    while ($row = $result->fetch_assoc()) {
        $redenciones[] = $row;
    }
    echo json_encode($redenciones);
}

// Registrar nuevo estudiante
elseif ($action === 'add_estudiante') {
    $nie = $_POST['nie'] ?? '';
    $nombre_completo = $_POST['nombre_completo'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $grado = $_POST['grado'] ?? '';
    $seccion = $_POST['seccion'] ?? '';
    $turno = $_POST['turno'] ?? '';

    // Escapar datos
    $nie = $conn->real_escape_string($nie);
    $nombre_completo = $conn->real_escape_string($nombre_completo);
    $sexo = $conn->real_escape_string($sexo);
    $grado = $conn->real_escape_string($grado);
    $seccion = $conn->real_escape_string($seccion);
    $turno = $conn->real_escape_string($turno);

    // Validar que el NIE sea único
    $check_sql = "SELECT nie FROM estudiantes WHERE nie = '$nie'";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'El NIE ya está registrado']);
        exit;
    }

    // Obtener el id_centro de Instituto Nacional Tecnico Industrial
    $centro_sql = "SELECT id_centro FROM centro_educativo WHERE nombre = 'Instituto Nacional Tecnico Industrial' LIMIT 1";
    $centro_result = $conn->query($centro_sql);
    if ($centro_result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Centro educativo no encontrado']);
        exit;
    }
    $centro = $centro_result->fetch_assoc();
    $id_centro = $centro['id_centro'];

    $sql = "INSERT INTO estudiantes (id_centro, nie, nombre_completo, sexo, grado, seccion, turno) 
            VALUES ($id_centro, '$nie', '$nombre_completo', '$sexo', '$grado', '$seccion', '$turno')";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Estudiante registrado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

// Agregar demerito
elseif ($action === 'add_demerito') {
    $id_estudiante = $_POST['id_estudiante'] ?? 0;
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $tipo = $_POST['tipo'] ?? '';
    $observacion = $_POST['observacion'] ?? '';
    $registrado_por = $_POST['registrado_por'] ?? '';

    $tipo = $conn->real_escape_string($tipo);
    $observacion = $conn->real_escape_string($observacion);
    $registrado_por = $conn->real_escape_string($registrado_por);

    $sql = "INSERT INTO demeritos (id_estudiante, fecha, tipo, observacion, registrado_por) 
            VALUES ($id_estudiante, '$fecha', '$tipo', '$observacion', '$registrado_por')";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Demerito agregado']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

// Agregar redencion
elseif ($action === 'add_redencion') {
    $id_estudiante = $_POST['id_estudiante'] ?? 0;
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $tipo = $_POST['tipo'] ?? '';
    $responsable = $_POST['responsable'] ?? '';

    $tipo = $conn->real_escape_string($tipo);
    $responsable = $conn->real_escape_string($responsable);

    $sql = "INSERT INTO redenciones (id_estudiante, fecha, tipo, responsable) 
            VALUES ($id_estudiante, '$fecha', '$tipo', '$responsable')";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Redencion agregada']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

// Eliminar demerito
elseif ($action === 'delete_demerito') {
    $id_demerito = $_GET['id_demerito'] ?? 0;
    $sql = "DELETE FROM demeritos WHERE id_demerito = $id_demerito";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Demerito eliminado']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

// Eliminar redencion
elseif ($action === 'delete_redencion') {
    $id_redencion = $_GET['id_redencion'] ?? 0;
    $sql = "DELETE FROM redenciones WHERE id_redencion = $id_redencion";

    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Redencion eliminada']);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

$conn->close();
?>