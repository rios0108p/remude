<?php
/**
 * Generador de Ficha de Registro en PDF
 * Sistema simplificado sin dependencias externas
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Verificar que el usuario esté autenticado o que sea un registro reciente (vía ID)
// Nota: En un entorno de producción, esto debería estar más protegido (ej. vía hash/token)
if (!isset($_SESSION['user_id']) && !isset($_GET['id'])) {
    die("Acceso denegado. Debe iniciar sesión.");
}

$type = $_GET['type'] ?? 'deportista';
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID no especificado");
}

// Obtener datos del registro
$table = ($type === 'entrenador') ? 'entrenadores' : 'deportistas';
$stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    die("Registro no encontrado");
}

// Obtener datos adicionales
if ($type === 'deportista') {
    // Obtener disciplina
    $stmt = $pdo->prepare("SELECT nombre FROM disciplinas WHERE id = ?");
    $stmt->execute([$data['disciplina_id']]);
    $disciplina = $stmt->fetchColumn() ?: 'N/A';
    
    // Obtener logros (RedQ)
    $stmt = $pdo->prepare("SELECT * FROM logros_deportivos WHERE deportista_id = ? ORDER BY fecha_logro DESC");
    $stmt->execute([$id]);
    $logros = $stmt->fetchAll();

    // Obtener espacios (RedQ)
    $stmt = $pdo->prepare("SELECT * FROM deportista_espacios WHERE deportista_id = ?");
    $stmt->execute([$id]);
    $espacios = $stmt->fetchAll();
    
    // Obtener categoría
    $stmt = $pdo->prepare("SELECT nombre FROM categorias WHERE id = ?");
    $stmt->execute([$data['categoria_id']]);
    $categoria = $stmt->fetchColumn() ?: 'N/A';
    
    // Obtener entrenador
    if ($data['entrenador_id']) {
        $stmt = $pdo->prepare("SELECT nombre, apellidos FROM entrenadores WHERE id = ?");
        $stmt->execute([$data['entrenador_id']]);
        $entrenador = $stmt->fetch();
        $nombre_entrenador = $entrenador ? $entrenador['nombre'] . ' ' . $entrenador['apellidos'] : 'N/A';
    } else {
        $nombre_entrenador = 'Sin asignar';
    }
}

// Generar HTML para la ficha
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ficha REMUDE &mdash; Registro Municipal de Deportistas</title>
    <style>
        /* ====================================
           @page margin:0 suprime el encabezado
           y pie de página del navegador (URL)
           ==================================== */
        @page {
            size: A4;
            margin: 0;
        }
        @media print {
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }

        * { box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #222;
            background: #fff;
            /* Padding manual para compensar margin:0 */
            padding: 13mm 14mm 13mm 14mm;
        }

        /* ===== HEADER ===== */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #60021c;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-logos {
            display: table-cell;
            vertical-align: middle;
            width: 70%;
        }
        .header-logos-inner {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-logos-inner img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }
        .header-text h1 {
            color: #60021c;
            font-size: 16pt;
            font-weight: 900;
            margin: 0 0 2px 0;
        }
        .header-text h2 {
            color: #b89c62;
            font-size: 9.5pt;
            font-weight: 700;
            margin: 0 0 2px 0;
        }
        .header-text p {
            color: #666;
            font-size: 7.5pt;
            margin: 0;
        }
        .header-qr {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 30%;
        }
        .header-qr img {
            width: 80px;
            height: 80px;
            border: 2px solid #b89c62;
            border-radius: 4px;
            padding: 2px;
        }
        .header-qr p {
            font-size: 6pt;
            font-weight: bold;
            color: #60021c;
            text-transform: uppercase;
            text-align: center;
            margin: 3px 0 0 0;
            letter-spacing: 0.5px;
        }

        /* ===== FOTO ===== */
        .foto-perfil { text-align: center; margin: 12px 0; }
        .foto-perfil img {
            width: 140px;
            height: 140px;
            border-radius: 10px;
            border: 3px solid #60021c;
            object-fit: cover;
        }

        /* ===== NOMBRE / TIPO ===== */
        .nombre-completo {
            text-align: center;
            font-size: 16pt;
            font-weight: 900;
            color: #60021c;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 8px 0 2px 0;
        }
        .tipo-perfil {
            text-align: center;
            font-size: 9pt;
            color: #b89c62;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 14px;
        }

        /* ===== SECCIONES ===== */
        .seccion { margin-bottom: 14px; }
        .seccion-titulo {
            background-color: #60021c;
            color: #ffffff;
            padding: 6px 12px;
            font-weight: bold;
            font-size: 8.5pt;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 3px 3px 0 0;
            margin-bottom: 0;
        }

        /* ===== CAMPOS ===== */
        .grid-2 { display: table; width: 100%; }
        .grid-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 12px;
        }
        .grid-col:last-child { padding-right: 0; }
        .campo {
            padding: 4px 0;
            border-bottom: 1px solid #f0e8e8;
        }
        .campo-label {
            font-size: 6.5pt;
            font-weight: bold;
            color: #60021c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
        }
        .campo-valor {
            font-size: 9.5pt;
            color: #222;
            font-weight: 500;
        }

        /* ===== TABLAS UNIFICADAS ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            margin-top: 0;
        }
        table th {
            background-color: #60021c !important;
            color: #ffffff !important;
            padding: 6px 10px;
            text-align: left;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #4a0015;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        table td {
            padding: 5px 10px;
            border: 1px solid #d9c5c5;
            color: #333;
            vertical-align: middle;
            font-size: 8.5pt;
        }
        table tbody tr:nth-child(even) td {
            background-color: #fdf6f6 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Tallas: centradas */
        .tabla-tallas td { text-align: center; font-weight: 600; }
        .talla-lbl {
            display: block;
            font-size: 6.5pt;
            color: #60021c;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 1px;
        }
        .talla-val {
            font-size: 11pt;
            font-weight: 900;
            color: #222;
        }

        /* ===== WATERMARK ===== */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 420px;
            opacity: 0.04;
            z-index: -1;
            pointer-events: none;
        }

        /* ===== FOOTER INSTITUCIONAL ===== */
        .doc-footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 2px solid #60021c;
            display: table;
            width: 100%;
        }
        .doc-footer-left {
            display: table-cell;
            vertical-align: middle;
        }
        .doc-footer-left p {
            font-size: 7pt;
            color: #666;
            margin: 1px 0;
        }
        .doc-footer-left strong { color: #60021c; }
        .doc-footer-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }
        .doc-footer-right p {
            font-size: 6.5pt;
            color: #aaa;
            margin: 1px 0;
            font-style: italic;
        }
    </style>
</head>
<body>
    <img src="' . BASE_URL . '/assets/img/remudelogo.png" class="watermark">
    
    <div class="header">
        <div class="header-logos">
            <div class="header-logos-inner">
                <img src="' . BASE_URL . '/assets/img/bacalarlogo.jpeg" alt="Bacalar">
                <div class="header-text">
                    <h1>REMUDE BACALAR</h1>
                    <h2>Registro Municipal de Deportistas</h2>
                    <p>Ficha de Registro Oficial &bull; H. Ayuntamiento de Bacalar, Quintana Roo</p>
                </div>
                <img src="' . BASE_URL . '/assets/img/pueblomagicologo.jpeg" alt="Pueblo Mágico" style="opacity:0.85;">
            </div>
        </div>
        <div class="header-qr">
            ';
            $verify_url = urlencode((isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . BASE_URL . "/verify.php?uuid=" . ($data['verification_uuid'] ?? 'invalid'));
            $qr_url = "https://quickchart.io/qr?text=$verify_url&size=200&light=ffffff&dark=60021c&margin=2";
            $html .= '
            <img src="' . $qr_url . '">
            <p>Verificación Digital</p>
        </div>
    </div>
    
    ' . (!empty($data['foto_perfil']) ? '
    <div class="foto-perfil">
        <img src="' . BASE_URL . '/uploads/fotos_perfil/' . htmlspecialchars($data['foto_perfil']) . '" alt="Foto de perfil">
    </div>
    ' : '') . '
    
    <div class="nombre-completo">' . htmlspecialchars($data['nombre'] . ' ' . $data['apellidos']) . '</div>
    <div class="tipo-perfil">' . strtoupper(str_replace('_', ' ', $data['tipo_perfil'] ?? $type)) . '</div>
    
    <div class="seccion">
        <div class="seccion-titulo">DATOS GENERALES</div>
        <div class="grid-2">
            <div class="grid-col">
                <div class="campo">
                    <div class="campo-label">CURP</div>
                    <div class="campo-valor">' . htmlspecialchars($data['curp']) . '</div>
                </div>
                <div class="campo">
                    <div class="campo-label">Nombre Completo</div>
                    <div class="campo-valor">' . htmlspecialchars($data['nombre'] . ' ' . $data['apellidos']) . '</div>
                </div>
                <div class="campo">
                    <div class="campo-label">Género</div>
                    <div class="campo-valor">' . htmlspecialchars($data['genero']) . '</div>
                </div>
                <div class="campo">
                    <div class="campo-label">Fecha de Nacimiento</div>
                    <div class="campo-valor">' . htmlspecialchars($data['fecha_nacimiento']) . '</div>
                </div>
            </div>
            <div class="grid-col">
                <div class="campo">
                    <div class="campo-label">Teléfono</div>
                    <div class="campo-valor">' . htmlspecialchars($data['telefono']) . '</div>
                </div>
                <div class="campo">
                    <div class="campo-label">Correo Electrónico</div>
                    <div class="campo-valor">' . htmlspecialchars($data['email']) . '</div>
                </div>
                <div class="campo">
                    <div class="campo-label">Municipio</div>
                    <div class="campo-valor">' . htmlspecialchars($data['municipio_residencia']) . '</div>
                </div>
            </div>
        </div>
    </div>
    
    ' . ($type === 'deportista' ? '
    <div class="seccion">
        <div class="seccion-titulo">INFORMACIÓN DEPORTIVA</div>
        <div class="campo">
            <div class="campo-label">Disciplina</div>
            <div class="campo-valor">' . htmlspecialchars($disciplina) . '</div>
        </div>
        <div class="campo">
            <div class="campo-label">Categoría</div>
            <div class="campo-valor">' . htmlspecialchars($categoria) . '</div>
        </div>
        <div class="campo">
            <div class="campo-label">Rol / Función</div>
            <div class="campo-valor">' . htmlspecialchars($data['rol']) . '</div>
        </div>
        <div class="campo">
            <div class="campo-label">Entrenador Asignado</div>
            <div class="campo-valor">' . htmlspecialchars($nombre_entrenador) . '</div>
        </div>
    </div>
    ' : '') . '
    
    ' . (!empty($data['nivel_estudios']) || !empty($data['institucion_escolar']) ? '
    <div class="seccion">
        <div class="seccion-titulo">DATOS ESCOLARES</div>
        <div class="grid-2">
            <div class="grid-col">
                ' . (!empty($data['nivel_estudios']) ? '
                <div class="campo">
                    <div class="campo-label">Nivel de Estudios</div>
                    <div class="campo-valor">' . htmlspecialchars($data['nivel_estudios']) . '</div>
                </div>
                ' : '') . '
                ' . (!empty($data['institucion_escolar']) ? '
                <div class="campo">
                    <div class="campo-label">Institución Escolar</div>
                    <div class="campo-valor">' . htmlspecialchars($data['institucion_escolar']) . '</div>
                </div>
                ' : '') . '
                ' . (!empty($data['carrera']) ? '
                <div class="campo">
                    <div class="campo-label">Carrera</div>
                    <div class="campo-valor">' . htmlspecialchars($data['carrera']) . '</div>
                </div>
                ' : '') . '
            </div>
            <div class="grid-col">
                ' . (!empty($data['grado_semestre']) ? '
                <div class="campo">
                    <div class="campo-label">Grado / Semestre</div>
                    <div class="campo-valor">' . htmlspecialchars($data['grado_semestre']) . '</div>
                </div>
                ' : '') . '
                ' . (!empty($data['promedio_academico']) ? '
                <div class="campo">
                    <div class="campo-label">Promedio Académico</div>
                    <div class="campo-valor">' . htmlspecialchars($data['promedio_academico']) . '</div>
                </div>
                ' : '') . '
                ' . (!empty($data['matricula_atleta']) ? '
                <div class="campo">
                    <div class="campo-label">Matrícula de Atletas</div>
                    <div class="campo-valor">' . htmlspecialchars($data['matricula_atleta']) . '</div>
                </div>
                ' : '') . '
            </div>
        </div>
    </div>
    ' : '') . '

    <!-- TALLA DE VESTIMENTA -->
    <div class="seccion">
        <div class="seccion-titulo">TALLA DE VESTIMENTA</div>
        <table class="tabla-tallas">
            <thead>
                <tr>
                    <th>Chamarra</th><th>Playera</th><th>Camisa</th>
                    <th>Pants</th><th>Short</th><th>Pantalón</th>
                    <th>Zapato</th><th>Tenis</th><th>Sandalia</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_chamarra'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_playera'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_camisa'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_pants'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_short'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_pantalon'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_zapato'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_tenis'] ?? '-') . '</span></td>
                    <td><span class="talla-val">' . htmlspecialchars($data['talla_sandalia'] ?? '-') . '</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    ' . ($type === 'deportista' && !empty($logros) ? '
    <div class="seccion">
        <div class="seccion-titulo">MEJORES RESULTADOS DEPORTIVOS OBTENIDOS</div>
        <table>
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Evento</th>
                    <th>Sede</th>
                    <th>Modalidad</th>
                    <th>Lugar / Puesto</th>
                </tr>
            </thead>
            <tbody>
            ' . implode('', array_map(function($l) {
                return '<tr>
                    <td>' . substr($l['fecha_logro'], 0, 4) . '</td>
                    <td>' . htmlspecialchars($l['evento']) . '</td>
                    <td>' . htmlspecialchars($l['sede']) . '</td>
                    <td>' . htmlspecialchars($l['modalidad']) . '</td>
                    <td style="font-weight:bold; color:#60021c;">' . htmlspecialchars($l['posicion']) . '</td>
                </tr>';
            }, $logros)) . '
            </tbody>
        </table>
    </div>
    ' : '') . '

    ' . ($type === 'deportista' ? '
    <div class="seccion">
        <div class="seccion-titulo">DISCIPLINAS DEL DEPORTISTA</div>
        <table>
            <thead>
                <tr>
                    <th>Disciplina</th>
                    <th>Categoría</th>
                    <th>Rol</th>
                    <th>Entrenador Asignado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>' . htmlspecialchars($disciplina) . '</td>
                    <td>' . htmlspecialchars($categoria) . '</td>
                    <td>' . htmlspecialchars($data['rol']) . '</td>
                    <td>' . htmlspecialchars($nombre_entrenador) . '</td>
                </tr>
            </tbody>
        </table>
    </div>
    ' : '') . '
    
    <div class="doc-footer">
        <div class="doc-footer-left">
            <p><strong>REMUDE Bacalar</strong> &mdash; Registro Municipal de Deportistas</p>
            <p>H. Ayuntamiento de Bacalar, Quintana Roo &bull; Dirección de Deportes</p>
            <p>Folio: ' . strtoupper(substr(md5($id . $type), 0, 10)) . ' &bull; Generado: ' . date('d/m/Y H:i') . '</p>
        </div>
        <div class="doc-footer-right">
            <p>Documento Oficial</p>
            <p>Gobierno Municipal</p>
        </div>
    </div>
</body>
</html>
';

// Configurar headers para descarga de PDF
header('Content-Type: text/html; charset=UTF-8');

// Por ahora, mostrar HTML (luego se puede convertir a PDF con herramientas del servidor)
echo $html;

// Opción para imprimir a PDF desde el navegador
echo '
<script>
    // Auto-abrir diálogo de impresión
    window.onload = function() {
        // Dar tiempo para que carguen las imágenes (incluyendo el QR)
        setTimeout(function() {
            // Cambiar el título para que el navegador muestre "Ficha REMUDE" en el pie de página
            var originalTitle = document.title;
            document.title = "Ficha REMUDE \u2014 Registro Municipal de Deportistas";
            window.print();
            // Restaurar título original después de imprimir
            setTimeout(function() { document.title = originalTitle; }, 1000);
        }, 800);
    };
</script>
';
?>
