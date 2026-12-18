<?php $__env->startSection('titulo', 'Guías cualitativas'); ?>
<?php $__env->startSection('subtitulo', 'Guías de grupo focal: perfil, objetivo, categorías analíticas, preguntas y repreguntas'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="alerta info">Las tres guías se diseñaron para grupos focales; por la disponibilidad de los participantes, el trabajo de campo se realizó de forma individual y por etapas, mediante entrevistas semiestructuradas y diálogos.</div>
<div class="rejilla r3">
<?php $__currentLoopData = $guias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="tarjeta">
        <small class="suave"><?php echo e($g->codigo); ?> · <?php echo e($g->tecnica); ?></small>
        <h2><a href="<?php echo e(route('guias.show', $g)); ?>" style="text-decoration:none"><?php echo e($g->nombre); ?></a></h2>
        <p><?php echo e(\Illuminate\Support\Str::limit($g->objetivo, 190)); ?></p>
        <p class="suave"><?php echo e($g->categorias->count()); ?> categorías · <?php echo e($g->categorias->sum(fn($c) => $c->preguntas->where('tipo','principal')->count())); ?> preguntas · <?php echo e($g->categorias->sum(fn($c) => $c->preguntas->where('tipo','repregunta')->count())); ?> repreguntas · <?php echo e($g->tiempo_estimado); ?></p>
        <p class="suave">Registros de campo asociados: <?php echo e($g->registros_count); ?></p>
        <div class="acciones"><a class="boton mini" href="<?php echo e(route('guias.show', $g)); ?>">Abrir</a><a class="boton sec mini" href="<?php echo e(route('guias.imprimir', $g)); ?>" target="_blank">Imprimir</a></div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if(auth()->user()->puedeEditar()): ?>
<details class="editor tarjeta"><summary>+ Nueva guía</summary><?php echo $__env->make('guias._form', ['g' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></details>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/guias/index.blade.php ENDPATH**/ ?>