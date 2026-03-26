<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Fetch Trainers
try {
    // Pagination Logic
    $limit = 10;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;
    $statusFilter = $_GET['status'] ?? '';
    $search = $_GET['search'] ?? '';

    // 1. Count Total
    $countQuery = "SELECT COUNT(*) FROM entrenadores e";
    $whereConditions = [];
    $params = [];

    if (!empty($statusFilter)) {
        $whereConditions[] = "e.estatus = :status";
        $params[':status'] = $statusFilter;
    }
    if (!empty($search)) {
        $whereConditions[] = "(e.nombre LIKE :search OR e.apellidos LIKE :search OR e.curp LIKE :search)";
        $params[':search'] = "%$search%";
    }

    if (!empty($whereConditions)) {
        $countQuery .= " WHERE " . implode(" AND ", $whereConditions);
    }

    $stmtCount = $pdo->prepare($countQuery);
    foreach ($params as $key => $val) {
        $stmtCount->bindValue($key, $val);
    }
    $stmtCount->execute();
    $totalRecords = $stmtCount->fetchColumn();
    $totalPages = ceil($totalRecords / $limit);

    // 2. Fetch Data
    $query = "SELECT e.* FROM entrenadores e";
    
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $query .= " ORDER BY e.apellidos ASC LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $entrenadores = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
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
                <span class="text-qroo-gold">Gestión de Personal</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Padrón de <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Entrenadores</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Registro oficial de entrenadores, auxiliares y coordinadores.
            </p>
        </div>
        <div>
            <?php if(function_exists('renderNotificationBell')) renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>

    <!-- Filters & Actions Bar -->
    <div class="glass-card p-4 rounded-[2rem] border border-white/60 shadow-premium mb-8 flex flex-col lg:flex-row justify-between items-center gap-6">
         <!-- Search & Filter Group -->
         <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">
             <div class="relative w-full md:w-96">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-qroo-maroon/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <input type="text" id="searchInput" placeholder="Buscar por Nombre, CURP o Especialidad..." 
                       value="<?php echo htmlspecialchars($search); ?>"
                       class="input input-lg w-full bg-white/60 border-0 shadow-inner rounded-2xl text-sm font-bold text-qroo-slate placeholder:text-gray-300 focus:ring-2 focus:ring-qroo-maroon/20 focus:bg-white transition-all" 
                       style="padding-left: 2.75rem !important;"
                       oninput="debouncedSearch()" />
             </div>
             
             <!-- Status Filter Chips -->
             <div class="flex flex-wrap items-center gap-2">
                 <?php
                 $filters = [
                     '' => ['label' => 'Todos', 'icon' => '', 'color' => 'bg-qroo-slate text-white border-qroo-slate', 'inactive' => 'bg-white/60 text-gray-400 border-gray-100 hover:border-qroo-slate/30'],
                     'validado' => ['label' => 'Validados', 'icon' => '●', 'color' => 'bg-emerald-500 text-white border-emerald-500', 'inactive' => 'bg-white/60 text-emerald-600 border-emerald-100 hover:border-emerald-300'],
                     'revision' => ['label' => 'En Revisión', 'icon' => '●', 'color' => 'bg-amber-400 text-white border-amber-400', 'inactive' => 'bg-white/60 text-amber-600 border-amber-100 hover:border-amber-300'],
                     'pendiente' => ['label' => 'Pendientes', 'icon' => '●', 'color' => 'bg-gray-400 text-white border-gray-400', 'inactive' => 'bg-white/60 text-gray-400 border-gray-100 hover:border-gray-300'],
                     'rechazado' => ['label' => 'Rechazados', 'icon' => '●', 'color' => 'bg-red-500 text-white border-red-500', 'inactive' => 'bg-white/60 text-red-500 border-red-100 hover:border-red-300'],
                 ];
                 foreach ($filters as $val => $f):
                     $isActive = $statusFilter === $val;
                 ?>
                 <a href="?status=<?php echo $val; ?>&search=<?php echo urlencode($search); ?>"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 shadow-sm <?php echo $isActive ? $f['color'] . ' shadow-md scale-105' : $f['inactive']; ?>">
                     <?php if (!empty($f['icon']) && !$isActive): ?>
                         <span class="text-[8px] <?php echo match($val) { 'validado' => 'text-emerald-500', 'revision' => 'text-amber-500', 'pendiente' => 'text-gray-400', 'rechazado' => 'text-red-500', default => '' }; ?>">●</span>
                     <?php endif; ?>
                     <?php echo $f['label']; ?>
                 </a>
                 <?php endforeach; ?>
             </div>
         </div>

         <!-- Counter Badge -->
         <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
             <div class="hidden lg:flex flex-col items-end px-4">
                 <span class="text-2xl font-black text-qroo-slate leading-none"><?php echo $totalRecords; ?></span>
                 <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Entrenadores Total</span>
             </div>
         </div>
    </div>

    <!-- Premium Table Wrapper -->
    <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium overflow-hidden relative">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="table w-full">
                <thead>
                    <tr class="border-b border-gray-100 bg-white/50 backdrop-blur-md">
                        <th class="py-6 pl-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Perfil Profesional</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 uppercase tracking-widest text-center">Estatus</th>
                        <th class="py-6 pr-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white/30">
                    <?php if (empty($entrenadores)): ?>
                        <tr><td colspan="3" class="py-24 text-center text-gray-400 font-bold uppercase tracking-widest opacity-30">No se encontraron entrenadores</td></tr>
                    <?php else: ?>
                        <?php foreach ($entrenadores as $e): ?>
                        <tr onclick="window.location.href='<?php echo BASE_URL; ?>/modules/common/my_profile.php?type=entrenador&id=<?php echo $e['id']; ?>'" 
                            class="group hover:bg-white/60 transition-all border-b border-gray-100/50 last:border-0 cursor-pointer">
                            <td class="pl-10 py-5">
                                <div class="flex items-center gap-5">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-qroo-slate to-gray-800 text-white flex items-center justify-center font-black text-xl shadow-lg border-2 border-white overflow-hidden">
                                        <?php 
                                        $foto = $e['foto_perfil'] ?? '';
                                        $foto_path = __DIR__ . '/../../uploads/fotos_perfil/' . $foto;
                                        if (!empty($foto) && file_exists($foto_path)): ?>
                                            <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo htmlspecialchars($foto); ?>" class="w-full h-full object-cover" />
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($e['nombre'] ?? 'E', 0, 1) . substr($e['apellidos'] ?? 'E', 0, 1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="font-black text-lg text-qroo-slate group-hover:text-qroo-maroon transition-colors"><?php echo htmlspecialchars(($e['nombre'] ?? '') . ' ' . ($e['apellidos'] ?? '')); ?></div>
                                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider"><?php echo htmlspecialchars($e['curp'] ?? ''); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php 
                                $status = $e['estatus'] ?? 'pendiente';
                                $config = [
                                    'validado' => ['icon' => '✅', 'text' => 'Verificado', 'bg' => 'bg-green-100', 'text-col' => 'text-green-700', 'border' => 'border-green-200'],
                                    'revision' => ['icon' => '🕒', 'text' => 'En Revisión', 'bg' => 'bg-amber-500/20', 'text-col' => 'text-amber-700', 'border' => 'border-amber-300'],
                                    'rechazado' => ['icon' => '❌', 'text' => 'Rechazado', 'bg' => 'bg-red-100', 'text-col' => 'text-red-700', 'border' => 'border-red-200'],
                                    'pendiente' => ['icon' => '⚪', 'text' => 'Pendiente', 'bg' => 'bg-gray-100', 'text-col' => 'text-gray-600', 'border' => 'border-gray-200'],
                                ];
                                $st = $config[$status] ?? $config['pendiente'];
                                ?>
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border <?php echo $st['bg'] . ' ' . $st['border'] . ' ' . $st['text-col']; ?> text-[9px] font-black uppercase tracking-widest">
                                    <?php echo $st['icon'] . ' ' . $st['text']; ?>
                                </span>
                            </td>
                            <td class="pr-10 text-right">
                                <div class="flex justify-end gap-2" onclick="event.stopPropagation()">
                                    <a href="<?php echo BASE_URL; ?>/modules/common/register_form.php?type=entrenador&id=<?php echo $e['id']; ?>" class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-qroo-gold">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </a>
                                    <button onclick="deleteRecord(<?php echo $e['id']; ?>, 'entrenador')" class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="flex justify-between items-center mt-6 p-4 glass-card rounded-2xl border border-white/40">
        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Página <?php echo $page; ?> de <?php echo $totalPages; ?></span>
        <div class="join">
            <a href="?page=<?php echo max(1, $page - 1) . "&search=$search&status=$statusFilter"; ?>" class="join-item btn btn-sm btn-ghost bg-white/50 <?php echo ($page <= 1) ? 'btn-disabled' : ''; ?>"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></a>
            <button class="join-item btn btn-sm btn-ghost bg-white/50 cursor-default font-black"><?php echo $page; ?></button>
            <a href="?page=<?php echo min($totalPages, $page + 1) . "&search=$search&status=$statusFilter"; ?>" class="join-item btn btn-sm btn-ghost bg-white/50 <?php echo ($page >= $totalPages) ? 'btn-disabled' : ''; ?>"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></a>
        </div>
    </div>
    <?php endif; ?>

    <script>
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    let searchTimeout;

    function debouncedSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => applyFilters(), 500);
    }

    function applyFilters() {
        const term = searchInput.value;
        const status = statusFilter.value;
        window.location.href = `?page=1&status=${status}&search=${encodeURIComponent(term)}`;
    }

    function deleteRecord(id, type) {
        if (!confirm('¿Estás seguro de que deseas eliminar este registro?')) return;
        const formData = new FormData();
        formData.append('id', id);
        formData.append('type', type);
        fetch('delete_record.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) { window.location.reload(); } 
            else { alert('Error: ' + (data.message || 'No se pudo eliminar')); }
        })
        .catch(error => { console.error('Error:', error); alert('Ocurrió un error'); });
    }
    </script>
    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 
  <div class="drawer-side">
    <label for="my-drawer-2" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_admin.php'; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
