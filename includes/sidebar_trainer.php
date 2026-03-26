<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="menu p-0 w-80 min-h-full sidebar-qroo text-white shadow-[10px_0_50px_-15px_rgba(0,0,0,0.5)] flex flex-col border-r border-white/5 relative overflow-hidden">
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
                <div class="text-[9px] text-qroo-gold font-black uppercase tracking-[0.3em] mt-1 opacity-80">DELEGACIÓN TÉCNICA</div>
            </div>
        </div>
    </div>

    <!-- Navigation Hub -->
    <div class="px-6 py-8 flex-1 overflow-y-auto space-y-8 relative z-10">
        
        <!-- Section: Gestión -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Gestión Directiva</p>
            <li><a href="<?php echo BASE_URL; ?>/modules/entrenadores/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Panel Principal</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/common/my_profile.php" class="<?php echo $current_page == 'my_profile.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Mi Perfil</span>
            </a></li>
        </div>

        <!-- Section: Operación -->
        <div class="space-y-2">
            <p class="px-4 text-[9px] font-black text-white/30 uppercase tracking-[0.3em] mb-4">Registro y Control</p>
            <li><a href="<?php echo BASE_URL; ?>/modules/common/validate_curp.php?type=deportista" class="group flex items-center gap-4 py-4 px-5 rounded-2xl bg-qroo-gold/10 text-qroo-gold hover:bg-qroo-gold/20 transition-all duration-300 border border-qroo-gold/10">
                <div class="w-8 h-8 rounded-xl bg-qroo-gold/20 flex items-center justify-center text-qroo-gold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                </div>
                <span class="text-sm font-black tracking-widest uppercase text-[10px]">Inscribir Atleta</span>
            </a></li>
            <li><a href="<?php echo BASE_URL; ?>/modules/entrenadores/mis_deportistas.php" class="<?php echo $current_page == 'mis_deportistas.php' ? 'active' : 'hover:bg-white/5'; ?> group flex items-center gap-4 py-4 px-5 rounded-2xl transition-all duration-300">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-qroo-maroon transition-colors">
                   <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">Mi Delegación</span>
            </a></li>
        </div>
    </div>

    <!-- User Footer -->
    <div class="p-8 border-t border-white/5 bg-black/40 backdrop-blur-xl relative z-10">
        <form action="<?php echo BASE_URL; ?>/modules/auth/auth_controller.php" method="POST">
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="w-full btn btn-premium bg-white/5 border-white/10 text-white/60 hover:text-white hover:bg-red-500/20 hover:border-red-500/30 h-14 rounded-2xl font-black uppercase tracking-widest text-[10px] flex items-center justify-center gap-3 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Finalizar Sesión
            </button>
        </form>
    </div>
</div>
