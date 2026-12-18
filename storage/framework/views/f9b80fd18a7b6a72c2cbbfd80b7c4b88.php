<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('titulo', 'Panel'); ?> · Investigación Doctoral EVN</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/app.css')); ?>?v=1">
</head>
<body>
<?php ($r = request()->route()?->getName() ?? ''); ?>
<div class="app">
    <aside class="lateral">
        <div class="marca">
            <div class="logo">EVN</div>
            <div><b>Gestión de la Investigación Doctoral</b><span>Patrimonio · museos · juventud</span></div>
        </div>
        <ul class="menu">
            <li><a href="<?php echo e(route('panel')); ?>" class="<?php echo e($r === 'panel' ? 'activo' : ''); ?>">▣ Panel general</a></li>
            <li class="grupo">1. Instrumento, validación y aplicación</li>
            <li><a href="<?php echo e(route('instrumento')); ?>" class="<?php echo e(str_starts_with($r, 'instrumento') ? 'activo' : ''); ?>">☰ Instrumento y escala</a></li>
            <li><a href="<?php echo e(route('validacion')); ?>" class="<?php echo e(str_starts_with($r, 'validacion') ? 'activo' : ''); ?>">✓ Método de validación</a></li>
            <li><a href="<?php echo e(route('aplicaciones')); ?>" class="<?php echo e(str_starts_with($r, 'aplicaciones') ? 'activo' : ''); ?>">➤ Procedimiento de aplicación</a></li>
            <li><a href="<?php echo e(route('participantes')); ?>" class="<?php echo e(str_starts_with($r, 'participantes') ? 'activo' : ''); ?>">◉ Participantes</a></li>
            <li><a href="<?php echo e(route('analisis')); ?>" class="<?php echo e($r === 'analisis' ? 'activo' : ''); ?>">▤ Análisis psicométrico</a></li>
            <li class="grupo">2. Componente cualitativo</li>
            <li><a href="<?php echo e(route('guias')); ?>" class="<?php echo e(str_starts_with($r, 'guias') ? 'activo' : ''); ?>">❖ Guías cualitativas</a></li>
            <li><a href="<?php echo e(route('campo')); ?>" class="<?php echo e(str_starts_with($r, 'campo') ? 'activo' : ''); ?>">✎ Trabajo de campo</a></li>
            <li class="grupo">3. Ética de la investigación</li>
            <li><a href="<?php echo e(route('dictamen')); ?>" class="<?php echo e(str_starts_with($r, 'dictamen') ? 'activo' : ''); ?>">⚖ Dictamen del Comité</a></li>
            <li class="grupo">Sistema</li>
            <?php if(auth()->user()->esAdmin()): ?>
                <li><a href="<?php echo e(route('usuarios')); ?>" class="<?php echo e($r === 'usuarios' ? 'activo' : ''); ?>">⚙ Usuarios y auditoría</a></li>
                <li><a href="<?php echo e(route('respaldos')); ?>" class="<?php echo e($r === 'respaldos' ? 'activo' : ''); ?>">🛟 Copias de seguridad</a></li>
            <?php endif; ?>
            <li><a href="<?php echo e(route('cuenta')); ?>" class="<?php echo e($r === 'cuenta' ? 'activo' : ''); ?>">☺ Mi cuenta</a></li>
        </ul>
    </aside>
    <main class="principal">
        <div class="cabecera">
            <div>
                <?php if (! empty(trim($__env->yieldContent('miga')))): ?><div class="miga"><?php echo $__env->yieldContent('miga'); ?></div><?php endif; ?>
                <h1><?php echo $__env->yieldContent('titulo'); ?></h1>
                <?php if (! empty(trim($__env->yieldContent('subtitulo')))): ?><p><?php echo $__env->yieldContent('subtitulo'); ?></p><?php endif; ?>
            </div>
            <div class="usuario no-imprimir">
                <span><?php echo e(auth()->user()->name); ?> · <?php echo e(etiquetaEstado(auth()->user()->rol)); ?></span>
                <form method="post" action="<?php echo e(route('salir')); ?>"><?php echo csrf_field(); ?><button class="sec mini">Salir</button></form>
            </div>
        </div>
        <?php echo $__env->make('partials.mensajes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('contenido'); ?>
    </main>
</div>
<script src="<?php echo e(asset('assets/app.js')); ?>?v=2"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta\resources\views/layouts/app.blade.php ENDPATH**/ ?>