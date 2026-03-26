<?php
require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrenadores Registrados</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-6 text-white">
                <h1 class="text-2xl font-bold">👥 Entrenadores Registrados</h1>
                <p class="text-sm opacity-90 mt-1">Credenciales de acceso al sistema</p>
            </div>
            
            <div class="p-8">
                <?php
                try {
                    $stmt = $pdo->query("
                        SELECT e.id, e.curp, e.nombre, e.apellidos, u.email, u.role, e.estatus
                        FROM entrenadores e 
                        JOIN users u ON e.user_id = u.id 
                        ORDER BY e.id DESC
                        LIMIT 10
                    ");
                    
                    $entrenadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($entrenadores)) {
                        echo '<div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                                <p class="text-yellow-800 font-bold">⚠️ No hay entrenadores registrados</p>
                                <p class="text-sm text-yellow-700 mt-2">Puedes registrar un entrenador desde el panel de administrador.</p>
                              </div>';
                    } else {
                        echo '<div class="space-y-4">';
                        foreach ($entrenadores as $e) {
                            $statusColor = $e['estatus'] === 'validado' ? 'green' : ($e['estatus'] === 'pendiente' ? 'yellow' : 'gray');
                            echo "
                            <div class='border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-shadow'>
                                <div class='flex justify-between items-start mb-4'>
                                    <div>
                                        <h3 class='text-xl font-bold text-gray-800'>{$e['nombre']} {$e['apellidos']}</h3>
                                        <span class='inline-block mt-2 px-3 py-1 bg-{$statusColor}-100 text-{$statusColor}-800 text-xs font-bold rounded-full uppercase'>
                                            {$e['estatus']}
                                        </span>
                                    </div>
                                    <div class='text-right'>
                                        <span class='text-xs text-gray-500 uppercase tracking-wider'>ID #{$e['id']}</span>
                                    </div>
                                </div>
                                
                                <div class='grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg'>
                                    <div>
                                        <p class='text-xs text-gray-500 uppercase font-bold mb-1'>📧 Email (Usuario)</p>
                                        <p class='font-mono text-sm font-bold text-purple-700'>{$e['email']}</p>
                                    </div>
                                    <div>
                                        <p class='text-xs text-gray-500 uppercase font-bold mb-1'>🔑 Contraseña</p>
                                        <p class='font-mono text-sm font-bold text-purple-700'>{$e['curp']}</p>
                                        <p class='text-xs text-gray-500 mt-1'>(Su CURP por defecto)</p>
                                    </div>
                                </div>
                                
                                <div class='mt-4 pt-4 border-t border-gray-200'>
                                    <p class='text-xs text-gray-500'><strong>CURP:</strong> {$e['curp']}</p>
                                </div>
                            </div>
                            ";
                        }
                        echo '</div>';
                        
                        echo '<div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                <p class="text-blue-800 font-bold mb-2">💡 Cómo iniciar sesión:</p>
                                <ol class="text-sm text-blue-700 space-y-1 ml-4 list-decimal">
                                    <li>Ve a: <code class="bg-blue-100 px-2 py-1 rounded">http://localhost/Sistema_de_registro_de_%20entrenadores_municipal/login.php</code></li>
                                    <li>Usa el <strong>Email</strong> como usuario</li>
                                    <li>Usa el <strong>CURP</strong> como contraseña</li>
                                    <li>Una vez dentro, podrás registrar deportistas desde tu panel</li>
                                </ol>
                              </div>';
                    }
                } catch (PDOException $e) {
                    echo '<div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                            <p class="text-red-800 font-bold">❌ Error de Base de Datos</p>
                            <p class="text-sm text-red-700 mt-2">' . htmlspecialchars($e->getMessage()) . '</p>
                          </div>';
                }
                ?>
                
                <div class="mt-8 flex gap-4">
                    <a href="login.php" class="flex-1 bg-purple-600 text-white text-center py-3 rounded-xl font-bold hover:bg-purple-700 transition">
                        🔐 Ir a Login
                    </a>
                    <a href="modules/admin/dashboard.php" class="flex-1 bg-gray-600 text-white text-center py-3 rounded-xl font-bold hover:bg-gray-700 transition">
                        🏠 Panel Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
