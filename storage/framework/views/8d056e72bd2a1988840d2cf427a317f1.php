<?php $__env->startSection('titulo', 'Instrumento y escala'); ?>
<?php $__env->startSection('subtitulo', $ins->nombre.' · versión '.$ins->version); ?>
<?php ($editar = auth()->user()->puedeEditar()); ?>
<?php ($colores = ['var(--l1)', 'var(--l2)', 'var(--l3)', 'var(--l4)', 'var(--l5)']); ?>
<?php $__env->startSection('contenido'); ?>
<div class="acciones" style="margin:-.4rem 0 1rem">
    <a class="boton sec" href="<?php echo e(route('instrumento.vista')); ?>" target="_blank">Vista del encuestado / imprimir</a>
    <span class="etq <?php echo e($ins->estado); ?>"><?php echo e(etiquetaEstado($ins->estado)); ?></span>
</div>
<?php if($tieneRespuestas): ?>
    <div class="alerta info">El instrumento ya tiene respuestas registradas. Cambiar el enunciado o la dimensión de un ítem afecta la comparabilidad: documente el cambio como nueva versión. Los ítems con respuestas no se borran, se desactivan.</div>
<?php endif; ?>

<div class="rejilla r2">
    <div class="tarjeta">
        <h2><?php echo e($ins->titulo_instrucciones); ?></h2>
        <ul><?php $__currentLoopData = preg_split('/\R+/', trim($ins->instrucciones)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($l); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        <?php if($ins->objetivo): ?><p class="suave"><b>Objetivo:</b> <?php echo e($ins->objetivo); ?></p><?php endif; ?>
    </div>
    <div class="tarjeta">
        <h2><?php echo e($ins->titulo_escala); ?></h2>
        <?php $__currentLoopData = $ins->escala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $op): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="escala-fila"><span class="val" style="background: <?php echo e($colores[$i] ?? 'var(--primario)'); ?>"><?php echo e($op->valor); ?></span><span><?php echo e($op->etiqueta); ?></span></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php if($editar): ?>
<details class="editor tarjeta">
    <summary>Editar datos generales, instrucciones al encuestado y escala</summary>
    <form method="post" action="<?php echo e(route('instrumento.actualizar')); ?>">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="fila-form">
            <div class="campo" style="grid-column: span 2"><label>Nombre del instrumento</label><input type="text" name="nombre" value="<?php echo e(old('nombre', $ins->nombre)); ?>" required></div>
            <div class="campo"><label>Versión</label><input type="text" name="version" value="<?php echo e(old('version', $ins->version)); ?>" required></div>
            <div class="campo"><label>Estado</label><select name="estado"><?php $__currentLoopData = ['borrador','validacion','aplicacion','cerrado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e); ?>" <?php if($ins->estado === $e): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($e)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        </div>
        <div class="campo"><label>Objetivo</label><textarea name="objetivo" rows="2"><?php echo e(old('objetivo', $ins->objetivo)); ?></textarea></div>
        <div class="rejilla r2">
            <div>
                <div class="campo"><label>Título de las instrucciones</label><input type="text" name="titulo_instrucciones" value="<?php echo e($ins->titulo_instrucciones); ?>" required></div>
                <div class="campo"><label>Instrucciones al encuestado <span class="ayuda">(una por línea)</span></label><textarea name="instrucciones" rows="5" required><?php echo e(old('instrucciones', $ins->instrucciones)); ?></textarea></div>
            </div>
            <div>
                <div class="campo"><label>Título de la escala</label><input type="text" name="titulo_escala" value="<?php echo e($ins->titulo_escala); ?>" required></div>
                <?php $__currentLoopData = $ins->escala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $op): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="campo"><label>Valor <?php echo e($op->valor); ?></label><input type="text" name="escala[<?php echo e($op->valor); ?>]" value="<?php echo e($op->etiqueta); ?>" required></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <button>Guardar cambios</button>
    </form>
</details>
<?php endif; ?>

<div class="tarjeta">
    <div class="titulo">
        <h2>Cuerpo del cuestionario</h2>
        <input type="text" placeholder="Buscar ítem o dimensión…" data-filtrar="#tabla-items" style="max-width:260px">
    </div>
    <div id="tabla-items">
    <?php $__currentLoopData = $ins->secciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="tarjeta seccion-ins" style="box-shadow:none">
            <div class="titulo">
                <div><h2><?php echo e($sec->codigo); ?>. <?php echo e($sec->nombre); ?></h2><small><?php echo e($sec->variable); ?></small></div>
                <?php if($editar): ?>
                <details class="editor"><summary>Editar sección</summary>
                    <form method="post" action="<?php echo e(route('secciones.actualizar', $sec)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <div class="fila-form">
                            <div><label>Código</label><input type="text" name="codigo" value="<?php echo e($sec->codigo); ?>" required></div>
                            <div><label>Nombre</label><input type="text" name="nombre" value="<?php echo e($sec->nombre); ?>" required></div>
                            <div><label>Orden</label><input type="number" name="orden" value="<?php echo e($sec->orden); ?>"></div>
                        </div>
                        <div class="campo"><label>Variable que mide</label><input type="text" name="variable" value="<?php echo e($sec->variable); ?>"></div>
                        <div class="acciones"><button class="mini">Guardar</button></div>
                    </form>
                    <form method="post" action="<?php echo e(route('secciones.eliminar', $sec)); ?>" data-confirmar="¿Eliminar la sección <?php echo e($sec->codigo); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="enlace peligro">Eliminar sección</button></form>
                </details>
                <?php endif; ?>
            </div>
            <?php $__currentLoopData = $sec->dimensiones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="dim">
                    <div class="dim-cab">
                        <div><?php if($dim->constructo): ?><small><?php echo e($dim->constructo); ?></small><br><?php endif; ?><b><?php echo e($dim->codigo); ?>. Dimensión: <?php echo e($dim->nombre); ?></b> <small>(<?php echo e($dim->items->where('activo', true)->count()); ?> ítems)</small></div>
                        <?php if($editar): ?>
                        <details class="editor"><summary>Editar dimensión</summary>
                            <form method="post" action="<?php echo e(route('dimensiones.actualizar', $dim)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <input type="hidden" name="seccion_id" value="<?php echo e($sec->id); ?>">
                                <div class="fila-form">
                                    <div><label>Código</label><input type="text" name="codigo" value="<?php echo e($dim->codigo); ?>" required></div>
                                    <div><label>Nombre</label><input type="text" name="nombre" value="<?php echo e($dim->nombre); ?>" required></div>
                                    <div><label>Constructo (agrupador)</label><input type="text" name="constructo" value="<?php echo e($dim->constructo); ?>"></div>
                                    <div><label>Orden</label><input type="number" name="orden" value="<?php echo e($dim->orden); ?>"></div>
                                </div>
                                <button class="mini" style="margin-top:.5rem">Guardar</button>
                            </form>
                            <form method="post" action="<?php echo e(route('dimensiones.eliminar', $dim)); ?>" data-confirmar="¿Eliminar la dimensión <?php echo e($dim->codigo); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="enlace peligro">Eliminar dimensión</button></form>
                        </details>
                        <?php endif; ?>
                    </div>
                    <table>
                        <thead><tr><th>Código</th><th>Afirmación</th><th class="c">Marcas</th><?php if($editar): ?><th></th><?php endif; ?></tr></thead>
                        <tbody>
                        <?php $__currentLoopData = $dim->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="<?php echo e($it->activo ? '' : 'inactivo'); ?>">
                                <td><?php echo e($it->codigo); ?></td>
                                <td><?php echo e($it->enunciado); ?></td>
                                <td class="c">
                                    <?php if($it->sensible): ?><span class="etq sensible">Sensible</span><?php endif; ?>
                                    <?php if($it->invertido): ?><span class="etq">Invertido</span><?php endif; ?>
                                    <?php if(! $it->activo): ?><span class="etq excluido">Inactivo</span><?php endif; ?>
                                </td>
                                <?php if($editar): ?>
                                <td style="width:90px">
                                    <details class="editor"><summary>Editar</summary>
                                        <form method="post" action="<?php echo e(route('items.actualizar', $it)); ?>" style="min-width:320px"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                            <div class="fila-form">
                                                <div><label>Código</label><input type="text" name="codigo" value="<?php echo e($it->codigo); ?>" required></div>
                                                <div><label>Orden</label><input type="number" name="orden" value="<?php echo e($it->orden); ?>"></div>
                                            </div>
                                            <div class="campo"><label>Dimensión</label><select name="dimension_id">
                                                <?php $__currentLoopData = $ins->secciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php $__currentLoopData = $s2->dimensiones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d2->id); ?>" <?php if($d2->id === $dim->id): echo 'selected'; endif; ?>><?php echo e($d2->codigo); ?> <?php echo e($d2->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select></div>
                                            <div class="campo"><label>Afirmación</label><textarea name="enunciado" rows="2" required><?php echo e($it->enunciado); ?></textarea></div>
                                            <label class="check"><input type="checkbox" name="sensible" value="1" <?php if($it->sensible): echo 'checked'; endif; ?>> Dato sensible (respuesta facultativa)</label>
                                            <label class="check"><input type="checkbox" name="invertido" value="1" <?php if($it->invertido): echo 'checked'; endif; ?>> Ítem de redacción invertida</label>
                                            <label class="check"><input type="checkbox" name="activo" value="1" <?php if($it->activo): echo 'checked'; endif; ?>> Activo</label>
                                            <button class="mini">Guardar</button>
                                        </form>
                                        <form method="post" action="<?php echo e(route('items.eliminar', $it)); ?>" data-confirmar="¿Eliminar el ítem <?php echo e($it->codigo); ?>? Si tiene respuestas se desactivará."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="enlace peligro">Eliminar</button></form>
                                    </details>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <?php if($editar): ?>
                    <details class="editor" style="margin:.5rem .8rem .7rem"><summary>+ Agregar ítem a <?php echo e($dim->codigo); ?></summary>
                        <form method="post" action="<?php echo e(route('items.crear')); ?>"><?php echo csrf_field(); ?>
                            <input type="hidden" name="dimension_id" value="<?php echo e($dim->id); ?>">
                            <div class="fila-form"><div><label>Código</label><input type="text" name="codigo" required placeholder="p. ej. <?php echo e($dim->items->last()?->codigo); ?>X"></div></div>
                            <div class="campo"><label>Afirmación</label><textarea name="enunciado" rows="2" required></textarea></div>
                            <label class="check"><input type="checkbox" name="sensible" value="1"> Dato sensible (respuesta facultativa)</label>
                            <label class="check"><input type="checkbox" name="invertido" value="1"> Ítem de redacción invertida</label>
                            <button class="mini">Agregar</button>
                        </form>
                    </details>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($editar): ?>
            <details class="editor"><summary>+ Agregar dimensión a la sección <?php echo e($sec->codigo); ?></summary>
                <form method="post" action="<?php echo e(route('dimensiones.crear')); ?>"><?php echo csrf_field(); ?>
                    <input type="hidden" name="seccion_id" value="<?php echo e($sec->id); ?>">
                    <div class="fila-form">
                        <div><label>Código</label><input type="text" name="codigo" required></div>
                        <div><label>Nombre</label><input type="text" name="nombre" required></div>
                        <div><label>Constructo (opcional)</label><input type="text" name="constructo"></div>
                    </div>
                    <button class="mini" style="margin-top:.5rem">Agregar</button>
                </form>
            </details>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($editar): ?>
    <details class="editor"><summary>+ Agregar sección</summary>
        <form method="post" action="<?php echo e(route('secciones.crear')); ?>"><?php echo csrf_field(); ?>
            <div class="fila-form">
                <div><label>Código</label><input type="text" name="codigo" required></div>
                <div><label>Nombre</label><input type="text" name="nombre" required></div>
                <div><label>Variable que mide</label><input type="text" name="variable"></div>
            </div>
            <button class="mini" style="margin-top:.5rem">Agregar</button>
        </form>
    </details>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/instrumento/show.blade.php ENDPATH**/ ?>