<?php 
require_once __DIR__ . '/../../config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: " . BASE_URL . "/modules/admin/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] === 'entrenador') {
        header("Location: " . BASE_URL . "/modules/entrenadores/dashboard.php");
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php'; 
?>

<div class="flex items-center justify-center min-h-screen bg-institutional p-4 relative overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-qroo-maroon/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-qroo-gold/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    <div class="glass-card w-full max-w-md shadow-premium rounded-3xl overflow-hidden border border-white/40 relative z-10">
        <div class="card-body p-8 lg:p-12">
            <div class="text-center mb-10">
                <!-- Logo institucional -->
                <div class="flex items-center justify-center mb-6">
                    <img src="<?php echo BASE_URL; ?>/assets/img/remudelogo.png" 
                         alt="REMUDE" 
                         class="h-16 w-auto object-contain drop-shadow-md">
                </div>
                <h2 class="text-3xl font-bold text-qroo-slate tracking-tight font-display mb-2">Acceso Oficial</h2>
                <div class="flex items-center justify-center gap-2">
                    <span class="h-px w-8 bg-qroo-maroon/20"></span>
                    <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Dirección de Deportes &bull; Bacalar</span>
                    <span class="h-px w-8 bg-qroo-maroon/20"></span>
                </div>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert bg-red-50 text-red-600 border border-red-100 mb-8 p-4 rounded-xl flex items-center gap-3 animate-shake">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span class="text-xs font-bold uppercase tracking-tight">Credenciales no autorizadas</span>
                </div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>/modules/auth/auth_controller.php" method="POST" class="space-y-6">
                <input type="hidden" name="action" value="login">
                
                <div class="form-control space-y-2">
                    <label class="label p-0"><span class="label-text font-bold text-gray-500 text-[10px] uppercase tracking-widest">Identificador Institucional</span></label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300 group-focus-within:text-qroo-maroon transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" /></svg>
                        </span>
                        <input type="email" name="email" placeholder="usuario@bacalar.gob.mx" class="input input-bordered w-full !pl-11 bg-gray-50/50 border-gray-100 focus:border-qroo-maroon transition-all h-12 text-sm" required />
                    </div>
                </div>
                
                <div class="form-control space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="label p-0"><span class="label-text font-bold text-gray-500 text-[10px] uppercase tracking-widest">Clave de Acceso</span></label>
                        <a href="#" class="text-[10px] text-qroo-maroon font-bold hover:underline">Recuperar</a>
                    </div>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300 group-focus-within:text-qroo-maroon transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </span>
                        <input type="password" name="password" placeholder="••••••••" class="input input-bordered w-full !pl-11 bg-gray-50/50 border-gray-100 focus:border-qroo-maroon transition-all h-12 text-sm" required />
                    </div>
                </div>
                
                <div class="pt-4">
                    <button class="btn btn-premium w-full bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark text-white border-none h-14 font-bold uppercase tracking-widest text-xs shadow-xl active:scale-95 transition-all">
                        Ingresar al Sistema
                    </button>
                </div>
            </form>
            
            <div class="mt-10 pt-8 border-t border-gray-100 text-center">
                 <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold mb-4">¿No tiene credenciales?</p>
                 <a href="<?php echo BASE_URL; ?>/modules/auth/register.php" class="btn btn-sm btn-outline border-qroo-gold text-qroo-gold hover:bg-qroo-gold hover:text-white rounded-full px-8 font-bold text-[10px] tracking-widest uppercase">Solicitar Registro Técnico</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
