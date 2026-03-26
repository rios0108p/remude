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
            $stmt = $pdo->prepare("INSERT INTO periodos (nombre, fecha_inicio, fecha_fin, activo) VALUES (?, ?, ?, 1)");
            $stmt->execute([$_POST['nombre'], $_POST['fecha_inicio'], $_POST['fecha_fin']]);
        } elseif ($_POST['action'] === 'toggle') {
            $stmt = $pdo->prepare("UPDATE periodos SET activo = NOT activo WHERE id = ?");
            $stmt->execute([$_POST['id']]);
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM periodos WHERE id = ?");
            $stmt->execute([$_POST['id']]);
        }
        echo "<script>window.location.href='periodos.php';</script>";
        exit;
    }
}

$periodos = $pdo->query("SELECT * FROM periodos ORDER BY nombre DESC")->fetchAll();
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
                <span class="text-qroo-gold">Sistema</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Ciclos <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Deportivos</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Administración de temporadas y vigencia de registros.
            </p>
        </div>
        <div>
            <button onclick="add_period_modal.showModal()" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white shadow-xl h-14 px-8 rounded-2xl font-black uppercase tracking-widest hover:scale-105 transition-transform group">
                <span class="bg-white/20 p-1 rounded-lg mr-2 group-hover:bg-white/30 transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                </span>
                Nuevo Ciclo
            </button>
        </div>
    </div>

    <!-- Periods Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($periodos as $p): ?>
        <div class="glass-card p-8 rounded-[2.5rem] border border-white/60 shadow-premium group hover:border-qroo-gold/30 transition-all relative overflow-hidden flex flex-col h-full">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br <?php echo $p['activo'] ? 'from-green-500/10 to-green-500/5' : 'from-gray-500/10 to-gray-500/5'; ?> rounded-bl-[4rem] -mr-8 -mt-8 transition-all group-hover:scale-150 duration-700"></div>

            <!-- Header -->
            <div class="flex justify-between items-start mb-6 relative z-10">
                <div class="w-14 h-14 rounded-2xl <?php echo $p['activo'] ? 'bg-gradient-to-br from-green-500 to-emerald-600 shadow-green-200' : 'bg-gradient-to-br from-gray-400 to-gray-500'; ?> text-white flex items-center justify-center font-black text-xl shadow-lg">
                    <?php echo substr($p['nombre'], -2); ?>
                </div>
                <div class="badge <?php echo $p['activo'] ? 'bg-green-100 text-green-700 border-green-200' : 'bg-gray-100 text-gray-500 border-gray-200'; ?> h-8 px-4 rounded-xl border text-[9px] font-black uppercase tracking-widest">
                    <?php echo $p['activo'] ? '🟢 Activo' : '⚪ Inactivo'; ?>
                </div>
            </div>

            <!-- Content -->
            <div class="relative z-10 mb-8 flex-grow">
                <h3 class="text-2xl font-black text-qroo-slate tracking-tight mb-2">Temporada <br><span class="text-qroo-maroon"><?php echo htmlspecialchars($p['nombre']); ?></span></h3>
                
                <div class="flex items-center gap-2 mt-4">
                    <div class="p-2 rounded-lg bg-indigo-50 text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Vigencia</span>
                        <span class="text-xs font-bold text-qroo-slate">
                            <?php echo $p['fecha_inicio'] ? date('d M', strtotime($p['fecha_inicio'])) : 'S/F'; ?> - <?php echo $p['fecha_fin'] ? date('d M Y', strtotime($p['fecha_fin'])) : 'S/F'; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="grid grid-cols-5 gap-3 relative z-10 mt-auto">
                <form method="POST" class="col-span-4">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="action" value="toggle">
                    <button type="submit" class="btn btn-sm w-full h-10 bg-white border-gray-100 hover:bg-qroo-slate hover:text-white transition-all text-gray-500 font-black uppercase text-[9px] tracking-widest rounded-xl shadow-sm">
                        <?php echo $p['activo'] ? 'Cerrar Ciclo' : 'Reactivar'; ?>
                    </button>
                </form>
                
                <form method="POST" onsubmit="return confirm('¿Eliminar este periodo? Esto podría afectar a equipos registrados.')" class="col-span-1">
                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn btn-sm btn-square w-full h-10 bg-white border-gray-100 hover:bg-red-50 hover:text-red-500 hover:border-red-100 rounded-xl text-gray-300 shadow-sm transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Empty State / Add New Placeholder -->
        <button onclick="add_period_modal.showModal()" class="glass-card p-8 rounded-[2.5rem] border-2 border-dashed border-gray-200 hover:border-qroo-maroon/50 shadow-none hover:bg-white/40 transition-all group flex flex-col items-center justify-center min-h-[300px] gap-4 cursor-pointer">
            <div class="w-16 h-16 rounded-full bg-gray-50 group-hover:bg-qroo-maroon/10 flex items-center justify-center text-gray-300 group-hover:text-qroo-maroon transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            </div>
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest group-hover:text-qroo-maroon transition-colors">Crear Nueva Temporada</span>
        </button>
    </div>

    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 
  
  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_admin.php'; ?>
  </div>
</div>

<!-- Premium Modal Create -->
<dialog id="add_period_modal" class="modal modal-bottom sm:modal-middle">
  <div class="modal-box rounded-[3rem] border border-white/60 bg-white/95 backdrop-blur-2xl p-10 shadow-2xl relative overflow-hidden max-w-lg">
     <!-- Decorative background -->
    <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-br from-indigo-500/10 to-purple-500/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/3"></div>

    <div class="relative z-10">
        <h3 class="font-black text-3xl text-qroo-slate mb-1">Nuevo Ciclo</h3>
        <p class="text-sm font-bold text-gray-400 mb-8">Definir temporada oficial</p>
        
        <form method="POST" class="space-y-6">
            <input type="hidden" name="action" value="create">
            
            <div class="form-control group">
                <label class="label pl-2 pb-1"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Nombre del Ciclo</span></label>
                <input type="text" name="nombre" placeholder="Ej: 2025 o Invierno 2025" class="input input-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-qroo-slate" required />
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="form-control group">
                    <label class="label pl-2 pb-1"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Inicio</span></label>
                    <input type="date" name="fecha_inicio" class="input input-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required />
                </div>
                <div class="form-control group">
                    <label class="label pl-2 pb-1"><span class="label-text text-[10px] font-black uppercase text-gray-400 tracking-widest group-focus-within:text-qroo-maroon transition-colors">Fin</span></label>
                    <input type="date" name="fecha_fin" class="input input-lg w-full bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:border-qroo-maroon font-bold text-gray-600 text-sm" required />
                </div>
            </div>

            <div class="modal-action pt-6 flex gap-3">
                <form method="dialog" class="flex-1">
                    <button class="btn btn-ghost h-14 w-full rounded-2xl font-bold text-gray-400 hover:text-qroo-slate hover:bg-gray-100 uppercase tracking-widest text-xs">Cancelar</button>
                </form>
                <button type="submit" class="btn btn-premium flex-[2] bg-qroo-maroon text-white border-none h-14 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-qroo-maroon/20 hover:scale-[1.02] transition-transform">
                    Guardar Ciclo
                </button>
            </div>
        </form>
    </div>
  </div>
  <form method="dialog" class="modal-backdrop bg-slate-900/40 backdrop-blur-sm">
    <button>close</button>
  </form>
</dialog>
