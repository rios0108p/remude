<?php
/**
 * Vista de Perfil del Usuario
 * Diseño Premium - Sistema Municipal de Bacalar
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Determinar tipo y obtener datos
$role = $_SESSION['role'] ?? null;
$session_user_id = $_SESSION['user_id'] ?? null;

$get_id = $_GET['id'] ?? null;
$get_type = $_GET['type'] ?? 'deportista';

$data = null;
$type = $get_type;

if ($get_id) {
    // Lookup by explicit ID (e.g., after registration)
    $table = ($get_type === 'entrenador') ? 'entrenadores' : 'deportistas';
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
    $stmt->execute([$get_id]);
    $data = $stmt->fetch();
    $type = $get_type;
} elseif ($session_user_id) {
    // Standard lookup by session
    // 1. Try trainer table
    $stmt = $pdo->prepare("SELECT * FROM entrenadores WHERE user_id = ?");
    $stmt->execute([$session_user_id]);
    $data = $stmt->fetch();
    if ($data) {
        $type = 'entrenador';
    } else {
        // 2. Try athlete table
        $stmt = $pdo->prepare("SELECT * FROM deportistas WHERE user_id = ?");
        $stmt->execute([$session_user_id]);
        $data = $stmt->fetch();
        if ($data) {
            $type = 'deportista';
        } else {
            // 3. Admin Profile Logic
            $type = $role;
            $stUser = $pdo->prepare("SELECT email FROM users WHERE id = ?");
            $stUser->execute([$session_user_id]);
            $userData = $stUser->fetch();

            $stSettings = $pdo->query("SELECT setting_key, setting_value FROM settings");
            $settings = $stSettings->fetchAll(PDO::FETCH_KEY_PAIR);
            
            $adminNameFull = $settings['admin_name'] ?? 'Administrador Sistema';
            $parts = explode(' ', $adminNameFull);
            $firstName = $parts[0];
            $lastName = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : 'Oficial';

            $data = [
                'id' => 0,
                'nombre' => $firstName,
                'apellidos' => $lastName,
                'email' => $userData['email'] ?? 'admin@bacalar.gob.mx',
                'tipo_perfil' => 'ADMINISTRADOR',
                'foto_perfil' => $settings['logo_sistema'] ?? '',
                'settings' => $settings
            ];
        }
    }
} else {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

if (!$data) {
    echo "<div class='alert alert-warning'>No se encontró información de perfil. Por favor complete su registro.</div>";
    exit;
}


$id = $data['id'];
$is_admin_profile = ($data['tipo_perfil'] === 'ADMINISTRADOR');

// Auto-generar verification_uuid si no existe (para mostrar el QR)
if (!$is_admin_profile && empty($data['verification_uuid'])) {
    try {
        $new_uuid = bin2hex(random_bytes(16)); // UUID de 32 caracteres hex
        $uuid_table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
        $stmtUUID = $pdo->prepare("UPDATE $uuid_table SET verification_uuid = ? WHERE id = ?");
        $stmtUUID->execute([$new_uuid, $id]);
        $data['verification_uuid'] = $new_uuid; // Actualizar en memoria también
    } catch (Exception $e) {
        // Silently fail si la columna no existe
    }
}

// Fetch documents from the 'documentos' table
$docs_map = [];
if (!$is_admin_profile) {
    $stmtDocs = $pdo->prepare("SELECT tipo_documento, ruta_archivo FROM documentos WHERE entidad_tipo = ? AND entidad_id = ?");
    $stmtDocs->execute([$type, $id]);
    $existing_docs = $stmtDocs->fetchAll(PDO::FETCH_ASSOC);
    foreach ($existing_docs as $doc) {
        $docs_map[$doc['tipo_documento']] = $doc['ruta_archivo'];
    }
}
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-6 lg:p-10 animate-fade-in-up">
        
        <?php if ($is_admin_profile): ?>
            <!-- ==============================
                 VISTA ADMINISTRADOR (Premium ID Card)
                 ============================== -->
            <div class="min-h-[80vh] flex flex-col justify-center items-center">
                
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-black text-qroo-slate tracking-tight">Identidad Digital</h1>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] mt-2">Credenciales de Acceso</p>
                </div>

                <div class="glass-card w-full max-w-sm rounded-[3rem] border border-white/60 shadow-2xl relative overflow-hidden group hover:shadow-premium-hover transition-all duration-500">
                    
                    <!-- ID Card Header (Holographic effect simulation) -->
                    <div class="h-32 bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark relative overflow-hidden">
                        <div class="absolute inset-0 bg-[url('../../assets/img/pattern_opacity.png')] opacity-20"></div>
                        <div class="absolute -bottom-16 -right-16 w-32 h-32 bg-qroo-gold/20 rounded-full blur-2xl"></div>
                        
                        <div class="absolute top-6 left-0 w-full text-center">
                            <h2 class="text-white text-[10px] font-black uppercase tracking-[0.3em] opacity-80">H. Ayuntamiento de Bacalar</h2>
                            <h3 class="text-white text-xs font-bold mt-1">Dirección de Deportes</h3>
                        </div>
                    </div>

                    <!-- Profile Photo & Status -->
                    <div class="relative px-8 -mt-16 text-center z-10">
                        <div class="relative inline-block group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-qroo-gold/30 rounded-full blur-md transform translate-y-2"></div>
                             <?php 
                                // Diferenciar ruta entre administador y usuario
                                $foto_path = '';
                                $foto_url = '';
                                if (!empty($data['foto_perfil'])) {
                                    if ($is_admin_profile) {
                                        $foto_path = __DIR__ . '/../../assets/img/' . $data['foto_perfil'];
                                        $foto_url = BASE_URL . '/assets/img/' . $data['foto_perfil'];
                                    } else {
                                        $foto_path = __DIR__ . '/../../uploads/fotos_perfil/' . $data['foto_perfil'];
                                        $foto_url = BASE_URL . '/uploads/fotos_perfil/' . $data['foto_perfil'];
                                    }
                                }

                                if (!empty($foto_path) && file_exists($foto_path)): 
                             ?>
                                <img src="<?php echo htmlspecialchars($foto_url); ?>" 
                                     alt="Admin Avatar" 
                                     class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-xl relative z-10 bg-white">
                            <?php else: ?>
                                <div class="w-32 h-32 rounded-full bg-qroo-slate flex items-center justify-center text-white text-4xl font-black shadow-xl border-4 border-white relative z-10">
                                    <?php echo strtoupper(substr($data['nombre'] ?? 'A', 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Edit Button -->
                            <button onclick="admin_config_modal.showModal()" class="absolute bottom-1 right-1 z-20 p-2 bg-qroo-gold text-white rounded-full shadow-lg hover:bg-white hover:text-qroo-gold transition-colors cursor-pointer border-2 border-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                            </button>
                        </div>

                        <div class="mt-4">
                            <h1 class="text-2xl font-black text-qroo-slate tracking-tight leading-tight">
                                <?php echo htmlspecialchars($data['nombre'] . ' ' . ($data['apellidos'] ?? '')); ?>
                            </h1>
                            <div class="inline-flex items-center gap-2 mt-2 px-3 py-1 bg-green-50 rounded-full border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-[9px] font-bold text-green-600 uppercase tracking-wider">Activo • Administrador</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-8 pt-6 space-y-4">
                        <div class="group/item">
                            <div class="text-[9px] font-black text-gray-300 uppercase tracking-widest mb-1 group-hover/item:text-qroo-maroon transition-colors">Correo Electrónico</div>
                            <div class="text-xs font-bold text-qroo-slate bg-gray-50 p-3 rounded-xl border border-gray-100 flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <?php echo htmlspecialchars($data['email']); ?>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 pt-2">
                             <button onclick="admin_config_modal.showModal()" class="btn btn-sm btn-premium bg-qroo-slate text-white border-none rounded-xl font-bold uppercase tracking-wider text-[10px] h-10 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                Editar Datos
                             </button>
                             <a href="../admin/configuracion.php" class="btn btn-sm btn-ghost bg-white border border-gray-200 text-gray-500 rounded-xl font-bold uppercase tracking-wider text-[10px] h-10 hover:border-qroo-gold hover:text-qroo-gold transition-colors">
                                Ajustes
                             </a>
                        </div>
                    </div>
                    
                    <!-- Decorative Barcode -->
                    <div class="px-8 pb-8 opacity-20">
                         <div class="h-8 bg-[repeating-linear-gradient(90deg,black,black_1px,transparent_1px,transparent_3px)] w-full"></div>
                         <div class="text-[8px] text-center font-mono mt-1">ID: <?php echo $_SESSION['user_id']; ?>-ADMIN-SECURE</div>
                    </div>
                </div>
            </div>

             <!-- Admin Config Modal -->
            <dialog id="admin_config_modal" class="modal modal-bottom sm:modal-middle">
              <div class="modal-box bg-white/95 backdrop-blur-xl rounded-[2.5rem] p-10 shadow-2xl border border-white/50 max-w-lg">
                <div class="text-center mb-8">
                     <h3 class="font-black text-2xl text-qroo-slate tracking-tight">Editar Perfil</h3>
                     <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Actualizar Información Personal</p>
                </div>
                
                <form action="../admin/update_admin_profile.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div class="form-control">
                        <label class="label pl-1"><span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400">Nombre Visible</span></label>
                        <input type="text" name="nombre" class="input input-lg bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-qroo-slate text-sm" value="<?php echo htmlspecialchars($data['nombre'] ?? ''); ?>" />
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-control">
                            <label class="label pl-1"><span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400">Nueva Contraseña</span></label>
                            <input type="password" name="password" placeholder="••••••" class="input input-lg bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon text-sm" />
                        </div>
                        <div class="form-control">
                            <label class="label pl-1"><span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400">Confirmar</span></label>
                            <input type="password" name="confirm_password" placeholder="••••••" class="input input-lg bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon text-sm" />
                        </div>
                    </div>
                    
                    <div class="divider text-[10px] font-black text-gray-300 uppercase tracking-widest">Imágenes Institucionales</div>

                    <div class="form-control">
                        <label class="label pl-1"><span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400">Foto de Perfil (Sistema)</span></label>
                        <input type="file" name="foto_perfil" class="file-input file-input-bordered w-full bg-gray-50 rounded-2xl text-xs font-bold text-gray-500" accept="image/*" />
                    </div>
                    
                    <div class="form-control">
                        <label class="label pl-1"><span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400">Logo Municipio (PDF)</span></label>
                        <input type="file" name="logo_municipio" class="file-input file-input-bordered w-full bg-gray-50 rounded-2xl text-xs font-bold text-gray-500" accept="image/*" />
                    </div>

                    <div class="modal-action pt-4">
                        <form method="dialog">
                            <button class="btn btn-ghost rounded-xl font-bold text-gray-400 hover:text-qroo-slate">Cancelar</button>
                        </form>
                        <button type="submit" class="btn btn-premium bg-qroo-maroon text-white border-none rounded-xl font-black uppercase tracking-widest text-xs px-8 shadow-lg hover:shadow-qroo-maroon/30">Guardar Cambios</button>
                    </div>
                </form>
              </div>
              <form method="dialog" class="modal-backdrop fixed inset-0 bg-slate-900/40 backdrop-blur-sm">
                <button>close</button>
              </form>
            </dialog>

        <?php else: ?>
            <!-- ==============================
                 VISTA EXPEDIENTE TÉCNICO
                 ============================== -->
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-10">
                <div>
                    <div class="text-[10px] font-black text-qroo-gold uppercase tracking-[0.2em] mb-2 flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-qroo-gold"></span>
                        Expediente Oficial
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-qroo-slate tracking-tight">
                        Ficha <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Técnica</span>
                    </h1>
                </div>
                
                 <?php if (($data['estatus'] ?? '') === 'validado'): ?>
                    <div class="glass-card px-6 py-3 rounded-2xl border border-green-200 bg-green-50/50 flex items-center gap-3 animate-pulse">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div>
                        <span class="text-xs font-black text-green-700 uppercase tracking-widest">Validado Oficialmente</span>
                    </div>
                 <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Columna Izquierda: Perfil y Acciones (4 cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Tarjeta Principal -->
                    <div class="glass-card p-8 rounded-[2.5rem] border border-white/60 shadow-premium relative overflow-hidden text-center group">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-qroo-maroon/5 rounded-full -translate-y-1/2 translate-x-1/2 transition-transform group-hover:scale-110"></div>
                        
                        <div class="relative z-10">
                            <!-- Avatar -->
                            <div class="mb-6 inline-block relative">
                                <div class="absolute inset-0 bg-qroo-gold/20 rounded-full blur-xl scale-90"></div>
                                <?php 
                                $foto = $data['foto_perfil'] ?? '';
                                $foto_path = __DIR__ . '/../../uploads/fotos_perfil/' . $foto;
                                if (!empty($foto) && file_exists($foto_path)): 
                                ?>
                                    <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo htmlspecialchars($foto); ?>" 
                                         class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-2xl relative z-10">
                                <?php else: ?>
                                    <div class="w-40 h-40 rounded-full bg-gradient-to-br from-qroo-slate to-gray-800 flex items-center justify-center text-white text-5xl font-black border-4 border-white shadow-2xl relative z-10">
                                        <?php echo strtoupper(substr($data['nombre'] ?? 'D', 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute bottom-2 right-2 z-20 bg-white p-1.5 rounded-full shadow-md tooltip tooltip-right" data-tip="ID: <?php echo $id; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-qroo-maroon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                                </div>
                            </div>

                            <h2 class="text-2xl font-black text-qroo-slate tracking-tight leading-none mb-2">
                                <?php echo htmlspecialchars($data['nombre']); ?>
                            </h2>
                            <p class="text-sm font-bold text-gray-500 mb-1">
                                <?php echo htmlspecialchars(($data['apellido_paterno'] ?? '') . ' ' . ($data['apellido_materno'] ?? '')); ?>
                            </p>
                            <span class="inline-block px-4 py-1.5 rounded-full bg-qroo-maroon text-white text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <?php echo htmlspecialchars($type); ?>
                            </span>

                            <!-- Stats/Info Grid Small -->
                            <div class="grid grid-cols-2 gap-2 mt-8">
                                <div class="p-3 bg-white/50 rounded-2xl border border-white/60">
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Edad</div>
                                    <div class="text-sm font-black text-qroo-slate">
                                        <?php 
                                        if($data['fecha_nacimiento'] !== 'N/A') {
                                            $dob = new DateTime($data['fecha_nacimiento']);
                                            $now = new DateTime();
                                            echo $now->diff($dob)->y . ' Años';
                                        } else { echo 'N/A'; }
                                        ?>
                                    </div>
                                </div>
                                <div class="p-3 bg-white/50 rounded-2xl border border-white/60">
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Sangre</div>
                                    <div class="text-sm font-black text-qroo-maroon"><?php echo htmlspecialchars($data['tipo_sangre'] ?? '-'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="grid grid-cols-1 gap-4">
                        <a href="generate_ficha.php?type=<?php echo $type; ?>&id=<?php echo $id; ?>" target="_blank" 
                           class="btn btn-premium h-14 bg-qroo-slate text-white border-none rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl hover:bg-gray-800 flex items-center gap-3 group">
                            <span class="p-1 bg-white/10 rounded-lg group-hover:bg-white/20 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </span>
                            Descargar Ficha PDF
                        </a>
                        
                        <a href="register_form.php?type=<?php echo $type; ?>&id=<?php echo $id; ?>" 
                           class="btn btn-ghost h-14 bg-white border border-gray-100 text-qroo-maroon rounded-2xl font-bold uppercase tracking-widest text-xs hover:border-qroo-maroon/20 hover:bg-qroo-maroon/5 flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            Editar Información
                        </a>
                    </div>
                    
                    <!-- QR Verification -->
                    <div class="glass-card p-6 rounded-3xl border border-white/60 flex items-center gap-4">
                         <?php 
                            $qr_url = '';
                            if (!empty($data['verification_uuid'])):
                                // Construir URL completa de verificación
                                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                                $host = $_SERVER['HTTP_HOST'];
                                $verify_url = $protocol . "://" . $host . BASE_URL . "/verify.php?uuid=" . $data['verification_uuid'];
                                // Generar URL del QR usando api.qrserver.com
                                $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($verify_url) . "&color=60021c&bgcolor=ffffff&margin=2";
                            endif;
                         ?>
                         <?php if (!empty($data['verification_uuid'])): ?>
                             <img src="<?php echo $qr_url; ?>" class="w-20 h-20 rounded-xl border border-gray-100 shadow-sm" alt="QR Verification">
                         <?php else: ?>
                             <div class="w-20 h-20 rounded-xl border border-gray-200 bg-gray-50 flex items-center justify-center text-xs text-gray-400">Sin QR</div>
                         <?php endif; ?>
                         <div>
                             <h4 class="font-black text-xs text-qroo-slate uppercase tracking-wider">Validación QR</h4>
                             <p class="text-[9px] text-gray-400 font-medium leading-tight mt-1">Código único verificado por el H. Ayuntamiento.</p>
                         </div>
                    </div>

                </div>

                <!-- Columna Derecha: Detalles (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- Datos Personales Detallados -->
                    <div class="glass-card p-8 rounded-[2.5rem] border border-white/60 shadow-premium">
                        <div class="flex items-center gap-3 mb-6">
                             <div class="w-8 h-8 rounded-lg bg-qroo-gold text-white flex items-center justify-center shadow-lg">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                             </div>
                             <h3 class="font-black text-lg text-qroo-slate uppercase tracking-wide">Información Personal</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            <?php 
                            $fields = [
                                'CURP' => $data['curp'],
                                'RFC' => $data['rfc'] ?? 'N/A',
                                'Fecha Nacimiento' => $data['fecha_nacimiento'],
                                'Lugar Nacimiento' => $data['lugar_nacimiento'] ?? 'N/A',
                                'Estado Civil' => $data['estado_civil'] ?? 'N/A',
                                'Teléfono' => $data['telefono'] ?: 'N/A',
                                'Celular' => $data['celular'] ?: 'N/A',
                                'Email' => $data['email']
                            ];
                            foreach($fields as $label => $val):
                            ?>
                            <div class="border-b border-gray-100/50 pb-2">
                                <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1"><?php echo $label; ?></div>
                                <div class="text-sm font-bold text-qroo-slate truncate"><?php echo htmlspecialchars($val); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if(!empty($data['alergias'])): ?>
                        <div class="mt-6 p-4 bg-red-50 rounded-2xl border border-red-100">
                            <div class="text-[9px] font-black text-red-400 uppercase tracking-wider mb-1">Alergias o Condiciones Médicas</div>
                            <div class="text-xs font-bold text-red-700"><?php echo htmlspecialchars($data['alergias']); ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($data['status_comentarios'])): ?>
                        <div class="mt-6 p-6 bg-amber-50 rounded-[2rem] border border-amber-200 shadow-sm">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                </div>
                                <h3 class="font-black text-xs text-amber-700 uppercase tracking-widest">Observaciones del Administrador</h3>
                            </div>
                            <div class="text-xs font-bold text-amber-800 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($data['status_comentarios'])); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Datos Residenciales & Escolares Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Residencia -->
                        <div class="glass-card p-6 rounded-[2.5rem] border border-white/60 shadow-premium">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-8 h-8 rounded-lg bg-qroo-maroon/10 text-qroo-maroon flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                                <h3 class="font-black text-sm text-qroo-slate uppercase tracking-wide">Domicilio</h3>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Municipio</div>
                                    <div class="text-xs font-bold text-qroo-slate"><?php echo htmlspecialchars($data['municipio_residencia'] ?? 'BACALAR'); ?></div>
                                </div>
                                <div>
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Dirección</div>
                                    <div class="text-xs font-bold text-qroo-slate leading-snug">
                                        <?php 
                                        echo htmlspecialchars(($data['calle'] ?? '') . ' #' . ($data['numero'] ?? ''));
                                        if (!empty($data['colonia'])) echo "<br>Col. " . htmlspecialchars($data['colonia']);
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Escolar -->
                        <div class="glass-card p-6 rounded-[2.5rem] border border-white/60 shadow-premium">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                                </div>
                                <h3 class="font-black text-sm text-qroo-slate uppercase tracking-wide">Escolar</h3>
                            </div>
                            <div class="space-y-3">
                                <?php if (!empty($data['nivel_estudios'])): ?>
                                <div>
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Nivel</div>
                                    <div class="text-xs font-bold text-qroo-slate"><?php echo htmlspecialchars($data['nivel_estudios']); ?></div>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($data['institucion_escolar'])): ?>
                                <div>
                                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Institución</div>
                                    <div class="text-xs font-bold text-qroo-slate truncate"><?php echo htmlspecialchars($data['institucion_escolar']); ?></div>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($data['nivel_estudios']) && empty($data['institucion_escolar'])): ?>
                                    <div class="text-[10px] text-gray-400 italic">No especificado</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Documentos -->
                    <div class="glass-card p-8 rounded-[2.5rem] border border-white/60 shadow-premium">
                        <div class="flex items-center gap-3 mb-6">
                             <div class="w-8 h-8 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                             </div>
                             <h3 class="font-black text-lg text-qroo-slate uppercase tracking-wide">Documentación Digital</h3>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            <?php 
                            $possible_docs = [
                                'curp_doc'  => 'CURP',
                                'ine'       => 'INE / ID',
                                'comprobante' => 'Domicilio',
                                'rfc_doc'   => 'Cédula Fiscal',
                                'acta'      => 'Acta Nac.',
                                'medico'    => 'C. Médico',
                                'escolar'   => 'C. Escolar',
                                'seguro'    => 'Seguro/IMSS',
                                'titulo'    => 'Título/Cert.'
                            ];
                            $found_any = false;
                            foreach ($possible_docs as $key => $label): 
                                // SOLO mostrar si el documento existe en la BD
                                if (isset($docs_map[$key]) && !empty($docs_map[$key])):
                                    $found_any = true;
                                    // Ensure we use only the filename, not any path
                                    $clean_filename = basename($docs_map[$key]);
                                    // Verificar que el archivo físicamente existe
                                    $file_path = __DIR__ . '/../../uploads/documentos/' . $clean_filename;
                                    if (!file_exists($file_path)) continue; // Saltar si no existe
                            ?>
                                <a href="<?php echo BASE_URL; ?>/uploads/documentos/<?php echo htmlspecialchars($clean_filename); ?>" target="_blank" 
                                   class="group flex flex-col items-center justify-center p-4 bg-white/40 rounded-2xl border border-white/60 hover:border-qroo-maroon/30 hover:bg-white transition-all cursor-pointer">
                                    <div class="w-10 h-10 mb-2 rounded-xl bg-red-50 text-red-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                    </div>
                                    <span class="text-[9px] font-black text-qroo-slate uppercase tracking-wider text-center"><?php echo $label; ?></span>
                                    <span class="text-[8px] font-bold text-gray-400 mt-0.5">PDF</span>
                                </a>
                            <?php 
                                endif;
                            endforeach; 
                            
                            if (!$found_any):
                            ?>
                                <div class="col-span-full p-6 text-center bg-gray-50/50 rounded-2xl border border-dashed border-gray-200">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sin documentos digitales cargados</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            </div>

        <?php endif; ?>
    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div>

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label>
    <?php 
        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] === 'admin') {
                require __DIR__ . '/../../includes/sidebar_admin.php';
            } else {
                require __DIR__ . '/../../includes/sidebar_trainer.php';
            }
        }
    ?>
  </div>
</div>
