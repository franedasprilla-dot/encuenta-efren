<form method="post" action="<?php echo e($g ? route('guias.actualizar', $g) : route('guias.crear')); ?>">
    <?php echo csrf_field(); ?> <?php if($g): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="fila-form">
        <div><label>Código</label><input type="text" name="codigo" value="<?php echo e($g->codigo ?? ''); ?>" required></div>
        <div style="grid-column: span 2"><label>Nombre</label><input type="text" name="nombre" value="<?php echo e($g->nombre ?? ''); ?>" required></div>
        <div><label>Tiempo estimado</label><input type="text" name="tiempo_estimado" value="<?php echo e($g->tiempo_estimado ?? '90–120 minutos'); ?>"></div>
    </div>
    <div class="campo" style="margin-top:.5rem"><label>Técnica</label><input type="text" name="tecnica" value="<?php echo e($g->tecnica ?? 'Grupo focal'); ?>" required></div>
    <div class="campo"><label>Perfil de participantes</label><textarea name="perfil" rows="2"><?php echo e($g->perfil ?? ''); ?></textarea></div>
    <div class="campo"><label>Objetivo</label><textarea name="objetivo" rows="2"><?php echo e($g->objetivo ?? ''); ?></textarea></div>
    <div class="campo"><label>Consideraciones éticas</label><textarea name="consideraciones_eticas" rows="2"><?php echo e($g->consideraciones_eticas ?? ''); ?></textarea></div>
    <button class="mini">Guardar guía</button>
</form>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/guias/_form.blade.php ENDPATH**/ ?>