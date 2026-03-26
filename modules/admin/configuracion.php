<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

require_once __DIR__ . '/../../includes/header.php';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_settings') {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    // Reiniciar la clave para que no quede con valor anterior si no viene el checkbox
    if (!isset($_POST['settings']['public_registration'])) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('public_registration', 'closed') ON DUPLICATE KEY UPDATE setting_value = 'closed'");
        $stmt->execute();
    }
    $success = "Configuración actualizada correctamente.";
}

// Fetch Settings
$settings = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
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
                    Configuración <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Global</span>
                </h1>
                <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                    Ajustes generales del comportamiento del sistema de registro.
                </p>
            </div>
            <div>
                <?php renderNotificationBell($unread_notifs ?? [], $notif_count ?? 0); ?>
            </div>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success shadow-premium mb-8 rounded-2xl border-none text-white bg-green-500/90 backdrop-blur-md font-bold uppercase text-[10px] tracking-widest flex items-center gap-4 p-4">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <div class="max-w-4xl mx-auto">
            <div class="glass-card p-8 md:p-12 rounded-[3rem] border border-white/60 shadow-premium relative overflow-hidden">
                 <div class="absolute top-0 right-0 w-96 h-96 bg-qroo-maroon/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

                <form method="POST" class="space-y-8 relative z-10">
                    <input type="hidden" name="action" value="update_settings">
                    
                    <div class="group p-8 rounded-[2rem] bg-gradient-to-br from-white/80 to-white/40 border border-white shadow-sm hover:shadow-md transition-all duration-300">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-qroo-maroon/5 flex items-center justify-center text-qroo-maroon shrink-0 mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-black text-qroo-slate uppercase tracking-tight">Registro Público</h3>
                                    <p class="text-xs font-medium text-gray-400 mt-1 leading-relaxed max-w-md">
                                        Controla si los nuevos usuarios (entrenadores y deportistas) pueden crear cuentas de forma autónoma desde la página de inicio.
                                    </p>
                                </div>
                            </div>

                            <div class="form-control">
                                <label class="label cursor-pointer gap-4 flex-col md:flex-row">
                                    <span class="label-text font-black text-[10px] uppercase tracking-widest px-3 py-1 rounded-lg border <?php echo ($settings['public_registration'] === 'closed') ? 'bg-red-50 text-red-500 border-red-100' : 'bg-green-50 text-green-600 border-green-100'; ?> transition-colors duration-300 min-w-[80px] text-center">
                                        <?php echo ($settings['public_registration'] === 'closed') ? 'Cerrado' : 'Abierto'; ?>
                                    </span> 
                                    <input type="hidden" name="settings[public_registration]" value="closed">
                                    <input type="checkbox" name="settings[public_registration]" value="open" class="toggle toggle-lg toggle-success border-2 hover:bg-green-600" <?php echo ($settings['public_registration'] === 'open') ? 'checked' : ''; ?> />
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Registro con Fechas Programadas -->
                    <div class="group p-8 rounded-[2rem] bg-gradient-to-br from-white/80 to-white/40 border border-white shadow-sm hover:shadow-md transition-all duration-300">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-blue-500/5 flex items-center justify-center text-blue-600 shrink-0 mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-qroo-slate uppercase tracking-tight">Periodo de Registro</h3>
                                <p class="text-xs font-medium text-gray-400 mt-1 leading-relaxed max-w-md">
                                    Programa automáticamente cuándo inicia y termina el periodo de inscripciones. Si se define una fecha de cierre, el sistema se cerrará automáticamente aunque el toggle esté activo.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-control">
                                <label class="label pl-1">
                                    <span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Apertura del Registro
                                    </span>
                                </label>
                                <input type="datetime-local" name="settings[registration_open_date]"
                                       value="<?php echo htmlspecialchars($settings['registration_open_date'] ?? ''); ?>"
                                       class="input input-bordered w-full rounded-2xl bg-gray-50 border-gray-100 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 font-bold text-qroo-slate text-sm" />
                                <div class="label">
                                    <span class="label-text-alt text-[9px] text-gray-400">Deja en blanco para no programar apertura automática</span>
                                </div>
                            </div>

                            <div class="form-control">
                                <label class="label pl-1">
                                    <span class="label-text font-bold text-[10px] uppercase tracking-widest text-gray-400 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        Cierre del Registro
                                    </span>
                                </label>
                                <input type="datetime-local" name="settings[registration_close_date]"
                                       value="<?php echo htmlspecialchars($settings['registration_close_date'] ?? ''); ?>"
                                       class="input input-bordered w-full rounded-2xl bg-gray-50 border-gray-100 focus:border-red-400 focus:ring-2 focus:ring-red-100 font-bold text-qroo-slate text-sm" />
                                <div class="label">
                                    <span class="label-text-alt text-[9px] text-gray-400">Deja en blanco para no programar cierre automático</span>
                                </div>
                            </div>
                        </div>

                        <?php
                        $now = new DateTime();
                        $openDate = !empty($settings['registration_open_date'] ?? '') ? new DateTime($settings['registration_open_date']) : null;
                        $closeDate = !empty($settings['registration_close_date'] ?? '') ? new DateTime($settings['registration_close_date']) : null;
                        $scheduleStatus = '';
                        if ($closeDate && $now > $closeDate) {
                            $scheduleStatus = 'closed';
                        } elseif ($openDate && $now < $openDate) {
                            $scheduleStatus = 'pending';
                        } elseif ($openDate || $closeDate) {
                            $scheduleStatus = 'active';
                        }
                        ?>
                        <?php if (!empty($scheduleStatus)): ?>
                        <div class="mt-4 p-4 rounded-2xl border <?php echo match($scheduleStatus) { 'active' => 'bg-emerald-50 border-emerald-100', 'closed' => 'bg-red-50 border-red-100', 'pending' => 'bg-amber-50 border-amber-100', default => '' }; ?> flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full <?php echo match($scheduleStatus) { 'active' => 'bg-emerald-500 animate-pulse', 'closed' => 'bg-red-500', 'pending' => 'bg-amber-400', default => '' }; ?>"></div>
                            <span class="text-[10px] font-black uppercase tracking-widest <?php echo match($scheduleStatus) { 'active' => 'text-emerald-700', 'closed' => 'text-red-700', 'pending' => 'text-amber-700', default => '' }; ?>">
                                <?php echo match($scheduleStatus) { 'active' => 'Registro activo según calendario programado', 'closed' => 'Registro cerrado por fecha programada', 'pending' => 'Registro pendiente de apertura', default => '' }; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-gray-100/50">
                        <button type="submit" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark text-white border-none font-black h-14 px-10 rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all uppercase tracking-widest text-[10px] flex items-center gap-3">
                            <span>Guardar Cambios</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="text-center mt-12 opacity-40 hover:opacity-100 transition-opacity duration-500">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Sistema de Registro Deportivo Municipal</p>
                <p class="text-[9px] font-bold text-gray-300 mt-2">v2.0 • Build 2024.10</p>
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
