<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

$error = "";
$success = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $disciplina_id = !empty($_POST['disciplina_id']) ? $_POST['disciplina_id'] : null;

    if ($action === 'add' || $action === 'edit') {
        if (empty($nombre)) {
            $error = "El nombre es obligatorio.";
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO categorias (nombre, disciplina_id) VALUES (?, ?)");
                    $stmt->execute([$nombre, $disciplina_id]);
                    $success = "Categoría agregada correctamente.";
                } else {
                    $id = $_POST['id'] ?? 0;
                    $stmt = $pdo->prepare("UPDATE categorias SET nombre = ?, disciplina_id = ? WHERE id = ?");
                    $stmt->execute([$nombre, $disciplina_id, $id]);
                    $success = "Categoría actualizada correctamente.";
                }
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = "Categoría eliminada.";
    } catch (PDOException $e) {
        $error = "No se puede eliminar: Probablemente esté en uso.";
    }
}

// Get Data
$categorias = $pdo->query("
    SELECT c.*, d.nombre as disciplina 
    FROM categorias c 
    LEFT JOIN disciplinas d ON c.disciplina_id = d.id 
    ORDER BY c.nombre
")->fetchAll();

$disciplinas = $pdo->query("SELECT * FROM disciplinas ORDER BY nombre")->fetchAll();

// Stats
$totalCategorias = count($categorias);
$mostPopular = $pdo->query("SELECT nombre FROM categorias LIMIT 1")->fetchColumn(); // Simplified for now

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-6 lg:p-10 animate-fade-in-up">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-2 py-1 bg-white rounded-md border border-gray-100 shadow-soft">PANEL</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">CATÁLOGOS</span>
            </nav>
            <h1 class="text-6xl font-black text-qroo-slate tracking-tighter leading-none mb-2">Categorías Deportivas</h1>
        </div>
        <div>
            <?php renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium flex items-center justify-between relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-32 h-32 bg-qroo-maroon/5 rounded-full -translate-y-16 translate-x-10 group-hover:scale-110 transition-transform"></div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Categorías</p>
                <p class="text-4xl font-black text-qroo-slate"><?php echo $totalCategorias; ?></p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-qroo-maroon text-white flex items-center justify-center shadow-lg shadow-qroo-maroon/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
            </div>
        </div>

        <div class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium flex items-center justify-between relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-32 h-32 bg-qroo-gold/5 rounded-full -translate-y-16 translate-x-10 group-hover:scale-110 transition-transform"></div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Más Utilizada</p>
                <p class="text-xl font-black text-qroo-slate truncate max-w-[150px]"><?php echo htmlspecialchars($mostPopular ?: 'Ninguna'); ?></p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-qroo-gold text-white flex items-center justify-center shadow-lg shadow-qroo-gold/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
            </div>
        </div>

        <div class="glass-card p-6 rounded-[2rem] border border-white/60 shadow-premium flex items-center justify-between relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-32 h-32 bg-slate-500/5 rounded-full -translate-y-16 translate-x-10 group-hover:scale-110 transition-transform"></div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Áreas Relacionadas</p>
                <p class="text-4xl font-black text-qroo-slate"><?php echo count($disciplinas); ?></p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-qroo-slate text-white flex items-center justify-center shadow-lg shadow-qroo-slate/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- New Category Form -->
        <div class="lg:col-span-1">
            <div class="glass-card shadow-premium rounded-[2.5rem] overflow-hidden border border-white/60 sticky top-10">
                <div class="p-8 border-b border-gray-50 bg-white/40">
                    <h2 class="text-lg font-black text-qroo-slate flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-qroo-maroon/10 flex items-center justify-center text-qroo-maroon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        </div>
                        <span id="formTitleText">Nueva Categoría</span>
                    </h2>
                </div>
                <div class="p-10">
                    <form method="POST" class="space-y-8" id="categoryForm">
                        <input type="hidden" name="action" id="formAction" value="add">
                        <input type="hidden" name="id" id="formId" value="">
                        
                        <div class="form-control w-full">
                            <label class="label pb-2"><span class="label-text font-black text-gray-400 text-[10px] uppercase tracking-widest">Nombre del Nivel</span></label>
                            <input type="text" name="nombre" id="nombre" placeholder="Ej. Juvenil, Infantil A..." class="input-premium h-14 text-sm font-bold" required />
                        </div>

                        <div class="form-control w-full">
                            <label class="label pb-2"><span class="label-text font-black text-gray-400 text-[10px] uppercase tracking-widest">Disciplina</span></label>
                            <select name="disciplina_id" id="disciplina_id" class="select-premium h-14 text-sm font-bold">
                                <option value="">General / Todas</option>
                                <?php foreach($disciplinas as $d): ?>
                                    <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php if(!empty($error)): ?>
                            <div class="alert bg-red-50 border-red-100 text-red-600 rounded-2xl flex gap-3 p-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="text-[10px] font-black uppercase tracking-widest leading-tight"><?php echo $error; ?></span>
                            </div>
                        <?php endif; ?>
                        
                         <?php if(!empty($success)): ?>
                            <div class="alert bg-emerald-50 border-emerald-100 text-emerald-600 rounded-2xl flex gap-3 p-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="text-[10px] font-black uppercase tracking-widest leading-tight"><?php echo $success; ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex gap-2">
                             <button type="button" id="cancelEdit" class="hidden btn btn-ghost bg-gray-100 text-gray-400 h-14 rounded-2xl font-black uppercase tracking-widest flex-1">
                                Cancelar
                            </button>
                            <button type="submit" id="submitBtn" class="btn btn-premium flex-1 bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white h-14 rounded-2xl font-black uppercase tracking-widest shadow-xl px-0">
                                Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div class="lg:col-span-3">
            <div class="glass-card shadow-premium rounded-[2.5rem] overflow-hidden border border-white/60">
                <div class="px-8 py-8 bg-white/40 border-b border-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h2 class="text-lg font-black text-qroo-slate">Registros Administrativos</h2>
                    <div class="relative w-full md:w-64">
                        <input type="text" id="searchInput" placeholder="Buscar categoría..." class="input input-sm rounded-xl bg-white/50 border-gray-200 w-full pl-9 focus:border-qroo-gold transition-all text-xs font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                </div>
                <div class="table-container-premium">
                    <table class="table-premium" id="categoriesTable">
                        <thead>
                            <tr class="bg-transparent shadow-none border-none border-b border-gray-50">
                                <th class="bg-transparent border-none py-4 px-8 text-[10px] font-black text-gray-400 uppercase tracking-widest w-24 text-center">ID</th>
                                <th class="bg-transparent border-none py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nivel</th>
                                <th class="bg-transparent border-none py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Disciplina</th>
                                <th class="bg-transparent border-none py-4 px-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $c): ?>
                            <tr class="group category-row">
                                <td class="text-center font-mono text-[10px] font-black text-qroo-gold">
                                    <span class="bg-qroo-gold/5 px-2 py-1 rounded-md border border-qroo-gold/10">#<?php echo str_pad($c['id'], 3, '0', STR_PAD_LEFT); ?></span>
                                </td>
                                <td>
                                    <div class="font-black text-lg text-qroo-slate group-hover:text-qroo-maroon transition-colors uppercase tracking-tight category-name"><?php echo htmlspecialchars($c['nombre']); ?></div>
                                </td>
                                <td>
                                    <?php if($c['disciplina']): ?>
                                        <div class="text-xs font-bold text-gray-400 category-discipline"><?php echo htmlspecialchars($c['disciplina']); ?></div>
                                    <?php else: ?>
                                        <div class="text-xs font-bold text-gray-200 italic category-discipline">Transversal</div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right pr-8">
                                    <div class="flex justify-end gap-2">
                                        <button onclick='editCategory(<?php echo json_encode($c); ?>)' class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-300 hover:bg-qroo-gold hover:text-white hover:border-qroo-gold transition-all shadow-soft">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </button>
                                        <a href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('¿Borrar esta categoría?')" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-300 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all shadow-soft">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Search Functionality
    const searchInput = document.getElementById('searchInput');
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.category-row');
            
            rows.forEach(row => {
                let name = row.querySelector('.category-name').textContent.toLowerCase();
                let discipline = row.querySelector('.category-discipline').textContent.toLowerCase();
                
                if (name.includes(filter) || discipline.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Edit Functionality
    window.editCategory = function(category) {
        document.getElementById('formTitleText').textContent = 'Editar Categoría';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('formId').value = category.id;
        document.getElementById('nombre').value = category.nombre;
        document.getElementById('disciplina_id').value = category.disciplina_id || "";
        document.getElementById('submitBtn').textContent = 'Actualizar';
        document.getElementById('cancelEdit').classList.remove('hidden');
        
        // Scroll to form (mobile friendly)
        document.getElementById('categoryForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    const cancelBtn = document.getElementById('cancelEdit');
    if(cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            document.getElementById('categoryForm').reset();
            document.getElementById('formTitleText').textContent = 'Nueva Categoría';
            document.getElementById('formAction').value = 'add';
            document.getElementById('formId').value = '';
            document.getElementById('submitBtn').textContent = 'Guardar';
            this.classList.add('hidden');
        });
    }
});
</script>
</body>
</html>
