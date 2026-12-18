<form method="post" action="<?php echo e($reg ? route('campo.actualizar', $reg) : route('campo.crear')); ?>">
    <?php echo csrf_field(); ?> <?php if($reg): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="fila-form">
        <div><label>Código</label><input type="text" name="codigo" value="<?php echo e($reg->codigo ?? ''); ?>" required placeholder="EC-04"></div>
        <div><label>Guía que lo orienta</label><select name="guia_id"><option value="">—</option><?php $__currentLoopData = $guias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>" <?php if(($reg->guia_id ?? null) == $g->id): echo 'selected'; endif; ?>><?php echo e($g->codigo); ?> <?php echo e($g->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label>Técnica</label><input type="text" name="tecnica" value="<?php echo e($reg->tecnica ?? 'Entrevista semiestructurada'); ?>" required></div>
        <div><label>Estado</label><select name="estado"><?php $__currentLoopData = ['conservado','no_recuperable']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e); ?>" <?php if(($reg->estado ?? 'conservado') === $e): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($e)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    </div>
    <div class="fila-form" style="margin-top:.5rem">
        <div style="grid-column: span 2"><label>Participante (nombre o descripción)</label><input type="text" name="participante" value="<?php echo e($reg->participante ?? ''); ?>" required></div>
        <div><label>Perfil</label><input type="text" name="perfil" value="<?php echo e($reg->perfil ?? ''); ?>"></div>
        <div><label class="check" style="margin-top:1.4rem"><input type="checkbox" name="nombre_autorizado" value="1" <?php if($reg->nombre_autorizado ?? false): echo 'checked'; endif; ?>> Autorizó por escrito ser nombrado(a)</label></div>
    </div>
    <div class="fila-form" style="margin-top:.5rem">
        <div><label>Fecha</label><input type="date" name="fecha" value="<?php echo e($reg?->fecha?->format('Y-m-d')); ?>"></div>
        <div><label>Fecha (texto, si es un rango)</label><input type="text" name="fecha_texto" value="<?php echo e($reg->fecha_texto ?? ''); ?>"></div>
        <div><label>Soporte conservado</label><input type="text" name="soporte" value="<?php echo e($reg->soporte ?? ''); ?>" placeholder="Audio, transcripción, fotos…"></div>
        <div><label>Transcripción</label><input type="text" name="transcripcion" value="<?php echo e($reg->transcripcion ?? ''); ?>"></div>
    </div>
    <div class="campo" style="margin-top:.5rem"><label>Autorización / consentimiento</label><input type="text" name="autorizacion" value="<?php echo e($reg->autorizacion ?? ''); ?>"></div>
    <div class="fila-form" style="margin-top:.5rem">
        <div><label>Ratificación escrita</label><select name="ratificacion"><?php $__currentLoopData = ['ratificada','por_confirmar','sin_ratificacion','no_aplica']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e); ?>" <?php if(($reg->ratificacion ?? 'no_aplica') === $e): echo 'selected'; endif; ?>><?php echo e(etiquetaEstado($e)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label>Herramienta de transcripción automática / IA</label><input type="text" name="herramienta_transcripcion" value="<?php echo e($reg->herramienta_transcripcion ?? ''); ?>" placeholder="Nombre y versión; si subió audio a plataformas externas"></div>
    </div>
    <div class="campo"><label>Convocatoria y acceso <span class="ayuda">(cómo se contactó a la persona, por qué medio, dónde y cuándo se realizó)</span></label><textarea name="convocatoria" rows="2"><?php echo e($reg->convocatoria ?? ''); ?></textarea></div>
    <div class="rejilla r2">
        <div class="campo"><label>Categorías aplicadas</label><textarea name="categorias_aplicadas" rows="2"><?php echo e($reg->categorias_aplicadas ?? ''); ?></textarea></div>
        <div class="campo"><label>Uso analítico</label><textarea name="uso_analitico" rows="2"><?php echo e($reg->uso_analitico ?? ''); ?></textarea></div>
    </div>
    <div class="campo"><label>Notas</label><textarea name="notas" rows="2"><?php echo e($reg->notas ?? ''); ?></textarea></div>
    <label class="check"><input type="checkbox" name="evidencia" value="1" <?php if($reg->evidencia ?? true): echo 'checked'; endif; ?>> Se usa como evidencia analítica (solo si está conservado)</label>
    <button class="mini">Guardar registro</button>
</form>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/campo/_form.blade.php ENDPATH**/ ?>