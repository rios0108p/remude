<?php
require_once __DIR__ . '/config/db.php';

header('Content-Type: text/plain; charset=utf-8');

echo "=== CREDENCIALES DE ENTRENADORES ===\n\n";

try {
    $stmt = $pdo->query("
        SELECT e.id, e.curp, e.nombre, e.apellidos, u.email, e.estatus
        FROM entrenadores e 
        JOIN users u ON e.user_id = u.id 
        ORDER BY e.id DESC
        LIMIT 5
    ");
    
    $entrenadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($entrenadores)) {
        echo "❌ NO HAY ENTRENADORES REGISTRADOS\n\n";
        echo "Para crear un entrenador:\n";
        echo "1. Inicia sesión como admin\n";
        echo "2. Ve a 'Entrenadores' en el menú\n";
        echo "3. Haz clic en 'Registrar Nuevo Entrenador'\n";
        echo "4. Completa el formulario\n\n";
        echo "O ejecuta este SQL en phpMyAdmin:\n\n";
        echo "INSERT INTO users (email, password, role) VALUES \n";
        echo "('entrenador@test.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'entrenador');\n\n";
        echo "INSERT INTO entrenadores (user_id, curp, nombre, apellidos, email, estatus) VALUES \n";
        echo "(LAST_INSERT_ID(), 'TEST123456HDFRNN09', 'Juan', 'Pérez López', 'entrenador@test.com', 'validado');\n";
    } else {
        $count = 1;
        foreach ($entrenadores as $e) {
            echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
            echo "ENTRENADOR #{$count}\n";
            echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
            echo "Nombre:     {$e['nombre']} {$e['apellidos']}\n";
            echo "Email:      {$e['email']}\n";
            echo "Contraseña: {$e['curp']}\n";
            echo "CURP:       {$e['curp']}\n";
            echo "Estatus:    {$e['estatus']}\n";
            echo "ID:         {$e['id']}\n";
            echo "\n";
            $count++;
        }
        
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "INSTRUCCIONES DE USO:\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "1. Ve a: http://localhost/Sistema_de_registro_de_%20entrenadores_municipal/login.php\n";
        echo "2. Ingresa el EMAIL como usuario\n";
        echo "3. Ingresa el CURP como contraseña\n";
        echo "4. Haz clic en 'Iniciar Sesión'\n";
        echo "5. Serás redirigido al panel de entrenador\n";
        echo "6. Desde ahí podrás registrar deportistas\n\n";
    }
    
} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
