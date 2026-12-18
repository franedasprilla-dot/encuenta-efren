<form method="post" action="<?php echo e($u ? route('usuarios.actualizar', $u) : route('usuarios.crear')); ?>" style="min-width:260px">
    <?php echo csrf_field(); ?> <?php if($u): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="campo"><label>Nombre</label><input type="text" name="name" value="<?php echo e($u->name ?? ''); ?>" required></div>
    <div class="campo"><label>Cargo o papel en el proyecto</label><input type="text" name="cargo" value="<?php echo e($u->cargo ?? ''); ?>" maxlength="160"></div>
    <div class="campo"><label>Usuario</label><input type="text" name="usuario" value="<?php echo e($u->usuario ?? ''); ?>" required></div>
    <div class="campo"><label>Correo</label><input type="email" name="email" value="<?php echo e($u->email ?? ''); ?>"></div>
    <div class="campo"><label>Rol</label><select name="rol"><?php $__currentLoopData = ['admin','investigador','consulta']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r); ?>" <?php if(($u->rol ?? 'investigador') === $r): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($r)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="campo"><label><?php echo e($u ? 'Nueva contraseña temporal (opcional)' : 'Contraseña temporal'); ?> <small class="suave">· la persona deberá cambiarla al ingresar</small></label><input type="password" name="password" minlength="10" autocomplete="new-password" <?php echo e($u ? '' : 'required'); ?>></div>
    <?php if($u): ?><label class="check"><input type="checkbox" name="activo" value="1" <?php if($u->activo): echo 'checked'; endif; ?>> Activo</label><?php endif; ?>
    <button class="mini">Guardar</button>
</form>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/usuarios/_form.blade.php ENDPATH**/ ?>