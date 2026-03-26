<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrenador') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Fetch real trainer name and ID
$stmt = $pdo->prepare("SELECT id, nombre, apellidos FROM entrenadores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$trainer = $stmt->fetch();
$trainer_name = $trainer ? $trainer['nombre'] : 'Entrenador';
$trainer_id = $trainer ? $trainer['id'] : 0;

// Count athletes by status
$counts = ['total' => 0, 'pendiente' => 0, 'revision' => 0, 'validado' => 0, 'rechazado' => 0];
$stmt_counts = $pdo->prepare("SELECT estatus, COUNT(*) as cnt FROM deportistas WHERE entrenador_id = ? GROUP BY estatus");
$stmt_counts->execute([$trainer_id]);
while ($row = $stmt_counts->fetch()) {
    $st = $row['estatus'] ?? 'pendiente';
    if (isset($counts[$st])) $counts[$st] = (int)$row['cnt'];
    $counts['total'] += (int)$row['cnt'];
}

// Fetch recent rejected athletes (needs attention)
$stmt_rejected = $pdo->prepare("
    SELECT d.id, d.nombre, d.apellidos, d.curp, d.status_comentarios, d.estatus,
           dis.nombre as disciplina
    FROM deportistas d
    LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
    WHERE d.entrenador_id = ? AND d.estatus IN ('rechazado', 'pendiente')
    ORDER BY FIELD(d.estatus, 'rechazado', 'pendiente'), d.id DESC
    LIMIT 5
");
$stmt_rejected->execute([$trainer_id]);
$alertas = $stmt_rejected->fetchAll();

require_once __DIR__ . '/../../includes/header.php';

// Fetch notifications
$unread_notifs = [];
$notif_count = 0;
try {
    $stmt_notifs = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5");
    $stmt_notifs->execute([$_SESSION['user_id']]);
    $unread_notifs = $stmt_notifs->fetchAll();
    $notif_count = count($unread_notifs);
} catch (PDOException $e) {
    // Silently fail if notifications table doesn't exist
}
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-6 lg:p-10 animate-fade-in-up">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-2 py-1 bg-white rounded-md border border-gray-100 shadow-soft">PANEL</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">DELEGACION TECNICA</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight mb-2">Hola, <?php echo htmlspecialchars($trainer_name); ?>!</h1>
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-widest bg-white/50 px-3 py-1.5 rounded-full border border-gray-100 shadow-soft">
                    <span class="w-2 h-2 rounded-full bg-qroo-gold animate-pulse"></span>
                    Panel Tecnico Activo
                </span>
                <span class="text-xs font-bold text-gray-300">/</span>
                <span class="text-xs font-bold text-qroo-maroon border-b-2 border-qroo-maroon/20">Bacalar, Q.Roo</span>
            </div>
        </div>
        <div>
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>
    
    <!-- Status Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Pendientes -->
        <a href="mis_deportistas.php" class="glass-card rounded-2xl p-6 border border-gray-100 hover:border-gray-300 transition-all group shadow-soft hover:shadow-premium">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                    <span class="text-gray-400 text-lg">&#9679;</span>
                </div>
                <span class="text-3xl font-black text-gray-500"><?php echo $counts['pendiente']; ?></span>
            </div>
            <div class="text-[10px] font-black uppercase tracking-widest text-gray-400">Pendientes</div>
            <div class="text-[8px] font-bold text-gray-300 mt-1">Listos para enviar</div>
        </a>

        <!-- En Revision -->
        <div class="glass-card rounded-2xl p-6 border border-amber-100 shadow-soft">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                    <span class="text-amber-500 text-lg">&#9679;</span>
                </div>
                <span class="text-3xl font-black text-amber-600"><?php echo $counts['revision']; ?></span>
            </div>
            <div class="text-[10px] font-black uppercase tracking-widest text-amber-600">En Revision</div>
            <div class="text-[8px] font-bold text-amber-400 mt-1">Esperando al admin</div>
        </div>

        <!-- Validados -->
        <div class="glass-card rounded-2xl p-6 border border-emerald-100 shadow-soft">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <span class="text-emerald-500 text-lg">&#9679;</span>
                </div>
                <span class="text-3xl font-black text-emerald-600"><?php echo $counts['validado']; ?></span>
            </div>
            <div class="text-[10px] font-black uppercase tracking-widest text-emerald-600">Validados</div>
            <div class="text-[8px] font-bold text-emerald-400 mt-1">Aprobados oficialmente</div>
        </div>

        <!-- Rechazados -->
        <a href="mis_deportistas.php" class="glass-card rounded-2xl p-6 border border-red-100 hover:border-red-300 transition-all group shadow-soft hover:shadow-premium <?php echo $counts['rechazado'] > 0 ? 'ring-2 ring-red-200 animate-pulse-slow' : ''; ?>">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                    <span class="text-red-500 text-lg">&#9679;</span>
                </div>
                <span class="text-3xl font-black text-red-600"><?php echo $counts['rechazado']; ?></span>
            </div>
            <div class="text-[10px] font-black uppercase tracking-widest text-red-600">Rechazados</div>
            <div class="text-[8px] font-bold text-red-400 mt-1">Requieren correccion</div>
        </a>
    </div>

    <!-- Alerts Section (Rejected athletes that need attention) -->
    <?php if (!empty($alertas)): ?>
    <div class="glass-card rounded-[2rem] p-8 border border-white/60 shadow-premium mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-2 h-8 rounded-full bg-red-500"></div>
            <h2 class="text-xl font-black text-qroo-slate tracking-tight">Atencion Requerida</h2>
            <span class="text-[9px] bg-red-500 text-white font-black px-3 py-1 rounded-full uppercase tracking-widest"><?php echo count($alertas); ?></span>
        </div>
        <div class="space-y-3">
            <?php foreach ($alertas as $alerta): ?>
            <div class="flex items-center justify-between p-4 rounded-2xl border <?php echo $alerta['estatus'] === 'rechazado' ? 'bg-red-50/50 border-red-100' : 'bg-gray-50/50 border-gray-100'; ?> hover:shadow-md transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl <?php echo $alerta['estatus'] === 'rechazado' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-400'; ?> flex items-center justify-center font-black text-sm">
                        <?php echo substr($alerta['nombre'], 0, 1) . substr($alerta['apellidos'], 0, 1); ?>
                    </div>
                    <div>
                        <div class="font-black text-sm text-qroo-slate"><?php echo htmlspecialchars($alerta['nombre'] . ' ' . $alerta['apellidos']); ?></div>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="inline-flex items-center gap-1 text-[8px] font-black uppercase tracking-wider <?php echo $alerta['estatus'] === 'rechazado' ? 'text-red-500' : 'text-gray-400'; ?>">
                                <span class="text-[6px]">&#9679;</span>
                                <?php echo $alerta['estatus'] === 'rechazado' ? 'Rechazado' : 'Pendiente'; ?>
                            </span>
                            <?php if (!empty($alerta['status_comentarios'])): ?>
                                <span class="text-[8px] font-bold text-red-400">— <?php echo htmlspecialchars($alerta['status_comentarios']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <a href="../common/register_form.php?type=deportista&id=<?php echo $alerta['id']; ?>" 
                   class="btn btn-sm bg-white border border-gray-200 hover:border-qroo-maroon hover:bg-qroo-maroon hover:text-white text-qroo-maroon rounded-xl font-black text-[9px] uppercase tracking-wider transition-all">
                    Corregir
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Action Banner -->
    <div class="stat-card-maroon p-10 rounded-[2.5rem] shadow-premium text-white mb-12 relative overflow-hidden group">
        <div class="absolute right-0 top-0 opacity-10 -rotate-12 translate-x-12 -translate-y-8 group-hover:scale-110 transition-transform duration-1000">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-80 w-80" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
        </div>
        <div class="relative z-10 lg:w-2/3">
            <h2 class="text-3xl font-black mb-4 tracking-tight">Expediente Digital 2025</h2>
            <p class="text-gray-200 text-sm leading-relaxed mb-8 opacity-90">Manten al dia la documentacion institucional (INE, CURP, RFC) de tus atletas para asegurar su participacion oficial en las competencias municipales.</p>
            <div class="flex flex-wrap gap-4">
                <a href="<?php echo BASE_URL; ?>/modules/common/my_profile.php" class="btn btn-premium bg-white text-qroo-maroon border-none font-black h-14 px-8 rounded-2xl shadow-xl hover:scale-105 transition-transform">MI PERFIL</a>
                <a href="<?php echo BASE_URL; ?>/modules/common/validate_curp.php?type=deportista" class="btn btn-premium bg-qroo-gold text-white border-none font-black h-14 px-8 rounded-2xl shadow-xl hover:scale-105 transition-transform">NUEVO DEPORTISTA</a>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <div class="lg:col-span-1 stat-card-gold rounded-[2.5rem] p-10 shadow-premium text-white flex flex-col justify-between group hover:shadow-premium-hover transition-all duration-500">
            <div>
                <div class="text-[10px] font-black uppercase tracking-[0.2em] opacity-80 mb-6">Mi Delegacion</div>
                <div class="text-7xl font-black mb-2 tracking-tighter"><?php echo $counts['total']; ?></div>
                <div class="text-xs opacity-70 font-bold uppercase tracking-widest">Atletas Registrados</div>
            </div>
            <div class="mt-10 pt-8 border-t border-white/10">
                <a href="<?php echo BASE_URL; ?>/modules/entrenadores/mis_deportistas.php" class="flex items-center justify-between group/link">
                    <span class="text-sm font-black">Ver todos mis atletas</span>
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center group-hover/link:bg-white group-hover/link:text-qroo-gold transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7" /></svg>
                    </div>
                </a>
            </div>
        </div>

        <div class="lg:col-span-2 glass-card rounded-[2.5rem] p-10 shadow-premium border border-white/60">
             <div class="flex justify-between items-center mb-10">
                 <div class="flex items-center gap-3">
                    <div class="w-2 h-8 rounded-full bg-qroo-gold"></div>
                    <h2 class="text-xl font-black text-qroo-slate tracking-tight">Acciones Rapidas</h2>
                 </div>
                 <span class="text-[9px] bg-qroo-maroon text-white font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-lg">REMUDE</span>
             </div>
             
             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <a href="<?php echo BASE_URL; ?>/modules/common/validate_curp.php?type=deportista" class="p-6 rounded-[2rem] bg-qroo-maroon/5 border border-qroo-maroon/20 hover:border-qroo-maroon/50 hover:bg-qroo-maroon/10 transition-all duration-500 cursor-pointer group shadow-soft flex flex-col gap-4">
                     <div class="w-12 h-12 rounded-2xl bg-qroo-maroon/10 flex items-center justify-center text-qroo-maroon group-hover:scale-110 transition-transform">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                     </div>
                     <div>
                         <h3 class="font-black text-qroo-slate mb-1 group-hover:text-qroo-maroon transition-colors">Registrar Nuevo Deportista</h3>
                         <p class="text-xs text-gray-400 font-medium leading-relaxed">Inicia el proceso con la validacion de CURP.</p>
                     </div>
                 </a>

                 <a href="<?php echo BASE_URL; ?>/modules/entrenadores/mis_deportistas.php" class="p-6 rounded-[2rem] bg-white/40 border border-gray-100 hover:border-qroo-gold/50 transition-all duration-500 cursor-pointer group shadow-soft flex flex-col gap-4">
                     <div class="w-12 h-12 rounded-2xl bg-qroo-gold/10 flex items-center justify-center text-qroo-gold group-hover:scale-110 transition-transform">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                     </div>
                     <div>
                         <h3 class="font-black text-qroo-slate mb-1 group-hover:text-qroo-gold transition-colors">Ver Mi Delegacion</h3>
                         <p class="text-xs text-gray-400 font-medium leading-relaxed">Consulta el estado de expedientes de tus atletas.</p>
                     </div>
                 </a>
             </div>
        </div>
    </div>
    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 
  
  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_trainer.php'; ?>
  </div>
</div>

<style>
@keyframes pulse-slow {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}
.animate-pulse-slow { animation: pulse-slow 3s ease-in-out infinite; }
</style>
