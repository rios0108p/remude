<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/db.php';

$role = $_SESSION['role'] ?? null;
$type = $_GET['type'] ?? 'deportista';
$id = $_GET['id'] ?? 0;

if (!$id) {
    die("ID Inválido");
}

// Fetch person info
$table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
$stmt = $pdo->prepare("SELECT nombre, apellidos FROM $table WHERE id = ?");
$stmt->execute([$id]);
$person = $stmt->fetch();

if (!$person) {
    die("Persona no encontrada");
}

// Fetch existing documents
$stmt = $pdo->prepare("SELECT * FROM documentos WHERE entidad_tipo = ? AND entidad_id = ?");
$stmt->execute([$type, $id]);
$existing_docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Create a map of existing docs
$docs_map = [];
foreach ($existing_docs as $doc) {
    $docs_map[$doc['tipo_documento']] = $doc;
}

// Define document types
if ($type === 'entrenador') {
    $doc_types = [
        'ine' => ['label' => 'Identificación Oficial (INE)', 'required' => true, 'desc' => 'Credencial vigente por ambos lados'],
        'curp_doc' => ['label' => 'CURP (Formato PDF)', 'required' => true, 'desc' => 'Documento oficial del RENAPO'],
        'rfc_doc' => ['label' => 'Constancia Fiscal (SAT)', 'required' => true, 'desc' => 'Constancia de situación fiscal'],
        'comprobante' => ['label' => 'Comprobante de Domicilio', 'required' => true, 'desc' => 'No mayor a 3 meses'],
        'titulo' => ['label' => 'Certificación o Título', 'required' => false, 'desc' => 'Certificado deportivo o académico']
    ];
} else {
    $doc_types = [
        'acta' => ['label' => 'Acta de Nacimiento', 'required' => true, 'desc' => 'Acta certificada reciente'],
        'curp_doc' => ['label' => 'CURP (Formato PDF)', 'required' => true, 'desc' => 'Documento oficial del RENAPO'],
        'ine' => ['label' => 'Responsiva + INE Tutor', 'required' => true, 'desc' => 'Carta responsiva firmada junto con el INE del tutor'],
        'medico' => ['label' => 'Constancia Médica', 'required' => true, 'desc' => 'Certificado médico deportivo (Con caducidad)'],
        'escolar' => ['label' => 'Constancia / Credencial Escolar', 'required' => false, 'desc' => 'Documento o credencial escolar vigente']
    ];
}

// Calculate progress
$total_required = count(array_filter($doc_types, fn($d) => $d['required']));
$uploaded_required = 0;
foreach ($doc_types as $key => $val) {
    if ($val['required'] && isset($docs_map[$key])) {
        $uploaded_required++;
    }
}
$progress = $total_required > 0 ? round(($uploaded_required / $total_required) * 100) : 0;
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen bg-institutional">
    <main class="flex-grow p-6 lg:p-10">
    <!-- Header -->
    <div class="mb-8">
        <nav class="text-xs text-gray-400 uppercase tracking-widest mb-2">
            <a href="<?php echo ($role === 'admin') ? BASE_URL . '/modules/admin/dashboard.php' : BASE_URL . '/modules/entrenadores/dashboard.php'; ?>" class="hover:text-qroo-maroon transition">Panel</a> 
            <span class="mx-2">/</span>
            <span class="text-qroo-gold">Expediente Digital</span>
        </nav>
        <h1 class="text-4xl font-bold text-qroo-slate mb-2">Repositorio de Documentos</h1>
        <p class="text-sm text-gray-500">
            <span class="font-bold"><?php echo ($type === 'entrenador') ? 'Entrenador' : 'Atleta'; ?>:</span>
            <?php echo htmlspecialchars($person['nombre'] . ' ' . $person['apellidos']); ?>
        </p>
    </div>

    <!-- Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span><?php echo htmlspecialchars($_SESSION['success_message']); ?></span>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span><?php echo htmlspecialchars($_SESSION['error_message']); ?></span>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- Sticky Progress Bar -->
    <div class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl border-b border-white/60 shadow-lg mb-8 -mx-6 lg:-mx-10 px-6 lg:px-10 py-5">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-qroo-maroon to-qroo-gold flex items-center justify-center text-white shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-black text-qroo-slate uppercase tracking-widest">Progreso del Expediente</h3>
                        <p class="text-[10px] font-medium text-gray-500">
                            <?php 
                            if ($progress === 0) echo 'Inicia cargando tus documentos...';
                            elseif ($progress < 50) echo 'Buen inicio, continúa cargando...';
                            elseif ($progress < 100) echo '¡Casi listo! Faltan pocos documentos';
                            else echo '✓ Expediente completo';
                            ?>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-black <?php echo $progress < 100 ? 'text-qroo-maroon' : 'text-green-600'; ?>"><?php echo $progress; ?>%</div>
                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-wider"><?php echo $uploaded_required; ?>/<?php echo $total_required; ?> obligatorios</div>
                </div>
            </div>
            <div class="w-full h-4 bg-gray-100 rounded-full overflow-hidden shadow-inner relative">
                <div class="h-full bg-gradient-to-r from-qroo-maroon via-qroo-gold to-qroo-maroon transition-all duration-700 ease-out rounded-full relative overflow-hidden <?php echo $progress === 100 ? 'animate-pulse' : ''; ?>" style="width: <?php echo $progress; ?>%; background-size: 200% 100%;">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shimmer"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->

    <div class="glass-card rounded-2xl p-8 max-w-6xl">
        <div class="flex items-center gap-4 mb-8 pb-6 border-b">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-qroo-maroon to-qroo-gold flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-qroo-slate">Carga de Documentación Oficial</h2>
                <p class="text-xs text-gray-500 mt-1">Formatos admitidos: PDF • Máximo 10MB por archivo</p>
            </div>
        </div>

        <form action="process_upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
            <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <?php foreach ($doc_types as $key => $info): 
                    $uploaded = isset($docs_map[$key]) ? $docs_map[$key] : null;
                    $is_uploaded = $uploaded !== null;
                ?>
                <div class="bg-white rounded-2xl border-2 <?php echo $is_uploaded ? 'border-green-200' : 'border-gray-100'; ?> p-5 hover:shadow-lg transition">
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-bold text-sm text-qroo-slate mb-1"><?php echo $info['label']; ?></h3>
                            <?php if ($info['required']): ?>
                                <span class="badge badge-error badge-xs">OBLIGATORIO</span>
                            <?php else: ?>
                                <span class="badge badge-ghost badge-xs">OPCIONAL</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($is_uploaded): ?>
                            <span class="badge badge-success gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Cargado
                            </span>
                        <?php endif; ?>
                    </div>

                    <p class="text-xs text-gray-500 mb-4"><?php echo $info['desc']; ?></p>

                    <!-- Upload Zone -->
                    <label class="block border-2 border-dashed border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-qroo-maroon hover:bg-gray-50 transition">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="text-xs font-bold text-gray-600">Seleccionar archivo</p>
                        <p class="text-xs text-gray-400 mt-1">PDF hasta 10MB</p>
                        <input type="file" name="<?php echo $key; ?>" accept="application/pdf" class="hidden">
                    </label>

                    <?php if ($is_uploaded && isset($uploaded['ruta_archivo']) && !empty($uploaded['ruta_archivo'])): 
                        $filename = basename($uploaded['ruta_archivo']);
                        $file_url = "../../uploads/documentos/" . $filename;
                    ?>
                        <a href="<?php echo htmlspecialchars($file_url); ?>" target="_blank" class="btn btn-sm btn-outline btn-block mt-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Ver PDF
                        </a>
                    <?php endif; ?>

                    <!-- Expiry Date (Solo Constancia Médica) -->
                    <?php if ($key === 'medico'): ?>
                    <div class="mt-3">
                        <label class="text-xs text-gray-500 font-bold block mb-1">Fecha Vencimiento (opcional)</label>
                        <input type="date" name="expiry_<?php echo $key; ?>" value="<?php echo (isset($uploaded['fecha_vencimiento']) && $uploaded) ? htmlspecialchars($uploaded['fecha_vencimiento']) : ''; ?>" class="input input-bordered input-sm w-full">
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Actions -->
            <div class="flex justify-between items-center pt-6 border-t">
                <a href="javascript:history.back()" class="btn btn-ghost">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver
                </a>
                <button type="submit" class="btn bg-gradient-to-r from-qroo-maroon to-qroo-gold text-white border-none px-8">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    Guardar Documentos
                </button>
            </div>
        </form>
    </div>
    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div><!-- End drawer-content -->

<!-- Sidebar -->
<div class="drawer-side">
    <label for="my-drawer-2" class="drawer-overlay"></label>
    <?php 
    if ($role === 'admin') {
        include __DIR__ . '/../../includes/sidebar_admin.php';
    } elseif ($role === 'entrenador') {
        include __DIR__ . '/../../includes/sidebar_trainer.php';
    } else {
        echo '<div class="menu p-8 w-80 min-h-full sidebar-qroo text-white">
            <div class="text-sm font-bold mb-4">REGISTRO PÚBLICO</div>
            <li><a href="' . BASE_URL . '/index.php">Volver al Portal</a></li>
        </div>';
    }
    ?>
</div>
</div><!-- End drawer -->

<script>
// File validation
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            if (file.size > maxSize) {
                alert('El archivo es demasiado grande. Máximo 10MB.');
                this.value = '';
                return;
            }
            
            if (file.type !== 'application/pdf') {
                alert('Solo se permiten archivos PDF.');
                this.value = '';
                return;
            }
            
            // Show filename
            const label = this.closest('label');
            const p = label.querySelector('p.text-xs.font-bold');
            if (p) {
                p.textContent = file.name;
                p.classList.add('text-qroo-maroon');
            }
        }
    });
});
</script>
