<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $__env->yieldContent('title', 'My Laravel App'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <?php echo $__env->yieldContent('content'); ?>

</body>
</html>
<?php /**PATH F:\xampp\htdocs\MMP\resources\views/layouts/app.blade.php ENDPATH**/ ?>