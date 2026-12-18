<?php $__env->startSection('titulo', 'Usuarios y auditoría'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="rejilla r2">
<div class="tarjeta">
    <h2>Usuarios</h2>
    <p class="ayuda"><b>Administrador:</b> todo, incluidos datos de identificación, supresión e importación. <b>Investigador:</b> edita instrumento, validación, aplicaciones, depuración y componente cualitativo. <b>Consulta:</b> solo lectura.</p>
    <table>
        <thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($u->name); ?><?php if($u->cargo): ?><br><small class="suave"><?php echo e($u->cargo); ?></small><?php endif; ?></td><td><?php echo e($u->usuario); ?></td><td><?php echo e(etiquetaEstado($u->rol)); ?></td><td><?php echo $u->activo ? '<span class="etq valido">Activo</span>'.($u->debe_cambiar_clave ? ' <span class="etq pendiente">Clave temporal</span>' : '') : '<span class="etq excluido">Inactivo</span>'; ?></td>
                <td><details class="editor"><summary>Editar</summary><?php echo $__env->make('usuarios._form', ['u' => $u], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></details></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <details class="editor"><summary>+ Nuevo usuario</summary><?php echo $__env->make('usuarios._form', ['u' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></details>
</div>
<div class="tarjeta">
    <h2>Últimas acciones</h2>
    <div class="tabla-scroll" style="max-height:520px">
    <table>
        <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Detalle</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $auditoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><small><?php echo e(\Illuminate\Support\Carbon::parse($a->created_at)->format('d/m/Y H:i')); ?></small></td><td><?php echo e($a->usuario?->name ?? 'Público'); ?></td>
                <td><?php echo e(str_replace('_', ' ', $a->accion)); ?><?php if($a->entidad): ?><br><small><?php echo e($a->entidad); ?> #<?php echo e($a->entidad_id); ?></small><?php endif; ?></td><td><small><?php echo e(\Illuminate\Support\Str::limit($a->detalle, 90)); ?></small></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/usuarios/index.blade.php ENDPATH**/ ?>