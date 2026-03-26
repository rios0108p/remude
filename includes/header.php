<?php require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REMUDE — Registro Municipal de Deportistas</title>
    
    <!-- DaisyUI + Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        qroo: {
                            maroon: '#60021c',
                            gold: '#b89c62',
                            slate: '#1e293b',
                            light: '#f8fafc',
                            "maroon-dark": "#4a0115",
                            "maroon-light": "#861b35",
                            "gold-light": "#d4af37",
                            "gold-dark": "#8e7c51"
                        }
                    },
                    boxShadow: {
                        'premium': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                        'premium-hover': '0 25px 50px -12px rgba(0, 0, 0, 0.15)',
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                        'inner-light': 'inset 0 2px 4px 0 rgba(255, 255, 255, 0.06)',
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.5s ease-out forwards',
                        'float': 'float 3s ease-in-out infinite',
                        'shimmer': 'shimmer 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        },
                        shimmer: {
                            '0%': { transform: 'translateX(-100%)' },
                            '100%': { transform: 'translateX(100%)' },
                        }
                    }
                }
            },
            daisyui: {
                themes: [
                    {
                        qroo: {
                            "primary": "#60021c",
                            "secondary": "#b89c62",
                            "accent": "#1e293b",
                            "neutral": "#1e293b",
                            "base-100": "#ffffff",
                            "base-200": "#f8fafc",
                            "info": "#0ea5e9",
                            "success": "#10b981",
                            "warning": "#f59e0b",
                            "error": "#ef4444",
                        },
                    }
                ],
            }
        }
    </script>
    
    <!-- CUSTOM PROFESSIONAL FORM STYLING -->
    <style>
        /* Professional Input Styling */
        .input-premium, 
        input[type="text"]:not(.input-premium),
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="date"],
        input[type="time"],
        textarea,
        select {
            border: 2px solid #e2e8f0; /* gray-200 */
            border-radius: 0.75rem; /* rounded-xl */
            padding: 0.75rem 1rem; /* px-4 py-3 */
            font-weight: 600; /* font-semibold */
            color: #334155; /* gray-700 */
            background-color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            transition: all 0.2s ease-in-out;
            width: 100%;
        }
        
        .input-premium:focus,
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="time"]:focus,
        textarea:focus,
        select:focus {
            border-color: #60021c; /* qroo-maroon */
            box-shadow: 0 10px 15px -3px rgba(96, 2, 28, 0.1), 0 4px 6px -2px rgba(96, 2, 28, 0.05), 0 0 0 4px rgba(96, 2, 28, 0.1); /* shadow-lg + ring */
            outline: none;
            transform: scale(1.01);
        }
        
        .input-premium:hover,
        input[type="text"]:hover,
        input[type="email"]:hover,
        input[type="tel"]:hover,
        input[type="number"]:hover,
        input[type="date"]:hover,
        input[type="time"]:hover,
        textarea:hover,
        select:hover {
            border-color: #b89c62; /* qroo-gold */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
        }
        
        .input-premium[readonly],
        input[readonly] {
            background-color: #f8fafc; /* gray-50 */
            border-color: #e2e8f0; /* gray-200 */
            cursor: not-allowed;
        }
        
        .input-premium[disabled],
        input[disabled],
        select[disabled] {
            background-color: #f1f5f9; /* gray-100 */
            border-color: #e2e8f0; /* gray-200 */
            color: #94a3b8; /* gray-400 */
            cursor: not-allowed;
        }
        
        /* Select Dropdown Styling */
        select.select-bordered,
        select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2360021c'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
        
        /* Label Styling */
        label.label,
        .label-text-xs-bold {
            font-weight: 900; /* font-black */
            font-size: 0.75rem; /* text-xs */
            text-transform: uppercase;
            letter-spacing: 0.1em; /* tracking-widest */
            color: #475569; /* qroo-slate/slate-600 */
            margin-bottom: 0.5rem;
            display: block;
        }
        
        /* Textarea Styling */
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        /* Glass Card Enhancement */
        .glass-card {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 2px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); /* shadow-2xl */
        }
        
        /* Tab Active State */
        .tab-active {
            background: linear-gradient(to right, #60021c, #3f000b); /* qroo-maroon */
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: scale(1.05);
        }
        
        .tab:not(.tab-active) {
            transition: all 0.2s;
        }
        
        .tab:not(.tab-active):hover {
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: #1e293b;
            color: #1e293b;
        }
        
        /* Fix: ocultar backdrop cuando modal está cerrado */
        dialog:not([open]) .modal-backdrop {
            display: none !important;
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.025em;
        }
 
        .bg-institutional {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 100% 0%, rgba(96, 2, 28, 0.05) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(184, 156, 98, 0.05) 0px, transparent 50%);
        }
 
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }
 
        .sidebar-qroo {
            background: #101828;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            height: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .drawer-side {
            z-index: 100;
        }
 
        .sidebar-qroo .menu li a {
            color: #94a3b8;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 4px 12px;
            padding: 12px 16px;
            border-radius: 12px;
        }
 
        .sidebar-qroo .menu li a:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            transform: translateX(4px);
        }
 
        .sidebar-qroo .menu li a.active {
            background: linear-gradient(135deg, #60021c 0%, #4a0115 100%) !important;
            color: white !important;
            box-shadow: 0 8px 16px -4px rgba(96, 2, 28, 0.4);
        }
        
        .stat-card-gold {
            background: linear-gradient(135deg, #b89c62 0%, #8e7c51 100%);
        }
        
        .stat-card-maroon {
            background: linear-gradient(135deg, #60021c 0%, #4a0115 100%);
        }
 
        .btn-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-premium:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.3);
        }
 
        .btn-premium:active {
            transform: translateY(0) scale(0.98);
        }
 
        .input-premium {
            @apply input input-bordered bg-white/50 backdrop-blur-sm border-gray-200 focus:border-qroo-maroon transition-all duration-300 rounded-xl;
        }
 
        .table-premium {
            @apply table w-full border-separate border-spacing-y-4;
            min-width: 100%;
        }

        .table-container-premium {
            @apply overflow-x-auto;
        }
 
        .table-premium tr {
            @apply bg-white hover:bg-gray-50/80 transition-all duration-300 shadow-soft cursor-pointer rounded-[2rem] border border-gray-100;
        }
 
        .table-premium td {
            @apply py-6 border-none;
        }
 
        .table-premium td:first-child { @apply rounded-l-[2rem] pl-6; }
        .table-premium td:last-child { @apply rounded-r-[2rem] pr-6; }
 
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</head>
<body class="bg-institutional min-h-screen text-slate-900">
<?php 
// Include database connection if not already present
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}

// Include notifications system if logged in
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/functions_notifications.php';
    $unread_notifs = get_unread_notifications($pdo, $_SESSION['user_id']);
    $notif_count = count($unread_notifs);
}
?>

<?php
function renderNotificationBell($unread_notifs, $notif_count) {
?>
<!-- Global Notification Bell (INTEGRATED) -->
<div class="navbar-notif relative group z-50">
    <div class="dropdown dropdown-end">
        <label tabindex="0" class="btn btn-ghost btn-circle avatar bg-white/80 backdrop-blur-sm shadow-premium border border-white/50 hover:bg-white hover:scale-110 transition-all duration-300 group">
            <div class="indicator">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-qroo-maroon group-hover:animate-swing" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                <?php if (isset($notif_count) && $notif_count > 0): ?>
                    <span class="indicator-item badge badge-xs bg-red-500 border-none animate-pulse"></span>
                <?php endif; ?>
            </div>
        </label>
        <div tabindex="0" class="mt-3 z-[1] card card-compact dropdown-content w-80 bg-white/90 backdrop-blur-xl shadow-2xl rounded-[2rem] border border-white/50">
            <div class="card-body">
                <div class="flex justify-between items-center px-2">
                    <span class="font-black text-qroo-maroon uppercase tracking-widest text-xs">Notificaciones</span>
                    <?php if (isset($notif_count) && $notif_count > 0): ?>
                    <span class="badge bg-qroo-gold text-white border-none text-[10px] font-bold"><?php echo $notif_count; ?> Nuevas</span>
                    <?php endif; ?>
                </div>
                <div class="divider my-0"></div> 
                <ul class="max-h-60 overflow-y-auto custom-scrollbar space-y-2">
                    <?php if (empty($unread_notifs)): ?>
                        <li class="text-center py-4 text-xs text-gray-400 font-medium italic">Todo está tranquilo por aquí.</li>
                    <?php else: ?>
                        <?php foreach($unread_notifs as $n): ?>
                        <li class="p-3 hover:bg-gray-50 rounded-2xl cursor-pointer transition-colors border border-transparent hover:border-gray-100 group">
                            <h4 class="font-bold text-qroo-maroon text-xs uppercase mb-1 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-qroo-gold"></span>
                                <?php echo htmlspecialchars($n['title']); ?>
                            </h4>
                            <p class="text-[10px] text-gray-500 leading-relaxed"><?php echo htmlspecialchars($n['message']); ?></p>
                            <span class="text-[9px] text-gray-300 mt-2 block font-mono text-right"><?php echo date('d/m H:i', strtotime($n['created_at'])); ?></span>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
                <?php if (!empty($unread_notifs)): ?>
                <div class="card-actions justify-center mt-2 pt-2 border-t border-gray-100">
                    <button onclick="markAllNotificationsAsRead()" class="btn btn-ghost btn-xs text-[10px] text-qroo-gold font-black uppercase tracking-widest hover:bg-transparent hover:text-qroo-maroon transition-colors">Marcar todo como leído</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php } ?>


<script>
function markAllNotificationsAsRead() {
    fetch('<?php echo BASE_URL; ?>/modules/common/mark_notifications.php')
    .then(response => {
        if(response.ok) {
            window.location.reload();
        }
    });
}
</script>

<div class="fixed top-0 left-0 w-full h-1 bg-qroo-maroon z-[100]"></div>
<div class="fixed top-1 left-0 w-full h-px bg-qroo-gold opacity-50 z-[100]"></div>

<!-- Global Instutional Help Button -->
<div class="fixed bottom-10 right-10 z-[100] group">
    <button onclick="global_help_modal.showModal()" class="w-16 h-16 bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark rounded-full shadow-2xl flex items-center justify-center text-white hover:scale-110 active:scale-95 transition-all duration-300 border-4 border-white/20">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.53-2.108 2.535-3.518 4.771-3.518 2.052 0 3.833 1.153 4.413 2.822a3.833 3.833 0 010 7.39A4.833 4.833 0 0113 20h-2V16H9l-3.333-3.333a3.333 3.333 0 010-4.714L8.228 9z" /></svg>
    </button>
    <div class="absolute bottom-full right-0 mb-4 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
        <div class="bg-qroo-slate text-white text-[10px] font-black uppercase tracking-widest py-3 px-6 rounded-2xl shadow-2xl whitespace-nowrap border border-white/10">
            ¿Necesitas ayuda?
        </div>
    </div>
</div>

<!-- Global Help Modal -->
<dialog id="global_help_modal" class="modal">
  <div class="modal-box rounded-[3rem] border border-white/10 bg-qroo-slate/95 backdrop-blur-2xl p-0 shadow-2xl max-w-4xl overflow-hidden">
    <div class="bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark p-12 text-white relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-32 translate-x-32 blur-3xl"></div>
        <h3 class="text-4xl font-black tracking-tight mb-4">Centro de Ayuda Institucional</h3>
        <p class="text-white/60 text-sm font-bold uppercase tracking-widest">Bacalar - Dirección de Deportes</p>
    </div>
    
    <div class="p-12 grid grid-cols-1 md:grid-cols-2 gap-10 text-white/80">
        <div class="space-y-6">
            <h4 class="text-qroo-gold font-black text-xs uppercase tracking-[0.2em]">Flujo del Sistema</h4>
            <div class="flex gap-4">
                <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center shrink-0 text-qroo-gold font-black text-xs">1</div>
                <p class="text-xs leading-relaxed"><strong>Registro:</strong> El usuario ingresa sus datos y documentos oficiales (PDF).</p>
            </div>
            <div class="flex gap-4">
                <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center shrink-0 text-qroo-gold font-black text-xs">2</div>
                <p class="text-xs leading-relaxed"><strong>Validación:</strong> El administrador revisa el expediente. Mientras esté en 'Revisión', el usuario puede editar.</p>
            </div>
            <div class="flex gap-4">
                <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center shrink-0 text-qroo-gold font-black text-xs">3</div>
                <p class="text-xs leading-relaxed"><strong>Cierre:</strong> Al marcar como 'Validado' o 'Rechazado', el sistema bloquea los cambios para proteger la integridad legal del censo.</p>
            </div>
        </div>
        
        <div class="space-y-6">
            <h4 class="text-qroo-gold font-black text-xs uppercase tracking-[0.2em]">Consejos Rápidos</h4>
            <ul class="list-disc list-inside text-xs space-y-4 font-bold">
                <li>Usa el <span class="text-white group-hover:text-qroo-gold underline transition-colors">Repositorio</span> para descargar expedientes completos en ZIP.</li>
                <li>Los perfiles validados muestran una <span class="text-green-500">Marca de Agua Oficial</span>.</li>
                <li>Puedes exportar censos a Excel desde cualquier tabla de gestión.</li>
            </ul>
            <div class="p-6 bg-white/5 rounded-3xl border border-white/5 mt-8">
                <p class="text-[10px] italic opacity-50">"Profesionalizando el deporte municipal a través de la transparencia digital."</p>
            </div>
        </div>
    </div>
    <div class="p-8 bg-black/20 flex justify-end">
        <button onclick="global_help_modal.close()" class="btn btn-premium bg-white/10 hover:bg-white/20 border-none text-white px-10 rounded-2xl font-black uppercase tracking-widest text-[10px]">Entendido</button>
    </div>
  </div>
  <form method="dialog" class="modal-backdrop fixed inset-0 bg-slate-900/60 backdrop-blur-sm">
    <button>close</button>
  </form>
</dialog>
