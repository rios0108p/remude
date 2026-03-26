<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado");
}

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "Las contraseñas nuevas no coinciden.";
    } else {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (password_verify($current, $user['password'])) {
            $newHash = password_hash($new, PASSWORD_BCRYPT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->execute([$newHash, $_SESSION['user_id']]);
            $msg = "Contraseña actualizada exitosamente.";
        } else {
            $error = "La contraseña actual es incorrecta.";
        }
    }
}
?>

<div class="drawer lg:drawer-open">
  <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
  <div class="drawer-content flex flex-col p-6 lg:p-10 bg-institutional min-h-screen">
    <div class="max-w-2xl mx-auto w-full">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-bold text-qroo-slate tracking-tight">Mi Perfil</h1>
            <p class="text-xs text-gray-400 mt-2 font-bold uppercase tracking-widest">Gestionar Seguridad de la Cuenta</p>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success shadow-lg mb-6 rounded-2xl border-none text-white font-bold bg-green-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span><?php echo $msg; ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error shadow-lg mb-6 rounded-2xl border-none text-white font-bold bg-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <div class="glass-card p-10 rounded-[2.5rem] border border-white/40 shadow-premium">
            <form method="POST" class="space-y-6">
                <div class="form-control">
                    <label class="label"><span class="label-text text-xs font-bold uppercase text-gray-400">Contraseña Actual</span></label>
                    <input type="password" name="current_password" class="input input-bordered focus:border-qroo-maroon rounded-2xl h-14" required />
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-control">
                        <label class="label"><span class="label-text text-xs font-bold uppercase text-gray-400">Nueva Contraseña</span></label>
                        <input type="password" name="new_password" class="input input-bordered focus:border-qroo-maroon rounded-2xl h-14" required minlength="6" />
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text text-xs font-bold uppercase text-gray-400">Confirmar Nueva Contraseña</span></label>
                        <input type="password" name="confirm_password" class="input input-bordered focus:border-qroo-maroon rounded-2xl h-14" required />
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn btn-premium bg-gradient-to-r from-qroo-maroon to-qroo-maroon-dark border-none text-white w-full h-14 rounded-2xl shadow-xl font-bold tracking-widest uppercase text-xs">Actualizar Credenciales</button>
                </div>
            </form>
        </div>
    </div>
  </div> 

  <div class="drawer-side">
    <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label> 
    <?php 
        if ($_SESSION['role'] === 'admin') include __DIR__ . '/../../includes/sidebar_admin.php';
        else include __DIR__ . '/../../includes/sidebar_trainer.php';
    ?>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
