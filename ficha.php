<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/config.php';

// Auth Check (Public profile or auth required? Usually auth)
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado");
}

$id = $_GET['id'] ?? 0;
// Fetch Athlete Data with relations
$stmt = $pdo->prepare("
    SELECT d.*, e.nombre as entrenador_nombre, e.apellidos as entrenador_apellidos, 
           dis.nombre as disciplina, cat.nombre as categoria, per.nombre as periodo
    FROM deportistas d
    LEFT JOIN entrenadores e ON d.entrenador_id = e.id
    LEFT JOIN disciplinas dis ON d.disciplina_id = dis.id
    LEFT JOIN categorias cat ON d.categoria_id = cat.id
    LEFT JOIN periodos per ON d.periodo_id = per.id
    WHERE d.id = ?
");
$stmt->execute([$id]);
$athlete = $stmt->fetch();

if (!$athlete) die("Deportista no encontrado");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRE - Ficha Institucional: <?php echo htmlspecialchars($athlete['nombre']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --qroo-maroon: #60021c;
            --qroo-maroon-dark: #4a0115;
            --qroo-gold: #b89c62;
            --qroo-gold-light: #d4af37;
            --qroo-slate: #1e293b;
        }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: var(--qroo-slate); }
        .font-display { font-family: 'Outfit', sans-serif; }
        
        .id-card {
            width: 850px;
            background: white;
            margin: 60px auto;
            border-radius: 48px;
            overflow: hidden;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.1);
            position: relative;
            border: 1px solid rgba(255,255,255,0.8);
        }
        
        .header-bg {
            background: linear-gradient(135deg, var(--qroo-maroon) 0%, var(--qroo-maroon-dark) 100%);
            height: 220px;
            position: relative;
            overflow: hidden;
        }

        .header-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 24px 24px;
        }

        .header-bg::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, rgba(0,0,0,0.1), transparent);
        }

        .profile-photo-container {
            position: absolute;
            top: 110px;
            left: 64px;
            z-index: 20;
        }
        
        .profile-photo {
            width: 190px;
            height: 190px;
            border-radius: 54px;
            background: #fff;
            padding: 10px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .photo-inner {
            width: 100%;
            height: 100%;
            border-radius: 44px;
            background: linear-gradient(135deg, var(--qroo-slate) 0%, #000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 64px;
            font-weight: 900;
            position: relative;
            overflow: hidden;
        }

        .qr-section {
            position: absolute;
            top: 48px;
            right: 64px;
            z-index: 20;
        }

        .qr-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 16px;
            border-radius: 32px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .watermark {
            position: absolute;
            right: -80px;
            bottom: -80px;
            font-family: 'Outfit', sans-serif;
            font-size: 350px;
            font-weight: 900;
            color: rgba(96, 2, 28, 0.02);
            pointer-events: none;
            user-select: none;
        }

        .data-label {
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .data-value {
            font-size: 15px;
            font-weight: 800;
            color: var(--qroo-slate);
            background: #f1f5f9;
            padding: 14px 20px;
            border-radius: 18px;
            border: 1px solid rgba(0,0,0,0.02);
        }

        @media print {
            body { background: white; margin: 0; padding: 0; }
            .no-print { display: none; }
            .id-card { 
                margin: 0; 
                box-shadow: none !important;
                border: none;
                border-radius: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <div class="id-card" id="documento">
        <div class="watermark">QROO</div>
        
        <!-- Header -->
        <div class="header-bg p-12 flex justify-between">
            <div class="flex items-center gap-6 z-10">
                <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center text-[var(--qroo-maroon)] text-4xl font-black shadow-2xl border border-white/50">
                    B
                </div>
                <div>
                    <h2 class="text-white text-3xl font-black tracking-tight font-display mb-1">BACALAR</h2>
                    <p class="text-white/60 text-[10px] font-black uppercase tracking-[0.4em]">DEPORTE COMPETITIVO</p>
                </div>
            </div>
            
            <div class="qr-section">
                <div class="qr-box border-2 border-qroo-gold/20 shadow-xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode(BASE_URL . '/ficha.php?id=' . $id); ?>&color=60021c&bgcolor=ffffff&qzone=2" alt="Validación" width="100" height="100" class="rounded-xl">
                </div>
            </div>

        </div>

        <div class="pt-28 px-16 pb-16">
            <!-- Profile Info Row -->
            <div class="flex items-start mb-16">
                <div class="profile-photo-container">
                    <div class="profile-photo">
                        <div class="photo-inner bg-qroo-slate">
                            <?php if (!empty($athlete['foto_perfil'])): ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/<?php echo $athlete['foto_perfil']; ?>" class="w-full h-full object-cover rounded-[2.5rem]" />
                            <?php else: ?>
                                <?php echo strtoupper(substr($athlete['nombre'], 0, 1) . substr($athlete['apellidos'] ?? 'A', 0, 1)); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="ml-60 pt-2 flex-1">
                    <?php 
                    $status = $athlete['estatus'] ?? 'pendiente';
                    $badge_class = 'bg-slate-100 text-slate-500';
                    $indicator_class = 'bg-slate-400';
                    $status_label = 'REGISTRO PENDIENTE';

                    if($status == 'validado') {
                        $badge_class = 'bg-green-50 text-green-600 border-green-100';
                        $indicator_class = 'bg-green-500';
                        $status_label = 'EXPEDIENTE CERTIFICADO';
                    } else if($status == 'revision') {
                        $badge_class = 'bg-yellow-50 text-yellow-600 border-yellow-100';
                        $indicator_class = 'bg-yellow-500 animate-pulse';
                        $status_label = 'EN VALIDACIÓN TÉCNICA';
                    } else if($status == 'rechazado') {
                        $badge_class = 'bg-red-50 text-red-600 border-red-100';
                        $indicator_class = 'bg-red-500';
                        $status_label = 'REGISTRO DENEGADO';
                    }
                    ?>
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full border <?php echo $badge_class; ?> mb-6">
                        <span class="w-2.5 h-2.5 rounded-full <?php echo $indicator_class; ?>"></span>
                        <span class="text-[10px] font-black uppercase tracking-widest"><?php echo $status_label; ?></span>
                    </div>

                    <h1 class="text-6xl font-black text-slate-900 tracking-tighter mb-4 leading-[0.9] font-display">
                        <?php echo htmlspecialchars($athlete['nombre']); ?><br>
                        <span class="text-[var(--qroo-maroon)]"><?php echo htmlspecialchars($athlete['apellidos']); ?></span>
                    </h1>
                    
                    <div class="flex items-center gap-4">
                        <span class="text-xl font-bold text-slate-300 uppercase tracking-widest"><?php echo htmlspecialchars($athlete['rol']); ?></span>
                        <span class="w-2 h-2 rounded-full bg-qroo-gold"></span>
                        <span class="text-xl font-black text-[var(--qroo-maroon)] uppercase tracking-tight"><?php echo htmlspecialchars($athlete['disciplina'] ?? 'ATLETA'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Technical Data Grid -->
            <div class="grid grid-cols-2 gap-x-12 gap-y-10 border-t border-slate-100 pt-16">
                <div class="flex flex-col">
                    <span class="data-label text-slate-400">Identidad Digital (CURP)</span>
                    <span class="data-value font-mono tracking-widest uppercase"><?php echo htmlspecialchars($athlete['curp']); ?></span>
                </div>
                <div class="flex flex-col">
                    <span class="data-label text-slate-400">Responsable Técnico</span>
                    <span class="data-value uppercase"><?php echo htmlspecialchars($athlete['entrenador_nombre'] . ' ' . $athlete['entrenador_apellidos']); ?></span>
                </div>
                <div class="flex flex-col">
                    <span class="data-label text-slate-400">Categoría Oficial</span>
                    <span class="data-value uppercase"><?php echo htmlspecialchars($athlete['categoria']); ?></span>
                </div>
                <div class="flex flex-col">
                    <span class="data-label text-slate-400">Ciclo Deportivo</span>
                    <span class="data-value uppercase"><?php echo htmlspecialchars($athlete['periodo']); ?></span>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-20 pt-10 border-t border-slate-100 flex justify-between items-end">
                <div class="space-y-3">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em]">SISTEMA INTEGRAL DE REGISTRO DEPORTIVO • BACALAR</p>
                    <div class="flex gap-1.5">
                        <div class="h-1.5 w-16 rounded-full bg-[var(--qroo-maroon)]"></div>
                        <div class="h-1.5 w-6 rounded-full bg-[var(--qroo-gold)]"></div>
                        <div class="h-1.5 w-3 rounded-full bg-slate-200"></div>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[8px] text-slate-300 font-mono font-bold uppercase">Hash Digital: <?php echo strtoupper(hash('crc32', $id . $athlete['curp'])); ?>_<?php echo $id; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="max-w-[850px] mx-auto flex justify-center gap-6 no-print pb-28">
        <a href="javascript:history.back()" class="flex items-center gap-2 px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-qroo-maroon transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Volver
        </a>
        <button onclick="window.print()" class="bg-slate-900 text-white px-12 py-5 rounded-[2rem] shadow-2xl hover:bg-qroo-maroon hover:translate-y-[-4px] transition-all duration-300 font-black uppercase tracking-widest text-xs flex items-center gap-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            Imprimir Certificado
        </button>
    </div>
</body>
</html>
