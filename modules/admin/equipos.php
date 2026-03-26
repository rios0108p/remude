<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'create') {
            $stmt = $pdo->prepare("INSERT INTO equipos (nombre, disciplina_id, categoria_id, entrenador_id, periodo_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['nombre'], $_POST['disciplina_id'], $_POST['categoria_id'], $_POST['entrenador_id'], $_POST['periodo_id']]);
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM equipos WHERE id = ?");
            $stmt->execute([$_POST['id']]);
        }
        echo "<script>window.location.href='equipos.php';</script>";
        exit;
    }
}

// Fetch Data
$equipos = $pdo->query("
    SELECT eq.*, dis.nombre as disciplina, cat.nombre as categoria, 
           ent.nombre as ent_nombre, ent.apellidos as ent_apellidos,
           per.nombre as periodo
    FROM equipos eq 
    LEFT JOIN disciplinas dis ON eq.disciplina_id = dis.id
    LEFT JOIN categorias cat ON eq.categoria_id = cat.id
    LEFT JOIN entrenadores ent ON eq.entrenador_id = ent.id
    LEFT JOIN periodos per ON eq.periodo_id = per.id
    ORDER BY eq.fecha_creacion DESC
")->fetchAll();

$disciplinas = $pdo->query("SELECT * FROM disciplinas ORDER BY nombre ASC")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
$entrenadores = $pdo->query("SELECT id, nombre, apellidos FROM entrenadores ORDER BY apellidos ASC")->fetchAll();
$periodos = $pdo->query("SELECT * FROM periodos WHERE activo = 1 ORDER BY nombre DESC")->fetchAll();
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
                <span class="text-qroo-gold">Ligas y Clubes</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Gestión de <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Equipos</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Administración de selecciones municipales y clubes deportivos oficiales.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
            <button onclick="add_team_modal.showModal()" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white shadow-xl h-14 px-8 rounded-2xl font-black uppercase tracking-widest hover:scale-105 transition-transform group">
                <span class="bg-white/20 p-1 rounded-lg mr-2 group-hover:bg-white/30 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                </span>
                Nuevo Equipo
            </button>
        </div>
    </div>

    <!-- Stats & Filters -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stats Card -->
        <div class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium flex items-center gap-5 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-qroo-maroon/5 rounded-bl-[4rem] transition-all group-hover:bg-qroo-maroon/10"></div>
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark text-white flex items-center justify-center shadow-lg relative z-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
            <div>
                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Equipos Activos</p>
                <p class="text-3xl font-black text-qroo-slate leading-none"><?php echo count($equipos); ?></p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="lg:col-span-3 glass-card p-4 rounded-[2rem] border border-white/60 shadow-premium flex flex-col md:flex-row items-center gap-4">
            <div class="relative w-full flex-1 group">
                <input type="text" id="teamSearch" placeholder="Buscar equipo, disciplina o entrenador..." 
                       class="input input-lg w-full pl-14 bg-white/60 border-0 shadow-inner rounded-2xl text-sm font-bold text-qroo-slate placeholder:text-gray-300 focus:ring-2 focus:ring-qroo-maroon/20 focus:bg-white transition-all transform group-hover:scale-[1.005]" />
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-qroo-maroon/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </div>
            
             <a href="export_census.php?type=equipos&format=csv" class="btn btn-ghost h-12 px-6 rounded-2xl text-gray-400 hover:text-green-600 hover:bg-green-50 font-bold uppercase tracking-wider text-[10px] gap-2 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Exportar Excel
            </a>
        </div>
    </div>

    <!-- Premium Table Wrapper -->
    <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium overflow-hidden relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-qroo-maroon/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        
        <div class="overflow-x-auto custom-scrollbar">
            <table class="table w-full">
                <thead>
                    <tr class="border-b border-gray-100 bg-white/50 backdrop-blur-md">
                        <th class="py-6 pl-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Datos del Equipo</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Detalles Técnicos</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Responsable</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 text-center">Periodo</th>
                        <th class="py-6 pr-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white/30">
                    <?php if (empty($equipos)): ?>
                         <tr>
                            <td colspan="5" class="py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-qroo-maroon mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    <p class="text-sm font-black uppercase tracking-widest">No hay equipos registrados</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipos as $eq): ?>
                        <tr class="group hover:bg-white/60 transition-all duration-300 border-b border-gray-100/50 last:border-0">
                            <!-- Team Name -->
                            <td class="pl-10 py-5">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 flex items-center justify-center text-qroo-maroon shadow-sm group-hover:scale-105 group-hover:shadow-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <span class="font-black text-lg text-qroo-slate group-hover:text-qroo-maroon transition-colors tracking-tight"><?php echo htmlspecialchars($eq['nombre']); ?></span>
                                </div>
                            </td>
                            
                            <!-- Discipline/Category -->
                            <td class="py-5">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-black text-qroo-maroon uppercase tracking-wider"><?php echo htmlspecialchars($eq['disciplina']); ?></span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 text-[9px] font-bold uppercase tracking-wider w-fit">
                                        <?php echo htmlspecialchars($eq['categoria']); ?>
                                    </span>
                                </div>
                            </td>

                            <!-- Coach -->
                            <td class="py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-qroo-gold/20 text-qroo-gold flex items-center justify-center text-[10px] font-black border border-qroo-gold/30">
                                        <?php echo substr($eq['ent_nombre'] ?? 'T', 0, 1) . substr($eq['ent_apellidos'] ?? 'E', 0, 1); ?>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-qroo-slate"><?php echo htmlspecialchars(($eq['ent_nombre'] ?? 'N/A') . ' ' . ($eq['ent_apellidos'] ?? '')); ?></span>
                                        <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Entrenador</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Period -->
                            <td class="py-5 text-center">
                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 border border-blue-100 text-[9px] font-black uppercase tracking-widest shadow-sm">
                                    <?php echo htmlspecialchars($eq['periodo']); ?>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="pr-10 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <div class="tooltip tooltip-left" data-tip="Gestionar Atletas">
                                        <a href="deportistas.php?equipo_id=<?php echo $eq['id']; ?>" 
                                           class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-qroo-maroon hover:border-qroo-maroon hover:bg-qroo-maroon/5 shadow-sm transition-all group/btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                        </a>
                                    </div>
                                    
                                    <div class="tooltip tooltip-left" data-tip="Eliminar Equipo">
                                        <form method="POST" onsubmit="return confirm('¿Eliminar equipo municipal?')" class="inline">
                                            <input type="hidden" name="id" value="<?php echo $eq['id']; ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50 shadow-sm transition-all group/btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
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
    <?php include __DIR__ . '/../../includes/sidebar_admin.php'; ?>
  </div>
</div>

<!-- Premium Modal Create Team -->
<dialog id="add_team_modal" class="modal modal-bottom sm:modal-middle">
  <div class="modal-box rounded-[3rem] border border-white/60 bg-white/95 backdrop-blur-2xl p-10 shadow-2xl relative overflow-hidden max-w-2xl">
    <!-- Decorative background -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-qroo-maroon/10 to-qroo-gold/10 rounded-full -translate-y-1/2 translate-x-1/3"></div>
    
    <div class="relative z-10">
        <div class="flex items-center gap-5 mb-8">
            <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark flex items-center justify-center text-white shadow-lg shadow-qroo-maroon/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            </div>
            <div>
                <h3 class="font-black text-3xl text-qroo-slate tracking-tight">Registro de Equipo</h3>
                <p class="text-sm font-bold text-gray-400">Crear nueva selección o club municipal</p>
            </div>
        </div>

        <form method="POST" class="space-y-6">
            <input type="hidden" name="action" value="create">
            
            <div class="form-control group">
                <label class="label pl-2"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Nombre Oficial del Equipo</span></label>
                <div class="relative">
                    <input type="text" name="nombre" placeholder="Ej: Selección de Béisbol Bacalar" class="input input-lg w-full pl-6 bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon focus:ring-4 focus:ring-qroo-maroon/10 font-bold text-qroo-slate transition-all placeholder:font-normal placeholder:text-gray-300" required />
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-control group">
                    <label class="label pl-2"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Disciplina</span></label>
                    <select name="disciplina_id" class="select select-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required>
                        <option disabled selected>Seleccione deporte...</option>
                        <?php foreach ($disciplinas as $d): ?>
                            <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-control group">
                    <label class="label pl-2"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Categoría</span></label>
                    <select name="categoria_id" class="select select-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required>
                        <option disabled selected>Seleccione categoría...</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-control group">
                    <label class="label pl-2"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Entrenador Responsable</span></label>
                    <select name="entrenador_id" class="select select-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required>
                        <option disabled selected>Seleccione técnico...</option>
                        <?php foreach ($entrenadores as $e): ?>
                            <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['nombre'] . ' ' . $e['apellidos']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-control group">
                    <label class="label pl-2"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Periodo Vigente</span></label>
                    <select name="periodo_id" class="select select-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required>
                        <?php foreach ($periodos as $p): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="modal-action pt-8 flex gap-4">
                <form method="dialog" class="flex-1">
                    <button class="btn btn-ghost h-14 w-full rounded-2xl font-bold text-gray-400 hover:text-qroo-slate hover:bg-gray-100 uppercase tracking-widest text-xs">Cancelar</button>
                </form>
                <button type="submit" class="btn btn-premium flex-[2] bg-qroo-maroon text-white border-none h-14 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-qroo-maroon/20 hover:scale-[1.02] transition-transform">
                    Registrar Equipo
                </button>
            </div>
        </form>
    </div>
  </div>
  <form method="dialog" class="modal-backdrop bg-slate-900/40 backdrop-blur-sm">
    <button>close</button>
  </form>
</dialog>

<script>
    const teamSearch = document.getElementById('teamSearch');
    teamSearch.addEventListener('keyup', () => {
        const term = teamSearch.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
</script>
