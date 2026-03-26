<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entrenador') {
    die("Acceso denegado");
}

// Fetch Profile
$stmt = $pdo->prepare("SELECT * FROM entrenadores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$perfil = $stmt->fetch();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic update fields. In real app, validate everything.
    $telefono = $_POST['telefono'];
    $celular = $_POST['celular'];
    $municipio_residencia = $_POST['municipio_residencia'];
    $localidad_residencia = $_POST['localidad_residencia'];
    
    $update = $pdo->prepare("UPDATE entrenadores SET telefono=?, celular=?, municipio_residencia=?, localidad_residencia=? WHERE user_id=?");
    $update->execute([$telefono, $celular, $municipio_residencia, $localidad_residencia, $_SESSION['user_id']]);
    
    // Refresh
    $perfil['telefono'] = $telefono;
    $perfil['celular'] = $celular;
    $perfil['municipio_residencia'] = $municipio_residencia;
    $perfil['localidad_residencia'] = $localidad_residencia;
    
    $msg = 'Perfil actualizado correctamente.';
}
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col p-6 lg:p-10">
    <!-- Breadcrumbs & Title -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
        <div>
            <nav class="text-xs text-gray-400 uppercase tracking-widest mb-2">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors">Panel Técnico</a> / <span class="text-qroo-gold">Mi Perfil</span>
            </nav>
            <h1 class="text-4xl font-bold text-qroo-slate tracking-tight">Expediente del Entrenador</h1>
        </div>
    </div>

    <?php if($msg): ?>
        <div class="alert bg-green-500 text-white mb-8 rounded-2xl shadow-lg border-none flex items-center gap-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            <span class="font-bold"><?php echo $msg; ?></span>
        </div>
    <?php endif; ?>

    <div class="glass-card shadow-premium rounded-3xl overflow-hidden border border-white/20 max-w-4xl">
        <div class="p-8 border-b border-gray-100 bg-white/50 flex items-center gap-6">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark flex items-center justify-center text-white text-3xl font-bold shadow-xl">
                <?php echo strtoupper(substr($perfil['nombre'], 0, 1) . substr($perfil['apellidos'], 0, 1)); ?>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-qroo-slate"><?php echo htmlspecialchars($perfil['nombre'] . ' ' . $perfil['apellidos']); ?></h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-xs font-bold text-qroo-maroon uppercase tracking-widest">Delegado Técnico Municipal</span>
                    <span class="text-xs text-gray-300">•</span>
                    <span class="text-xs font-mono text-gray-400 mt-1"><?php echo htmlspecialchars($perfil['curp']); ?></span>
                </div>
            </div>
        </div>

        <div class="p-8 lg:p-12">
            <form method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">Identificación Oficial (Nombre)</span></label>
                        <input type="text" value="<?php echo htmlspecialchars($perfil['nombre'] . ' ' . $perfil['apellidos']); ?>" class="input input-bordered w-full bg-gray-50/50 cursor-not-allowed border-gray-100 font-semibold" disabled />
                    </div>
                     <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">CURP Institucional</span></label>
                        <input type="text" value="<?php echo htmlspecialchars($perfil['curp']); ?>" class="input input-bordered w-full bg-gray-50/50 cursor-not-allowed border-gray-100 font-mono" disabled />
                    </div>
                     <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">Teléfono Fijo</span></label>
                        <input type="text" name="telefono" value="<?php echo htmlspecialchars($perfil['telefono']); ?>" class="input input-bordered w-full focus:border-qroo-maroon" placeholder="Ej. 983 000 0000" />
                    </div>
                     <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">Celular / WhatsApp</span></label>
                        <input type="text" name="celular" value="<?php echo htmlspecialchars($perfil['celular']); ?>" class="input input-bordered w-full focus:border-qroo-maroon" required placeholder="Ej. 998 000 0000" />
                    </div>
                     <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">Municipio de Residencia</span></label>
                        <input type="text" name="municipio_residencia" value="<?php echo htmlspecialchars($perfil['municipio_residencia']); ?>" class="input input-bordered w-full focus:border-qroo-maroon" required />
                    </div>
                     <div class="form-control space-y-2">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-xs uppercase tracking-wider">Localidad / Colonia</span></label>
                        <input type="text" name="localidad_residencia" value="<?php echo htmlspecialchars($perfil['localidad_residencia']); ?>" class="input input-bordered w-full focus:border-qroo-maroon" required />
                    </div>
                </div>
                
                <div class="mt-12 flex flex-col md:flex-row justify-between items-center gap-6 pt-8 border-t border-gray-50">
                    <p class="text-[10px] text-gray-400 max-w-sm italic">
                        * Los datos de identidad (Nombre y CURP) están protegidos administrativamente. Para correcciones, contacte a la Dirección de Deportes.
                    </p>
                    <button class="btn btn-premium bg-qroo-maroon border-none text-white h-14 px-10 shadow-xl group gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                        Actualizar Expediente
                    </button>
                </div>
            </form>
        </div>
    </div>
  </div> 

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_trainer.php'; ?>
  </div>
</div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
