<?php
/**
 * Public Verification Module
 * Validates the authenticity of a profile via QR/UUID
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/config.php';

$uuid = $_GET['uuid'] ?? null;
$profile = null;
$type = null;

if ($uuid) {
    // 1. Try trainers
    $stmt = $pdo->prepare("SELECT e.*, 'entrenador' as tipo_entidad FROM entrenadores e WHERE verification_uuid = ?");
    $stmt->execute([$uuid]);
    $profile = $stmt->fetch();
    $type = 'entrenador';

    if (!$profile) {
        // 2. Try athletes
        $stmt = $pdo->prepare("SELECT d.*, dis.nombre as disciplina, 'deportista' as tipo_entidad 
                               FROM deportistas d 
                               LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
                               WHERE verification_uuid = ?");
        $stmt->execute([$uuid]);
        $profile = $stmt->fetch();
        $type = 'deportista';
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Credencial - Bacalar</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-institutional { background: #f8fafc; }
        .text-qroo-maroon { color: #862633; }
        .bg-qroo-maroon { background-color: #862633; }
        .font-black { font-weight: 900; }
    </style>
</head>
<body class="bg-institutional min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 animate-fade-in">
        <!-- Header -->
        <div class="bg-qroo-maroon p-8 text-white relative">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="flex items-center gap-4 mb-2">
                <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center font-black text-xl">B</div>
                <div class="text-[10px] font-black uppercase tracking-[0.2em] opacity-80">Validación Municipal</div>
            </div>
            <h1 class="text-2xl font-black tracking-tight">Censo Deportivo de Bacalar</h1>
        </div>

        <div class="p-10">
            <?php if ($profile): ?>
                <div class="text-center mb-8">
                    <div class="inline-block px-6 py-2 rounded-full font-black text-[10px] uppercase tracking-widest mb-6 
                        <?php echo ($profile['estatus'] === 'validado') ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                        <?php echo ($profile['estatus'] === 'validado') ? '✅ REGISTRO VÁLIDO' : '🕒 REGISTRO EN REVISIÓN'; ?>
                    </div>
                    
                    <div class="w-32 h-32 rounded-3xl mx-auto mb-6 border-4 border-qroo-maroon shadow-lg overflow-hidden flex items-center justify-center bg-gray-50">
                   <?php if (!empty($profile['foto_perfil'])): ?>
                            <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo htmlspecialchars($profile['foto_perfil']); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="text-4xl font-black text-gray-300"><?php echo substr($profile['nombre'], 0, 1) . substr($profile['apellidos'], 0, 1); ?></span>
                        <?php endif; ?>
                    </div>

                    <h2 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">
                        <?php echo htmlspecialchars($profile['nombre'] . ' ' . $profile['apellidos']); ?>
                    </h2>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-2"><?php echo strtoupper($type); ?></p>
                </div>

                <div class="space-y-4 border-t border-gray-50 pt-8">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">CURP</span>
                        <span class="text-sm font-bold text-slate-700"><?php echo htmlspecialchars($profile['curp']); ?></span>
                    </div>
                    <?php if ($type === 'deportista'): ?>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Disciplina</span>
                            <span class="text-sm font-bold text-slate-700"><?php echo htmlspecialchars($profile['disciplina'] ?? 'S/D'); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Municipio</span>
                        <span class="text-sm font-bold text-slate-700">Bacalar, Q. Roo</span>
                    </div>
                </div>

                <div class="mt-10 p-6 bg-gray-50 rounded-2xl text-[9px] font-medium text-gray-500 text-center italic">
                    Esta validación digital sustituye la necesidad de sellos físicos para fines informativos en eventos municipales.
                </div>
            <?php else: ?>
                <div class="text-center py-10">
                    <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </div>
                    <h2 class="text-xl font-black text-slate-800 mb-2">Error de Validación</h2>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest leading-relaxed">Este código QR no es válido o ha sido dado de baja del sistema oficial.</p>
                </div>
            <?php endif; ?>
            
            <div class="mt-8 text-center pt-8 border-t border-gray-50">
                <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 text-center">Bacalar - Transformación Digital</p>
                <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/Escudo_de_Quintana_Roo.svg" class="h-10 mx-auto opacity-30 grayscale hover:grayscale-0 transition-all cursor-help" title="Estado de Quintana Roo">
            </div>
        </div>
    </div>
</body>
</html>
