<?php
require_once __DIR__ . '/../../includes/header.php';

// Determine registration type
$type = $_GET['type'] ?? 'entrenador';
$isAthlete = ($type === 'deportista');

require_once __DIR__ . '/../../config/db.php';
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'public_registration'");
$stmt->execute();
$regStatus = $stmt->fetchColumn();

// Dynamic content based on type
$title = $isAthlete ? 'Registro de Deportista' : 'Registro de Entrenador';
$subtitle = $isAthlete ? 'Fase Inicial: Identidad Digital' : 'Fase Inicial: Identidad Digital';
$mainHeading = $isAthlete ? 'Registro Deportivo' : 'Sistema de Entrenadores';
$description = $isAthlete 
    ? 'Únete al censo deportivo municipal. Completa tu registro para formar parte oficial del sistema de atletas de Bacalar.'
    : 'Forme parte de la infraestructura digital que está transformando el deporte en nuestro municipio. Gestione su delegación con estándares institucionales.';
$buttonText = $isAthlete ? 'Comenzar Registro como Deportista' : 'Comenzar Proceso de Registro';
?>

<div class="flex items-center justify-center min-h-screen bg-institutional py-20 px-4 relative overflow-hidden">
    <!-- Sophisticated Background Accents -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-qroo-maroon/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-qroo-gold/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    <div class="glass-card w-full max-w-5xl shadow-premium rounded-[2.5rem] overflow-hidden flex flex-col md:flex-row border border-white/40 relative z-10">
        <!-- Brand Side -->
        <div class="md:w-5/12 bg-gradient-to-br from-qroo-slate to-qroo-slate-dark p-12 lg:p-16 text-white flex flex-col justify-center relative overflow-hidden">
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-qroo-maroon rounded-full opacity-10"></div>
            <div class="z-10 relative">
                <div class="w-12 h-1 bg-qroo-gold mb-8"></div>
                <h1 class="text-5xl font-bold mb-8 tracking-tight font-display"><?php echo $mainHeading; ?></h1>
                <p class="text-lg opacity-70 leading-relaxed font-light mb-12"><?php echo $description; ?></p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4 group">
                        <div class="w-6 h-6 rounded-lg bg-qroo-maroon/30 flex items-center justify-center text-qroo-gold shrink-0 mt-1 group-hover:scale-110 transition-transform">✓</div>
                        <div>
                            <span class="text-sm font-bold uppercase tracking-widest text-qroo-gold">Control Total</span>
                            <p class="text-[10px] opacity-50 mt-1">Expedientes digitales y seguimiento técnico centralizado.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 group">
                        <div class="w-6 h-6 rounded-lg bg-qroo-maroon/30 flex items-center justify-center text-qroo-gold shrink-0 mt-1 group-hover:scale-110 transition-transform">✓</div>
                        <div>
                            <span class="text-sm font-bold uppercase tracking-widest text-qroo-gold">Certificación</span>
                            <p class="text-[10px] opacity-50 mt-1">Validación institucional ante el Registro Nacional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Side -->
        <div class="md:w-7/12 p-12 lg:p-20 flex flex-col justify-center bg-white/40">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-qroo-slate mb-3"><?php echo $title; ?></h2>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] text-gray-400 uppercase tracking-[0.2em] font-bold"><?php echo $subtitle; ?></span>
                    <span class="h-px flex-1 bg-gray-100"></span>
                </div>
            </div>

            <div class="space-y-10">
                <?php if ($regStatus === 'closed'): ?>
                    <div class="p-8 rounded-3xl bg-red-50 border border-red-100 shadow-inner relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m4-11a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                        </div>
                        <h4 class="text-sm font-black text-red-600 uppercase tracking-widest mb-4">Aviso Institucional</h4>
                        <p class="text-xs text-red-500 mb-0 leading-relaxed font-bold italic">
                            El periodo de registro público se encuentra actualmente CERRADO. Por favor contacte a la Dirección de Deportes para más información o intente más tarde.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="p-8 rounded-3xl bg-white/60 border border-white shadow-inner relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <p class="text-sm text-gray-500 mb-8 leading-relaxed">"Profesionalizamos el deporte municipal a través de la transparencia y la digitalización de procesos administrativos."</p>
                        <a href="<?php echo BASE_URL; ?>/modules/common/validate_curp.php?type=<?php echo $type; ?>" class="btn btn-premium bg-qroo-maroon border-none w-full h-16 shadow-2xl hover:bg-qroo-slate transition-all text-white font-bold tracking-widest text-xs">
                            <?php echo $buttonText; ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="text-center pt-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">¿Ya dispone de una cuenta?</span>
                    <a href="<?php echo BASE_URL; ?>/modules/auth/login.php" class="ml-4 text-[10px] bg-qroo-gold/10 text-qroo-gold px-4 py-2 rounded-full font-bold uppercase tracking-widest hover:bg-qroo-gold hover:text-white transition-all">Iniciar Sesión Oficial</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
