<?php if(session('aviso')): ?><div class="alerta aviso"><?php echo e(session('aviso')); ?></div><?php endif; ?>
<?php if(session('ok')): ?>
    <div class="alerta ok"><?php echo e(session('ok')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="alerta error">
        <?php if($errors->count() === 1): ?><?php echo e($errors->first()); ?><?php else: ?>
        <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/partials/mensajes.blade.php ENDPATH**/ ?>