<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Acceso denegado");
}

// Fetch all documents with details of the owner
$stmt = $pdo->query("
    SELECT d.*, 
        CASE 
            WHEN d.entidad_tipo = 'deportista' THEN (SELECT CONCAT(nombre, ' ', apellidos) FROM deportistas WHERE id = d.entidad_id)
            WHEN d.entidad_tipo = 'entrenador' THEN (SELECT CONCAT(nombre, ' ', apellidos) FROM entrenadores WHERE id = d.entidad_id)
        END as propietario
    FROM documentos d
    ORDER BY d.subido_en DESC
");
$documentos = $stmt->fetchAll();

$doc_types = [
    'acta' => 'Acta de Nacimiento',
    'curp_doc' => 'CURP',
    'ine' => 'INE / Identificación',
    'medico' => 'Constancia Médica',
    'rfc_doc' => 'RFC / SAT',
    'comprobante' => 'Comprobante Domicilio',
    'titulo' => 'Certificación/Título',
    'seguro' => 'Seguro Médico'
];
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-6 lg:p-10 animate-fade-in-up">
    <!-- Breadcrumbs & Title (Standardized) -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-2 py-1 bg-white rounded-md border border-gray-100 shadow-soft">PANEL</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">REPOSITORIO DIGITAL</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">Archivo Central</h1>
        </div>
        <div>
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>

    <!-- Repository Card -->
    <div class="glass-card shadow-premium rounded-3xl overflow-hidden border border-white/20">
        <div class="px-8 py-6 bg-white/50 border-b border-gray-100 flex justify-between items-center">
             <h2 class="text-lg font-bold text-qroo-slate">Documentación del Sistema</h2>
        </div>

        <div class="table-container-premium">
            <table class="table w-full border-separate border-spacing-0">
                <thead class="bg-gray-50/80">
                    <tr>
                         <th class="py-5 px-8 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">Fecha de Carga</th>
                        <th class="py-5 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">Propietario del Expediente</th>
                        <th class="py-5 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">Clasificación / Estatus</th>
                        <th class="py-5 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">Vigencia</th>
                        <th class="py-5 px-6 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($documentos)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-20 opacity-20 italic font-bold">El repositorio se encuentra vacío.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($documentos as $doc): 
                            $status_class = 'bg-green-100 text-green-700 border-green-200';
                            $status_label = 'Válido';
                            if ($doc['estatus_doc'] === 'vencido') {
                                $status_class = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                $status_label = 'Vencido';
                            } elseif ($doc['estatus_doc'] === 'rechazado') {
                                $status_class = 'bg-red-100 text-red-700 border-red-200';
                                $status_label = 'Rechazado';
                            }
                        ?>
                            <tr class="hover:bg-qroo-maroon/5 transition-colors group">
                                <td class="py-4 px-8">
                                    <div class="text-xs font-bold text-gray-400"><?php echo date('d M, Y', strtotime($doc['subido_en'])); ?></div>
                                    <div class="text-[9px] opacity-40 uppercase"><?php echo date('H:i', strtotime($doc['subido_en'])); ?> hrs</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-qroo-slate group-hover:text-qroo-maroon transition-colors"><?php echo htmlspecialchars($doc['propietario'] ?? 'Sin asignar'); ?></div>
                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">
                                        <?php echo $doc['entidad_tipo'] == 'entrenador' ? 'Delegado Técnico' : 'Integrante Delegación'; ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col gap-1">
                                        <div class="text-xs font-extrabold text-qroo-slate uppercase tracking-tight"><?php echo htmlspecialchars($doc_types[$doc['tipo_documento']] ?? $doc['tipo_documento']); ?></div>
                                        <div class="badge <?php echo $status_class; ?> border text-[8px] font-bold px-2 py-1 uppercase"><?php echo $status_label; ?></div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-xs font-bold <?php echo ($doc['fecha_vencimiento'] && strtotime($doc['fecha_vencimiento']) < time()) ? 'text-red-500' : 'text-gray-400'; ?>">
                                        <?php echo $doc['fecha_vencimiento'] ? date('d/m/Y', strtotime($doc['fecha_vencimiento'])) : 'Sin vencimiento'; ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-right flex gap-1 justify-end">
                                    <a href="../common/download_file.php?id=<?php echo $doc['id']; ?>" class="btn btn-square btn-xs bg-white border-gray-200 text-qroo-maroon hover:bg-qroo-maroon hover:text-white shadow-sm" title="Descargar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
