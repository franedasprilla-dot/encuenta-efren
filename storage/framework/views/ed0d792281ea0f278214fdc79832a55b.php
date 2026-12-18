<?php $__env->startSection('titulo', 'Mi cuenta'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="tarjeta" style="max-width:520px">
    <h2>Cambiar contraseña</h2>
    <form method="post">
        <?php echo csrf_field(); ?>
        <div class="campo"><label>Contraseña actual</label><input type="password" name="actual" required autocomplete="current-password"></div>
        <div class="campo"><label>Nueva contraseña <span class="ayuda">(mínimo 10 caracteres)</span></label><input type="password" name="password" required minlength="10" autocomplete="new-password"></div>
        <div class="campo"><label>Repita la nueva contraseña</label><input type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button>Guardar</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/auth/cuenta.blade.php ENDPATH**/ ?>