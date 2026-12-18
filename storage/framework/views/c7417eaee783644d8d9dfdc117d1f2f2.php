<?php ($dic = \App\Models\Dictamen::actual()); ?>
<?php if($dic && $dic->condiciones()->whereNotIn('estado', ['cumplida','no_aplica'])->exists()): ?>
    <?php ($pend = $dic->condiciones()->whereNotIn('estado', ['cumplida','no_aplica'])->count()); ?>
    <div class="alerta aviso">Dictamen <?php echo e($dic->folio); ?> (<?php echo e(\App\Models\Dictamen::RESULTADOS[$dic->resultado]); ?>): <b><?php echo e($pend); ?></b> condición(es) sin atender<?php echo e($dic->fecha_limite ? ' · plazo hasta el '.$dic->fecha_limite->format('d/m/Y') : ''); ?>.
        <?php if (! (\App\Models\Dictamen::permiteRecoleccion())): ?> No se autoriza ninguna nueva recolección de datos. <?php endif; ?>
        <?php ($res = \App\Services\AlertasDictamen::resumen($dic)); ?>
        <br>Soportes: <b><?php echo e($res['critica']); ?></b> alerta(s) crítica(s), <b><?php echo e($res['aviso']); ?></b> por resolver, <b><?php echo e($res['lista']); ?></b> condición(es) lista(s) para cerrar.
        <a href="<?php echo e(route('dictamen')); ?>#alertas">Ver alertas →</a></div>
<?php endif; ?>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/partials/alerta_dictamen.blade.php ENDPATH**/ ?>