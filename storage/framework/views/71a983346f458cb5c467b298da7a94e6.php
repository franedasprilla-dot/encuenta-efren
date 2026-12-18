
<?php $__empty_1 = true; $__currentLoopData = $j->evidencias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php if($e->archivo): ?><a class="etq valido" style="text-decoration:none" href="<?php echo e(route('evidencias.ver', $e)); ?>" target="_blank" title="<?php echo e($e->titulo); ?>">📄 <?php echo e($e->referencia ? \Illuminate\Support\Str::after($e->referencia, ', ') : 'Constancia'); ?></a><?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <span class="etq pendiente">Sin constancia adjunta</span>
<?php endif; ?>
<?php if(auth()->user()->puedeEditar()): ?>
<details class="editor" style="display:inline-block;border:0;padding:0;margin:0;background:none"><summary style="font-size:.75rem">adjuntar</summary>
    <form method="post" action="<?php echo e(route('evidencias.crear')); ?>" enctype="multipart/form-data" style="min-width:260px"><?php echo csrf_field(); ?>
        <input type="hidden" name="juez_id" value="<?php echo e($j->id); ?>"><input type="hidden" name="tipo" value="constancia">
        <div class="campo"><label>Título</label><input type="text" name="titulo" value="Constancia firmada: <?php echo e($j->nombre); ?>" required></div>
        <div class="campo"><label>Referencia</label><input type="text" name="referencia" placeholder="Apéndice H, Figura H…"></div>
        <input type="file" name="archivo" required>
        <button class="mini" style="margin-top:.3rem">Adjuntar</button>
    </form>
</details>
<?php endif; ?>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/validacion/_constancias.blade.php ENDPATH**/ ?>