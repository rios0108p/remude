<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrenador') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Get Trainer ID from User ID
$stmt = $pdo->prepare("SELECT id FROM entrenadores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$trainer_id = $stmt->fetchColumn();

// Fetch Athletes
$deportistas = [];
if ($trainer_id) {
    $stmt = $pdo->prepare("
        SELECT d.*, dis.nombre as disciplina 
        FROM deportistas d 
        LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
        WHERE d.entrenador_id = ? 
        ORDER BY d.apellidos ASC
    ");
    $stmt->execute([$trainer_id]);
    $deportistas = $stmt->fetchAll();
}

// Count by status
$counts = ['total' => 0, 'pendiente' => 0, 'revision' => 0, 'validado' => 0, 'rechazado' => 0];
foreach ($deportistas as $d) {
    $counts['total']++;
    $st = $d['estatus'] ?? 'pendiente';
    if (isset($counts[$st])) $counts[$st]++;
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen bg-institutional">
    <main class="flex-grow p-4 lg:p-10 animate-fade-in-up">
    
    <!-- Standardized Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-3 py-1 bg-white/50 backdrop-blur-sm rounded-lg border border-white/60 shadow-sm hover:shadow-md">Panel Tecnico</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">Mi Delegacion</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Deportistas <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">A Cargo</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Gestion y seguimiento de expedientes deportivos bajo su responsabilidad tecnica.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <?php renderNotificationBell($unread_notifs ?? [], $notif_count ?? 0); ?>
            <a href="<?php echo BASE_URL; ?>/modules/common/validate_curp.php?type=deportista" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white shadow-xl h-14 px-8 font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                Nuevo Atleta
            </a>
        </div>
    </div>

    <!-- Filters & Actions Bar -->
    <div class="glass-card p-4 rounded-[2rem] border border-white/60 shadow-premium mb-8 flex flex-col lg:flex-row justify-between items-center gap-6">
         <!-- Search Group -->
         <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">
             <div class="relative w-full md:w-96 group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-qroo-maroon/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <input type="text" id="searchInput" placeholder="Buscar por Nombre, CURP o Especialidad..." 
                       class="input input-lg w-full bg-white/60 border-0 shadow-inner rounded-2xl text-sm font-bold text-qroo-slate placeholder:text-gray-300 focus:ring-2 focus:ring-qroo-maroon/20 focus:bg-white transition-all"
                       style="padding-left: 2.75rem !important;" />
             </div>
             
             <!-- Status Filter Chips -->
             <div class="flex flex-wrap items-center gap-2" id="statusChips">
                 <button onclick="filterByStatus('')" data-status=""
                    class="chip-btn active inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 shadow-sm bg-qroo-slate text-white border-qroo-slate shadow-md">
                     Todos
                 </button>
                 <button onclick="filterByStatus('validado')" data-status="validado"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-emerald-600 border-emerald-100 hover:border-emerald-300">
                     <span class="text-[8px] text-emerald-500">&#9679;</span> Validados
                 </button>
                 <button onclick="filterByStatus('revision')" data-status="revision"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-amber-600 border-amber-100 hover:border-amber-300">
                     <span class="text-[8px] text-amber-500">&#9679;</span> En Revision
                 </button>
                 <button onclick="filterByStatus('pendiente')" data-status="pendiente"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-gray-400 border-gray-100 hover:border-gray-300">
                     <span class="text-[8px] text-gray-400">&#9679;</span> Pendientes
                 </button>
                 <button onclick="filterByStatus('rechazado')" data-status="rechazado"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-red-500 border-red-100 hover:border-red-300">
                     <span class="text-[8px] text-red-500">&#9679;</span> Rechazados
                 </button>
             </div>
         </div>

         <div class="flex items-center gap-4">
             <div class="px-6 py-3 bg-qroo-slate/5 rounded-2xl border border-black/5 flex items-center gap-3">
                 <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Delegacion</span>
                 <span class="text-xl font-black text-qroo-maroon"><?php echo $counts['total']; ?></span>
             </div>
         </div>
    </div>

    <!-- Table Container -->
    <div class="table-container-premium">
        <div class="glass-card rounded-[2.5rem] overflow-hidden border border-white/60 shadow-premium bg-white/40">
            <table class="table table-premium w-full">
                <thead>
                    <tr>
                        <th class="bg-gray-50/50 py-6 px-8">Deportista</th>
                        <th class="bg-gray-50/50 py-6 px-6">Identidad</th>
                        <th class="bg-gray-50/50 py-6 px-6">Disciplina</th>
                        <th class="bg-gray-50/50 py-6 px-6 text-center">Estado Expediente</th>
                        <th class="bg-gray-50/50 py-6 px-6 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (empty($deportistas)): ?>
                        <tr>
                            <td colspan="5" class="py-32">
                                <div class="flex flex-col items-center justify-center text-center opacity-30">
                                    <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </div>
                                    <p class="text-xl font-black uppercase tracking-widest text-qroo-slate">Sin Atletas Asignados</p>
                                    <p class="text-xs font-bold mt-1">Comience agregando un nuevo atleta a su delegacion.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deportistas as $d): ?>
                        <?php 
                        $status = $d['estatus'] ?? 'pendiente';
                        $badge_class = '';
                        $status_text = '';
                        $dot_color = '';
                        switch($status) {
                            case 'validado':  $badge_class = 'bg-emerald-50 text-emerald-700 border-emerald-200'; $status_text = 'Verificado'; $dot_color = 'text-emerald-500'; break;
                            case 'revision':  $badge_class = 'bg-amber-50 text-amber-700 border-amber-200'; $status_text = 'En Revision'; $dot_color = 'text-amber-500'; break;
                            case 'rechazado': $badge_class = 'bg-red-50 text-red-700 border-red-200'; $status_text = 'Rechazado'; $dot_color = 'text-red-500'; break;
                            default:          $badge_class = 'bg-gray-50 text-gray-500 border-gray-200'; $status_text = 'Pendiente'; $dot_color = 'text-gray-400';
                        }
                        $isLocked = in_array($status, ['revision', 'validado']);
                        $canSendToReview = in_array($status, ['pendiente', 'rechazado']);
                        ?>
                        <tr class="hover:bg-white/60 transition-all duration-300 group deportista-row" 
                            data-name="<?php echo strtolower(htmlspecialchars($d['nombre'] . ' ' . $d['apellidos'])); ?>"
                            data-curp="<?php echo strtolower(htmlspecialchars($d['curp'])); ?>"
                            data-status="<?php echo $status; ?>">
                            <td class="py-6 px-8">
                                <div class="flex items-center gap-5">
                                    <div class="avatar placeholder">
                                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-qroo-slate to-qroo-slate-dark text-white shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 overflow-hidden">
                                            <?php if (!empty($d['foto_perfil'])): ?>
                                                <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo htmlspecialchars($d['foto_perfil']); ?>" class="w-full h-full object-cover" />
                                            <?php else: ?>
                                                <span class="text-lg font-black uppercase tracking-tighter">
                                                    <?php echo substr($d['nombre'], 0, 1) . substr($d['apellidos'], 0, 1); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-base font-black text-qroo-slate group-hover:text-qroo-maroon transition-colors"><?php echo htmlspecialchars($d['nombre'] . ' ' . $d['apellidos']); ?></div>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[9px] font-black uppercase tracking-[0.2em] px-2 py-0.5 bg-qroo-slate/5 rounded-md text-gray-400">Atleta Municipal</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 px-6">
                                <div class="flex flex-col gap-1">
                                    <div class="font-mono text-[10px] font-black text-qroo-slate bg-qroo-slate/5 px-3 py-1 rounded-lg border border-black/5 w-fit uppercase tracking-wider">
                                        <?php echo htmlspecialchars($d['curp']); ?>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 px-6">
                                <span class="badge badge-lg bg-qroo-gold/10 text-qroo-gold border-qroo-gold/20 font-black text-[9px] px-4 py-4 uppercase tracking-[0.1em] rounded-xl ring-4 ring-qroo-gold/5">
                                    <?php echo htmlspecialchars($d['disciplina'] ?? 'Sin asignar'); ?>
                                </span>
                            </td>
                            <td class="py-6 px-6 text-center">
                                <div class="flex flex-col gap-2 items-center">
                                    <span class="inline-flex items-center gap-1.5 border-2 <?php echo $badge_class; ?> text-[9px] font-black px-4 py-2 rounded-full uppercase tracking-wider shadow-sm">
                                        <span class="text-[8px] <?php echo $dot_color; ?>">&#9679;</span>
                                        <?php echo $status_text; ?>
                                    </span>
                                    <?php if ($canSendToReview): ?>
                                        <button onclick="enviarRevision(<?php echo $d['id']; ?>, '<?php echo htmlspecialchars($d['nombre'] . ' ' . $d['apellidos']); ?>')" 
                                                class="text-[8px] font-black uppercase tracking-widest text-qroo-maroon bg-qroo-maroon/10 hover:bg-qroo-maroon hover:text-white px-3 py-1 rounded-full transition-all border border-qroo-maroon/20">
                                            Enviar a Revision
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($status === 'rechazado' && !empty($d['status_comentarios'])): ?>
                                        <div class="text-[8px] font-bold text-red-500 max-w-[200px] truncate" title="<?php echo htmlspecialchars($d['status_comentarios']); ?>">
                                            Motivo: <?php echo htmlspecialchars($d['status_comentarios']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-6 px-6 text-right">
                                <div class="flex flex-nowrap justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <a href="<?php echo BASE_URL; ?>/modules/common/my_profile.php?type=deportista&id=<?php echo $d['id']; ?>" 
                                       class="btn btn-square btn-md bg-white border-2 border-gray-100 hover:border-blue-500 hover:bg-blue-500 hover:text-white text-gray-400 shadow-sm rounded-2xl transition-all duration-300"
                                       title="Ver Ficha Completa (Foto y Datos)">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/modules/common/upload_docs.php?type=deportista&id=<?php echo $d['id']; ?>" 
                                       class="btn btn-square btn-md bg-white border-2 border-gray-100 hover:border-qroo-maroon hover:bg-qroo-maroon hover:text-white text-qroo-maroon shadow-sm rounded-2xl transition-all duration-300"
                                       title="Gestionar Expediente (PDF)">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </a>
                                    <?php if (!$isLocked): ?>
                                    <a href="../common/register_form.php?type=deportista&id=<?php echo $d['id']; ?>" 
                                       class="btn btn-square btn-md bg-white border-2 border-gray-100 hover:border-qroo-gold hover:bg-qroo-gold hover:text-white text-gray-400 shadow-sm rounded-2xl transition-all duration-300"
                                       title="Editar Datos Generales">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <?php else: ?>
                                    <div class="btn btn-square btn-md bg-gray-100 border-2 border-gray-100 text-gray-300 shadow-sm rounded-2xl cursor-not-allowed" title="Bloqueado - En revision o validado">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                    </div>
                                    <?php endif; ?>
                                    <a href="<?php echo BASE_URL; ?>/modules/common/generate_gafete.php?type=deportista&id=<?php echo $d['id']; ?>" target="_blank"
                                       class="btn btn-square btn-md bg-white border-2 border-gray-100 hover:border-qroo-maroon hover:bg-qroo-maroon hover:text-white text-qroo-maroon shadow-sm rounded-2xl transition-all duration-300"
                                       title="Generar Gafete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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

<!-- Modal de confirmacion para enviar a revision -->
<div id="revisionModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 transform transition-all">
        <div class="w-16 h-16 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 mb-6 mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
        </div>
        <h3 class="text-2xl font-black text-qroo-slate mb-2 text-center">Enviar a Revision</h3>
        <p class="text-sm text-gray-500 mb-2 text-center">Estas a punto de enviar el expediente de:</p>
        <p id="revisionNombre" class="text-lg font-black text-qroo-maroon text-center mb-4"></p>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-6">
            <p class="text-xs font-bold text-amber-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Una vez enviado, no podras editar la informacion del deportista hasta que el administrador lo revise. Asegurate de que todos los datos y documentos esten completos.
            </p>
        </div>
        <div class="flex gap-3">
            <button onclick="cancelarRevision()" class="btn btn-ghost flex-1 rounded-2xl font-bold uppercase tracking-wider text-xs">
                Cancelar
            </button>
            <button onclick="confirmarRevision()" class="btn bg-qroo-maroon hover:bg-qroo-maroon-dark text-white flex-1 rounded-2xl font-bold uppercase tracking-wider text-xs">
                Confirmar Envio
            </button>
        </div>
    </div>
</div>

<script>
let currentFilter = '';
let pendingRevisionId = null;

const searchInput = document.getElementById('searchInput');

function applyFilters() {
    const term = searchInput.value.toLowerCase();
    const rows = document.querySelectorAll('.deportista-row');
    
    rows.forEach(row => {
        const name = row.dataset.name || '';
        const curp = row.dataset.curp || '';
        const status = row.dataset.status || '';
        
        const matchesSearch = name.includes(term) || curp.includes(term);
        const matchesStatus = currentFilter === '' || status === currentFilter;
        
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}

function filterByStatus(status) {
    currentFilter = status;
    
    // Update chip styles
    document.querySelectorAll('.chip-btn').forEach(btn => {
        const btnStatus = btn.dataset.status;
        // Reset all
        btn.className = btn.className
            .replace(/bg-qroo-slate text-white border-qroo-slate shadow-md/g, 'bg-white/60 text-gray-500 border-gray-100')
            .replace(/bg-emerald-500 text-white border-emerald-500 shadow-md/g, 'bg-white/60 text-emerald-600 border-emerald-100')
            .replace(/bg-amber-500 text-white border-amber-500 shadow-md/g, 'bg-white/60 text-amber-600 border-amber-100')
            .replace(/bg-gray-500 text-white border-gray-500 shadow-md/g, 'bg-white/60 text-gray-400 border-gray-100')
            .replace(/bg-red-500 text-white border-red-500 shadow-md/g, 'bg-white/60 text-red-500 border-red-100');
            
        if (btnStatus === status) {
            const colorMap = {
                '': 'bg-qroo-slate text-white border-qroo-slate', 
                'validado': 'bg-emerald-500 text-white border-emerald-500', 
                'revision': 'bg-amber-500 text-white border-amber-500', 
                'pendiente': 'bg-gray-500 text-white border-gray-500', 
                'rechazado': 'bg-red-500 text-white border-red-500'
            };
            btn.classList.add(...(colorMap[btnStatus] || colorMap['']).split(' '), 'shadow-md');
            btn.classList.remove('bg-white/60', 'text-gray-500', 'border-gray-100', 'text-emerald-600', 'border-emerald-100', 'text-amber-600', 'border-amber-100', 'text-gray-400', 'text-red-500', 'border-red-100');
        }
    });
    
    applyFilters();
}

searchInput.addEventListener('input', applyFilters);

// Enviar a revision logic
function enviarRevision(id, nombre) {
    pendingRevisionId = id;
    document.getElementById('revisionNombre').textContent = nombre;
    document.getElementById('revisionModal').classList.remove('hidden');
}

function cancelarRevision() {
    document.getElementById('revisionModal').classList.add('hidden');
    pendingRevisionId = null;
}

function confirmarRevision() {
    if (!pendingRevisionId) return;
    
    const formData = new FormData();
    formData.append('deportista_id', pendingRevisionId);
    
    fetch('enviar_revision.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Ocurrio un error al enviar');
    });
    
    document.getElementById('revisionModal').classList.add('hidden');
}
</script>
