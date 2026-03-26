<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

require_once __DIR__ . '/../../includes/header.php';

// --- DATA FETCHING ---
$count_entrenadores = $pdo->query("SELECT COUNT(*) FROM entrenadores")->fetchColumn();
$count_deportistas = $pdo->query("SELECT COUNT(*) FROM deportistas")->fetchColumn();
$count_equipos = $pdo->query("SELECT COUNT(*) FROM equipos")->fetchColumn();

$pending_ent = $pdo->query("SELECT COUNT(*) FROM entrenadores WHERE estatus IN ('revision', 'pendiente')")->fetchColumn();
$pending_dep = $pdo->query("SELECT COUNT(*) FROM deportistas WHERE estatus IN ('revision', 'pendiente')")->fetchColumn();
$total_pending = $pending_ent + $pending_dep;

$stmtDis = $pdo->query("SELECT d.nombre as label, COUNT(dep.id) as total 
                        FROM disciplinas d 
                        LEFT JOIN deportistas dep ON d.id = dep.disciplina_id 
                        GROUP BY d.id 
                        HAVING total > 0 
                        ORDER BY total DESC LIMIT 5");
$dataDis = $stmtDis->fetchAll(PDO::FETCH_ASSOC);

$stmtGen = $pdo->query("SELECT genero as label, COUNT(*) as total FROM deportistas GROUP BY genero");
$dataGen = $stmtGen->fetchAll(PDO::FETCH_ASSOC);

$stmtStat = $pdo->query("SELECT estatus as label, COUNT(*) as total FROM deportistas GROUP BY estatus");
$dataStat = $stmtStat->fetchAll(PDO::FETCH_ASSOC);

$stmtLogs = $pdo->query("SELECT a.*, u.email as admin_email 
                        FROM audit_logs a 
                        JOIN users u ON a.admin_id = u.id 
                        ORDER BY a.created_at DESC LIMIT 10");
$logs = $stmtLogs->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen bg-institutional">
    <main class="flex-grow bg-institutional p-6 lg:p-10 animate-fade-in-up">
        
        <!-- HEADER SECTION -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
            <div>
                <p class="text-[11px] font-black text-qroo-gold uppercase tracking-[0.2em] mb-2">
                    <?php 
                    setlocale(LC_TIME, 'es_ES.UTF-8', 'spanish'); 
                    echo ucfirst(strftime('%A, %d de %B de %Y')); 
                    ?>
                </p>
                <h1 class="text-4xl md:text-5xl font-black text-qroo-slate tracking-tight">
                    Hola, <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Administrador'); ?></span>
                </h1>
                <p class="text-sm text-gray-400 font-medium mt-2 max-w-lg">
                    Bienvenido al panel de control municipal. Aquí tienes un resumen de la actividad deportiva reciente.
                </p>
            </div>
            <div class="flex items-center gap-4">
                <?php renderNotificationBell($unread_notifs ?? [], $notif_count ?? 0); ?>
                <div class="text-right hidden md:block">
                    <div class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Estado del Sistema</div>
                    <div class="flex items-center justify-end gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-xs font-bold text-qroo-slate">En Línea</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- LEFT COLUMN: KPIs & CHARTS (3/4 width) -->
            <div class="lg:col-span-3 space-y-8">
                
                <!-- KPI GRID -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- KPI 1: Total Athletes -->
                    <a href="<?php echo BASE_URL; ?>/modules/admin/deportistas.php" class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium group hover:shadow-premium-hover transition-all duration-300 relative overflow-hidden hover:-translate-y-1 block">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-qroo-maroon/5 rounded-full -translate-y-16 translate-x-16 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-qroo-maroon/10 flex items-center justify-center text-qroo-maroon group-hover:bg-qroo-maroon group-hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                </div>
                                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Deportistas</h3>
                            </div>
                            <div class="flex items-end justify-between">
                                <span class="text-4xl font-black text-qroo-slate tracking-tighter"><?php echo $count_deportistas; ?></span>
                                <span class="text-[9px] font-black text-qroo-maroon uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Ver listado →</span>
                            </div>
                        </div>
                    </a>

                    <!-- KPI 2: Total Trainers -->
                    <a href="<?php echo BASE_URL; ?>/modules/admin/entrenadores.php" class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium group hover:shadow-premium-hover transition-all duration-300 relative overflow-hidden hover:-translate-y-1 block">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-full -translate-y-16 translate-x-16 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                </div>
                                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Entrenadores</h3>
                            </div>
                            <div class="flex items-end justify-between">
                                <span class="text-4xl font-black text-qroo-slate tracking-tighter"><?php echo $count_entrenadores; ?></span>
                                <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Ver listado →</span>
                            </div>
                        </div>
                    </a>

                    <!-- KPI 3: Pending Tasks -->
                    <a href="<?php echo BASE_URL; ?>/modules/admin/deportistas.php?status=pendiente" class="bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark text-white p-6 rounded-[2rem] shadow-premium group hover:shadow-premium-hover hover:scale-[1.02] transition-all duration-300 relative overflow-hidden block hover:-translate-y-1">
                        <div class="absolute -bottom-4 -right-4 text-white opacity-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <h3 class="text-[10px] font-black text-white/70 uppercase tracking-widest">Pendientes</h3>
                            </div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <span class="text-4xl font-black text-white tracking-tighter"><?php echo $total_pending; ?></span>
                                    <p class="text-[9px] font-bold text-white/60 uppercase mt-1">Registros por revisar</p>
                                </div>
                                <?php if($total_pending > 0): ?>
                                <span class="flex h-3 w-3">
                                  <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-qroo-gold opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-3 w-3 bg-qroo-gold"></span>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- CHARTS ROW -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Disciplines Chart -->
                    <div class="glass-card p-8 rounded-[2.5rem] border border-white/60 shadow-premium">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xs font-black text-qroo-slate uppercase tracking-widest">Top Disciplinas</h3>
                            <div class="tooltip tooltip-left" data-tip="Disciplinas con mayor número de atletas">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </div>
                        <div class="h-64">
                            <canvas id="disciplineChart"></canvas>
                        </div>
                    </div>

                    <!-- Secondary Charts Stack -->
                    <div class="grid grid-cols-1 gap-6">
                         <div class="glass-card p-6 rounded-[2.5rem] border border-white/60 shadow-premium flex flex-col justify-center">
                            <div class="flex items-center gap-4">
                                <div class="h-24 w-24 flex-shrink-0">
                                    <canvas id="genderChart"></canvas>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-qroo-slate uppercase tracking-widest mb-1">Distribución de Género</h3>
                                    <p class="text-[10px] text-gray-400 font-bold leading-tight">Proporción de atletas Femenino vs Masculino.</p>
                                </div>
                            </div>
                         </div>

                         <div class="glass-card p-6 rounded-[2.5rem] border border-white/60 shadow-premium flex flex-col justify-center">
                             <div class="flex items-center gap-4">
                                <div class="h-24 w-24 flex-shrink-0">
                                    <canvas id="statusChart"></canvas>
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-qroo-slate uppercase tracking-widest mb-1">Estatus del Padrón</h3>
                                    <p class="text-[10px] text-gray-400 font-bold leading-tight">Registros validados vs pendientes.</p>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: ACTIVITY & WIDGETS (1/4 width) -->
            <div class="space-y-8">
                
                <!-- Quick Access / Widgets -->
                <div class="space-y-4">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Accesos Rápidos</h3>
                    
                    <a href="<?php echo BASE_URL; ?>/modules/admin/repositorio.php" class="block group">
                        <div class="glass-card p-4 rounded-3xl border border-white/60 hover:border-qroo-gold/50 transition-all duration-300 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-qroo-slate text-white flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                            </div>
                            <div>
                                <h4 class="font-black text-xs text-qroo-slate">Repositorio</h4>
                                <p class="text-[9px] font-bold text-gray-400 mt-0.5">Gestión de Archivos</p>
                            </div>
                        </div>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/modules/admin/equipos.php" class="block group">
                        <div class="glass-card p-4 rounded-3xl border border-white/60 hover:border-qroo-gold/50 transition-all duration-300 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-gray-100 text-qroo-maroon flex items-center justify-center shrink-0 shadow-soft group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-black text-xs text-qroo-slate">Clubes y Equipos</h4>
                                <p class="text-[9px] font-bold text-gray-400 mt-0.5"><?php echo $count_equipos; ?> Registrados</p>
                            </div>
                        </div>
                    </a>

                    <button onclick="global_help_modal.showModal()" class="w-full text-left group">
                        <div class="glass-card p-4 rounded-3xl border border-white/60 hover:bg-white transition-all duration-300 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-qroo-gold/10 text-qroo-gold flex items-center justify-center shrink-0 group-hover:bg-qroo-gold group-hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-black text-xs text-qroo-slate">Ayuda y Guía</h4>
                                <p class="text-[9px] font-bold text-gray-400 mt-0.5">Lógica del Sistema</p>
                            </div>
                        </div>
                    </button>
                </div>

                <!-- Recent Activity Feed -->
                <div class="glass-card p-6 rounded-[2.5rem] border border-white/60 shadow-premium">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-2">
                             <div class="w-1.5 h-6 rounded-full bg-qroo-maroon"></div>
                             <h3 class="text-xs font-black text-qroo-slate uppercase tracking-widest">Actividad</h3>
                        </div>
                        <span class="text-[9px] font-bold text-gray-300 uppercase">Reciente</span>
                    </div>

                    <div class="space-y-6 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-px before:bg-gray-100">
                         <?php foreach(array_slice($logs, 0, 5) as $l): ?>
                         <div class="relative pl-8 group">
                             <div class="absolute left-1.5 top-1.5 w-3 h-3 bg-white border-2 border-qroo-gold rounded-full z-10 group-hover:scale-125 transition-transform"></div>
                             <div class="text-[10px] font-black text-qroo-slate uppercase tracking-tight leading-snug">
                                 <?php echo htmlspecialchars($l['details']); ?>
                             </div>
                             <div class="flex items-center justify-between mt-1">
                                 <span class="text-[9px] text-gray-400 font-bold"><?php echo explode('@', $l['admin_email'])[0]; ?></span>
                                 <span class="text-[8px] text-gray-300 font-mono"><?php echo date('d/m H:i', strtotime($l['created_at'])); ?></span>
                             </div>
                         </div>
                         <?php endforeach; ?>
                         <?php if(empty($logs)): ?>
                             <div class="text-center py-10 opacity-40 text-xs font-bold">Sin actividad registrada</div>
                         <?php endif; ?>
                    </div>
                    
                    <div class="mt-8 pt-4 border-t border-gray-100 text-center">
                        <a href="<?php echo BASE_URL; ?>/modules/admin/historial.php" class="text-[9px] font-black text-qroo-maroon uppercase tracking-widest hover:underline">Ver Historial Completo</a>
                    </div>
                </div>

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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#94a3b8';

// Discipline Chart
const ctxDis = document.getElementById('disciplineChart');
new Chart(ctxDis, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($dataDis, 'label')); ?>,
        datasets: [{
            label: 'Atletas',
            data: <?php echo json_encode(array_column($dataDis, 'total')); ?>,
            backgroundColor: '#60021c',
            borderRadius: 8,
            barThickness: 20
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { 
            y: { 
                beginAtZero: true, 
                grid: { display: true, color: 'rgba(0,0,0,0.02)' },
                border: { display: false }
            }, 
            x: { 
                grid: { display: false },
                ticks: { font: { size: 10, weight: 'bold' } }
            } 
        }
    }
});

// Gender Chart
const ctxGen = document.getElementById('genderChart');
new Chart(ctxGen, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($dataGen, 'label')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($dataGen, 'total')); ?>,
            backgroundColor: ['#60021c', '#b89c62', '#1e293b'],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        cutout: '75%'
    }
});

// Status Chart
const ctxStat = document.getElementById('statusChart');
new Chart(ctxStat, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($dataStat, 'label')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($dataStat, 'total')); ?>,
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#9ca3af'],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        cutout: '75%'
    }
});
</script>
</body>
</html>
