<?php $__env->startSection('titulo', 'Panel general'); ?>
<?php $__env->startSection('subtitulo', 'Instrumento, método de validación, procedimiento de aplicación y componente cualitativo'); ?>
<?php $__env->startSection('contenido'); ?>
<?php echo $__env->make('partials.alerta_dictamen', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if(auth()->user()->esAdmin()): ?>
    <?php $ultResp = \App\Services\Respaldo::lista()[0] ?? null; ?>
    <?php if(! $ultResp || time() - $ultResp['fecha'] > 26 * 3600): ?>
        <div class="alerta aviso">🛟 <?php echo e($ultResp ? 'El último respaldo es del '.date('d/m/Y H:i', $ultResp['fecha']).'.' : 'Todavía no hay copias de seguridad.'); ?> <a href="<?php echo e(route('respaldos')); ?>">Crear un respaldo ahora →</a></div>
    <?php endif; ?>
<?php endif; ?>
<?php if(! $ins): ?>
    <div class="alerta aviso">No hay instrumento cargado. Ejecute <code>php artisan db:seed</code>.</div>
<?php else: ?>
<?php
    $validos = $conteo['valido'] ?? 0; $total = $conteo->sum();
    $alfas = collect($psico['dims'])->pluck('alfa')->filter(fn($a) => $a !== null);
?>
<div class="rejilla r4" style="margin-bottom:1.1rem">
    <div class="kpi"><div class="e">Estructura del instrumento</div><div class="v"><?php echo e($items); ?> ítems</div><div class="d"><?php echo e($dimensiones); ?> dimensiones · escala Likert 1–5 · <span class="etq <?php echo e($ins->estado); ?>"><?php echo e(etiquetaEstado($ins->estado)); ?></span></div></div>
    <div class="kpi"><div class="e">V de Aiken global</div><div class="v"><?php echo e(num($aiken['global'])); ?></div><div class="d"><?php echo e($aiken['jueces']); ?> juez(es) con valoraciones digitadas</div></div>
    <div class="kpi"><div class="e">Muestra principal (válidos)</div><div class="v"><?php echo e(number_format($validos, 0, ',', '.')); ?></div><div class="d">de <?php echo e(number_format($total, 0, ',', '.')); ?> registros · contraste <?php echo e($conteo['contraste'] ?? 0); ?> · pendientes <?php echo e($conteo['pendiente'] ?? 0); ?></div></div>
    <div class="kpi"><div class="e">Alfa de Cronbach (rango por dimensión)</div><div class="v"><?php echo e($alfas->isEmpty() ? '—' : num($alfas->min()).'–'.num($alfas->max())); ?></div><div class="d">sobre la muestra válida (n = <?php echo e($psico['n']); ?>)</div></div>
</div>

<div class="rejilla r2">
    <div class="tarjeta">
        <div class="titulo"><h2>Media por dimensión (muestra válida)</h2><a class="boton sec mini" href="<?php echo e(route('analisis')); ?>">Ver análisis completo</a></div>
        <?php if($psico['n'] === 0): ?>
            <p class="suave">Aún no hay respuestas válidas. Importe la base seudonimizada en <a href="<?php echo e(route('aplicaciones')); ?>">Procedimiento de aplicación</a> o abra una aplicación.</p>
        <?php else: ?>
        <div class="barras">
            <?php $__currentLoopData = $psico['dims']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="fila">
                    <span class="nombre" title="<?php echo e($d['nombre']); ?>"><b><?php echo e($d['codigo']); ?></b> <?php echo e($d['nombre']); ?></span>
                    <span class="pista"><span class="relleno" style="width: <?php echo e($d['media'] ? ($d['media'] - 1) / 4 * 100 : 0); ?>%"></span></span>
                    <span class="n"><?php echo e(num($d['media'])); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="ayuda">Escala de 1 a 5. La barra parte de 1 (totalmente en desacuerdo).</p>
        <?php endif; ?>
    </div>
    <div>
        <div class="tarjeta">
            <div class="titulo"><h2>Aplicaciones</h2><a class="boton sec mini" href="<?php echo e(route('aplicaciones')); ?>">Gestionar</a></div>
            <table>
                <thead><tr><th>Aplicación</th><th>Estado</th><th>Periodo</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $aplicaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><a href="<?php echo e(route('aplicaciones.show', $a)); ?>"><?php echo e($a->nombre); ?></a></td><td><span class="etq <?php echo e($a->estado); ?>"><?php echo e(etiquetaEstado($a->estado)); ?></span></td>
                        <td><?php echo e($a->fecha_inicio?->format('d/m/Y') ?? '—'); ?> – <?php echo e($a->fecha_fin?->format('d/m/Y') ?? '—'); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="3" class="suave">Sin aplicaciones.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="tarjeta">
            <div class="titulo"><h2>Componente cualitativo</h2><a class="boton sec mini" href="<?php echo e(route('campo')); ?>">Trabajo de campo</a></div>
            <p><?php echo e($guias->count()); ?> guías: <?php $__currentLoopData = $guias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('guias.show', $g)); ?>"><?php echo e($g->codigo); ?></a> (<?php echo e($g->categorias_count); ?> categorías)<?php if(!$loop->last): ?>, <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>
            <p>Registros de campo: <b><?php echo e($registros->where('estado', 'conservado')->sum('n')); ?></b> conservados
               (<?php echo e($registros->where('estado', 'conservado')->where('evidencia', true)->sum('n')); ?> usados como evidencia) ·
               <b><?php echo e($registros->where('estado', 'no_recuperable')->sum('n')); ?></b> no recuperables.</p>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/panel.blade.php ENDPATH**/ ?>