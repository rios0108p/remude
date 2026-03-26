<?php
/**
 * Generador de Gafete / Credencial de Identificación
 * REMUDE — Registro Municipal de Deportistas
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user_id']) && !isset($_GET['id'])) {
    die("Acceso denegado. Debe iniciar sesión.");
}

$type = $_GET['type'] ?? 'deportista';
$id   = $_GET['id'] ?? null;

if (!$id) {
    die("ID no especificado.");
}

$table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
$stmt  = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die("Registro no encontrado.");
}

// Extra para deportista
$disciplina = 'N/A';
$categoria  = 'N/A';
if ($type === 'deportista') {
    if (!empty($data['disciplina_id'])) {
        $s = $pdo->prepare("SELECT nombre FROM disciplinas WHERE id = ?");
        $s->execute([$data['disciplina_id']]);
        $disciplina = $s->fetchColumn() ?: 'N/A';
    }
    if (!empty($data['categoria_id'])) {
        $s = $pdo->prepare("SELECT nombre FROM categorias WHERE id = ?");
        $s->execute([$data['categoria_id']]);
        $categoria = $s->fetchColumn() ?: 'N/A';
    }
}

// Construir QR
$qr_url = '';
$uuid = $data['verification_uuid'] ?? null;

if (empty($uuid)) {
    // Generar UUID sobre la marcha si falta
    $uuid = bin2hex(random_bytes(16));
    try {
        $pdo->prepare("UPDATE $table SET verification_uuid = ? WHERE id = ?")->execute([$uuid, $id]);
        $data['verification_uuid'] = $uuid;
    } catch (Exception $e) {
        $uuid = null; // Si la tabla no tiene la columna aún
    }
}

if (!empty($uuid)) {
    $protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host       = $_SERVER['HTTP_HOST'];
    $verify_url = $protocol . '://' . $host . BASE_URL . '/verify.php?uuid=' . $uuid;
    // Utilizamos api.qrserver.com en lugar de quickchart por mayor estabilidad
    $qr_url     = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($verify_url) . '&color=60021c&bgcolor=ffffff&margin=1';
}

// Datos de la foto
$foto_url = '';
if (!empty($data['foto_perfil'])) {
    $foto_path = __DIR__ . '/../../uploads/fotos_perfil/' . $data['foto_perfil'];
    if (file_exists($foto_path)) {
        $foto_url = BASE_URL . '/uploads/fotos_perfil/' . htmlspecialchars($data['foto_perfil']);
    }
}

$nombre_completo = htmlspecialchars(($data['apellido_paterno'] ?? '') . ' ' . ($data['apellido_materno'] ?? '') . ', ' . $data['nombre']);
$tipo_label      = strtoupper(str_replace('_', ' ', $data['tipo_perfil'] ?? $type));
$curp            = htmlspecialchars($data['curp'] ?? '');
$municipio       = htmlspecialchars($data['municipio_residencia'] ?? 'BACALAR');
$estatus         = strtoupper($data['estatus'] ?? 'PENDIENTE');
$estatus_color   = $estatus === 'VALIDADO' ? '#10b981' : ($estatus === 'RECHAZADO' ? '#ef4444' : '#f59e0b');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gafete — <?php echo $nombre_completo; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 24px;
            padding: 40px 20px;
        }

        .gafete-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        /* === CREDENCIAL FRENTE === */
        .gafete {
            width: 340px;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            position: relative;
        }

        .gafete-header {
            background: linear-gradient(135deg, #60021c 0%, #4a0115 100%);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .gafete-header::after {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            background: rgba(184,156,98,0.15);
            border-radius: 50%;
        }

        .gafete-header .sistema-nombre {
            color: white;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .gafete-header .sistema-subtitulo {
            color: rgba(255,255,255,0.65);
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .gafete-header .gold-badge {
            background: linear-gradient(135deg, #b89c62, #d4af37);
            color: white;
            font-size: 7px;
            font-weight: 900;
            letter-spacing: 1.5px;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        /* Franja dorada */
        .gafete-stripe {
            height: 5px;
            background: linear-gradient(90deg, #b89c62, #d4af37, #b89c62);
        }

        .gafete-body {
            padding: 20px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .foto-wrap {
            flex-shrink: 0;
        }
        .foto-wrap img,
        .foto-placeholder {
            width: 90px;
            height: 110px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #60021c;
        }
        .foto-placeholder {
            background: linear-gradient(135deg, #1e293b, #334155);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 900;
            color: white;
            letter-spacing: -2px;
        }

        .gafete-info {
            flex: 1;
            min-width: 0;
        }
        .nombre {
            font-size: 13px;
            font-weight: 900;
            color: #1e293b;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            word-break: break-word;
        }
        .tipo-badge {
            display: inline-block;
            background: #60021c;
            color: white;
            font-size: 7px;
            font-weight: 900;
            letter-spacing: 2px;
            padding: 3px 10px;
            border-radius: 20px;
            margin: 6px 0 10px 0;
            text-transform: uppercase;
        }
        .field {
            margin-bottom: 6px;
        }
        .field-label {
            font-size: 7px;
            font-weight: 900;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        .field-value {
            font-size: 9px;
            font-weight: 700;
            color: #1e293b;
            font-family: 'Courier New', monospace;
            line-height: 1.3;
            word-break: break-all;
        }

        .gafete-footer {
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .qr-section {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qr-section img {
            width: 52px;
            height: 52px;
            border-radius: 6px;
            border: 1.5px solid #e2e8f0;
        }
        .qr-placeholder {
            width: 52px; height: 52px;
            background: #f1f5f9;
            border-radius: 6px;
            border: 1.5px dashed #cbd5e1;
            display: flex; align-items: center; justify-content: center;
            font-size: 7px; color: #94a3b8; font-weight: 700; text-align: center; line-height: 1.2;
        }
        .qr-text {
            font-size: 7px;
            font-weight: 900;
            color: #60021c;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.4;
        }

        .estatus-section {
            text-align: right;
        }
        .estatus-dot {
            display: inline-block;
            width: 10px; height: 10px;
            border-radius: 50%;
            vertical-align: middle;
            margin-right: 4px;
        }
        .estatus-text {
            font-size: 7px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .folio {
            font-size: 8px;
            color: #94a3b8;
            font-weight: 700;
            margin-top: 4px;
            font-family: monospace;
        }

        /* Detalles deportivos / bajo QR */
        .sport-info {
            padding: 0 20px 14px 20px;
            display: flex;
            gap: 12px;
        }
        .sport-chip {
            background: #f0fdf4;
            border: 1.5px solid #86efac;
            color: #16a34a;
            font-size: 7px;
            font-weight: 900;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .cat-chip {
            background: #eff6ff;
            border: 1.5px solid #93c5fd;
            color: #1d4ed8;
            font-size: 7px;
            font-weight: 900;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* === Acciones (solo pantalla) === */
        .actions {
            display: flex;
            gap: 12px;
        }
        .btn-print {
            background: #60021c;
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(96,2,28,0.3);
        }
        .btn-back {
            background: white;
            color: #60021c;
            border: 2px solid #60021c;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        @media print {
            body { background: #f1f5f9 !important; padding: 20px; }
            .actions { display: none !important; }
            .gafete { box-shadow: none; border: 1px solid #e2e8f0; }
            
            /* CRÍTICO: Forzar que los colores e imágenes de fondo se impriman */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            /* Asegurar que los gradientes se impriman */
            .gafete-header {
                background: #60021c !important;
                background: linear-gradient(135deg, #60021c 0%, #4a0115 100%) !important;
            }
            .gafete-stripe {
                background: linear-gradient(90deg, #b89c62, #d4af37, #b89c62) !important;
            }
            .tipo-badge {
                background: #60021c !important;
                color: white !important;
            }
            .gold-badge {
                background: #b89c62 !important;
                color: white !important;
            }
            .sport-chip {
                background: #f0fdf4 !important;
                border-color: #86efac !important;
            }
            .cat-chip {
                background: #eff6ff !important;
                border-color: #93c5fd !important;
            }
        }
    </style>
</head>
<body>

<div class="gafete-container">
    <!-- FRENTE DEL GAFETE -->
    <div class="gafete">
        <div class="gafete-header">
            <div>
                <div class="sistema-nombre">REMUDE</div>
                <div class="sistema-subtitulo">Registro Municipal de Deportistas</div>
            </div>
            <div class="gold-badge">Bacalar, Q.Roo</div>
        </div>
        <div class="gafete-stripe"></div>

        <div class="gafete-body">
            <div class="foto-wrap">
                <?php if ($foto_url): ?>
                    <img src="<?php echo $foto_url; ?>" alt="Foto">
                <?php else: ?>
                    <div class="foto-placeholder">
                        <?php echo strtoupper(substr($data['nombre'] ?? 'D', 0, 1) . substr($data['apellido_paterno'] ?? 'D', 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="gafete-info">
                <div class="nombre"><?php echo $nombre_completo; ?></div>
                <div class="tipo-badge"><?php echo $tipo_label; ?></div>

                <div class="field">
                    <div class="field-label">CURP</div>
                    <div class="field-value"><?php echo $curp; ?></div>
                </div>
                <div class="field">
                    <div class="field-label">Municipio</div>
                    <div class="field-value"><?php echo $municipio; ?></div>
                </div>
                <div class="field">
                    <div class="field-label">Celular</div>
                    <div class="field-value"><?php echo htmlspecialchars($data['celular'] ?? 'N/A'); ?></div>
                </div>
            </div>
        </div>

        <?php if ($type === 'deportista' && ($disciplina !== 'N/A' || $categoria !== 'N/A')): ?>
        <div class="sport-info">
            <?php if ($disciplina !== 'N/A'): ?>
                <span class="sport-chip"><?php echo htmlspecialchars($disciplina); ?></span>
            <?php endif; ?>
            <?php if ($categoria !== 'N/A'): ?>
                <span class="cat-chip"><?php echo htmlspecialchars($categoria); ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="gafete-footer">
            <div class="qr-section">
                <?php if ($qr_url): ?>
                    <img src="<?php echo $qr_url; ?>" alt="QR Verificación">
                <?php else: ?>
                    <div class="qr-placeholder">Sin<br>UUID</div>
                <?php endif; ?>
                <div class="qr-text">Escanea<br>para<br>verificar</div>
            </div>
            <div class="estatus-section">
                <div>
                    <span class="estatus-dot" style="background:<?php echo $estatus_color; ?>;"></span>
                    <span class="estatus-text" style="color:<?php echo $estatus_color; ?>;"><?php echo $estatus; ?></span>
                </div>
                <div class="folio">ID #<?php echo str_pad($id, 5, '0', STR_PAD_LEFT); ?> &bull; <?php echo date('Y'); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="actions">
    <button class="btn-print" onclick="window.print()">🖨️ Imprimir Gafete</button>
    <a href="javascript:history.back()" class="btn-back">← Volver</a>
</div>

</body>
</html>
