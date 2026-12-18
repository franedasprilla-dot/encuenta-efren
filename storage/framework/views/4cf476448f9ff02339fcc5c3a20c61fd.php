<?php $__env->startSection('titulo', 'Método de validación'); ?>
<?php $__env->startSection('subtitulo', 'Validez de contenido (revisión docente y juicio de expertos con V de Aiken), pilotaje y evaluación psicométrica'); ?>
<?php ($editar = auth()->user()->puedeEditar()); ?>
<?php $__env->startSection('contenido'); ?>

<div class="tarjeta">
    <h2>Fases del proceso de validación</h2>
    <table>
        <thead><tr><th style="width:40px">Fase</th><th>Descripción</th><th style="width:170px">Periodo</th><th style="width:110px">Estado</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $fases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="c"><b><?php echo e($f->numero); ?></b></td>
                <td><b><?php echo e($f->titulo); ?></b><br><span class="suave"><?php echo e($f->descripcion); ?></span>
                    <?php if($editar): ?>
                    <details class="editor"><summary>Editar fase</summary>
                        <form method="post" action="<?php echo e(route('fases.actualizar', $f)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <div class="campo"><label>Título</label><input type="text" name="titulo" value="<?php echo e($f->titulo); ?>" required></div>
                            <div class="campo"><label>Descripción</label><textarea name="descripcion" rows="3"><?php echo e($f->descripcion); ?></textarea></div>
                            <div class="fila-form">
                                <div><label>Inicio</label><input type="date" name="fecha_inicio" value="<?php echo e($f->fecha_inicio?->format('Y-m-d')); ?>"></div>
                                <div><label>Fin</label><input type="date" name="fecha_fin" value="<?php echo e($f->fecha_fin?->format('Y-m-d')); ?>"></div>
                                <div><label>Estado</label><select name="estado"><?php $__currentLoopData = ['pendiente','en_curso','completada']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e); ?>" <?php if($f->estado === $e): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($e)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                <div><button class="mini">Guardar</button></div>
                            </div>
                        </form>
                    </details>
                    <?php endif; ?>
                </td>
                <td><?php echo e($f->fecha_inicio?->format('d/m/Y') ?? '—'); ?> – <?php echo e($f->fecha_fin?->format('d/m/Y') ?? '—'); ?></td>
                <td><span class="etq <?php echo e($f->estado); ?>"><?php echo e(etiquetaEstado($f->estado)); ?></span></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div class="tarjeta" id="soportes-fases">
    <div class="titulo"><h2>Soportes de las fases</h2><span class="suave">Fichas, actas, autorizaciones y fotografías de cada fase</span></div>
    <?php $__currentLoopData = $fases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <details class="editor" <?php if($f->evidencias->isNotEmpty()): ?> open <?php endif; ?> style="margin-bottom:.6rem">
            <summary><b>Fase <?php echo e($f->numero); ?>.</b> <?php echo e($f->titulo); ?> <span class="suave">(<?php echo e($f->evidencias->count()); ?> soporte(s))</span></summary>
            <?php echo $__env->make('partials.evidencias', ['evidencias' => $f->evidencias, 'destino' => ['fase_id' => $f->id]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </details>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="tarjeta">
    <div class="titulo">
        <h2>Coeficiente V de Aiken por dimensión y criterio</h2>
        <span class="suave">Escala de los jueces: 1 (no cumple) a 4 (cumple alto) · V = S / [n (c − 1)]</span>
    </div>
    <?php if($aiken['jueces'] === 0): ?>
        <div class="alerta aviso">Aún no hay valoraciones de jueces expertos digitadas. Use «Digitar valoraciones» en cada juez (abajo) para registrar las calificaciones de sus constancias; la tabla se calcula sola.</div>
    <?php endif; ?>
    <div class="rejilla r4" style="margin-bottom:.8rem">
        <?php $__currentLoopData = \App\Services\Aiken::CRITERIOS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $etq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="kpi"><div class="e"><?php echo e($etq); ?></div><div class="v"><?php echo e(num($aiken['por_criterio'][$c])); ?></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="kpi"><div class="e">Global</div><div class="v"><?php echo e(num($aiken['global'])); ?></div><div class="d"><span class="etq <?php echo e(\App\Services\Aiken::nivel($aiken['global'])); ?>"><?php echo e(['bueno'=>'Válido (≥ 0,80)','revisar'=>'Revisar','bajo'=>'Deficiente','sin-dato'=>'Sin datos'][\App\Services\Aiken::nivel($aiken['global'])]); ?></span></div></div>
    </div>
    <div class="tabla-scroll">
    <table>
        <thead><tr><th>Dimensión</th><th class="c">Jueces</th><?php $__currentLoopData = \App\Services\Aiken::CRITERIOS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $etq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="c"><?php echo e($etq); ?><br><span style="text-transform:none;font-weight:400">V [IC 95 %]</span></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th class="c">Media</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $aiken['filas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><b><?php echo e($f['dimension']->codigo); ?></b> <?php echo e($f['dimension']->nombre); ?></td>
                <td class="c"><?php echo e($f['n']); ?></td>
                <?php $__currentLoopData = \App\Services\Aiken::CRITERIOS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $etq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($cel = $f['criterios'][$c]); ?>
                    <td class="c"><span class="etq <?php echo e(\App\Services\Aiken::nivel($cel['v'])); ?>"><?php echo e(num($cel['v'])); ?></span>
                        <?php if($cel['ic']): ?><br><small>[<?php echo e(num($cel['ic'][0])); ?>; <?php echo e(num($cel['ic'][1])); ?>]</small><?php endif; ?></td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <td class="c"><b><?php echo e(num($f['media'])); ?></b></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    </div>
    <p class="ayuda">Criterio usual: V ≥ 0,80 válido; 0,70–0,79 revisar; &lt; 0,70 deficiente. Con dos jueces y escala 1–4, los valores posibles son 0, 0,17, 0,33, 0,50, 0,67, 0,83 y 1; el intervalo de confianza (Penfield y Giacobbi, 2004) es amplio con tan pocos jueces.</p>
</div>

<div class="rejilla r2">
    <div class="tarjeta">
        <h2>Jueces expertos (<?php echo e($jueces->count()); ?>)</h2>
        <table>
            <thead><tr><th>Juez</th><th>Concepto</th><th class="c">Dimensiones valoradas</th><th></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $jueces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><b><?php echo e($j->nombre); ?></b><br><small><?php echo e($j->formacion); ?> · <?php echo e($j->institucion); ?></small>
                        <?php if($j->observaciones): ?><br><small class="suave"><?php echo e($j->observaciones); ?></small><?php endif; ?>
                        <div style="margin-top:.3rem"><?php echo $__env->make('validacion._constancias', ['j' => $j], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div></td>
                    <td><?php echo e($j->concepto ?? '—'); ?><br><small><?php echo e($j->fecha_valoracion?->format('d/m/Y')); ?></small></td>
                    <td class="c"><?php echo e($j->valoraciones_count); ?> / <?php echo e($totalDimensiones); ?></td>
                    <td>
                        <a class="boton mini <?php echo e($j->valoraciones_count ? 'sec' : ''); ?>" href="<?php echo e(route('validacion.valoraciones', $j)); ?>"><?php echo e($editar ? 'Digitar valoraciones' : 'Ver valoraciones'); ?></a>
                        <?php if($editar): ?><?php echo $__env->make('validacion._form_juez', ['j' => $j], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php if($editar): ?><?php echo $__env->make('validacion._form_juez', ['j' => null, 'tipo' => 'juez_experto'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
    </div>
    <div class="tarjeta">
        <h2>Docentes revisores (<?php echo e($docentes->count()); ?>)</h2>
        <p class="suave">Revisaron la versión preliminar (claridad, pertinencia, coherencia y adecuación al contexto) antes de la difusión.</p>
        <table>
            <thead><tr><th>Docente</th><th class="c">Constancia</th><th></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $docentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><b><?php echo e($j->nombre); ?></b><br><small><?php echo e($j->formacion); ?> · <?php echo e($j->institucion); ?></small>
                        <div style="margin-top:.3rem"><?php echo $__env->make('validacion._constancias', ['j' => $j], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div></td>
                    <td class="c"><?php echo $j->constancia_firmada ? '<span class="etq valido">Firmada</span>' : '<span class="etq pendiente">Pendiente</span>'; ?></td>
                    <td><?php if($editar): ?><?php echo $__env->make('validacion._form_juez', ['j' => $j], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php if($editar): ?><?php echo $__env->make('validacion._form_juez', ['j' => null, 'tipo' => 'docente_revisor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/validacion/index.blade.php ENDPATH**/ ?>