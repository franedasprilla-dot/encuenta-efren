<details class="editor"><summary><?php echo e($j ? 'Editar' : '+ Agregar '.etiquetaEstado($tipo ?? 'juez_experto')); ?></summary>
    <form method="post" action="<?php echo e($j ? route('jueces.actualizar', $j) : route('jueces.crear')); ?>" style="min-width:300px">
        <?php echo csrf_field(); ?> <?php if($j): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <div class="campo"><label>Tipo</label><select name="tipo"><?php $__currentLoopData = ['juez_experto','docente_revisor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t); ?>" <?php if(($j->tipo ?? $tipo) === $t): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($t)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="campo"><label>Nombre</label><input type="text" name="nombre" value="<?php echo e($j->nombre ?? ''); ?>" required></div>
        <div class="campo"><label>Formación</label><input type="text" name="formacion" value="<?php echo e($j->formacion ?? ''); ?>"></div>
        <div class="campo"><label>Institución</label><input type="text" name="institucion" value="<?php echo e($j->institucion ?? ''); ?>"></div>
        <div class="fila-form">
            <div><label>Fecha de valoración</label><input type="date" name="fecha_valoracion" value="<?php echo e($j?->fecha_valoracion?->format('Y-m-d')); ?>"></div>
            <div><label>Concepto</label><input type="text" name="concepto" value="<?php echo e($j->concepto ?? ''); ?>" placeholder="Aplicable"></div>
        </div>
        <div class="campo"><label>Observaciones</label><textarea name="observaciones" rows="2"><?php echo e($j->observaciones ?? ''); ?></textarea></div>
        <label class="check"><input type="checkbox" name="constancia_firmada" value="1" <?php if($j->constancia_firmada ?? false): echo 'checked'; endif; ?>> Constancia firmada</label>
        <button class="mini">Guardar</button>
    </form>
    <?php if($j): ?>
    <form method="post" action="<?php echo e(route('jueces.eliminar', $j)); ?>" data-confirmar="¿Eliminar a <?php echo e($j->nombre); ?> y sus valoraciones?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="enlace peligro">Eliminar</button></form>
    <?php endif; ?>
</details>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/validacion/_form_juez.blade.php ENDPATH**/ ?>