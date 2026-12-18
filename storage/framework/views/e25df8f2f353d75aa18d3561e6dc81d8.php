<?php $__env->startSection('titulo', 'Trabajo de campo cualitativo'); ?>
<?php $__env->startSection('subtitulo', 'Inventario de evidencias (código, fecha, técnica, soporte, transcripción y autorización) y codificación temática'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="tarjeta">
    <div class="titulo"><h2>Inventario de registros</h2><input type="text" placeholder="Buscar…" data-filtrar="#tabla-campo" style="max-width:240px"></div>
    <div class="tabla-scroll">
    <table id="tabla-campo">
        <thead><tr><th>Código</th><th>Participante y perfil</th><th>Fecha</th><th>Técnica</th><th>Soporte</th><th>Transcripción</th><th>Autorización</th><th class="n">Evid.</th><th class="n">Fragm.</th><th>Estado</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><a href="<?php echo e(route('campo.show', $r)); ?>"><b><?php echo e($r->codigo); ?></b></a><?php if($r->guia): ?><br><small><?php echo e($r->guia->codigo); ?></small><?php endif; ?></td>
                <td><?php echo e($r->nombreVisible()); ?><?php if($r->nombre_autorizado && $r->perfil): ?><br><small><?php echo e($r->perfil); ?></small><?php endif; ?></td>
                <td><?php echo e($r->fecha?->format('d/m/Y') ?? $r->fecha_texto ?? '—'); ?></td>
                <td><?php echo e($r->tecnica); ?></td>
                <td><small><?php echo e($r->soporte); ?></small></td>
                <td><small><?php echo e($r->transcripcion); ?></small></td>
                <td><small><?php echo e($r->autorizacion); ?></small></td>
                <td class="n"><?php echo e($r->evidencias_count); ?></td><td class="n"><?php echo e($r->fragmentos_count); ?></td>
                <td><span class="etq <?php echo e($r->estado); ?>"><?php echo e(etiquetaEstado($r->estado)); ?></span><?php if($r->estado === 'conservado'): ?><br><small><?php echo e($r->evidencia ? 'Evidencia' : 'Solo contexto'); ?></small><?php endif; ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    </div>
</div>
<?php if(auth()->user()->puedeEditar()): ?>
<details class="editor tarjeta"><summary>+ Nuevo registro de campo</summary><?php echo $__env->make('campo._form', ['reg' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></details>
<?php endif; ?>

<div class="tarjeta">
    <h2>Matriz de codificación (fragmentos por categoría y registro)</h2>
    <?php ($conFrag = $registros->where('fragmentos_count', '>', 0)); ?>
    <?php if($matriz->isEmpty() && $emergentes->isEmpty()): ?>
        <p class="suave">Aún no hay fragmentos codificados. Abra un registro y agregue fragmentos de su transcripción asignándoles una categoría de la guía o una categoría emergente.</p>
    <?php else: ?>
    <table class="mapa">
        <thead><tr><th style="text-align:left">Categoría</th><?php $__currentLoopData = $conFrag; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($r->codigo); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th>Total</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = [['Categorías de las guías', $matriz], ['Categorías emergentes', $emergentes]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$titulo, $grupo]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($grupo->isNotEmpty()): ?>
            <tr><td colspan="<?php echo e($conFrag->count() + 2); ?>" style="text-align:left;background:#f1f6f5"><b><?php echo e($titulo); ?></b></td></tr>
            <?php $__currentLoopData = $grupo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $filas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td style="text-align:left"><?php echo e($cat); ?></td>
                    <?php $__currentLoopData = $conFrag; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php ($n = $filas->firstWhere('registro_id', $r->id)?->n); ?><td style="background: <?php echo e($n ? 'rgba(201,123,42,'.min(.15 + $n * .12, .8).')' : '#fff'); ?>"><?php echo e($n ?: ''); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <td><b><?php echo e($filas->sum('n')); ?></b></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/campo/index.blade.php ENDPATH**/ ?>