<?php
// Default isLocked to false if not set by including script
$isLocked = $isLocked ?? false;

// 1. DATA AND LOGIC FIRST (No output before headers)
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php'; // Ensure session is started

$curp = $_GET['curp'] ?? '';
$type = $_GET['type'] ?? 'deportista';
$edit_id = $_GET['id'] ?? null;

$data = [];
if ($edit_id) {
    $table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
    $stmt->execute([$edit_id]);
    $fetched = $stmt->fetch(PDO::FETCH_ASSOC);
    if($fetched) $data = $fetched;
    if ($data) $curp = $data['curp'];
}

// Lock form for entrenador when deportista is in revision or validado
$lockReason = '';
$currentStatus = $data['estatus'] ?? 'pendiente';
$role = $_SESSION['role'] ?? null;
if ($edit_id && $role === 'entrenador' && $type === 'deportista') {
    if (in_array($currentStatus, ['revision', 'validado'])) {
        $isLocked = true;
        if ($currentStatus === 'revision') {
            $lockReason = 'Este expediente esta en revision por el administrador. No puedes modificar la informacion hasta que sea aprobado o se te solicite una correccion.';
        } else {
            $lockReason = 'Este expediente ya fue validado oficialmente. No se permiten modificaciones.';
        }
    }
}

if (empty($curp) && !$edit_id) {
    header("Location: " . BASE_URL . "/modules/common/validate_curp.php?type=$type");
    exit;
}

// 2. NOW WE CAN START OUTPUT
require_once __DIR__ . '/../../includes/header.php';

$title = $edit_id ? 'Editar Registro' : (($type === 'entrenador') ? 'Completar Registro de Entrenador' : 'Registro de Deportista');

$disciplinas = $pdo->query("SELECT * FROM disciplinas ORDER BY nombre ASC")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
$periodos = $pdo->query("SELECT * FROM periodos WHERE activo = 1 ORDER BY id DESC")->fetchAll();
$role = $_SESSION['role'] ?? null;
// Fetch trainers list if admin OR if it's a deportista registration (to allow choosing trainer)
$entrenadores_list = ($role === 'admin' || $type === 'deportista') ? $pdo->query("SELECT id, nombre, apellidos, curp FROM entrenadores ORDER BY apellidos ASC")->fetchAll() : [];

?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  
  <div class="drawer-content flex flex-col p-6 lg:p-10 animate-fade-in-up bg-institutional min-h-screen">
    <div class="max-w-4xl mx-auto w-full">
        <!-- Header -->
        <div class="mb-12 text-center">
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight mb-3">
                Registro de <?php echo ($type === 'entrenador') ? 'Entrenador' : 'Deportista'; ?>
            </h1>
            <p class="text-xs font-black text-gray-400 uppercase tracking-[0.3em] flex items-center justify-center gap-3">
                <span class="w-8 h-px bg-gray-200"></span>
                REMUDE BACALAR v2.5
                <span class="w-8 h-px bg-gray-200"></span>
            </p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="glass-card mb-8 p-6 rounded-2xl border-l-4 border-red-500 bg-red-50/50 flex items-center gap-4 animate-shake">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
                <div>
                    <div class="text-[10px] font-black text-red-400 uppercase tracking-widest mb-1">Error de Sistema</div>
                    <div class="text-xs font-bold text-red-700 uppercase tracking-tight"><?php echo htmlspecialchars($_GET['error']); ?></div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($isLocked && !empty($lockReason)): ?>
            <div class="glass-card mb-8 p-6 rounded-2xl border-l-4 border-amber-500 bg-amber-50/50 flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <div>
                    <div class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-1">Expediente Bloqueado</div>
                    <div class="text-xs font-bold text-amber-700"><?php echo htmlspecialchars($lockReason); ?></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Progress Bar - REDESIGNED -->
        <div class="mb-10">
            <div class="glass-card p-8 rounded-3xl max-w-4xl mx-auto border-2 border-qroo-maroon/20 shadow-premium relative overflow-hidden">
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-qroo-gold/10 to-transparent rounded-full -translate-y-32 translate-x-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-qroo-maroon/10 to-transparent rounded-full translate-y-24 -translate-x-24"></div>
                
                <div class="relative z-10">
                    <!-- Header Section -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-qroo-maroon via-qroo-maroon-dark to-qroo-maroon flex items-center justify-center shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-qroo-slate uppercase tracking-tight">Progreso del Registro</h3>
                                <?php if (!empty($edit_id)): ?>
                                    <p id="progress-status" class="text-sm font-bold text-green-600 mt-1">Deportista ya registrado y consolidado</p>
                                <?php else: ?>
                                    <p id="progress-status" class="text-sm font-semibold text-gray-500 mt-1">Iniciando registro...</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-right">
                            <?php if (!empty($edit_id)): ?>
                                <div id="progress-percentage" class="text-5xl font-black text-green-600">100%</div>
                                <div id="fields-completed" class="text-xs font-bold text-green-500 uppercase tracking-wider mt-1">REGISTRO COMPLETO</div>
                            <?php else: ?>
                                <div id="progress-percentage" class="text-5xl font-black bg-gradient-to-r from-qroo-maroon to-qroo-gold bg-clip-text text-transparent">0%</div>
                                <div id="fields-completed" class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">0/0 campos</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Progress Bar Container -->
                    <div class="relative">
                        <!-- Background track -->
                        <div class="w-full h-6 bg-gray-100 rounded-full overflow-hidden shadow-inner border-2 border-gray-200">
                            <!-- Animated progress fill -->
                            <div id="progress-bar" class="h-full bg-gradient-to-r from-qroo-maroon via-qroo-gold to-qroo-maroon-light transition-all duration-1000 ease-out relative overflow-hidden" style="width: <?php echo !empty($edit_id) ? '100' : '0'; ?>%; background-size: 200% 100%;">
                                <!-- Shimmer effect -->
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent animate-shimmer"></div>
                                <!-- Pulse dots -->
                                <div class="absolute inset-0 flex items-center justify-end pr-2">
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Milestone markers -->
                        <div class="absolute top-0 left-0 w-full h-6 flex items-center justify-between px-1 pointer-events-none">
                            <div class="w-1 h-6 bg-white/50 rounded-full"></div>
                            <div class="w-1 h-6 bg-white/50 rounded-full"></div>
                            <div class="w-1 h-6 bg-white/50 rounded-full"></div>
                            <div class="w-1 h-6 bg-white/50 rounded-full"></div>
                        </div>
                    </div>
                    
                    <!-- Progress legend -->
                    <div class="flex items-center justify-between mt-4 text-xs">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-qroo-maroon"></div>
                            <span class="font-bold text-gray-600">Campos Obligatorios (70%)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-qroo-gold"></div>
                            <span class="font-bold text-gray-600">Campos Opcionales (30%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Header -->

        <div class="tabs tabs-boxed bg-white/50 backdrop-blur-xl p-2 rounded-3xl mb-10 border border-white/60 shadow-soft max-w-full mx-auto flex sm:justify-center justify-start flex-nowrap overflow-x-auto overflow-y-hidden gap-2 pb-3 hidescrollbar snap-x">
            <a onclick="switchTab(1)" id="tab-1" class="tab tab-active h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 snap-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>Generales</span>
            </a>

            <a onclick="switchTab(2)" id="tab-2" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 snap-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                <span>Perfil</span>
            </a>
            
            <a onclick="switchTab(3)" id="tab-3" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 snap-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span>Físico y Tallas</span>
            </a>

            <?php if($type === 'deportista' && !empty($edit_id)): // Mostrar Extras al lado de la Ficha solo si ya está registrado ?>
                <a onclick="switchTab(4)" id="tab-4" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 bg-qroo-gold/10 text-qroo-gold hover:bg-qroo-gold hover:text-white snap-start">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Disciplinas</span>
                </a>
                <a onclick="switchTab(5)" id="tab-5" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 bg-qroo-gold/10 text-qroo-gold hover:bg-qroo-gold hover:text-white snap-start">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <span>Espacios</span>
                </a>
                <a onclick="switchTab(6)" id="tab-6" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 flex min-w-max items-center gap-2 bg-qroo-gold/10 text-qroo-gold hover:bg-qroo-gold hover:text-white snap-start">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                    <span>Logros</span>
                </a>
            <?php endif; ?>

             <a onclick="window.open('generate_ficha.php?type=<?php echo $type; ?>&id=<?php echo $edit_id; ?>', '_blank')" class="tab h-12 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all px-4 bg-qroo-gold/20 text-qroo-gold hover:bg-qroo-gold hover:text-white flex min-w-max items-center gap-2 lg:ml-auto ml-2 snap-end">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                <span>Ficha</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
             </a>
        </div>

        <form id="mainForm" action="save_registration.php" method="POST" enctype="multipart/form-data" class="pb-20">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            <input type="hidden" name="curp" value="<?php echo htmlspecialchars($curp); ?>">
            <?php if($edit_id): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>

            <!-- TAB 1: DATOS GENERALES -->
            <div id="section-1" class="space-y-8 animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium relative overflow-hidden">
                    <div class="absolute top-0 right-10 w-32 h-32 bg-qroo-maroon/5 rounded-full -translate-y-16"></div>
                    
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-qroo-maroon/10 flex items-center justify-center text-qroo-maroon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-qroo-slate tracking-tight">DATOS GENERALES</h2>
                    </div>

                    <?php if ($type === 'deportista'): ?>
                        <!-- Buscador de Entrenador - Moved to Section 1 for quick access -->
                        <div class="mb-10 p-6 rounded-3xl bg-qroo-gold/5 border-2 border-qroo-gold/20">
                            <label class="label mb-2">
                                <span class="label-text-xs-bold text-qroo-gold">Entrenador o Encargado Responsable *</span>
                            </label>
                            <div class="relative group">
                                <select name="assigned_entrenador_id" class="select select-bordered rounded-xl h-14 w-full font-bold border-2 border-qroo-gold/30 hover:border-qroo-gold transition-colors focus:ring-4 focus:ring-qroo-gold/10 pr-10 lg:pr-12" style="background-image: none;" required>
                                    <option value="">Buscar Entrenador por Nombre o CURP...</option>
                                    <?php foreach ($entrenadores_list as $e): ?>
                                        <option value="<?php echo $e['id']; ?>" <?php echo ($data['entrenador_id'] ?? '') == $e['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($e['apellidos'] . ' ' . $e['nombre'] . ' (' . $e['curp'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <p class="text-[10px] font-bold text-qroo-gold/60 mt-2 uppercase tracking-tight">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Seleccione a su entrenador para que la solicitud aparezca en su lista de deportistas
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <!-- Identidad Técnica -->
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">CURP</span></label>
                            <input type="text" value="<?php echo htmlspecialchars($curp); ?>" class="input-premium h-14 w-full bg-gray-100 font-mono" readonly />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label">
                                <span class="label-text-xs-bold">RFC</span>
                                <span id="rfc-age-badge" class="badge badge-sm bg-gray-100 text-gray-500 text-[8px] font-black hidden">SOLO MAYORES DE 18</span>
                            </label>
                            <input type="text" id="rfc-input" name="rfc" value="<?php echo htmlspecialchars($data['rfc'] ?? ''); ?>" placeholder="RFC con Homoclave" class="input-premium h-14 w-full" <?php echo $isLocked ? 'disabled' : ''; ?> />
                            <p id="rfc-helper" class="text-[10px] font-bold text-gray-400 mt-2 hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                El RFC solo es requerido para personas mayores de 18 años
                            </p>
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Seguro Social (NSS)</span></label>
                            <input type="text" name="seguro_social" value="<?php echo htmlspecialchars($data['seguro_social'] ?? ''); ?>" placeholder="NSS / Institución" class="input-premium h-14 w-full" <?php echo $isLocked ? 'disabled' : ''; ?> />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Clave de Elector (INE)</span></label>
                            <input type="text" name="clave_elector" value="<?php echo htmlspecialchars($data['clave_elector'] ?? ''); ?>" placeholder="Padrón Electoral" class="input-premium h-14 w-full" <?php echo $isLocked ? 'disabled' : ''; ?> />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Organismo</span></label>
                            <input type="text" name="organismo" value="<?php echo htmlspecialchars($data['organismo'] ?? 'MUNICIPIO DE BACALAR'); ?>" class="input-premium h-14 w-full" <?php echo $isLocked ? 'disabled' : ''; ?> />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Grupo Vulnerable</span></label>
                            <select name="grupo_vulnerable" class="select select-bordered rounded-xl h-14 w-full font-bold" <?php echo $isLocked ? 'disabled' : ''; ?>>
                                <option value="NO PERTENECE" <?php echo ($data['grupo_vulnerable'] ?? '') == 'NO PERTENECE' ? 'selected' : ''; ?>>NO PERTENECE</option>
                                <option value="INDIGENA" <?php echo ($data['grupo_vulnerable'] ?? '') == 'INDIGENA' ? 'selected' : ''; ?>>INDÍGENA</option>
                                <option value="DISCAPACIDAD" <?php echo ($data['grupo_vulnerable'] ?? '') == 'DISCAPACIDAD' ? 'selected' : ''; ?>>DISCAPACIDAD</option>
                                <option value="AFRODESCENDIENTE" <?php echo ($data['grupo_vulnerable'] ?? '') == 'AFRODESCENDIENTE' ? 'selected' : ''; ?>>AFRODESCENDIENTE</option>
                            </select>
                        </div>

                        <!-- Apellidos y Nombres -->
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Primer Apellido *</span></label>
                            <input type="text" name="apellido_paterno" value="<?php echo htmlspecialchars($data['apellido_paterno'] ?? (!empty($data['apellidos']) ? explode(' ', $data['apellidos'])[0] : '')); ?>" class="input-premium h-14 w-full" required />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Segundo Apellido</span></label>
                            <input type="text" name="apellido_materno" value="<?php echo htmlspecialchars($data['apellido_materno'] ?? (!empty($data['apellidos']) && strpos($data['apellidos'], ' ') !== false ? explode(' ', $data['apellidos'])[1] : '')); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Nombre(s) *</span></label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($data['nombre'] ?? ''); ?>" class="input-premium h-14 w-full" required />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Estado Civil</span></label>
                            <select name="estado_civil" class="select select-bordered rounded-xl h-14 w-full font-bold">
                                <option value="SOLTERO" <?php echo ($data['estado_civil'] ?? '') == 'SOLTERO' ? 'selected' : ''; ?>>SOLTERO(A)</option>
                                <option value="CASADO" <?php echo ($data['estado_civil'] ?? '') == 'CASADO' ? 'selected' : ''; ?>>CASADO(A)</option>
                                <option value="UNION LIBRE" <?php echo ($data['estado_civil'] ?? '') == 'UNION LIBRE' ? 'selected' : ''; ?>>UNIÓN LIBRE</option>
                                <option value="DIVORCIADO" <?php echo ($data['estado_civil'] ?? '') == 'DIVORCIADO' ? 'selected' : ''; ?>>DIVORCIADO(A)</option>
                            </select>
                        </div>

                        <!-- Demografía -->
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Género</span></label>
                            <select name="genero" class="select select-bordered rounded-xl h-14 w-full font-bold">
                                <option value="Masculino" <?php echo ($data['genero'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>MASCULINO</option>
                                <option value="Femenino" <?php echo ($data['genero'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>FEMENINO</option>
                            </select>
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Sexo</span></label>
                            <select name="sexo" class="select select-bordered rounded-xl h-14 w-full font-bold">
                                <option value="HOMBRE" <?php echo ($data['sexo'] ?? '') == 'HOMBRE' ? 'selected' : ''; ?>>HOMBRE</option>
                                <option value="MUJER" <?php echo ($data['sexo'] ?? '') == 'MUJER' ? 'selected' : ''; ?>>MUJER</option>
                            </select>
                        </div>
                        <div class="md:col-span-1">
                            <label class="label">
                                <span class="label-text-xs-bold">Fecha Nacimiento *</span>
                                <span id="age-display" class="badge badge-sm bg-qroo-gold/10 text-qroo-gold text-[8px] font-black hidden"></span>
                            </label>
                            <input type="date" id="fecha-nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($data['fecha_nacimiento'] ?? ''); ?>" class="input-premium h-14 w-full" required />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Municipio de Origen</span></label>
                            <input type="text" name="municipio_origen" value="<?php echo htmlspecialchars($data['municipio_origen'] ?? 'BACALAR'); ?>" class="input-premium h-14 w-full" <?php echo $isLocked ? 'disabled' : ''; ?> />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Tipo de Sangre</span></label>
                            <select name="tipo_sangre" class="select select-bordered rounded-xl h-14 w-full font-bold" <?php echo $isLocked ? 'disabled' : ''; ?>>
                                <option value="O+" <?php echo ($data['tipo_sangre'] ?? '') == 'O+' ? 'selected' : ''; ?>>O POSITIVO (O+)</option>
                                <option value="O-" <?php echo ($data['tipo_sangre'] ?? '') == 'O-' ? 'selected' : ''; ?>>O NEGATIVO (O-)</option>
                                <option value="A+" <?php echo ($data['tipo_sangre'] ?? '') == 'A+' ? 'selected' : ''; ?>>A POSITIVO (A+)</option>
                                <option value="A-" <?php echo ($data['tipo_sangre'] ?? '') == 'A-' ? 'selected' : ''; ?>>A NEGATIVO (A-)</option>
                                <option value="B+" <?php echo ($data['tipo_sangre'] ?? '') == 'B+' ? 'selected' : ''; ?>>B POSITIVO (B+)</option>
                                <option value="B-" <?php echo ($data['tipo_sangre'] ?? '') == 'B-' ? 'selected' : ''; ?>>B NEGATIVO (B-)</option>
                                <option value="AB+" <?php echo ($data['tipo_sangre'] ?? '') == 'AB+' ? 'selected' : ''; ?>>AB POSITIVO (AB+)</option>
                                <option value="AB-" <?php echo ($data['tipo_sangre'] ?? '') == 'AB-' ? 'selected' : ''; ?>>AB NEGATIVO (AB-)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                             <label class="label"><span class="label-text-xs-bold">Alergias / Condiciones Médicas</span></label>
                             <textarea name="alergias" class="textarea textarea-bordered rounded-xl w-full font-bold" placeholder="Especifique alergias o enfermedades crónicas..." <?php echo $isLocked ? 'disabled' : ''; ?>><?php echo htmlspecialchars($data['alergias'] ?? ''); ?></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="label"><span class="label-text-xs-bold">Lugar de Nacimiento</span></label>
                            <input type="text" name="lugar_nacimiento" value="<?php echo htmlspecialchars($data['lugar_nacimiento'] ?? ''); ?>" placeholder="Estado / Ciudad" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Municipio Residencia</span></label>
                            <input type="text" name="municipio_residencia" value="<?php echo htmlspecialchars($data['municipio_residencia'] ?? 'BACALAR'); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Localidad</span></label>
                            <input type="text" name="localidad_residencia" value="<?php echo htmlspecialchars($data['localidad_residencia'] ?? ''); ?>" placeholder="Localidad / Comunidad" class="input-premium h-14 w-full" />
                        </div>

                        <!-- Dirección Detallada -->
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Código Postal</span></label>
                            <input type="text" name="codigo_postal" value="<?php echo htmlspecialchars($data['codigo_postal'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Colonia</span></label>
                            <input type="text" name="colonia" value="<?php echo htmlspecialchars($data['colonia'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="label"><span class="label-text-xs-bold">Dirección (Calle)</span></label>
                            <input type="text" name="calle" value="<?php echo htmlspecialchars($data['calle'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>

                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Núm. Exterior</span></label>
                            <input type="text" name="numero" value="<?php echo htmlspecialchars($data['numero'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Núm. Interior</span></label>
                            <input type="text" name="numero_interior" value="<?php echo htmlspecialchars($data['numero_interior'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Manzana</span></label>
                            <input type="text" name="manzana" value="<?php echo htmlspecialchars($data['manzana'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Lote</span></label>
                            <input type="text" name="lote" value="<?php echo htmlspecialchars($data['lote'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="label"><span class="label-text-xs-bold">Cruzamientos</span></label>
                            <input type="text" name="cruzamientos" value="<?php echo htmlspecialchars($data['cruzamientos'] ?? ''); ?>" placeholder="Entre qué calles..." class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="label"><span class="label-text-xs-bold">Correo Electrónico *</span></label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>" class="input-premium h-14 w-full" required autocomplete="off" />
                        </div>

                        <?php if ($type === 'entrenador' && !$edit_id): ?>
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-xs font-black text-qroo-maroon uppercase tracking-widest border-b border-gray-100 pb-2 mb-4">Credenciales de Acceso</h3>
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Nombre de Usuario *</span></label>
                            <input type="text" name="username" placeholder="pj: perezcarlos89" class="input-premium h-14 w-full" required autocomplete="new-user" />
                        </div>
                        <div class="md:col-span-1">
                            <label class="label"><span class="label-text-xs-bold">Contraseña *</span></label>
                            <input type="password" name="password" placeholder="Min. 6 caracteres" class="input-premium h-14 w-full" required minlength="6" autocomplete="new-password" />
                        </div>
                        <?php endif; ?>

                        <div class="md:col-span-1 mt-4">
                            <label class="label"><span class="label-text-xs-bold">Teléfono Fijo</span></label>
                            <input type="tel" name="telefono" value="<?php echo htmlspecialchars($data['telefono'] ?? ''); ?>" class="input-premium h-14 w-full" />
                        </div>
                        <div class="md:col-span-1 mt-4">
                            <label class="label"><span class="label-text-xs-bold">Celular *</span></label>
                            <input type="tel" name="celular" value="<?php echo htmlspecialchars($data['celular'] ?? ''); ?>" class="input-premium h-14 w-full" required />
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-12">
                        <button type="button" onclick="switchTab(2)" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark text-white h-16 px-12 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-105 transition-all border-none">
                            Siguiente Paso
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PERFIL DEPORTIVO -->
            <div id="section-2" class="space-y-8 hidden animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-qroo-gold/10 flex items-center justify-center text-qroo-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-qroo-slate tracking-tight">Especialidad y Perfil</h2>
                    </div>

                    <?php if ($type === 'deportista'): ?>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if (false && $role === 'admin' && $type === 'deportista'): // Moved to Section 1 ?>
                            <div class="form-control">
                                <label class="label"><span class="label-text-xs-bold">Entrenador Responsable *</span></label>
                                <select name="assigned_entrenador_id" class="select select-bordered rounded-xl h-14 font-bold" required>
                                    <option value="">Seleccione Entrenador...</option>
                                    <?php foreach ($entrenadores_list as $e): ?>
                                        <option value="<?php echo $e['id']; ?>" <?php echo ($data['entrenador_id'] ?? '') == $e['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($e['apellidos'] . ' ' . $e['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <?php if ($type === 'deportista'): ?>
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Disciplina *</span></label>
                            <select name="disciplina_id" class="select select-bordered rounded-xl h-14 font-bold" required>
                                <option value="">Seleccione Disciplina...</option>
                                <?php foreach ($disciplinas as $d): ?>
                                    <option value="<?php echo $d['id']; ?>" <?php echo ($data['disciplina_id'] ?? '') == $d['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Categoría *</span></label>
                            <select name="categoria_id" class="select select-bordered rounded-xl h-14 font-bold" required>
                                <option value="">Seleccione Categoría...</option>
                                <?php foreach ($categorias as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo ($data['categoria_id'] ?? '') == $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Tipo de Perfil *</span></label>
                            <input type="text" value="<?php echo strtoupper($type === 'entrenador' ? 'ENTRENADOR / DELEGADO' : 'DEPORTISTA'); ?>" class="input-premium h-14 font-bold bg-gray-50 cursor-not-allowed" disabled />
                            <input type="hidden" name="tipo_perfil" value="<?php echo htmlspecialchars($type); ?>" />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Nivel de Estudios</span></label>
                            <select name="nivel_estudios" class="select select-bordered rounded-xl h-14 font-bold">
                                <option value="">SELECCIONE...</option>
                                <option value="PRIMARIA" <?php echo ($data['nivel_estudios'] ?? '') == 'PRIMARIA' ? 'selected' : ''; ?>>PRIMARIA</option>
                                <option value="SECUNDARIA" <?php echo ($data['nivel_estudios'] ?? '') == 'SECUNDARIA' ? 'selected' : ''; ?>>SECUNDARIA</option>
                                <option value="PREPARATORIA" <?php echo ($data['nivel_estudios'] ?? '') == 'PREPARATORIA' ? 'selected' : ''; ?>>PREPARATORIA</option>
                                <option value="LICENCIATURA" <?php echo ($data['nivel_estudios'] ?? '') == 'LICENCIATURA' ? 'selected' : ''; ?>>LICENCIATURA</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Institución Escolar</span></label>
                            <input type="text" name="institucion_escolar" value="<?php echo htmlspecialchars($data['institucion_escolar'] ?? ''); ?>" class="input-premium h-14 font-bold" />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Carrera</span></label>
                            <input type="text" name="carrera" value="<?php echo htmlspecialchars($data['carrera'] ?? ''); ?>" class="input-premium h-14 font-bold" />
                        </div>
                        
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Fotografía de Perfil</span></label>
                            <?php if (!empty($data['foto_perfil'])): ?>
                                <div class="mb-2 w-16 h-16 rounded-xl overflow-hidden shadow border border-gray-200">
                                    <img src="../../uploads/fotos_perfil/<?php echo htmlspecialchars($data['foto_perfil']); ?>" alt="Foto actual" class="w-full h-full object-cover" />
                                </div>
                                <input type="hidden" name="foto_perfil_actual" value="<?php echo htmlspecialchars($data['foto_perfil']); ?>">
                                <span class="text-[10px] text-gray-500 font-bold mb-2">Ya tienes una foto guardada. Sube otra solo si deseas cambiarla.</span>
                            <?php endif; ?>
                            <input type="file" name="foto_perfil_upload" accept="image/*" class="file-input file-input-bordered rounded-xl w-full" />
                        </div>
                    </div>

                    <div class="flex justify-end mt-12">
                         <button type="button" onclick="switchTab(3)" class="btn btn-premium bg-qroo-maroon text-white h-16 px-12 rounded-2xl font-black uppercase tracking-widest">
                            Siguiente Paso
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 3: FISICO Y TALLAS -->
            <div id="section-3" class="space-y-8 hidden animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-qroo-slate tracking-tight">Datos Físicos y Tallas</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                         <!-- Physical Stats -->
                        <div class="md:col-span-2 lg:col-span-2">
                             <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4 border-b border-gray-100 pb-2">Corporal</h3>
                        </div>
                        <div class="md:col-span-2 lg:col-span-2 lg:col-start-1">
                             <div class="grid grid-cols-2 gap-4">
                                <div class="form-control">
                                    <label class="label"><span class="label-text-xs-bold">Peso (kg)</span></label>
                                    <input type="text" name="peso" value="<?php echo htmlspecialchars($data['peso'] ?? ''); ?>" placeholder="Ej. 75 kg" class="input-premium h-14 font-bold" />
                                </div>
                                <div class="form-control">
                                    <label class="label"><span class="label-text-xs-bold">Estatura (mts)</span></label>
                                    <input type="text" name="estatura" value="<?php echo htmlspecialchars($data['estatura'] ?? ''); ?>" placeholder="Ej. 1.75 m" class="input-premium h-14 font-bold" />
                                </div>
                             </div>
                        </div>

                         <!-- Clothing Sizes -->
                        <div class="md:col-span-4 mt-4">
                             <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4 border-b border-gray-100 pb-2">Uniformes y Tallas</h3>
                        </div>
                        
                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Talla Camisa/Playera</span></label>
                            <select name="talla_camisa" class="select select-bordered rounded-xl h-14 font-bold">
                                <option value="">Seleccione...</option>
                                <option value="XS" <?php echo ($data['talla_camisa'] ?? '') == 'XS' ? 'selected' : ''; ?>>XS - Extra Chica</option>
                                <option value="S" <?php echo ($data['talla_camisa'] ?? '') == 'S' ? 'selected' : ''; ?>>S - Chica</option>
                                <option value="M" <?php echo ($data['talla_camisa'] ?? '') == 'M' ? 'selected' : ''; ?>>M - Mediana</option>
                                <option value="L" <?php echo ($data['talla_camisa'] ?? '') == 'L' ? 'selected' : ''; ?>>L - Grande</option>
                                <option value="XL" <?php echo ($data['talla_camisa'] ?? '') == 'XL' ? 'selected' : ''; ?>>XL - Extra Grande</option>
                                <option value="XXL" <?php echo ($data['talla_camisa'] ?? '') == 'XXL' ? 'selected' : ''; ?>>XXL - Doble Extra</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Talla Pantalón</span></label>
                            <select name="talla_pantalon" class="select select-bordered rounded-xl h-14 font-bold">
                                <option value="">Seleccione...</option>
                                <option value="XS" <?php echo ($data['talla_pantalon'] ?? '') == 'XS' ? 'selected' : ''; ?>>XS</option>
                                <option value="S" <?php echo ($data['talla_pantalon'] ?? '') == 'S' ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo ($data['talla_pantalon'] ?? '') == 'M' ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo ($data['talla_pantalon'] ?? '') == 'L' ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo ($data['talla_pantalon'] ?? '') == 'XL' ? 'selected' : ''; ?>>XL</option>
                                <option value="XXL" <?php echo ($data['talla_pantalon'] ?? '') == 'XXL' ? 'selected' : ''; ?>>XXL</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Talla Short</span></label>
                            <select name="talla_short" class="select select-bordered rounded-xl h-14 font-bold">
                                <option value="">Seleccione...</option>
                                <option value="XS" <?php echo ($data['talla_short'] ?? '') == 'XS' ? 'selected' : ''; ?>>XS</option>
                                <option value="S" <?php echo ($data['talla_short'] ?? '') == 'S' ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo ($data['talla_short'] ?? '') == 'M' ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo ($data['talla_short'] ?? '') == 'L' ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo ($data['talla_short'] ?? '') == 'XL' ? 'selected' : ''; ?>>XL</option>
                            </select>
                        </div>

                         <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Talla Chamarra</span></label>
                            <select name="talla_chamarra" class="select select-bordered rounded-xl h-14 font-bold">
                                <option value="">Seleccione...</option>
                                <option value="XS" <?php echo ($data['talla_chamarra'] ?? '') == 'XS' ? 'selected' : ''; ?>>XS</option>
                                <option value="S" <?php echo ($data['talla_chamarra'] ?? '') == 'S' ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo ($data['talla_chamarra'] ?? '') == 'M' ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo ($data['talla_chamarra'] ?? '') == 'L' ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo ($data['talla_chamarra'] ?? '') == 'XL' ? 'selected' : ''; ?>>XL</option>
                                <option value="XXL" <?php echo ($data['talla_chamarra'] ?? '') == 'XXL' ? 'selected' : ''; ?>>XXL</option>
                            </select>
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text-xs-bold">Talla Zapato/Tenis</span></label>
                            <input type="text" name="talla_zapato" value="<?php echo htmlspecialchars($data['talla_zapato'] ?? ''); ?>" placeholder="Ej. 27.5 MX" class="input-premium h-14 font-bold" />
                        </div>
                    </div>

                    <div class="flex gap-4 mt-12">
                        <button type="button" onclick="switchTab(2)" class="btn btn-premium bg-white text-gray-400 border-gray-200 h-16 px-10 rounded-2xl font-black uppercase tracking-widest">
                            Volver
                        </button>
                        <button type="submit" class="btn btn-premium flex-1 bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark text-white border-none font-black h-16 rounded-2xl shadow-xl uppercase tracking-widest">
                            <?php echo $edit_id ? 'Actualizar Físico y Datos' : 'Finalizar Registro'; ?>
                        </button>
                        <?php if($edit_id && $type === 'deportista'): ?>
                             <button type="button" onclick="switchTab(4)" class="btn btn-premium bg-qroo-gold text-white border-none font-black h-16 px-8 rounded-2xl shadow-xl uppercase tracking-widest">
                                Extras <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- TAB 4: DISCIPLINAS ADICIONALES -->
            <div id="section-4" class="space-y-8 hidden animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium">
                     <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-qroo-gold/10 flex items-center justify-center text-qroo-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-qroo-slate tracking-tight">Otras Disciplinas</h2>
                        <?php if($edit_id): ?>
                        <div class="ml-auto flex gap-2">
                             <button type="button" onclick="switchTab(3)" class="btn btn-sm btn-ghost text-gray-400">← Físico</button>
                             <button type="button" onclick="switchTab(5)" class="btn btn-sm btn-ghost text-qroo-maroon font-bold">Espacios →</button>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!$edit_id): ?>
                        <div class="alert bg-yellow-50 text-yellow-800 border-yellow-100 rounded-2xl p-6">
                            <span class="font-bold">Guarde el registro primero para agregar disciplinas adicionales.</span>
                        </div>
                    <?php else: ?>
                        <div class="bg-white/50 rounded-2xl p-6 mb-6">
                            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Agregar Disciplina</h3>
                            <div class="flex gap-4">
                                <select id="new_disciplina_id" class="select select-bordered rounded-xl h-12 flex-1 font-bold">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($disciplinas as $d): ?>
                                        <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" id="new_anio_inicio" placeholder="Año Inicio" class="input input-bordered rounded-xl h-12 w-32 font-bold" />
                                <button type="button" onclick="addDisciplina()" class="btn btn-premium bg-qroo-maroon text-white rounded-xl h-12 px-6">Agregar</button>
                            </div>
                        </div>
                        <div id="disciplinas-list" class="space-y-3">
                            <!-- JS populated -->
                            <div class="text-center py-10 text-gray-400 text-sm font-bold opacity-50">Cargando disciplinas...</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB 5: ESPACIOS DE ENTRENAMIENTO -->
            <div id="section-5" class="space-y-8 hidden animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium">
                     <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark flex items-center justify-center text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-qroo-slate tracking-tight">Espacios de Entrenamiento</h2>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Instalaciones y horarios de practica</p>
                        </div>
                         <?php if($edit_id): ?>
                        <div class="ml-auto flex gap-2">
                             <button type="button" onclick="switchTab(4)" class="btn btn-sm btn-ghost text-gray-400 rounded-xl">← Disciplinas</button>
                             <button type="button" onclick="switchTab(6)" class="btn btn-sm btn-ghost text-qroo-maroon font-bold rounded-xl">Logros →</button>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!$edit_id): ?>
                        <div class="alert bg-yellow-50 text-yellow-800 border-yellow-100 rounded-2xl p-6">
                            <span class="font-bold">Guarde el registro primero para asignar espacios.</span>
                        </div>
                    <?php else: ?>
                        <!-- Fetch Spaces from DB for dropdown -->
                        <?php $all_spaces = $pdo->query("SELECT * FROM espacios_entrenamiento ORDER BY nombre")->fetchAll(); ?>
                        
                         <div class="bg-gradient-to-br from-qroo-maroon/5 to-white rounded-[2rem] p-8 mb-8 border border-qroo-maroon/10">
                            <h3 class="text-xs font-black text-qroo-maroon uppercase tracking-widest mb-6 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                Agregar Espacio
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                                <div class="lg:col-span-2">
                                    <label class="label"><span class="label-text-xs-bold">Espacio / Instalacion</span></label>
                                    <select id="new_espacio_id" class="select select-bordered rounded-xl h-14 w-full font-bold bg-white shadow-sm">
                                        <option value="">Seleccione instalacion...</option>
                                        <?php foreach ($all_spaces as $s): ?>
                                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nombre']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="label"><span class="label-text-xs-bold">Dias de Practica</span></label>
                                    <input type="text" id="new_dias" placeholder="Ej. Lunes, Miercoles, Viernes" class="input input-bordered rounded-xl h-14 w-full font-bold bg-white shadow-sm" />
                                </div>
                                <div>
                                    <label class="label"><span class="label-text-xs-bold">Horario (Inicio - Fin)</span></label>
                                    <div class="flex gap-2">
                                        <input type="time" id="new_hora_inicio" class="input input-bordered rounded-xl h-14 w-full font-bold bg-white shadow-sm" />
                                        <input type="time" id="new_hora_fin" class="input input-bordered rounded-xl h-14 w-full font-bold bg-white shadow-sm" />
                                    </div>
                                </div>
                                <div>
                                    <button type="button" onclick="addEspacio()" class="btn bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark text-white rounded-xl h-14 w-full font-black uppercase tracking-widest shadow-lg hover:scale-105 transition-all border-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                        Asignar
                                    </button>
                                </div>
                            </div>
                        </div>
                         <div id="espacios-list" class="space-y-3">
                            <div class="text-center py-10 text-gray-400 text-sm font-bold opacity-50">Cargando espacios...</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

             <!-- TAB 6: LOGROS DEPORTIVOS -->
            <div id="section-6" class="space-y-8 hidden animate-fade-in">
                <div class="glass-card p-10 rounded-[3rem] border border-white/60 shadow-premium">
                     <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 rounded-2xl bg-qroo-maroon/10 flex items-center justify-center text-qroo-maroon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                        </div>
                        <h2 class="text-2xl font-black text-qroo-slate tracking-tight">Logros Deportivos</h2>
                        <?php if($edit_id): ?>
                        <div class="ml-auto flex gap-2">
                             <button type="button" onclick="switchTab(5)" class="btn btn-sm btn-ghost text-gray-400">← Espacios</button>
                        </div>
                        <?php endif; ?>
                    </div>

                     <?php if (!$edit_id): ?>
                        <div class="alert bg-yellow-50 text-yellow-800 border-yellow-100 rounded-2xl p-6">
                            <span class="font-bold">Guarde el registro primero para registrar logros.</span>
                        </div>
                    <?php else: ?>
                        <div class="bg-white/50 rounded-2xl p-6 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <input type="text" id="logro_evento" placeholder="Nombre del Evento" class="input input-bordered rounded-xl h-12 font-bold" />
                                <select id="logro_nivel" class="select select-bordered rounded-xl h-12 font-bold">
                                    <option value="Municipal">Municipal</option>
                                    <option value="Estatal">Estatal</option>
                                    <option value="Nacional">Nacional</option>
                                    <option value="Internacional">Internacional</option>
                                </select>
                                <input type="text" id="logro_posicion" placeholder="Posición / Medalla" class="input input-bordered rounded-xl h-12 font-bold" />
                                <input type="number" id="logro_anio" placeholder="Año" class="input input-bordered rounded-xl h-12 font-bold" value="<?php echo date('Y'); ?>" />
                            </div>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <input type="text" id="logro_sede" placeholder="Sede (Ciudad/Estado)" class="input input-bordered rounded-xl h-12 font-bold" />
                                <button type="button" onclick="addLogro()" class="btn btn-premium bg-qroo-maroon text-white rounded-xl h-12">Registrar Logro</button>
                             </div>
                        </div>

                         <div id="logros-list" class="space-y-3">
                            <div class="text-center py-10 text-gray-400 text-sm font-bold opacity-50">Cargando logros...</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </form>
    </div>
  </div> 

<style>
.label-text-xs-bold { @apply text-[10px] font-black uppercase text-gray-400 tracking-widest; }
.animate-fade-in { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.tab { cursor: pointer; }
.hidescrollbar::-webkit-scrollbar { display: none; }
.hidescrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<script>
// Global variable declarations
const curpInput = document.querySelector('input[name="curp"]');
const fechaNacimiento = document.getElementById('fecha-nacimiento');
const rfcInput = document.getElementById('rfc-input');
const rfcHelper = document.getElementById('rfc-helper');
const rfcAgeBadge = document.getElementById('rfc-age-badge');
const ageDisplay = document.getElementById('age-display');

// Data Integrity Validations
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('mainForm');

    function validateCURP(curp) {
        const re = /^([A-Z][AEIOUX][A-Z]{2}\d{2}(?:0[1-9]|1[0-2])(?:0[1-9]|[12]\d|3[01])[HM](?:AS|B[CS]|C[CLMSH]|D[FG]|G[TR]|HG|JC|M[CNS]|N[ETL]|OC|PL|Q[TR]|S[PLR]|T[CSL]|VZ|YN|ZS)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d])(\d)$/;
        return re.test(curp.toUpperCase());
    }

    // --- Logros & Extras Logic ---
    const DEPORTISTA_ID = "<?php echo $edit_id ?? ''; ?>";

    // Handle HTML5 Validation in Tabs
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('invalid', function() {
            // Find which tab this input belongs to
            const section = input.closest('div[id^="section-"]');
            if (section) {
                const sectionId = section.id;
                const tabNum = sectionId.split('-')[1];
                
                // Switch to that tab
                switchTab(tabNum);
                
                // Small delay to allow tab switch animation, then focus
                setTimeout(() => {
                    input.focus();
                    // Optional: Shake effect or highlight
                    input.classList.add('input-error');
                }, 100);
            }
        });
        
        input.addEventListener('input', function() {
            this.classList.remove('input-error');
        });
    });

    window.loadExtras = function() {
        if(!DEPORTISTA_ID) return;
        
        // Load Disciplinas
        fetch('api_disciplinas_extra.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=list&deportista_id=${DEPORTISTA_ID}`
        })
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('disciplinas-list');
            if(data.success && data.data.length > 0) {
                container.innerHTML = data.data.map(d => `
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                        <div>
                            <div class="font-bold text-qroo-slate">${d.disciplina_nombre}</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Desde ${d.anio_inicio} • ${d.nivel}</div>
                        </div>
                        <button onclick="deleteExtra('disciplina', ${d.id})" class="text-red-400 hover:text-red-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="text-center py-6 text-gray-400 text-xs font-bold opacity-50">Sin disciplinas adicionales</div>';
            }
        });

        // Load Espacios
        fetch('api_espacios.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=list&deportista_id=${DEPORTISTA_ID}`
        })
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('espacios-list');
            if(data.success && data.data.length > 0) {
                container.innerHTML = data.data.map(e => `
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                        <div>
                            <div class="font-bold text-qroo-slate">${e.espacio_nombre}</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">${e.dias_entrenamiento} • ${e.horario_inicio.substring(0,5)} - ${e.horario_fin.substring(0,5)}</div>
                        </div>
                        <button onclick="deleteExtra('espacio', ${e.id})" class="text-red-400 hover:text-red-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="text-center py-6 text-gray-400 text-xs font-bold opacity-50">Sin espacios asignados</div>';
            }
        });

        // Load Logros
        fetch('api_logros.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=list&deportista_id=${DEPORTISTA_ID}`
        })
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('logros-list');
            if(data.success && data.data.length > 0) {
                container.innerHTML = data.data.map(l => `
                    <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                        <div>
                            <div class="font-bold text-qroo-slate">${l.evento} <span class="text-qroo-gold text-xs ml-2">(${l.anio_logro})</span></div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">${l.posicion} • ${l.nivel} • ${l.sede}</div>
                        </div>
                        <button onclick="deleteExtra('logro', ${l.id})" class="text-red-400 hover:text-red-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="text-center py-6 text-gray-400 text-xs font-bold opacity-50">Sin logros registrados</div>';
            }
        });
    }

    window.addDisciplina = function() {
        const id = document.getElementById('new_disciplina_id').value;
        const anio = document.getElementById('new_anio_inicio').value;
        if(!id || !anio) return alert('Complete todos los campos');

        fetch('api_disciplinas_extra.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=create&deportista_id=${DEPORTISTA_ID}&disciplina_id=${id}&anio_inicio=${anio}&nivel=Amateur`
        }).then(() => {
            document.getElementById('new_disciplina_id').value = '';
            document.getElementById('new_anio_inicio').value = '';
            loadExtras();
        });
    }

    window.addEspacio = function() {
        const id = document.getElementById('new_espacio_id').value;
        const dias = document.getElementById('new_dias').value;
        const inicio = document.getElementById('new_hora_inicio').value;
        const fin = document.getElementById('new_hora_fin').value;
        
        if(!id || !dias) return alert('Complete campos obligatorios');

        fetch('api_espacios.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=create&deportista_id=${DEPORTISTA_ID}&espacio_id=${id}&dias_entrenamiento=${dias}&horario_inicio=${inicio}&horario_fin=${fin}`
        }).then(() => {
            document.getElementById('new_espacio_id').value = '';
            document.getElementById('new_dias').value = '';
            loadExtras();
        });
    }

    window.addLogro = function() {
        const evento = document.getElementById('logro_evento').value;
        const nivel = document.getElementById('logro_nivel').value;
        const posicion = document.getElementById('logro_posicion').value;
        const anio = document.getElementById('logro_anio').value;
        const sede = document.getElementById('logro_sede').value;

        if(!evento || !posicion) return alert('Complete campos obligatorios');

        fetch('api_logros.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=create&deportista_id=${DEPORTISTA_ID}&evento=${evento}&nivel=${nivel}&posicion=${posicion}&fecha_logro=${anio}-01-01&sede=${sede}&modalidad=Individual&rama=Mixta&representatividad=${nivel}`
        }).then(() => {
            document.getElementById('logro_evento').value = '';
            document.getElementById('logro_posicion').value = '';
            loadExtras();
        });
    }

    window.deleteExtra = function(type, id) {
        if(!confirm('¿Eliminar registro?')) return;
        let endpoint = '';
        if(type === 'disciplina') endpoint = 'api_disciplinas_extra.php';
        if(type === 'espacio') endpoint = 'api_espacios.php';
        if(type === 'logro') endpoint = 'api_logros.php';

        fetch(endpoint, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=delete&id=${id}&deportista_id=${DEPORTISTA_ID}`
        }).then(() => loadExtras());
    }



    // Age-based RFC validation (variables declared globally above)

    function calculateAge(birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        return age;
    }

    function updateRFCStatus() {
        if (!fechaNacimiento || !fechaNacimiento.value) return;
        
        const age = calculateAge(fechaNacimiento.value);
        const isAdult = age >= 18;

        // Update age display
        if (ageDisplay) {
            ageDisplay.textContent = `${age} AÑOS`;
            ageDisplay.classList.remove('hidden');
        }

        // Enable/disable RFC field based on age
        if (rfcInput) {
            if (isAdult) {
                rfcInput.disabled = false;
                rfcInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                rfcInput.classList.add('bg-white');
                if (rfcHelper) rfcHelper.classList.add('hidden');
                if (rfcAgeBadge) rfcAgeBadge.classList.add('hidden');
            } else {
                rfcInput.disabled = true;
                rfcInput.value = ''; // Clear RFC for minors
                rfcInput.classList.add('bg-gray-100', 'cursor-not-allowed');
                rfcInput.classList.remove('bg-white');
                if (rfcHelper) {
                    rfcHelper.classList.remove('hidden');
                    rfcHelper.classList.add('text-amber-600');
                }
                if (rfcAgeBadge) {
                    rfcAgeBadge.classList.remove('hidden');
                    rfcAgeBadge.classList.add('bg-amber-100', 'text-amber-700');
                }
            }
        }
    }

    // Listen for birth date changes
    if (fechaNacimiento) {
        fechaNacimiento.addEventListener('change', updateRFCStatus);
        // Run on page load if date exists
        if (fechaNacimiento.value) {
            updateRFCStatus();
        }
    }

    function validateRFC(rfc) {
        const re = /^([A-ZÑ&]{3,4}) ?(?:- ?)?(\d{2}(?:0[1-9]|1[0-2])(?:0[1-9]|[12]\d|3[01])) ?(?:- ?)?([A-Z\d]{2})([A\d])$/;
        return re.test(rfc.toUpperCase());
    }

    const mainForm = document.getElementById('mainForm');
    if(mainForm) {
        mainForm.addEventListener('submit', function(e) {
            // Only validate RFC if it's enabled (i.e., person is 18+)
            if (rfcInput && !rfcInput.disabled && rfcInput.value && !validateRFC(rfcInput.value)) {
                alert('El formato del RFC no es válido. Debe incluir homoclave.');
                rfcInput.focus();
                e.preventDefault();
                return false;
            }
        });
    }

    // Real-time uppercase and trim
    [curpInput, rfcInput].forEach(input => {
        if (input) {
            input.addEventListener('input', function() {
                this.value = this.value.toUpperCase().trim();
            });
        }
    });

    // ========================================
    // TAB NAVIGATION SYSTEM - MUST BE GLOBAL
    // ========================================
    
    // Define switchTab globally so onclick handlers can access it
    window.switchTab = function(tabNumber) {
        console.log('Switching to tab:', tabNumber); // Debug
        
        // Hide all sections
        const sections = document.querySelectorAll('[id^="section-"]');
        console.log('Found sections:', sections.length); // Debug
        
        sections.forEach(section => {
            section.classList.add('hidden');
            section.classList.remove('animate-fade-in');
        });
        
        // Show selected section
        const targetSection = document.getElementById(`section-${tabNumber}`);
        console.log('Target section:', targetSection); // Debug
        
        if (targetSection) {
            targetSection.classList.remove('hidden');
            targetSection.classList.add('animate-fade-in');
        } else {
            console.error(`Section ${tabNumber} not found!`);
        }
        
        // Update tab active states
        const tabs = document.querySelectorAll('[id^="tab-"]');
        tabs.forEach(tab => {
            tab.classList.remove('tab-active');
        });
        
        const activeTab = document.getElementById(`tab-${tabNumber}`);
        if (activeTab) {
            activeTab.classList.add('tab-active');
        }
        
        // Scroll to top smoothly
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Update progress after tab switch
        if (typeof updateProgress === 'function') {
            setTimeout(updateProgress, 100);
        }

        // Load extras for specific tabs (Disciplinas, Espacios, Logros)
        if (typeof loadExtras === 'function' && tabNumber >= 4 && tabNumber <= 6) {
            loadExtras();
        }
    };
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing tabs...'); // Debug
        
        // Hide all sections except the first one
        const sections = document.querySelectorAll('[id^="section-"]');
        console.log('Initializing', sections.length, 'sections'); // Debug
        
        sections.forEach((section, index) => {
            if (index !== 0) {
                section.classList.add('hidden');
            }
        });
        
        // Ensure first tab is active
        const firstTab = document.getElementById('tab-1');
        if (firstTab) {
            firstTab.classList.add('tab-active');
        }
    });

    // ========================================


    // PROGRESS BAR TRACKING
    // ========================================
    
    const formType = document.querySelector('input[name="type"]')?.value || 'deportista';
    const isEditMode = <?php echo !empty($edit_id) ? 'true' : 'false'; ?>;
    
    // Define required and optional fields for each type
    const FIELD_CONFIG = {
        deportista: {
            required: ['nombre', 'apellido_paterno', 'curp', 'fecha_nacimiento', 'genero', 'celular', 'email', 'disciplina_id', 'categoria_id', 'periodo_id'],
            optional: ['apellido_materno', 'rfc', 'nss', 'telefono', 'municipio_residencia', 'localidad_residencia', 'codigo_postal', 'colonia', 'calle', 'peso', 'estatura', 'tipo_sangre', 'nivel_estudios', 'foto_perfil_upload']
        },
        entrenador: {
            required: ['nombre', 'apellido_paterno', 'curp', 'fecha_nacimiento', 'genero', 'celular', 'email', 'especialidad'],
            optional: ['apellido_materno', 'rfc', 'nss', 'telefono', 'municipio_residencia', 'localidad_residencia', 'codigo_postal', 'colonia', 'calle', 'nivel_estudios', 'foto_perfil_upload']
        }
    };
    
    function updateProgress() {
        if (isEditMode) {
            // Si el deportista ya existe y se está editando, la barra debe mostrar 100% de registro completado.
            const progressBar = document.getElementById('progress-bar');
            const progressPercentage = document.getElementById('progress-percentage');
            const progressStatus = document.getElementById('progress-status');
            const fieldsCompleted = document.getElementById('fields-completed');

            if (progressBar) progressBar.style.width = '100%';
            if (progressPercentage) {
                progressPercentage.textContent = '100%';
                progressPercentage.className = 'text-5xl font-black text-green-600';
            }
            if (fieldsCompleted) fieldsCompleted.textContent = 'REGISTRO COMPLETO';
            if (progressStatus) {
                progressStatus.textContent = 'Deportista ya registrado y consolidado';
                progressStatus.className = 'text-sm font-bold text-green-600 mt-1';
            }
            return;
        }

        const config = FIELD_CONFIG[formType];
        if (!config) return;
        
        let requiredFilled = 0;
        let optionalFilled = 0;
        
        // Count filled required fields (70% weight)
        config.required.forEach(fieldName => {
            const input = document.querySelector(`[name="${fieldName}"]`);
            if (input) {
                const value = input.type === 'file' ? input.files.length > 0 : input.value.trim() !== '';
                if (value) requiredFilled++;
            }
        });
        
        // Count filled optional fields (30% weight)
        config.optional.forEach(fieldName => {
            const input = document.querySelector(`[name="${fieldName}"]`);
            if (input) {
                const value = input.type === 'file' ? input.files.length > 0 : input.value.trim() !== '';
                if (value) optionalFilled++;
            }
        });
        
        // Calculate percentage
        const requiredPercent = (requiredFilled / config.required.length) * 70;
        const optionalPercent = (optionalFilled / config.optional.length) * 30;
        const totalPercent = Math.min(100, Math.round(requiredPercent + optionalPercent));
        
        // Update progress bar
        const progressBar = document.getElementById('progress-bar');
        const progressPercentage = document.getElementById('progress-percentage');
        const fieldsCompleted = document.getElementById('fields-completed');
        const progressStatus = document.getElementById('progress-status');
        
        if (progressBar) {
            progressBar.style.width = totalPercent + '%';
            
            // Add animation when reaching milestones
            if (totalPercent === 100) {
                progressBar.classList.add('animate-pulse');
            } else {
                progressBar.classList.remove('animate-pulse');
            }
        }
        
        if (progressPercentage) {
            progressPercentage.textContent = totalPercent + '%';
            
            // Keep gradient text always
            progressPercentage.className = 'text-5xl font-black bg-gradient-to-r from-qroo-maroon to-qroo-gold bg-clip-text text-transparent';
            
            // Add green color when complete
            if (totalPercent === 100) {
                progressPercentage.className = 'text-5xl font-black text-green-600';
            }
        }
        
        if (fieldsCompleted) {
            const totalFilled = requiredFilled + optionalFilled;
            const totalFields = config.required.length + config.optional.length;
            fieldsCompleted.textContent = `${totalFilled}/${totalFields} campos`;
        }
        
        if (progressStatus) {
            if (totalPercent === 0) {
                progressStatus.textContent = 'Iniciando registro...';
                progressStatus.className = 'text-sm font-semibold text-gray-500 mt-1';
            } else if (totalPercent < 30) {
                progressStatus.textContent = 'Completa los datos básicos para continuar';
                progressStatus.className = 'text-sm font-semibold text-gray-600 mt-1';
            } else if (totalPercent < 70) {
                progressStatus.textContent = '¡Excelente progreso! Sigue así...';
                progressStatus.className = 'text-sm font-semibold text-qroo-gold mt-1';
            } else if (totalPercent < 100) {
                progressStatus.textContent = '¡Casi terminamos! Solo faltan algunos campos';
                progressStatus.className = 'text-sm font-semibold text-qroo-maroon mt-1';
            } else {
                progressStatus.textContent = '¡Registro completo! Listo para enviar';
                progressStatus.className = 'text-sm font-bold text-green-600 mt-1';
            }
        }
    }
    
    // Attach event listeners to all form inputs
    function attachProgressListeners() {
        const inputs = document.querySelectorAll('#mainForm input, #mainForm select, #mainForm textarea');
        inputs.forEach(input => {
            input.addEventListener('input', updateProgress);
            input.addEventListener('change', updateProgress);
        });
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        attachProgressListeners();
        // Initial calculation
        setTimeout(updateProgress, 500); // Delay to ensure all fields are loaded
    });
    

});

// Lock form fields if expediente is locked
<?php if ($isLocked): ?>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('mainForm');
    if (form) {
        // Disable all inputs, selects, textareas
        form.querySelectorAll('input, select, textarea').forEach(el => {
            el.disabled = true;
            el.classList.add('cursor-not-allowed', 'opacity-60');
        });
        // Hide submit buttons
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
            btn.style.display = 'none';
        });
        // Add visual overlay effect
        form.style.pointerEvents = 'none';
        form.style.opacity = '0.7';
    }
});
<?php endif; ?>

</script>

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php 
        if (isset($role)) {
            if ($role === 'admin') include __DIR__ . '/../../includes/sidebar_admin.php';
            else include __DIR__ . '/../../includes/sidebar_trainer.php';
        } else {
            // Public registration view - minimal sidebar
        ?>
        <div class="menu p-4 w-72 min-h-full sidebar-qroo text-white">
            <div class="flex items-center gap-3 px-2 mb-8 mt-2">
                <div class="w-10 h-10 rounded bg-qroo-maroon flex items-center justify-center text-white font-bold text-xl shadow-lg">B</div>
                <div>
                    <div class="text-sm font-bold leading-tight">BACALAR</div>
                    <div class="text-[10px] text-gray-400">Registro Público</div>
                </div>
            </div>
            <li><a href="../../index.php">← Volver al Portal</a></li>
        </div>
        <?php } ?>
  </div>
</div>
