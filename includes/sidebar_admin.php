<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="menu p-0 w-80 sidebar-qroo text-white shadow-[10px_0_50px_-15px_rgba(0,0,0,0.5)] flex flex-col border-r border-white/5 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-qroo-maroon/20 to-transparent pointer-events-none"></div>
    
    <!-- Brand Header -->
    <div class="p-6 pb-4 relative z-10 border-b border-white/5">
        <!-- Solo logo REMUDE que hace contraste -->
        <div class="flex justify-center mb-4">
            <img src="<?php echo BASE_URL; ?>/assets/img/remudelogo.png" 
                 alt="REMUDE" 
                 class="h-10 w-auto object-contain opacity-90 hover:opacity-100 transition-opacity"
                 style="filter: brightness(0) invert(1);">
        </div>
        <!-- System name -->
        <div class="flex items-center gap-3 px-2 mt-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-qroo-maroon to-qroo-maroon-dark flex items-center justify-center text-white font-black text-lg shadow-xl border border-white/10 shrink-0">
                R
            </div>
            <div class="flex flex-col">
                <div class="text-xl font-black tracking-tighter font-display leading-none text-white">REMUDE</div>
                <div class="text-[9px] text-qroo-gold font-black uppercase tracking-[0.3em] mt-1 opacity-80">ADMINISTRACIÓN</div>
            </div>
        </div>
    </div>

    <!-- Navigation Hub -->
    <div class="px-6 py-8 flex-1 overflow-y-auto space-y-8 relative z-10 custom-scrollbar" id="sidebarNav">
        
        <!-- Section: Principal -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Principal</p>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Escritorio</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/common/my_profile.php" class="<?php echo ($current_page == 'my_profile.php') ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Mi Perfil</span>
            </a></li>
        </div>

        <!-- Section: Padrón -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Padrón Deportivo</p>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/entrenadores.php" class="<?php echo $current_page == 'entrenadores.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Entrenadores</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/deportistas.php" class="<?php echo $current_page == 'deportistas.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Deportistas</span>
            </a></li>
        </div>

        <!-- Section: Operativo -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Operativo</p>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/equipos.php" class="<?php echo $current_page == 'equipos.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Clubes y Equipos</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/categorias.php" class="<?php echo $current_page == 'categorias.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Categorías</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/espacios.php" class="<?php echo $current_page == 'espacios.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Espacios</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/disciplinas.php" class="<?php echo $current_page == 'disciplinas.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7l-5-5m5 5H15V4l-4 4z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Disciplinas</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/periodos.php" class="<?php echo $current_page == 'periodos.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Periodos</span>
            </a></li>
        </div>

        <!-- Section: Sistema -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Sistema</p>
             <li><a href="<?php echo BASE_URL; ?>/modules/admin/repositorio.php" class="<?php echo $current_page == 'repositorio.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" /></svg>
                </div>
                <span class="text-sm font-black tracking-tight font-display">Repositorio</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/admin/configuracion.php" class="<?php echo $current_page == 'configuracion.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <span class="text-sm font-black tracking-tight font-display">Ajustes</span>
            </a></li>
        </div>
    </div>

    <!-- User Footer -->
    <div class="p-8 border-t border-white/5 bg-black/40 backdrop-blur-xl relative z-10">
        <form action="<?php echo BASE_URL; ?>/modules/auth/auth_controller.php" method="POST">
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="w-full btn btn-premium bg-white/5 border-white/10 text-white/50 hover:text-white hover:bg-qroo-maroon hover:border-qroo-maroon h-14 rounded-2xl font-black uppercase tracking-widest text-[10px] flex items-center justify-center gap-3 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Finalizar Sesión
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebarNav');
    if (sidebar) {
        // Restore scroll position
        const savedPos = localStorage.getItem('sidebarScrollPos');
        if (savedPos) sidebar.scrollTop = savedPos;

        // Save scroll position
        sidebar.addEventListener('scroll', () => {
            localStorage.setItem('sidebarScrollPos', sidebar.scrollTop);
        });
        
        // Reset scroll on logout (optional but good practice)
        const logoutForm = document.querySelector('form[action*="logout"]');
        if(logoutForm) {
            logoutForm.addEventListener('submit', () => {
                localStorage.removeItem('sidebarScrollPos');
            });
        }
    }
});
</script>
