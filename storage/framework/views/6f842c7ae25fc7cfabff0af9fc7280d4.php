<?php $__env->startSection('titulo', 'Copias de seguridad'); ?>
<?php $__env->startSection('contenido'); ?>
<?php ($ultimo = $lista[0] ?? null); ?>
<?php ($horas = $ultimo ? (time() - $ultimo['fecha']) / 3600 : null); ?>
<div class="rejilla r3" style="margin-bottom:1rem">
    <div class="kpi"><div class="v" style="color:<?php echo e($ultimo && $horas < 26 ? 'var(--ok)' : 'var(--error)'); ?>"><?php echo e($ultimo ? date('d/m/Y H:i', $ultimo['fecha']) : 'Nunca'); ?></div><div class="e">Último respaldo</div>
        <div class="d"><?php echo e($ultimo ? ($horas < 26 ? 'Al día' : 'Hace más de un día: cree uno ahora') : 'Cree el primero ahora'); ?></div></div>
    <div class="kpi"><div class="v"><?php echo e(count($lista)); ?></div><div class="e">Respaldos guardados</div><div class="d">Se conservan los últimos <?php echo e(\App\Services\Respaldo::CONSERVAR); ?></div></div>
    <div class="kpi"><div class="v" style="font-size:1.1rem;color:<?php echo e($verificacion && $verificacion['ok'] ? 'var(--ok)' : 'var(--error)'); ?>"><?php echo e($verificacion ? ($verificacion['ok'] ? '✔ Íntegro' : '✘ Con problemas') : '—'); ?></div><div class="e">Verificación del último</div><div class="d"><?php echo e($verificacion['detalle'] ?? ''); ?></div></div>
</div>

<div class="tarjeta">
    <div class="titulo"><h2>Respaldos</h2>
        <form method="post" action="<?php echo e(route('respaldos.crear')); ?>" data-confirmar="¿Crear una copia de seguridad ahora? Tarda unos segundos."><?php echo csrf_field(); ?><button>⟳ Crear respaldo ahora</button></form></div>
    <p class="ayuda">Cada respaldo contiene <b>toda la base de datos</b>, <b>todos los archivos de soporte</b> (evidencias, escaneos firmados, dictamen) y el archivo <b>.env con la clave APP_KEY</b>, sin la cual no se pueden descifrar los datos de identidad.
        La app crea uno automáticamente la primera vez que se inicia cada día. Carpeta: <code><?php echo e($carpeta); ?></code></p>
    <table>
        <thead><tr><th>Archivo</th><th>Fecha</th><th class="c">Tamaño</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $lista; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><code><?php echo e($r['nombre']); ?></code></td><td><?php echo e(date('d/m/Y H:i', $r['fecha'])); ?></td><td class="c"><?php echo e(number_format($r['tamano'] / 1048576, 1, ',', '.')); ?> MB</td>
                <td><a class="boton sec mini" href="<?php echo e(route('respaldos.descargar', $r['nombre'])); ?>">⬇ Descargar</a></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="suave">Todavía no hay respaldos.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="tarjeta">
    <h2>Recomendaciones</h2>
    <ul>
        <li><b>Copie un respaldo fuera de este computador al menos una vez por semana</b> (memoria USB, disco externo o nube privada). Si el disco del computador falla, los respaldos de esta carpeta se pierden con él.</li>
        <li>Los respaldos son <b>confidenciales</b>: contienen la clave de cifrado y los documentos firmados. No los comparta.</li>
        <li><b>Para restaurar</b> (por ejemplo, en un computador nuevo): en la carpeta <code>sistema_encuesta</code> ejecute
            <code>powershell -ExecutionPolicy Bypass -File restaurar.ps1 -Archivo "ruta\respaldo_….zip"</code> (agregue <code>-RestaurarEnv</code> en un equipo nuevo). Antes de restaurar, el script guarda un respaldo del estado actual.</li>
    </ul>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/respaldos/index.blade.php ENDPATH**/ ?>