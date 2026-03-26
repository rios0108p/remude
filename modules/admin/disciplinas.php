<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nombre = trim($_POST['nombre']);
    if (!empty($nombre)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO disciplinas (nombre) VALUES (?)");
            $stmt->execute([$nombre]);
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM disciplinas WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        $error = "No se puede eliminar: Probablemente esté en uso.";
    }
}

$disciplinas = $pdo->query("SELECT * FROM disciplinas ORDER BY nombre")->fetchAll();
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
                <span class="text-qroo-gold">Catálogos</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Disciplinas <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Deportivas</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Catálogo oficial de deportes activos en el municipio.
            </p>
        </div>
        <div>
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Discipline Form -->
        <div class="lg:col-span-1">
            <div class="glass-card shadow-premium rounded-[2.5rem] overflow-hidden border border-white/60 relative group">
                <!-- Decorative BG -->
                 <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-br from-qroo-maroon/5 to-qroo-gold/5"></div>
                 
                <div class="p-8 relative">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark flex items-center justify-center text-white shadow-lg mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    </div>
                    
                    <h2 class="text-2xl font-black text-qroo-slate mb-1">Nueva Disciplina</h2>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-8">Registrar deporte en el sistema</p>

                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-control group/input">
                            <label class="label pl-2 pb-2"><span class="label-text font-black text-gray-400 text-[10px] uppercase tracking-widest group-focus-within/input:text-qroo-maroon transition-colors">Nombre Oficial</span></label>
                            <input type="text" name="nombre" placeholder="Ej. Natación, Fútbol..." class="input input-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon focus:ring-4 focus:ring-qroo-maroon/10 font-bold text-qroo-slate transition-all" required />
                        </div>

                        <?php if(isset($error)): ?>
                            <div class="alert bg-red-50 border border-red-100 text-red-600 rounded-2xl flex gap-3 p-4 items-start shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5 mt-0.5" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="text-[10px] font-black uppercase tracking-widest leading-relaxed"><?php echo htmlspecialchars($error); ?></span>
                            </div>
                        <?php endif; ?>

                        <button class="btn btn-premium w-full bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white h-14 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-qroo-maroon/20 hover:scale-[1.02] active:scale-[0.98] transition-all mt-4">
                            Guardar Registro
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Disciplines List -->
        <div class="lg:col-span-2">
            <div class="glass-card shadow-premium rounded-[2.5rem] overflow-hidden border border-white/60 flex flex-col h-full">
                <!-- Header with Search -->
                <div class="p-8 border-b border-gray-100/50 bg-white/40 backdrop-blur-sm flex flex-col sm:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-3">
                         <div class="w-10 h-10 rounded-xl bg-qroo-gold/10 flex items-center justify-center text-qroo-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-black text-qroo-slate leading-none">Catálogo Actual</h2>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1"><?php echo count($disciplinas); ?> Registros</p>
                        </div>
                    </div>
                    
                    <div class="relative w-full sm:w-64 group">
                        <input type="text" id="discSearch" placeholder="Buscar disciplina..." 
                               class="w-full h-12 pl-11 pr-4 bg-white/60 border border-transparent shadow-inner rounded-xl text-xs font-bold text-qroo-slate focus:bg-white focus:border-qroo-maroon/20 focus:ring-4 focus:ring-qroo-maroon/5 transition-all outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-4 top-4 text-gray-400 group-focus-within:text-qroo-maroon transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                </div>

                <div class="table-container-premium flex-grow">
                    <table class="table-premium w-full">
                        <thead class="bg-qroo-slate text-white sticky top-0 z-10">
                            <tr>
                                <th class="py-4 px-8 text-[10px] font-black uppercase tracking-widest w-32 text-center">Clave ID</th>
                                <th class="py-4 px-6 text-[10px] font-black uppercase tracking-widest text-left">Nombre del Deporte</th>
                                <th class="py-4 px-8 text-[10px] font-black uppercase tracking-widest text-right">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                             <?php if (empty($disciplinas)): ?>
                                <tr>
                                    <td colspan="3" class="py-20 text-center opacity-40">
                                        <p class="text-sm font-black uppercase tracking-widest">Sin registros</p>
                                    </td>
                                </tr>
                             <?php else: ?>
                                <?php foreach ($disciplinas as $d): ?>
                                <tr class="group hover:bg-white/60 transition-colors border-b border-gray-100/50 last:border-0">
                                    <td class="px-8 py-4 text-center">
                                        <span class="font-mono text-[10px] font-black text-gray-400 bg-gray-100 px-3 py-1.5 rounded-lg">
                                            #<?php echo str_pad($d['id'], 3, '0', STR_PAD_LEFT); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-2 h-2 rounded-full bg-qroo-gold group-hover:scale-150 transition-transform"></div>
                                            <div class="font-black text-sm text-qroo-slate group-hover:text-qroo-maroon transition-colors uppercase tracking-tight">
                                                <?php echo htmlspecialchars($d['nombre']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <a href="?delete=<?php echo $d['id']; ?>" onclick="return confirm('¿Borrar esta disciplina del catálogo oficial?')" 
                                           class="w-8 h-8 rounded-lg bg-white border border-gray-100 inline-flex items-center justify-center text-gray-300 hover:bg-red-50 hover:text-red-500 hover:border-red-100 transition-all shadow-sm group/btn" 
                                           title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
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

<script>
    const discSearch = document.getElementById('discSearch');
    discSearch.addEventListener('keyup', () => {
        const term = discSearch.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.cells[1].innerText.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
</script>
