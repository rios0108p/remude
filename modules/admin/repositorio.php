<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Pagination Logic
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
$currentView = $_GET['view'] ?? 'trainers';

$trainers = [];
$allAthletes = [];
$totalRecords = 0;
$totalPages = 0;

if ($currentView == 'trainers' || !isset($_GET['view'])) {
    // Count
    $totalRecords = $pdo->query("SELECT COUNT(*) FROM entrenadores")->fetchColumn();
    // Fetch
    $stmt = $pdo->prepare("SELECT id, nombre, apellidos, curp, foto_perfil FROM entrenadores ORDER BY apellidos ASC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $trainers = $stmt->fetchAll();
} elseif ($currentView == 'all_athletes') {
    // Count
    $totalRecords = $pdo->query("SELECT COUNT(*) FROM deportistas")->fetchColumn();
    // Fetch
    $stmt = $pdo->prepare("SELECT id, nombre, apellidos, curp, foto_perfil FROM deportistas ORDER BY apellidos ASC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $allAthletes = $stmt->fetchAll();
}
$totalPages = ceil($totalRecords / $limit);

// If a specific trainer is selected
$selectedTrainerId = $_GET['trainer_id'] ?? null;
$trainerData = null;
$athletes = [];
if ($selectedTrainerId) {
    $stmt = $pdo->prepare("SELECT * FROM entrenadores WHERE id = ?");
    $stmt->execute([$selectedTrainerId]);
    $trainerData = $stmt->fetch();
    
    // Fetch their athletes
    $stmt = $pdo->prepare("SELECT id, nombre, apellidos, curp, foto_perfil FROM deportistas WHERE entrenador_id = ? ORDER BY apellidos ASC");
    $stmt->execute([$selectedTrainerId]);
    $athletes = $stmt->fetchAll();
}

function getFiles($type, $id) {
    $dir = __DIR__ . "/../../uploads/{$type}s/{$id}/";
    if (!is_dir($dir)) return [];
    $rawFiles = array_diff(scandir($dir), ['.', '..']);
    $files = [];
    foreach ($rawFiles as $f) {
        $files[] = [
            'name' => $f,
            'path' => BASE_URL . "/uploads/{$type}s/{$id}/" . $f,
            'ext' => strtolower(pathinfo($f, PATHINFO_EXTENSION))
        ];
    }
    return $files;
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-4 lg:p-10 animate-fade-in-up">
    
    <!-- Standardized Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-3 py-1 bg-white/50 backdrop-blur-sm rounded-lg border border-white/60 shadow-sm hover:shadow-md">Panel</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">Expedientes</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Repositorio <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Digital</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Archivo centralizado de documentación oficial para entrenadores y atletas.
            </p>
        </div>
        <div>
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 h-[calc(100vh-300px)] min-h-[600px]">
        
        <!-- SIDEBAR: Navigation & Filters -->
        <div class="lg:col-span-4 flex flex-col gap-6 h-full">
            <!-- View Toggles -->
            <div class="grid grid-cols-2 gap-4">
                <a href="?view=trainers" class="glass-card p-4 rounded-2xl border <?php echo (!isset($_GET['view']) || $_GET['view'] == 'trainers') ? 'bg-qroo-maroon text-white border-qroo-maroon shadow-lg scale-[1.02]' : 'bg-white/40 text-gray-400 border-white/60 hover:bg-white'; ?> transition-all group flex flex-col items-center justify-center gap-2 text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="text-[10px] font-black uppercase tracking-widest">Entrenadores</span>
                </a>
                
                <a href="?view=all_athletes" class="glass-card p-4 rounded-2xl border <?php echo (isset($_GET['view']) && $_GET['view'] == 'all_athletes') ? 'bg-qroo-maroon text-white border-qroo-maroon shadow-lg scale-[1.02]' : 'bg-white/40 text-gray-400 border-white/60 hover:bg-white'; ?> transition-all group flex flex-col items-center justify-center gap-2 text-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="text-[10px] font-black uppercase tracking-widest">Deportistas</span>
                </a>
            </div>

            <!-- Searchable List -->
            <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium flex flex-col flex-1 overflow-hidden relative">
                <!-- Search Header -->
                <div class="p-6 bg-white/40 border-b border-gray-100/50 backdrop-blur-md z-10">
                     <div class="relative w-full group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-qroo-maroon/50 group-focus-within:text-qroo-maroon transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>
                        <input type="text" id="repoSearch" placeholder="Filtrar lista..." 
                               class="w-full h-12 pl-14 pr-4 bg-white/60 border border-transparent shadow-inner rounded-xl text-xs font-bold text-qroo-slate focus:bg-white focus:border-qroo-maroon/20 focus:ring-4 focus:ring-qroo-maroon/5 transition-all outline-none" style="padding-left: 3.5rem !important;">
                    </div>
                    <div class="flex justify-between items-center mt-3 px-1">
                        <span class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Resultados</span>
                        <span class="badge badge-xs bg-gray-100 border-none text-[9px] font-bold text-gray-400">
                            <?php echo $totalRecords; ?>
                        </span>
                    </div>
                </div>

                <!-- List Content -->
                <div class="flex-1 overflow-y-auto p-4 space-y-2 custom-scrollbar" id="repoList">
                     <?php if ($currentView == 'trainers' || !isset($_GET['view'])): ?>
                        <?php foreach ($trainers as $t): ?>
                            <a href="?view=trainers&trainer_id=<?php echo $t['id']; ?>&page=<?php echo $page; ?>" class="flex items-center gap-4 p-3 rounded-2xl transition-all <?php echo $selectedTrainerId == $t['id'] ? 'bg-white shadow-lg ring-1 ring-qroo-maroon/10 scale-[1.02]' : 'hover:bg-white/50 hover:scale-[1.01]'; ?> group">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-xs shrink-0 overflow-hidden border border-gray-200 text-gray-400 <?php echo $selectedTrainerId == $t['id'] ? 'border-qroo-maroon/20 text-qroo-maroon bg-qroo-maroon/5' : ''; ?>">
                                    <?php if(!empty($t['foto_perfil'])): ?>
                                        <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo $t['foto_perfil']; ?>" class="w-full h-full object-cover" />
                                    <?php else: ?>
                                        <?php echo substr($t['nombre'], 0, 1) . substr($t['apellidos'], 0, 1); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-qroo-slate truncate group-hover:text-qroo-maroon transition-colors <?php echo $selectedTrainerId == $t['id'] ? 'text-qroo-maroon' : ''; ?>">
                                        <?php echo htmlspecialchars($t['nombre'] . ' ' . $t['apellidos']); ?>
                                    </span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider truncate"><?php echo $t['curp']; ?></span>
                                </div>
                                <?php if($selectedTrainerId == $t['id']): ?>
                                    <div class="ml-auto w-1.5 h-1.5 rounded-full bg-qroo-maroon animate-pulse"></div>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    <?php elseif ($currentView == 'all_athletes'): 
                        foreach ($allAthletes as $a):
                    ?>
                         <a href="?view=all_athletes&athlete_id=<?php echo $a['id']; ?>&page=<?php echo $page; ?>" class="flex items-center gap-4 p-3 rounded-2xl transition-all <?php echo (isset($_GET['athlete_id']) && $_GET['athlete_id'] == $a['id']) ? 'bg-white shadow-lg ring-1 ring-qroo-maroon/10 scale-[1.02]' : 'hover:bg-white/50 hover:scale-[1.01]'; ?> group">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-xs shrink-0 overflow-hidden border border-gray-200 text-gray-400 <?php echo (isset($_GET['athlete_id']) && $_GET['athlete_id'] == $a['id']) ? 'border-qroo-maroon/20 text-qroo-maroon bg-qroo-maroon/5' : ''; ?>">
                                    <?php echo substr($a['nombre'], 0, 1); ?>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-qroo-slate truncate group-hover:text-qroo-maroon transition-colors <?php echo (isset($_GET['athlete_id']) && $_GET['athlete_id'] == $a['id']) ? 'text-qroo-maroon' : ''; ?>">
                                        <?php echo htmlspecialchars($a['nombre'] . ' ' . $a['apellidos']); ?>
                                    </span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider truncate"><?php echo $a['curp']; ?></span>
                                </div>
                            </a>
                    <?php endforeach; endif; ?>
                </div>

                <!-- Pagination Controls -->
                <div class="p-4 border-t border-gray-100/50 bg-white/30 backdrop-blur-md z-10 flex justify-between items-center">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">
                        Pág <?php echo $page; ?> de <?php echo $totalPages; ?>
                    </span>
                    <div class="join shadow-sm">
                        <button class="join-item btn btn-xs btn-circle bg-white border-gray-200 <?php echo ($page <= 1) ? 'btn-disabled opacity-50' : 'hover:bg-qroo-gold hover:text-white hover:border-qroo-gold'; ?>" 
                                onclick="window.location.href='?view=<?php echo $currentView; ?>&page=<?php echo max(1, $page - 1); ?><?php echo isset($_GET['trainer_id']) ? '&trainer_id='.$_GET['trainer_id'] : ''; ?><?php echo isset($_GET['athlete_id']) ? '&athlete_id='.$_GET['athlete_id'] : ''; ?>'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button class="join-item btn btn-xs btn-circle bg-white border-gray-200 <?php echo ($page >= $totalPages) ? 'btn-disabled opacity-50' : 'hover:bg-qroo-gold hover:text-white hover:border-qroo-gold'; ?>" 
                                onclick="window.location.href='?view=<?php echo $currentView; ?>&page=<?php echo min($totalPages, $page + 1); ?><?php echo isset($_GET['trainer_id']) ? '&trainer_id='.$_GET['trainer_id'] : ''; ?><?php echo isset($_GET['athlete_id']) ? '&athlete_id='.$_GET['athlete_id'] : ''; ?>'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN AREA: File Explorer -->
        <div class="lg:col-span-8 flex flex-col gap-6 h-full overflow-y-auto custom-scrollbar pb-10">
            <?php 
            $currentView = $_GET['view'] ?? 'trainers';
            if ($currentView == 'trainers' && !$selectedTrainerId): ?>
                <!-- Empty State Trainer -->
                <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium h-full flex flex-col items-center justify-center p-12 text-center opacity-60">
                    <div class="w-32 h-32 rounded-full bg-gray-50 flex items-center justify-center mb-6 text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-black text-qroo-slate mb-2">Seleccione un Entrenador</h3>
                    <p class="text-sm font-medium text-gray-400 max-w-xs">Elija un perfil de la lista para ver su documentación y los atletas asociados.</p>
                </div>
            <?php elseif ($currentView == 'all_athletes' && !isset($_GET['athlete_id'])): ?>
                <!-- Empty State Athlete -->
                <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium h-full flex flex-col items-center justify-center p-12 text-center opacity-60">
                    <div class="w-32 h-32 rounded-full bg-gray-50 flex items-center justify-center mb-6 text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-black text-qroo-slate mb-2">Seleccione un Deportista</h3>
                    <p class="text-sm font-medium text-gray-400 max-w-xs">Elija un perfil de la lista para ver sus documentos digitalizados.</p>
                </div>
            <?php else: 
                // Determine Target
                $targetId = ($currentView == 'trainers') ? $selectedTrainerId : $_GET['athlete_id'];
                $targetType = ($currentView == 'trainers') ? 'entrenador' : 'deportista';
                $targetTable = ($currentView == 'trainers') ? 'entrenadores' : 'deportistas';
                
                $stObj = $pdo->prepare("SELECT * FROM {$targetTable} WHERE id = ?");
                $stObj->execute([$targetId]);
                $objData = $stObj->fetch();
            ?>
                <!-- Profile Header Card -->
                <div class="glass-card p-10 rounded-[2.5rem] border border-white/60 shadow-premium relative overflow-hidden shrink-0">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-qroo-maroon/5 to-qroo-gold/5 rounded-full -translate-y-1/2 translate-x-1/4 blur-3xl z-0"></div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-center gap-8 relative z-10">
                        <div class="flex items-center gap-8">
                            <div class="w-24 h-24 rounded-[2rem] bg-white p-2 shadow-lg group-hover:scale-105 transition-transform">
                                <div class="w-full h-full rounded-[1.5rem] overflow-hidden relative border border-gray-100">
                                    <?php if(!empty($objData['foto_perfil'])): ?>
                                        <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo $objData['foto_perfil']; ?>" class="w-full h-full object-cover" />
                                    <?php else: ?>
                                        <div class="w-full h-full bg-gray-50 flex items-center justify-center text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <h2 class="text-4xl font-black text-qroo-slate tracking-tighter mb-1 pb-3 leading-normal"><?php echo htmlspecialchars($objData['nombre'] . ' ' . $objData['apellidos']); ?></h2>
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="badge badge-lg bg-qroo-maroon/10 text-qroo-maroon border-none font-black text-[10px] uppercase tracking-widest px-4 py-3">
                                        <?php echo strtoupper($targetType); ?>
                                    </span>
                                    <span class="text-xs font-bold text-gray-400 tracking-wider bg-gray-50 px-3 py-1 rounded-lg border border-gray-100">
                                        CURP: <?php echo $objData['curp']; ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="download_expediente.php?type=<?php echo $targetType; ?>&id=<?php echo $targetId; ?>" class="btn btn-premium bg-qroo-slate text-white border-none h-14 rounded-2xl font-black uppercase tracking-widest text-xs px-8 shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            <span>Descargar ZIP</span>
                        </a>
                    </div>
                </div>

                <!-- Files Grid -->
                <div class="space-y-4">
                    <h3 class="ml-4 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Documentación Cargada</h3>
                    
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                        <?php 
                        $files = getFiles($targetType, $targetId);
                        if (empty($files)): ?>
                             <div class="col-span-full py-12 text-center border-2 border-dashed border-gray-200 rounded-[2.5rem]">
                                <p class="text-gray-300 font-bold text-sm italic">No hay documentos digitales disponibles.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($files as $f): 
                                $ext = $f['ext'];
                                $iconColor = match($ext) {
                                    'pdf' => 'text-red-500 bg-red-50 border-red-100',
                                    'jpg', 'jpeg', 'png' => 'text-blue-500 bg-blue-50 border-blue-100',
                                    'doc', 'docx' => 'text-blue-600 bg-blue-50 border-blue-200',
                                    'zip', 'rar' => 'text-yellow-600 bg-yellow-50 border-yellow-200',
                                    default => 'text-gray-500 bg-gray-50 border-gray-200'
                                };
                            ?>
                                <a href="<?php echo $f['path']; ?>" target="_blank" class="glass-card p-6 rounded-[2rem] border border-white/60 hover:bg-white hover:shadow-premium hover:-translate-y-1 transition-all group relative flex flex-col items-center gap-4 text-center">
                                    <div class="w-16 h-20 rounded-2xl <?php echo $iconColor; ?> border-2 flex items-center justify-center font-black text-xs uppercase shadow-sm group-hover:shadow-md transition-shadow relative overflow-hidden">
                                        <div class="absolute top-0 right-0 w-6 h-6 bg-current opacity-20 -mr-3 -mt-3 rotate-45"></div>
                                        <?php echo $ext; ?>
                                    </div>
                                    <div class="w-full">
                                        <p class="text-xs font-black text-qroo-slate leading-tight line-clamp-2 mb-1 group-hover:text-qroo-maroon transition-colors">
                                            <?php echo htmlspecialchars($f['name']); ?>
                                        </p>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Ver Archivo</p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Associated Athletes (Only for Trainer View) -->
                <?php if ($targetType == 'entrenador'): ?>
                    <div class="mt-8 space-y-4">
                        <div class="flex items-center gap-4 px-2">
                             <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Atletas Vinculados</h3>
                             <div class="h-px bg-gray-200 flex-1"></div>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <?php if(empty($athletes)): ?>
                                 <div class="col-span-full py-8 text-center opacity-40 text-xs font-bold">Sin atletas registrados.</div>
                            <?php else: ?>
                                <?php foreach($athletes as $a): ?>
                                    <div class="glass-card p-4 rounded-3xl border border-white/60 flex items-center gap-4 hover:border-qroo-maroon/20 transition-colors">
                                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                             <?php if(!empty($a['foto_perfil'])): ?>
                                                <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo $a['foto_perfil']; ?>" class="w-full h-full object-cover" />
                                            <?php else: ?>
                                                <span class="font-black text-gray-400 text-xs"><?php echo substr($a['nombre'], 0, 1); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-xs font-black text-qroo-slate truncate"><?php echo htmlspecialchars($a['nombre'] . ' ' . $a['apellidos']); ?></h4>
                                            <p class="text-[9px] font-black text-qroo-gold uppercase tracking-widest mt-0.5 truncate"><?php echo $a['curp']; ?></p>
                                        </div>
                                        <a href="?view=all_athletes&athlete_id=<?php echo $a['id']; ?>" class="btn btn-circle btn-ghost btn-sm text-gray-400 hover:text-qroo-maroon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                         </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>

    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_admin.php'; ?>
  </div>
</div>

<script>
// AJAX Search for Repository Sidebar
let searchTimeout;
document.getElementById('repoSearch').addEventListener('input', function(e) {
    const term = e.target.value;
    const type = '<?php echo $currentView; ?>';
    
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        if (term.length < 1) {
            // Optional: reset to original list or just reload
            // window.location.reload();
            return;
        }
        
        const listContainer = document.getElementById('repoList');
        listContainer.style.opacity = '0.5';
        
        fetch(`search_repo.php?type=${type}&term=${encodeURIComponent(term)}`)
            .then(res => res.json())
            .then(data => {
                listContainer.style.opacity = '1';
                if (data.success && data.results.length > 0) {
                    listContainer.innerHTML = data.results.map(item => `
                        <a href="?view=${data.type}&${data.type === 'all_athletes' ? 'athlete_id' : 'trainer_id'}=${item.id}" 
                           class="flex items-center gap-4 p-3 rounded-2xl transition-all hover:bg-white/50 hover:scale-[1.01] group">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-xs shrink-0 overflow-hidden border border-gray-200 text-gray-400">
                                ${item.foto_perfil 
                                    ? `<img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/${item.foto_perfil}" class="w-full h-full object-cover" />`
                                    : (item.nombre.charAt(0) + (item.apellidos ? item.apellidos.charAt(0) : ''))
                                }
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-bold text-qroo-slate truncate group-hover:text-qroo-maroon transition-colors">
                                    ${item.nombre} ${item.apellidos}
                                </span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider truncate">${item.curp}</span>
                            </div>
                        </a>
                    `).join('');
                } else if (data.success) {
                    listContainer.innerHTML = '<div class="text-center py-10 text-[9px] font-black text-gray-300 uppercase tracking-widest">Sin resultados</div>';
                }
            });
    }, 400);
});

</script>

<style>
/* Custom Scrollbar for inner containers */
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.02); }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.2); }
</style>
