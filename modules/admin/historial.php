<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

require_once __DIR__ . '/../../includes/header.php';

// --- PAGINATION & SEARCH LOGIC ---
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Build Query
$where_clause = "WHERE 1=1";
$params = [];

if ($search) {
    $where_clause .= " AND (details LIKE ? OR u.email LIKE ? OR action LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Get Total Count
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM audit_logs a JOIN users u ON a.admin_id = u.id $where_clause");
$stmtCount->execute($params);
$total_records = $stmtCount->fetchColumn();
$total_pages = ceil($total_records / $per_page);

// Get Records
$sql = "SELECT a.*, u.email as admin_email
        FROM audit_logs a 
        JOIN users u ON a.admin_id = u.id 
        $where_clause 
        ORDER BY a.created_at DESC 
        LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                    <span class="text-qroo-gold">Seguridad</span>
                </nav>
                <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                    Historial de <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Actividad</span>
                </h1>
                <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                    Registro de auditoría y monitoreo de acciones en el sistema.
                </p>
            </div>
            
             <!-- Search Bar -->
            <div class="w-full md:w-auto relative group z-10">
                <form action="" method="GET">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Buscar evento, usuario o acción..." 
                           class="w-full md:w-80 h-14 pl-14 pr-4 bg-white/60 border border-transparent shadow-premium rounded-2xl text-xs font-bold text-qroo-slate focus:bg-white focus:border-qroo-maroon/20 focus:ring-4 focus:ring-qroo-maroon/5 transition-all outline-none input-premium">
                    <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-qroo-maroon transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                </form>
            </div>
        </div>

        <div class="flex items-center justify-between mb-6 px-2">
            <h2 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Registros del sistema</h2>
             <div class="badge badge-lg bg-white border-gray-100 text-[10px] font-black text-qroo-slate shadow-sm gap-2">
                TOTAL: <?php echo $total_records; ?> EVENTOS
            </div>
        </div>

        <!-- LOGS TABLE -->
        <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium overflow-hidden relative">
             <div class="absolute top-0 right-0 w-64 h-64 bg-qroo-maroon/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="table w-full">
                    <!-- Head -->
                    <thead>
                        <tr class="border-b border-gray-100/50 bg-white/40 backdrop-blur-md">
                            <th class="py-6 pl-10 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Usuario Responsable</th>
                            <th class="py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Tipo de Acción</th>
                            <th class="py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Detalles del Evento</th>
                            <th class="py-6 pr-10 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] text-right">Fecha y Hora</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/30">
                        <?php if(empty($logs)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-24 opacity-40">
                                <div class="flex flex-col items-center justify-center gap-4">
                                    <div class="w-20 h-20 rounded-full bg-gray-50 flex items-center justify-center">
                                         <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <span class="text-xs font-black uppercase tracking-widest text-gray-400">No se encontraron registros</span>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($logs as $log): ?>
                            <tr class="group hover:bg-white/60 transition-all duration-300 border-b border-gray-100/50 last:border-0">
                                <td class="pl-10 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark text-white flex items-center justify-center font-black text-xs shadow-md shadow-qroo-maroon/20 group-hover:scale-110 transition-transform">
                                            <?php echo strtoupper(substr($log['admin_email'], 0, 1)); ?>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black text-qroo-gold uppercase tracking-widest mb-0.5">Administrador</span>
                                            <span class="text-xs font-bold text-qroo-slate"><?php echo htmlspecialchars($log['admin_email']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5">
                                    <?php 
                                    $action_colors = [
                                        'CREATE' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                        'UPDATE' => 'text-blue-600 bg-blue-50 border-blue-100',
                                        'DELETE' => 'text-rose-600 bg-rose-50 border-rose-100',
                                        'LOGIN'  => 'text-violet-600 bg-violet-50 border-violet-100'
                                    ];
                                    $cls = $action_colors[$log['action']] ?? 'text-gray-500 bg-gray-50 border-gray-100';
                                    ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg border <?php echo $cls; ?> text-[10px] font-black uppercase tracking-widest shadow-sm">
                                        <?php echo $log['action']; ?>
                                    </span>
                                </td>
                                <td class="py-5">
                                    <p class="text-xs font-medium text-gray-600 max-w-lg truncate group-hover:text-qroo-slate transition-colors">
                                        <?php echo htmlspecialchars($log['details']); ?>
                                    </p>
                                </td>
                                <td class="pr-10 py-5 text-right">
                                    <div class="flex flex-col items-end">
                                        <span class="text-xs font-bold text-qroo-slate"><?php echo date('d M Y', strtotime($log['created_at'])); ?></span>
                                        <span class="text-[10px] font-mono font-bold text-gray-400 bg-gray-50 px-1.5 py-0.5 rounded-md mt-1 border border-gray-100"><?php echo date('H:i:s', strtotime($log['created_at'])); ?></span>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- PAGINATION -->
            <div class="p-6 border-t border-gray-100/50 flex flex-col md:flex-row justify-between items-center bg-white/40 backdrop-blur-md gap-4">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-qroo-gold"></span>
                    Página <?php echo $page; ?> de <?php echo max(1, $total_pages); ?>
                </div>
                
                <?php if($total_pages > 1): ?>
                <div class="join shadow-premium rounded-2xl bg-white p-1">
                    <!-- Prev -->
                    <a href="?page=<?php echo max(1, $page-1); ?>&search=<?php echo urlencode($search); ?>" 
                       class="join-item btn btn-sm border-none bg-transparent hover:bg-gray-50 text-qroo-slate <?php echo $page <= 1 ? 'btn-disabled opacity-50' : ''; ?>">
                       <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    </a>
                    
                    <!-- Page Numbers -->
                    <?php
                    $range = 2;
                    $start_page = max(1, $page - $range);
                    $end_page = min($total_pages, $page + $range);
                    
                    if($start_page > 1) {
                        echo '<a href="?page=1&search='.urlencode($search).'" class="join-item btn btn-sm border-none bg-transparent hover:bg-gray-50 text-gray-400 font-bold text-xs">1</a>';
                        if($start_page > 2) echo '<span class="join-item btn btn-sm border-none bg-transparent text-gray-300">...</span>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++): 
                    ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                           class="join-item btn btn-sm border-none <?php echo $i === $page ? 'bg-qroo-maroon text-white shadow-md rounded-xl' : 'bg-transparent hover:bg-gray-50 text-gray-500'; ?> font-bold text-xs w-8 h-8 p-0 min-h-0 flex items-center justify-center">
                           <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php
                    if($end_page < $total_pages) {
                        if($end_page < $total_pages - 1) echo '<span class="join-item btn btn-sm border-none bg-transparent text-gray-300">...</span>';
                        echo '<a href="?page='.$total_pages.'&search='.urlencode($search).'" class="join-item btn btn-sm border-none bg-transparent hover:bg-gray-50 text-gray-400 font-bold text-xs">'.$total_pages.'</a>';
                    }
                    ?>
                    
                    <!-- Next -->
                    <a href="?page=<?php echo min($total_pages, $page+1); ?>&search=<?php echo urlencode($search); ?>" 
                       class="join-item btn btn-sm border-none bg-transparent hover:bg-gray-50 text-qroo-slate <?php echo $page >= $total_pages ? 'btn-disabled opacity-50' : ''; ?>">
                       <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                </div>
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
</body>
</html>
