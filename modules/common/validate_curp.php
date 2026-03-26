<?php
require_once __DIR__ . '/../../includes/header.php';

$type = $_GET['type'] ?? 'deportista';
$title = ($type === 'entrenador') ? 'Registro de Entrenador' : 'Registro de Deportista';
$subtitle = ($type === 'entrenador') ? 'Validación de Identidad Técnica' : 'Validación de Identidad Deportiva';

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? null;
?>

<?php if ($is_logged_in): ?>
<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen bg-institutional">
    <main class="flex-grow p-4 lg:p-10 animate-fade-in-up">
<?php else: ?>
<div class="min-h-screen flex items-center justify-center p-4 bg-institutional relative overflow-hidden">
    <!-- Enhanced Background Accents - Only for public view -->
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-gradient-to-br from-qroo-maroon/10 to-qroo-gold/5 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-gradient-to-tr from-qroo-gold/10 to-qroo-maroon/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(circle_at_center,rgba(139,0,0,0.03)_0%,transparent_70%)]"></div>
<?php endif; ?>

    <div class="glass-card w-full <?php echo $is_logged_in ? '' : 'max-w-2xl'; ?> shadow-premium rounded-[2.5rem] overflow-hidden border border-white/60 relative z-10 <?php echo $is_logged_in ? 'mx-auto max-w-4xl' : 'animate-fade-in-up'; ?>">
        <!-- Premium Header Section -->
        <div class="bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark p-8 lg:p-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-20 translate-x-20"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-qroo-gold/10 rounded-full translate-y-16 -translate-x-16"></div>
            
            <div class="relative z-10 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm mb-4 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-qroo-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                </div>
                <h1 class="text-4xl lg:text-5xl font-black text-white tracking-tight mb-2"><?php echo $title; ?></h1>
                <p class="text-xs font-bold text-qroo-gold/80 uppercase tracking-[0.3em]"><?php echo $subtitle; ?></p>
            </div>
        </div>

        <div class="p-8 lg:p-12">
            <!-- Progress Steps -->
            <div class="flex justify-between items-center mb-10 px-4 relative">
                <div class="absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-qroo-maroon via-qroo-gold/30 to-gray-200 -z-10"></div>
                
                <div class="flex flex-col items-center gap-3 relative">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark text-white flex items-center justify-center font-black text-lg shadow-xl border-4 border-white transform hover:scale-110 transition-transform">1</div>
                    <span class="text-[9px] font-black text-qroo-maroon uppercase tracking-[0.2em] bg-white px-3 py-1 rounded-full shadow-sm">Validación</span>
                </div>
                
                <div class="flex flex-col items-center gap-3 relative opacity-40">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center font-black text-lg border-4 border-white shadow-md">2</div>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Datos</span>
                </div>
                
                <div class="flex flex-col items-center gap-3 relative opacity-40">
                    <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center font-black text-lg border-4 border-white shadow-md">3</div>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Archivo</span>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-50/30 p-6 rounded-2xl border-2 border-blue-100/80 mb-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-200/20 rounded-full -translate-y-12 translate-x-12"></div>
                <div class="flex items-start gap-4 relative z-10">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xs font-black text-blue-800 uppercase tracking-wide mb-1">Requisito Obligatorio</h3>
                        <p class="text-xs text-blue-700 font-medium leading-relaxed">
                            La validación de la <span class="font-black">CURP</span> es indispensable para garantizar la autenticidad e integridad del registro en el censo deportivo municipal.
                        </p>
                    </div>
                </div>
            </div>

            <?php
            $stmtSettings = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'public_registration'");
            $public_reg = $stmtSettings->fetchColumn();
            $is_closed = ($public_reg === 'closed');
            ?>

            <?php if ($is_closed && !$is_logged_in): ?>
                <div class="bg-gradient-to-br from-red-50 to-red-50/30 border-2 border-red-100 rounded-2xl p-8 mb-8 text-center animate-fade-in-up">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-red-100 to-red-50 rounded-2xl mb-4 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <h3 class="text-2xl font-black text-red-600 mb-2 uppercase tracking-tight">Convocatoria Cerrada</h3>
                    <p class="text-sm font-bold text-red-500 uppercase tracking-wide mb-4">El periodo de registro público ha finalizado</p>
                    <div class="inline-block bg-red-100/80 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm">
                        Contacte a la Dirección de Deportes
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="<?php echo BASE_URL; ?>" class="btn btn-premium bg-white text-gray-600 border-gray-200 hover:bg-gray-50 rounded-2xl px-10 h-14 text-xs font-black uppercase tracking-widest shadow-lg inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        Volver al Inicio
                    </a>
                </div>
            <?php else: ?>

            <?php if ($is_closed && $is_logged_in): ?>
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-50/30 border-2 border-yellow-100 rounded-2xl p-5 mb-8 flex items-center gap-4 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center text-yellow-600 flex-shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-xs font-black text-yellow-700 uppercase tracking-wide mb-1">Acceso Administrativo</div>
                        <div class="text-[10px] font-bold text-yellow-600 uppercase tracking-tight">Sistema cerrado al público • Permisos internos activos</div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- CURP Form -->
            <form id="curpForm" class="space-y-6">
                <input type="hidden" id="registrationType" value="<?php echo $type; ?>">
                
                <div class="form-control">
                    <label class="label pb-3">
                        <span class="label-text font-black text-[10px] text-gray-500 uppercase tracking-[0.2em]">Clave Única de Registro de Población</span>
                    </label>
                    
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input 
                            type="text" 
                            id="curpInput" 
                            placeholder="AAAA000000HDFXXX00" 
                            class="input input-bordered flex-1 bg-white/80 border-2 border-gray-200 focus:border-qroo-maroon focus:bg-white transition-all h-16 font-mono text-center text-lg tracking-[0.3em] uppercase font-bold shadow-sm hover:shadow-md" 
                            maxlength="18" 
                            required 
                            oninput="this.value = this.value.toUpperCase()" 
                        />
                        <button 
                            type="button" 
                            id="btnValidate" 
                            class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white h-16 px-10 font-black uppercase tracking-widest text-[10px] shadow-xl hover:shadow-2xl hover:scale-105 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Validar
                        </button>
                    </div>
                    
                    <div class="mt-3 min-h-[24px]">
                        <p class="text-xs font-bold text-red-500 uppercase tracking-tight hidden text-center px-4 py-2 bg-red-50 rounded-xl" id="curpError"></p>
                        <p class="text-xs font-bold text-green-600 uppercase tracking-tight hidden text-center px-4 py-2 bg-green-50 rounded-xl flex items-center justify-center gap-2" id="curpSuccess">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Identidad verificada • Puede continuar
                        </p>
                    </div>
                </div>

                <div id="loadingIndicator" class="hidden flex justify-center py-6">
                    <div class="flex items-center gap-4 px-8 py-4 bg-white rounded-2xl shadow-lg border-2 border-gray-100">
                        <span class="loading loading-spinner loading-md text-qroo-maroon"></span>
                        <div class="text-left">
                            <div class="text-xs font-black text-qroo-slate uppercase tracking-wide">Validando Identidad</div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">Consultando Registro Nacional...</div>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        id="btnContinue" 
                        class="btn btn-disabled w-full h-16 shadow-xl border-none font-black uppercase tracking-widest text-xs rounded-2xl" 
                        disabled>
                        <span>Continuar al Formulario de Registro</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </button>
                </div>
            </form>

            <!-- Help Text -->
            <div class="mt-8 text-center">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                    ¿Necesita ayuda? • Contacte a la Dirección de Deportes
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>

<?php if ($is_logged_in): ?>
    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php 
    if ($user_role === 'admin') {
        include __DIR__ . '/../../includes/sidebar_admin.php';
    } else {
        include __DIR__ . '/../../includes/sidebar_trainer.php';
    }
    ?>
  </div>
</div>
<?php else: ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<?php endif; ?>

<script>
document.getElementById('btnValidate').addEventListener('click', validateCurp);
document.getElementById('curpInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        validateCurp();
    }
});

function validateCurp() {
    const curp = document.getElementById('curpInput').value.trim();
    const type = document.getElementById('registrationType').value;
    const errorSpan = document.getElementById('curpError');
    const successSpan = document.getElementById('curpSuccess');
    const btnContinue = document.getElementById('btnContinue');
    const btnValidate = document.getElementById('btnValidate');
    const loader = document.getElementById('loadingIndicator');

    // Reset UI
    errorSpan.classList.add('hidden');
    successSpan.classList.add('hidden');
    btnContinue.classList.add('btn-disabled');
    btnContinue.disabled = true;

    // Basic format check
    const curpRegex = /^[A-Z]{4}\d{6}[HM][A-Z]{2}[B-DF-HJ-NP-TV-Z]{3}[A-Z0-9]\d$/;
    if (!curpRegex.test(curp)) {
        errorSpan.textContent = "Formato de CURP inválido.";
        errorSpan.classList.remove('hidden');
        return;
    }

    // Backend Check
    loader.classList.remove('hidden');
    btnValidate.disabled = true;

    fetch('<?php echo BASE_URL; ?>/modules/api/check_curp.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ curp: curp, type: type })
    })
    .then(response => response.json())
    .then(data => {
        loader.classList.add('hidden');
        btnValidate.disabled = false;

        if (data.exists) {
            errorSpan.textContent = "Esta CURP ya está registrada en el sistema.";
            errorSpan.classList.remove('hidden');
        } else {
            successSpan.classList.remove('hidden');
            btnContinue.classList.remove('btn-disabled');
            btnContinue.disabled = false;
            // Store valid CURP in session or pass via URL
            btnContinue.onclick = function(e) {
                e.preventDefault();
                window.location.href = `<?php echo BASE_URL; ?>/modules/common/register_form.php?type=${type}&curp=${curp}`; // Redirect to full form
            };
        }
    })
    .catch(error => {
        console.error('Error:', error);
        loader.classList.add('hidden');
        btnValidate.disabled = false;
        errorSpan.textContent = "Error de conexión. Intente nuevamente.";
        errorSpan.classList.remove('hidden');
    });
}
</script>
