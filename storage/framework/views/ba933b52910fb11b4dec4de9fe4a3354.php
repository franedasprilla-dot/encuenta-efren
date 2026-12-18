
<?php ($editar = auth()->user()->puedeEditar()); ?>
<table>
    <thead><tr><th>Evidencia</th><th>Tipo</th><th>Fecha</th><th>Referencia</th><th>Archivo</th><?php if($editar): ?><th></th><?php endif; ?></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $evidencias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><b><?php echo e($e->titulo); ?></b><?php if($e->descripcion): ?><br><small style="word-break:break-word"><?php echo e(enlazar($e->descripcion)); ?></small><?php endif; ?></td>
            <td><small><?php echo e(\App\Models\Evidencia::TIPOS[$e->tipo] ?? $e->tipo); ?></small></td>
            <td><?php echo e($e->fecha?->format('d/m/Y') ?? '—'); ?></td>
            <td><small><?php echo e($e->referencia ?: '—'); ?></small></td>
            <td>
                <?php if($e->archivo): ?>
                    <a href="<?php echo e(route('evidencias.ver', $e)); ?>" target="_blank"><?php echo e(\Illuminate\Support\Str::limit($e->archivo_nombre, 28)); ?></a>
                    <?php if($e->sha256): ?><br><small class="suave" title="<?php echo e($e->sha256); ?>" style="font-family:Consolas,monospace">SHA-256 <?php echo e(substr($e->sha256, 0, 16)); ?>…</small><?php endif; ?>
                    <?php if($editar): ?>
                    <details class="acciones-archivo" style="margin-top:.25rem"><summary class="enlace" style="font-size:.78rem">Cambiar archivo</summary>
                        <form method="post" action="<?php echo e(route('evidencias.adjuntar', $e)); ?>" enctype="multipart/form-data" style="margin-top:.3rem"><?php echo csrf_field(); ?>
                            <input type="file" name="archivo" required style="font-size:.75rem"><button class="mini sec" style="margin-top:.2rem">Reemplazar</button>
                        </form>
                        <form method="post" action="<?php echo e(route('evidencias.quitar', $e)); ?>" data-confirmar="¿Quitar el archivo? El soporte queda «Por adjuntar» para volver a cargarlo." style="margin-top:.3rem"><?php echo csrf_field(); ?><button class="enlace peligro" style="font-size:.78rem">Quitar archivo</button></form>
                    </details>
                    <?php endif; ?>
                    <?php if($e->esImagen()): ?><br><a href="<?php echo e(route('evidencias.ver', $e)); ?>" target="_blank"><img src="<?php echo e(route('evidencias.ver', $e)); ?>" alt="<?php echo e($e->titulo); ?>" style="max-width:140px;max-height:90px;border:1px solid var(--linea);border-radius:6px;margin-top:.3rem"></a><?php endif; ?>
                <?php else: ?>
                    <span class="etq pendiente">Por adjuntar</span>
                    <?php if($editar): ?>
                    <form method="post" action="<?php echo e(route('evidencias.adjuntar', $e)); ?>" enctype="multipart/form-data" style="margin-top:.3rem"><?php echo csrf_field(); ?>
                        <input type="file" name="archivo" required style="font-size:.75rem"><button class="mini sec" style="margin-top:.2rem">Adjuntar</button>
                    </form>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <?php if($editar): ?><td><form method="post" action="<?php echo e(route('evidencias.eliminar', $e)); ?>" data-confirmar="¿Eliminar el soporte completo (título, descripción y archivo)? Si solo quiere cambiar o volver a cargar el archivo, use «Cambiar archivo»."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="enlace peligro" title="Elimina el soporte completo">eliminar soporte</button></form></td><?php endif; ?>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="suave">Sin evidencias registradas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php if($editar): ?>
<details class="editor" style="margin-top:.6rem"><summary>+ Agregar evidencia</summary>
    <form method="post" action="<?php echo e(route('evidencias.crear')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
        <?php $__currentLoopData = $destino; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="fila-form">
            <div><label>Tipo</label><select name="tipo"><?php $__currentLoopData = \App\Models\Evidencia::TIPOS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($t); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div style="grid-column: span 2"><label>Título</label><input type="text" name="titulo" required placeholder="p. ej. Mensaje de convocatoria en el grupo de WhatsApp"></div>
            <div><label>Fecha</label><input type="date" name="fecha"></div>
        </div>
        <div class="fila-form" style="margin-top:.5rem">
            <div style="grid-column: span 2"><label>Descripción</label><input type="text" name="descripcion"></div>
            <div><label>Referencia en la tesis</label><input type="text" name="referencia" placeholder="Apéndice D, Figura D1"></div>
            <div><label>Archivo (imagen, PDF, audio…)</label><input type="file" name="archivo"></div>
        </div>
        <p class="ayuda">No suba capturas que muestren nombres, documentos, firmas o teléfonos de participantes: recórtelas o tápelas antes.</p>
        <button class="mini">Guardar evidencia</button>
    </form>
</details>
<?php endif; ?>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/partials/evidencias.blade.php ENDPATH**/ ?>