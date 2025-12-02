<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir um Usuário</title>
</head>
<body>
    
<form action="<?php echo e(route('destroy_usuario')); ?>" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="cod_usuarios" value="<?php echo e($usuario -> cod_usuarios); ?>">
    <label for="">Tem certeza que deseja excluir este usuário?</label><br />
    <input type="text" name="nome" value="<?php echo e($usuario -> nome); ?>"><br />
    <button>Sim</button>
</form>

</body>
</html><?php /**PATH C:\p1_k\projeto_p1\resources\views/excluir_usuarios.blade.php ENDPATH**/ ?>