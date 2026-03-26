<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo->beginTransaction();
    $type = 'entrenador';
    $curp = 'TEST' . rand(1000, 9999) . 'HQRSLNA5';
    
    $params = [
        ':curp' => $curp,
        ':rfc' => '',
        ':nombre' => 'Test',
        ':apellidos' => 'User',
        ':genero' => 'Masculino',
        ':sexo' => null,
        ':fecha_nacimiento' => '1990-01-01',
        ':lugar_nacimiento' => '',
        ':municipio_origen' => '',
        ':municipio_residencia' => '',
        ':localidad_residencia' => '',
        ':codigo_postal' => '',
        ':colonia' => '',
        ':calle' => '',
        ':numero' => '',
        ':manzana' => '',
        ':lote' => '',
        ':cruzamientos' => '',
        ':telefono' => '',
        ':celular' => '',
        ':email' => 'test' . rand() . '@example.com',
        ':tipo_perfil' => 'entrenador',
        ':nivel_estudios' => null,
        ':institucion_escolar' => null,
        ':carrera' => null,
        ':grado_semestre' => null,
        ':promedio_academico' => null,
        ':matricula_atleta' => null,
        ':foto_perfil' => ''
    ];

    // Dummy user
    $pdo->exec("INSERT INTO users (email, password, role) VALUES ('" . $params[':email'] . "', 'pass', 'entrenador')");
    $user_id = $pdo->lastInsertId();
    $params[':user_id'] = $user_id;

    $params[':estado_civil'] = 'Soltero';
    $params[':periodo_id'] = null;

    $sql = "INSERT INTO entrenadores (
        user_id, curp, rfc, nombre, apellidos, genero, sexo, fecha_nacimiento,
        lugar_nacimiento, estado_civil, telefono, celular, email,
        municipio_origen, municipio_residencia, localidad_residencia, codigo_postal,
        colonia, calle, numero, manzana, lote, cruzamientos, periodo_id,
        tipo_perfil, nivel_estudios, institucion_escolar, carrera, grado_semestre, promedio_academico, matricula_atleta, foto_perfil
    ) VALUES (
        :user_id, :curp, :rfc, :nombre, :apellidos, :genero, :sexo, :fecha_nacimiento,
        :lugar_nacimiento, :estado_civil, :telefono, :celular, :email,
        :municipio_origen, :municipio_residencia, :localidad_residencia, :codigo_postal,
        :colonia, :calle, :numero, :manzana, :lote, :cruzamientos, :periodo_id,
        :tipo_perfil, :nivel_estudios, :institucion_escolar, :carrera, :grado_semestre, :promedio_academico, :matricula_atleta, :foto_perfil
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo "SUCCESS: Record inserted into entrenadores!\n";
    
    $pdo->rollBack(); // Don't actually save
} catch (Exception $e) {
    echo "FAILURE: " . $e->getMessage() . "\n";
}
