<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "/modules/auth/login.php");
    exit;
}

// Get total count for badge (always shown)
$totalCountStmt = $pdo->query("SELECT COUNT(*) FROM deportistas");
$totalInDB = $totalCountStmt->fetchColumn();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col min-h-screen">
    <main class="flex-grow bg-institutional p-4 lg:p-10 animate-fade-in-up">
    
    <!-- Standardized Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">
                <a href="dashboard.php" class="hover:text-qroo-maroon transition-colors px-3 py-1 bg-white/50 backdrop-blur-sm rounded-lg border border-white/60 shadow-sm hover:shadow-md">Panel</a>
                <span class="opacity-30">/</span>
                <span class="text-qroo-gold">Censo Municipal</span>
            </nav>
            <h1 class="text-5xl font-black text-qroo-slate tracking-tight">
                Padrón de <span class="text-transparent bg-clip-text bg-gradient-to-r from-qroo-maroon to-qroo-maroon-light">Deportistas</span>
            </h1>
            <p class="text-sm text-gray-400 font-medium mt-2 max-w-2xl">
                Registro oficial de atletas, disciplinas y clubes deportivos.
            </p>
        </div>
        <div>
            <?php if(function_exists('renderNotificationBell')) renderNotificationBell($unread_notifs, $notif_count); ?>
        </div>
    </div>

    <!-- Filters & Actions Bar -->
    <div class="glass-card p-4 rounded-[2rem] border border-white/60 shadow-premium mb-8 flex flex-col lg:flex-row justify-between items-center gap-6">
         <!-- Search & Filter Group -->
         <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">
             <div class="relative w-full md:w-96">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-qroo-maroon/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <input type="text" id="searchInput" placeholder="Buscar por Nombre, CURP o Deporte..." 
                       class="input input-lg w-full bg-white/60 border-0 shadow-inner rounded-2xl text-sm font-bold text-qroo-slate placeholder:text-gray-300 focus:ring-2 focus:ring-qroo-maroon/20 focus:bg-white transition-all"
                       style="padding-left: 2.75rem !important;" />
             </div>
             
             <!-- Status Filter Chips (AJAX-based, works with existing JS) -->
             <div class="flex flex-wrap items-center gap-2" id="statusChips">
                 <button onclick="filterByStatus('')" data-status=""
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 shadow-sm bg-qroo-slate text-white border-qroo-slate shadow-md scale-105">
                     Todos
                 </button>
                 <button onclick="filterByStatus('validado')" data-status="validado"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-emerald-600 border-emerald-100 hover:border-emerald-300">
                     <span class="text-[8px] text-emerald-500">●</span> Validados
                 </button>
                 <button onclick="filterByStatus('revision')" data-status="revision"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-amber-600 border-amber-100 hover:border-amber-300">
                     <span class="text-[8px] text-amber-500">●</span> En Revisión
                 </button>
                 <button onclick="filterByStatus('rechazado')" data-status="rechazado"
                    class="chip-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border-2 transition-all duration-200 bg-white/60 text-red-500 border-red-100 hover:border-red-300">
                     <span class="text-[8px] text-red-500">●</span> Rechazados
                 </button>
             </div>
         </div>

         <!-- Export Options -->
         <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
             <div class="join shadow-soft rounded-2xl p-1 bg-white/50 border border-white/60">
                 <a href="export_census.php?type=deportista&format=csv" class="join-item btn btn-sm btn-ghost hover:bg-green-50 text-gray-400 hover:text-green-600 border-none font-bold text-[10px] uppercase tracking-wider gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Excel
                 </a>
                 <a href="export_census.php?type=deportista&format=print" target="_blank" class="join-item btn btn-sm btn-ghost hover:bg-red-50 text-gray-400 hover:text-red-600 border-none font-bold text-[10px] uppercase tracking-wider gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4" /></svg>
                    PDF
                 </a>
             </div>
             
             <!-- Counter Badge -->
             <div class="hidden lg:flex flex-col items-end px-4">
                 <span id="totalCount" class="text-2xl font-black text-qroo-slate leading-none"><?php echo $totalInDB; ?></span>
                 <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Atletas</span>
             </div>
         </div>
    </div>

    <!-- Premium Table Wrapper - SIN SCROLL -->
    <div class="glass-card rounded-[2.5rem] border border-white/60 shadow-premium relative" style="min-height: 600px;">
        <div id="loadingIndicator" class="hidden absolute inset-0 bg-white/50 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="flex flex-col items-center gap-3">
                <div class="loading loading-spinner loading-lg text-qroo-maroon"></div>
                <span class="text-sm font-bold text-qroo-slate">Buscando...</span>
            </div>
        </div>
        
        <!-- TABLA SIN OVERFLOW -->
        <div class="w-full">
            <table class="table w-full table-fixed">
                <thead>
                    <tr class="border-b border-gray-100 bg-white/50 backdrop-blur-md">
                        <th class="py-6 pl-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 w-[35%]">Perfil Atlético</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 w-[20%]">Disciplina & Club</th>
                        <th class="py-6 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 text-center w-[25%]">Estado Oficial</th>
                        <th class="py-6 pr-10 text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 text-right w-[20%]">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="bg-white/30">
                    <!-- Content will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Controls -->
    <div id="paginationContainer" class="flex justify-between items-center mt-6 p-4 glass-card rounded-2xl border border-white/40">
        <!-- Pagination will be inserted here -->
    </div>

    <!-- MODAL PROFESIONAL PARA CAMBIO DE ESTATUS -->
    <div id="statusModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 transform transition-all">
            <h3 class="text-2xl font-black text-qroo-slate mb-2">Cambio de Estatus</h3>
            <p class="text-sm text-gray-500 mb-6">Por favor, ingresa el motivo del cambio (será enviado al usuario)</p>
            
            <textarea id="statusMessage" 
                      class="textarea textarea-bordered w-full h-32 rounded-2xl border-2 border-gray-200 focus:border-qroo-maroon focus:ring-2 focus:ring-qroo-maroon/20 text-sm"
                      placeholder="Ej: Falta documento de identidad actualizado..."></textarea>
            
            <div class="flex gap-3 mt-6">
                <button onclick="cancelStatusChange()" 
                        class="btn btn-ghost flex-1 rounded-2xl font-bold uppercase tracking-wider text-xs">
                    Cancelar
                </button>
                <button onclick="confirmStatusChange()" 
                        class="btn bg-qroo-maroon hover:bg-qroo-maroon-dark text-white flex-1 rounded-2xl font-bold uppercase tracking-wider text-xs">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
    let currentPage = 1;
    let searchTimeout;
    let pendingStatusChange = null;
    
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('tableBody');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const totalCount = document.getElementById('totalCount');
    const paginationContainer = document.getElementById('paginationContainer');
    const statusModal = document.getElementById('statusModal');
    const statusMessage = document.getElementById('statusMessage');

    // Debounced search
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadData();
        }, 400);
    });

    // Status filter via chips
    let currentStatus = '<?php echo $urlStatus ?? ''; ?>';
    
    function filterByStatus(status) {
        currentStatus = status;
        currentPage = 1;
        // Update chip styles
        document.querySelectorAll('.chip-btn').forEach(btn => {
            const btnStatus = btn.dataset.status;
            btn.className = btn.className
                .replace('bg-qroo-slate text-white border-qroo-slate shadow-md scale-105', 'bg-white/60 text-gray-400 border-gray-100 hover:border-qroo-slate/30')
                .replace('bg-emerald-500 text-white border-emerald-500 shadow-md scale-105', 'bg-white/60 text-emerald-600 border-emerald-100 hover:border-emerald-300')
                .replace('bg-amber-400 text-white border-amber-400 shadow-md scale-105', 'bg-white/60 text-amber-600 border-amber-100 hover:border-amber-300')
                .replace('bg-gray-400 text-white border-gray-400 shadow-md scale-105', 'bg-white/60 text-gray-400 border-gray-100 hover:border-gray-300')
                .replace('bg-red-500 text-white border-red-500 shadow-md scale-105', 'bg-white/60 text-red-500 border-red-100 hover:border-red-300');
                
            if (btnStatus === status) {
                const colorMap = {'': 'bg-qroo-slate text-white border-qroo-slate', 'validado': 'bg-emerald-500 text-white border-emerald-500', 'revision': 'bg-amber-400 text-white border-amber-400', 'pendiente': 'bg-gray-400 text-white border-gray-400', 'rechazado': 'bg-red-500 text-white border-red-500'};
                btn.classList.add(...(colorMap[btnStatus] || colorMap['']).split(' '), 'shadow-md', 'scale-105');
                btn.classList.remove('bg-white/60', 'text-gray-400', 'border-gray-100');
            }
        });
        loadData();
    }

    // Initialize active chip based on URL param
    if (currentStatus) filterByStatus(currentStatus);

    function loadData() {
        const search = searchInput.value;
        const status = currentStatus;
        
        loadingIndicator.classList.remove('hidden');
        
        fetch(`search_deportistas.php?page=${currentPage}&search=${encodeURIComponent(search)}&status=${status}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderTable(data.data);
                    renderPagination(data.pagination);
                    totalCount.textContent = data.pagination.total_records;
                }
                loadingIndicator.classList.add('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                loadingIndicator.classList.add('hidden');
            });
    }

    function renderTable(deportistas) {
        if (deportistas.length === 0) {
            tableBody.innerHTML = `
                <tr><td colspan="4" class="py-24 text-center">
                    <div class="flex flex-col items-center justify-center opacity-30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-qroo-maroon mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <p class="text-sm font-black uppercase tracking-widest">No hay deportistas registrados</p>
                    </div>
                </td></tr>
            `;
            return;
        }

        tableBody.innerHTML = deportistas.map(d => `
            <tr onclick="window.location.href='<?php echo BASE_URL; ?>/modules/common/my_profile.php?type=deportista&id=${d.id}'" 
                class="group hover:bg-white/60 transition-all duration-300 border-b border-gray-100/50 last:border-0 cursor-pointer">
                <td class="pl-10 py-5">
                    <div class="flex items-center gap-5">
                        <div class="relative">
                            <div class="absolute inset-0 bg-qroo-gold/20 rounded-2xl blur-lg opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-qroo-slate to-gray-800 text-white flex items-center justify-center font-black text-xl shadow-lg border-2 border-white relative z-10 overflow-hidden">
                                ${d.foto_perfil ? 
                                    `<img src="<?php echo BASE_URL; ?>/uploads/fotos_perfil/${d.foto_perfil}" class="w-full h-full object-cover" />` :
                                    `${(d.nombre?.charAt(0) || 'D').toUpperCase()}${(d.apellidos?.charAt(0) || 'D').toUpperCase()}`
                                }
                            </div>
                        </div>
                        <div>
                            <div class="font-black text-lg text-qroo-slate group-hover:text-qroo-maroon transition-colors leading-tight">
                                ${d.nombre || ''} ${d.apellidos || ''}
                            </div>
                            <div class="flex items-center gap-2 mt-1.5">
                                <span class="font-mono text-[10px] font-black text-gray-400 tracking-wider uppercase">${d.curp || ''}</span>
                                <div class="w-1 h-1 rounded-full bg-gray-300"></div>
                                <span class="text-[9px] font-black text-qroo-gold uppercase tracking-[0.1em]">${d.municipio_residencia || 'BACALAR'}</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="py-5">
                    <div class="flex flex-col gap-1">
                        <span class="px-2 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-wider self-start border border-indigo-100">
                            ${d.disciplina || 'SIN ASIGNAR'}
                        </span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest pl-1 leading-tight">
                            ${d.equipo || 'SIN CLUB'}
                        </span>
                    </div>
                </td>
                <td class="text-center py-5">
                    ${renderStatus(d.estatus || 'pendiente', d.id)}
                </td>
                <td class="pr-10 py-5 text-right">
                    <div class="flex flex-nowrap items-center justify-end gap-2" onclick="event.stopPropagation()">
                        <div title="Expediente Digital">
                            <a href="<?php echo BASE_URL; ?>/modules/admin/download_expediente.php?id=${d.id}&type=deportista" 
                               class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-qroo-maroon hover:border-qroo-maroon hover:bg-qroo-maroon/5 shadow-sm transition-all group/btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </a>
                        </div>
                        <div title="Editar Información">
                            <a href="<?php echo BASE_URL; ?>/modules/common/register_form.php?type=deportista&id=${d.id}" 
                               class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-qroo-gold hover:border-qroo-gold hover:bg-qroo-gold/5 shadow-sm transition-all group/btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                            </a>
                        </div>
                        <div title="Generar Gafete">
                            <a href="<?php echo BASE_URL; ?>/modules/common/generate_gafete.php?type=deportista&id=${d.id}" target="_blank"
                               class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 shadow-sm transition-all group/btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                            </a>
                        </div>
                        <div title="Eliminar Registro">
                            <button onclick="deleteRecord(${d.id}, 'deportista')" 
                                    class="btn btn-circle btn-sm bg-white border border-gray-100 text-gray-400 hover:text-red-600 hover:border-red-200 hover:bg-red-50 shadow-sm transition-all group/btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function renderStatus(status, id) {
        const config = {
            'validado': { dot: 'text-emerald-500', text: 'Verificado', bg: 'bg-emerald-50', textCol: 'text-emerald-700', border: 'border-emerald-200' },
            'revision': { dot: 'text-amber-500', text: 'En Revision', bg: 'bg-amber-50', textCol: 'text-amber-700', border: 'border-amber-200' },
            'rechazado': { dot: 'text-red-500', text: 'Rechazado', bg: 'bg-red-50', textCol: 'text-red-700', border: 'border-red-200' },
            'pendiente': { dot: 'text-gray-400', text: 'Pendiente', bg: 'bg-gray-50', textCol: 'text-gray-600', border: 'border-gray-200' }
        };
        const st = config[status] || config['pendiente'];
        // Admin can act on 'revision' status (validate or reject). Validated/rejected are final.
        const canAct = ['revision', 'pendiente'].includes(status);

        return `
            <div class="${canAct ? 'dropdown dropdown-bottom dropdown-end' : 'opacity-90'}"
                 onclick="${canAct ? 'event.stopPropagation()' : `event.stopPropagation()`}">
                <div tabindex="0" role="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border-2 ${st.bg} ${st.border}">
                    <span class="text-[8px] ${st.dot}">&#9679;</span>
                    <span class="text-[9px] font-black uppercase tracking-widest ${st.textCol}">${st.text}</span>
                    ${canAct ? `<svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ${st.textCol} opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>` : ''}
                </div>
                ${canAct ? `
                <ul tabindex="0" class="dropdown-content z-[50] menu p-3 shadow-2xl bg-white/90 backdrop-blur-xl rounded-2xl w-60 border border-white/50 mt-2 gap-1">
                    <li><a onclick="updateStatus(${id}, 'deportista', 'validado')" class="group hover:bg-emerald-50 rounded-xl py-3 text-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <div class="flex flex-col"><span class="text-xs font-black uppercase">Validar</span><span class="text-[9px] font-bold text-gray-400">Aprobar documentacion</span></div>
                    </a></li>
                    <li><a onclick="updateStatus(${id}, 'deportista', 'rechazado')" class="group hover:bg-red-50 rounded-xl py-3 text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        <div class="flex flex-col"><span class="text-xs font-black uppercase">Rechazar</span><span class="text-[9px] font-bold text-gray-400">Solicitar correccion al entrenador</span></div>
                    </a></li>
                </ul>
                ` : ''}
            </div>
        `;
    }

    function renderPagination(pagination) {
        if (pagination.total_pages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        paginationContainer.innerHTML = `
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">
                Página ${pagination.current_page} de ${pagination.total_pages}
            </span>
            <div class="join shadow-sm">
                <button onclick="changePage(${pagination.current_page - 1})" 
                        class="join-item btn btn-sm btn-ghost bg-white/50 hover:bg-white ${pagination.current_page <= 1 ? 'btn-disabled opacity-50' : ''}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button class="join-item btn btn-sm btn-ghost bg-white/50 cursor-default font-black">${pagination.current_page}</button>
                <button onclick="changePage(${pagination.current_page + 1})" 
                        class="join-item btn btn-sm btn-ghost bg-white/50 hover:bg-white ${pagination.current_page >= pagination.total_pages ? 'btn-disabled opacity-50' : ''}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        `;
    }

    function changePage(page) {
        currentPage = page;
        loadData();
    }

    function updateStatus(id, type, status) {
        if (status === 'revision' || status === 'rechazado') {
            // Mostrar modal profesional en lugar de prompt()
            pendingStatusChange = { id, type, status };
            statusMessage.value = '';
            statusModal.classList.remove('hidden');
        } else {
            // Validar no necesita mensaje
            executeStatusChange(id, type, status, '');
        }
    }

    function cancelStatusChange() {
        statusModal.classList.add('hidden');
        pendingStatusChange = null;
    }

    function confirmStatusChange() {
        const message = statusMessage.value.trim();
        if (!message) {
            alert('Por favor ingresa un motivo');
            return;
        }
        
        const { id, type, status } = pendingStatusChange;
        statusModal.classList.add('hidden');
        executeStatusChange(id, type, status, message);
    }

    function executeStatusChange(id, type, status, message) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('type', type);
        formData.append('status', status);
        formData.append('message', message);

        fetch('update_status.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) { loadData(); } 
            else { alert('Error: ' + data.message); }
        })
        .catch(error => { console.error('Error:', error); alert('Ocurrió un error'); });
    }

    function deleteRecord(id, type) {
        if (!confirm('¿Estás seguro de que deseas eliminar este registro?')) return;
        const formData = new FormData();
        formData.append('id', id);
        formData.append('type', type);
        fetch('delete_record.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) { loadData(); } 
            else { alert('Error: ' + (data.message || 'No se pudo eliminar')); }
        })
        .catch(error => { console.error('Error:', error); alert('Ocurrió un error'); });
    }

    // Initial load
    loadData();
    </script>

    </main>
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
  </div> 

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php include __DIR__ . '/../../includes/sidebar_admin.php'; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
