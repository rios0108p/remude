<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'deportista';
    $id = $_POST['id'] ?? null;
    $curp = $_POST['curp'];
    $role = $_SESSION['role'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;

    try {
        $pdo->beginTransaction();

        // 1. Validation Checks (Email & CURP)
        if ($type === 'entrenador' && !$id) {
            if (empty($_POST['email'])) {
                throw new Exception("El correo electrónico es obligatorio para el registro de entrenadores.");
            }
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkEmail->execute([$_POST['email']]);
            if ($checkEmail->fetch()) {
                throw new Exception("El correo electrónico ya está registrado en el sistema.");
            }
        }

        $table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
        
        // Check for lock status if updating
        if ($id) {
            $lockCheck = $pdo->prepare("SELECT estatus FROM $table WHERE id = ?");
            $lockCheck->execute([$id]);
            $currentStatus = $lockCheck->fetchColumn();
            if ($currentStatus === 'validado' || $currentStatus === 'rechazado') {
                if ($role !== 'admin') {
                     throw new Exception("Este expediente está validado o rechazado y no puede ser modificado.");
                }
            }
        }

        $checkCurp = $pdo->prepare("SELECT id FROM $table WHERE curp = ? AND id != ?");
        $checkCurp->execute([$curp, $id ?: 0]);
        if ($checkCurp->fetch()) {
            throw new Exception("La CURP ya se encuentra registrada para otro expediente.");
        }

        // Handle photo upload if provided
        $foto_perfil_filename = $_POST['current_foto'] ?? ''; // Existing photo from a hidden input we need to add, or leave as string
        if (isset($_FILES['foto_perfil_upload']) && $_FILES['foto_perfil_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../../uploads/fotos_perfil/';
            $file_tmp = $_FILES['foto_perfil_upload']['tmp_name'];
            $file_name = $_FILES['foto_perfil_upload']['name'];
            $file_size = $_FILES['foto_perfil_upload']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validate file
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $max_size = 3 * 1024 * 1024; // 3MB
            
            if (in_array($file_ext, $allowed_ext) && $file_size <= $max_size) {
                // Generate unique filename
                $new_filename = uniqid('perfil_') . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Delete old photo if exists
                    if (!empty($foto_perfil_filename) && file_exists($upload_dir . $foto_perfil_filename)) {
                        unlink($upload_dir . $foto_perfil_filename);
                    }
                    $foto_perfil_filename = $new_filename;
                }
            }
        } elseif (!empty($_POST['foto_perfil_actual'])) {
            // Keep the old photo if no new one was uploaded
            $foto_perfil_filename = $_POST['foto_perfil_actual'];
        }

        // Concatenate surnames for backward compatibility
        $full_apellidos = trim(($_POST['apellido_paterno'] ?? '') . ' ' . ($_POST['apellido_materno'] ?? ''));

        $params = [
            ':curp' => $curp,
            ':rfc' => $_POST['rfc'] ?? '',
            ':nombre' => $_POST['nombre'] ?? '',
            ':apellidos' => $full_apellidos,
            ':apellido_paterno' => $_POST['apellido_paterno'] ?? '',
            ':apellido_materno' => $_POST['apellido_materno'] ?? '',
            ':genero' => $_POST['genero'] ?? '',
            ':sexo' => $_POST['sexo'] ?? null,
            ':fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
            ':lugar_nacimiento' => $_POST['lugar_nacimiento'] ?? '',
            ':municipio_origen' => $_POST['municipio_origen'] ?? '',
            ':municipio_residencia' => $_POST['municipio_residencia'] ?? '',
            ':localidad_residencia' => $_POST['localidad_residencia'] ?? '',
            ':codigo_postal' => $_POST['codigo_postal'] ?? '',
            ':colonia' => $_POST['colonia'] ?? '',
            ':calle' => $_POST['calle'] ?? '',
            ':numero' => $_POST['numero'] ?? '',
            ':numero_interior' => $_POST['numero_interior'] ?? '',
            ':manzana' => $_POST['manzana'] ?? '',
            ':lote' => $_POST['lote'] ?? '',
            ':cruzamientos' => $_POST['cruzamientos'] ?? '',
            ':telefono' => $_POST['telefono'] ?? '',
            ':celular' => $_POST['celular'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':tipo_perfil' => $_POST['tipo_perfil'] ?? ($type === 'entrenador' ? 'entrenador' : 'deportista'),
            ':nivel_estudios' => $_POST['nivel_estudios'] ?? null,
            ':institucion_escolar' => $_POST['institucion_escolar'] ?? null,
            ':carrera' => $_POST['carrera'] ?? null,
            ':grado_semestre' => $_POST['grado_semestre'] ?? null,
            ':promedio_academico' => !empty($_POST['promedio_academico']) ? $_POST['promedio_academico'] : null,
            ':matricula_atleta' => $_POST['matricula_atleta'] ?? null,
            ':foto_perfil' => $foto_perfil_filename,
            ':estado_civil' => $_POST['estado_civil'] ?? 'SOLTERO',
            ':organismo' => $_POST['organismo'] ?? 'MUNICIPIO DE BACALAR',
            ':grupo_vulnerable' => $_POST['grupo_vulnerable'] ?? 'NO PERTENECE',
            ':seguro_social' => $_POST['seguro_social'] ?? '',
            ':tipo_sangre' => $_POST['tipo_sangre'] ?? '',
            ':alergias' => $_POST['alergias'] ?? '',
            ':clave_elector' => $_POST['clave_elector'] ?? '',
            // New Fields for RedQ Profile (Deportista & Entrenador mixed usage of names, mapped here)
            ':peso' => $_POST['peso'] ?? '',
            ':estatura' => $_POST['estatura'] ?? '',
            ':talla_camisa' => $_POST['talla_camisa'] ?? '',
            ':talla_pantalon' => $_POST['talla_pantalon'] ?? '',
            ':talla_short' => $_POST['talla_short'] ?? '',
            ':talla_chamarra' => $_POST['talla_chamarra'] ?? '',
            ':talla_zapato' => $_POST['talla_zapato'] ?? '',
            ':talla_playera' => $_POST['talla_playera'] ?? '',
            ':talla_pants' => $_POST['talla_pants'] ?? '',
            ':talla_tenis' => $_POST['talla_tenis'] ?? '',
            ':talla_sandalia' => $_POST['talla_sandalia'] ?? '',
            ':cedar_residencia' => $_POST['cedar_residencia'] ?? ''
        ];

        if ($type === 'deportista') {
            $params[':disciplina_id'] = !empty($_POST['disciplina_id']) ? $_POST['disciplina_id'] : null;
            $params[':categoria_id'] = !empty($_POST['categoria_id']) ? $_POST['categoria_id'] : null;
            $params[':periodo_id'] = !empty($_POST['periodo_id']) ? $_POST['periodo_id'] : null;
            $params[':rol'] = $_POST['rol'] ?? '';
            $params[':equipo_id'] = !empty($_POST['equipo_id']) ? $_POST['equipo_id'] : null;

            // Determine Trainer Assignment (for both Insert and Update)
            $trainer_id = null;
            $has_trainer_param = false;
            
            if (isset($role) && $role === 'admin' && isset($_POST['assigned_entrenador_id'])) {
                // Admin is assigning/removing a trainer
                $trainer_id = !empty($_POST['assigned_entrenador_id']) ? $_POST['assigned_entrenador_id'] : null;
                $has_trainer_param = true;
            } elseif (isset($role) && $role === 'entrenador') {
                // Trainer is registering/editing their own athlete
                $st = $pdo->prepare("SELECT id FROM entrenadores WHERE user_id = ?");
                $st->execute([$user_id]);
                $trainer_id = $st->fetchColumn() ?: null;
                $has_trainer_param = true;
            } elseif (isset($_POST['assigned_entrenador_id'])) {
                // Self-registered athlete selected a trainer from the form
                $trainer_id = !empty($_POST['assigned_entrenador_id']) ? $_POST['assigned_entrenador_id'] : null;
                $has_trainer_param = true;
            }
            
            if ($id) {
                // UPDATE
                $estatus_sql = "";
                if ($role === 'entrenador') {
                    $estatus_sql = ", estatus='revision'"; 
                }
                
                $trainer_sql = "";
                if ($has_trainer_param) {
                    $trainer_sql = ", entrenador_id=:entrenador_id";
                    $params[':entrenador_id'] = $trainer_id;
                }

                $sql = "UPDATE `deportistas` SET 
                    `curp`=:curp, `rfc`=:rfc, `nombre`=:nombre, `apellidos`=:apellidos, 
                    `apellido_paterno`=:apellido_paterno, `apellido_materno`=:apellido_materno,
                    `genero`=:genero, `sexo`=:sexo, `estado_civil`=:estado_civil,
                    `fecha_nacimiento`=:fecha_nacimiento, `lugar_nacimiento`=:lugar_nacimiento, 
                    `municipio_origen`=:municipio_origen, `municipio_residencia`=:municipio_residencia, `localidad_residencia`=:localidad_residencia,
                    `codigo_postal`=:codigo_postal, `colonia`=:colonia, `calle`=:calle, `numero`=:numero, `numero_interior`=:numero_interior,
                    `manzana`=:manzana, `lote`=:lote, `cruzamientos`=:cruzamientos,
                    `telefono`=:telefono, `celular`=:celular, `email`=:email, `disciplina_id`=:disciplina_id, `categoria_id`=:categoria_id, 
                    `periodo_id`=:periodo_id, `rol`=:rol, `organismo`=:organismo, `grupo_vulnerable`=:grupo_vulnerable, `equipo_id`=:equipo_id,
                    `tipo_perfil`=:tipo_perfil, `nivel_estudios`=:nivel_estudios, `institucion_escolar`=:institucion_escolar, 
                    `carrera`=:carrera, `grado_semestre`=:grado_semestre, `promedio_academico`=:promedio_academico, 
                    `matricula_atleta`=:matricula_atleta, `foto_perfil`=:foto_perfil,
                    `seguro_social`=:seguro_social, `tipo_sangre`=:tipo_sangre, `alergias`=:alergias, `clave_elector`=:clave_elector,
                    `talla_playera`=:talla_playera, `talla_camisa`=:talla_camisa, `talla_pants`=:talla_pants, `talla_short`=:talla_short,
                    `talla_pantalon`=:talla_pantalon, `talla_chamarra`=:talla_chamarra, `talla_zapato`=:talla_zapato, `talla_tenis`=:talla_tenis, `talla_sandalia`=:talla_sandalia,
                    `peso`=:peso, `estatura`=:estatura, `cedar_residencia`=:cedar_residencia
                    $trainer_sql
                    $estatus_sql
                    WHERE `id` = :id";
                $params[':id'] = $id;
            } else {
                // INSERT
                
                if ($has_trainer_param) {
                    $params[':entrenador_id'] = $trainer_id;
                } else {
                    $params[':entrenador_id'] = null;
                }

                $sql = "INSERT INTO `deportistas` (
                    `entrenador_id`, `curp`, `rfc`, `nombre`, `apellidos`, `apellido_paterno`, `apellido_materno`,
                    `genero`, `sexo`, `estado_civil`, `fecha_nacimiento`, 
                    `lugar_nacimiento`, `municipio_origen`, `municipio_residencia`, `localidad_residencia`,
                    `codigo_postal`, `colonia`, `calle`, `numero`, `numero_interior`, `manzana`, `lote`, `cruzamientos`,
                    `telefono`, `celular`, `email`, `disciplina_id`, `categoria_id`, `periodo_id`, `rol`, `organismo`, `grupo_vulnerable`, `equipo_id`,
                    `tipo_perfil`, `nivel_estudios`, `institucion_escolar`, `carrera`, `grado_semestre`, `promedio_academico`, `matricula_atleta`, `foto_perfil`,
                    `seguro_social`, `tipo_sangre`, `alergias`, `clave_elector`,
                    `talla_playera`, `talla_camisa`, `talla_pants`, `talla_short`, `talla_pantalon`, `talla_zapato`, `talla_tenis`, `talla_sandalia`, `talla_chamarra`,
                    `peso`, `estatura`, `cedar_residencia`, `estatus`
                ) VALUES (
                    :entrenador_id, :curp, :rfc, :nombre, :apellidos, :apellido_paterno, :apellido_materno,
                    :genero, :sexo, :estado_civil, :fecha_nacimiento,
                    :lugar_nacimiento, :municipio_origen, :municipio_residencia, :localidad_residencia,
                    :codigo_postal, :colonia, :calle, :numero, :numero_interior, :manzana, :lote, :cruzamientos,
                    :telefono, :celular, :email, :disciplina_id, :categoria_id, :periodo_id, :rol, :organismo, :grupo_vulnerable, :equipo_id,
                    :tipo_perfil, :nivel_estudios, :institucion_escolar, :carrera, :grado_semestre, :promedio_academico, :matricula_atleta, :foto_perfil,
                    :seguro_social, :tipo_sangre, :alergias, :clave_elector,
                    :talla_playera, :talla_camisa, :talla_pants, :talla_short, :talla_pantalon, :talla_zapato, :talla_tenis, :talla_sandalia, :talla_chamarra,
                    :peso, :estatura, :cedar_residencia, 'pendiente'
                )";
            }
        } elseif ($type === 'entrenador') {
            $params[':estado_civil'] = $_POST['estado_civil'] ?? '';
            $params[':periodo_id'] = !empty($_POST['periodo_id']) ? $_POST['periodo_id'] : null;

            // Remove params that entrenador queries don't use
            unset($params[':talla_playera'], $params[':talla_pants'], $params[':talla_tenis'], $params[':talla_sandalia'], $params[':cedar_residencia']);

            if ($id) {
                // UPDATE
                $sql = "UPDATE `entrenadores` SET 
                    `curp`=:curp, `rfc`=:rfc, `nombre`=:nombre, `apellidos`=:apellidos, 
                    `apellido_paterno`=:apellido_paterno, `apellido_materno`=:apellido_materno,
                    `genero`=:genero, `sexo`=:sexo, `estado_civil`=:estado_civil, `organismo`=:organismo, `grupo_vulnerable`=:grupo_vulnerable,
                    `fecha_nacimiento`=:fecha_nacimiento, `lugar_nacimiento`=:lugar_nacimiento,
                    `municipio_origen`=:municipio_origen, `municipio_residencia`=:municipio_residencia, `localidad_residencia`=:localidad_residencia,
                    `codigo_postal`=:codigo_postal, `colonia`=:colonia, `calle`=:calle, `numero`=:numero, `numero_interior`=:numero_interior, `manzana`=:manzana, `lote`=:lote, `cruzamientos`=:cruzamientos,
                    `telefono`=:telefono, `celular`=:celular, `email`=:email, `periodo_id`=:periodo_id,
                    `tipo_perfil`=:tipo_perfil, `nivel_estudios`=:nivel_estudios, `institucion_escolar`=:institucion_escolar,
                    `carrera`=:carrera, `grado_semestre`=:grado_semestre, `promedio_academico`=:promedio_academico, 
                    `matricula_atleta`=:matricula_atleta, `foto_perfil`=:foto_perfil,
                    `seguro_social`=:seguro_social, `tipo_sangre`=:tipo_sangre, `alergias`=:alergias, `clave_elector`=:clave_elector,
                    `peso`=:peso, `estatura`=:estatura, `talla_camisa`=:talla_camisa, `talla_pantalon`=:talla_pantalon, 
                    `talla_short`=:talla_short, `talla_chamarra`=:talla_chamarra, `talla_zapato`=:talla_zapato
                    WHERE `id` = :id";
                $params[':id'] = $id;
            } else {
                // INSERT New Trainer + User
                $username = $_POST['username'] ?? strtolower(substr(preg_replace('/[^a-zA-Z0-9]/', '', $_POST['nombre']), 0, 5) . substr(preg_replace('/[^a-zA-Z0-9]/', '', $_POST['apellido_paterno']), 0, 5));
                $passwordInput = !empty($_POST['password']) ? $_POST['password'] : $curp; // Fallback to curp if not provided (though required in form)
                $passHash = password_hash($passwordInput, PASSWORD_BCRYPT);
                
                $stmtUser = $pdo->prepare("INSERT INTO users (email, username, password, role) VALUES (?, ?, ?, 'entrenador')");
                $stmtUser->execute([$_POST['email'], $username, $passHash]);
                $new_user_id = $pdo->lastInsertId();
                $params[':user_id'] = $new_user_id;

                $sql = "INSERT INTO `entrenadores` (
                    `user_id`, `curp`, `rfc`, `nombre`, `apellidos`, `apellido_paterno`, `apellido_materno`,
                    `genero`, `sexo`, `estado_civil`, `organismo`, `grupo_vulnerable`, `fecha_nacimiento`,
                    `lugar_nacimiento`, `telefono`, `celular`, `email`,
                    `municipio_origen`, `municipio_residencia`, `localidad_residencia`, `codigo_postal`,
                    `colonia`, `calle`, `numero`, `numero_interior`, `manzana`, `lote`, `cruzamientos`, `periodo_id`,
                    `tipo_perfil`, `nivel_estudios`, `institucion_escolar`, `carrera`, `grado_semestre`, `promedio_academico`, `matricula_atleta`, `foto_perfil`,
                    `seguro_social`, `tipo_sangre`, `alergias`, `clave_elector`, `estatus`,
                    `peso`, `estatura`, `talla_camisa`, `talla_pantalon`, `talla_short`, `talla_chamarra`, `talla_zapato`
                ) VALUES (
                    :user_id, :curp, :rfc, :nombre, :apellidos, :apellido_paterno, :apellido_materno,
                    :genero, :sexo, :estado_civil, :organismo, :grupo_vulnerable, :fecha_nacimiento,
                    :lugar_nacimiento, :telefono, :celular, :email,
                    :municipio_origen, :municipio_residencia, :localidad_residencia, :codigo_postal,
                    :colonia, :calle, :numero, :numero_interior, :manzana, :lote, :cruzamientos, :periodo_id,
                    :tipo_perfil, :nivel_estudios, :institucion_escolar, :carrera, :grado_semestre, :promedio_academico, :matricula_atleta, :foto_perfil,
                    :seguro_social, :tipo_sangre, :alergias, :clave_elector, 'pendiente',
                    :peso, :estatura, :talla_camisa, :talla_pantalon, :talla_short, :talla_chamarra, :talla_zapato
                )";
            }
        }

        // Final execution if not already executed inside the blocks above
        if (isset($sql) && !empty($sql)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $finalId = $id ?: $pdo->lastInsertId();
            
            // Generate UUID if it doesn't exist yet
            try {
                $checkUuid = $pdo->prepare("SELECT verification_uuid FROM $table WHERE id = ?");
                $checkUuid->execute([$finalId]);
                $existingUuid = $checkUuid->fetchColumn();
                if (empty($existingUuid)) {
                    $new_uuid = bin2hex(random_bytes(16));
                    $pdo->prepare("UPDATE $table SET verification_uuid = ? WHERE id = ?")->execute([$new_uuid, $finalId]);
                }
            } catch (Exception $e) { } // Ignore if column doesn't exist
        } else {
            throw new Exception("Error al preparar la consulta de guardado.");
        }

        // LOG ACTION (Audit Trail)
        if (isset($user_id)) {
            $accion = $id ? 'edicion' : 'creacion';
            $logStmt = $pdo->prepare("INSERT INTO logs_actividad (user_id, entidad_tipo, entidad_id, accion, detalles) VALUES (?, ?, ?, ?, ?)");
            $detalles = $id ? "Registro actualizado" : "Nuevo registro creado";
            $logStmt->execute([$user_id, $type, $finalId, $accion, $detalles]);
        }

        $pdo->commit();
        
        // If it was an edit, maybe redirect back to list?
        if ($id) {
            $redirect = ($type === 'entrenador') ? '../admin/entrenadores.php' : ($type == 'deportista' && $role == 'admin' ? '../admin/deportistas.php' : '../entrenadores/mis_deportistas.php');
            header("Location: " . $redirect . "?msg=success");
        } else {
            header("Location: upload_docs.php?type=$type&id=" . $finalId);
        }
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        // Redirect back with error message
        $error = urlencode($e->getMessage());
        $backUrl = "register_form.php?type=$type&curp=$curp" . ($id ? "&id=$id" : "");
        header("Location: $backUrl&error=$error");
        exit;
    }
}
?>
