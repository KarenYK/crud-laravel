<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar um Usuário</title>
</head>
<body>

        <label for="">Código do Usuário</label> <br />
        <input type="number" name = "cod_usuarios" id="cod_usuarios" value="<?php echo e($usuario -> cod_usuarios); ?>"> <br />

        <label for="">Nome</label> <br />
        <input type="text" name = "nome"  id="nome" value="<?php echo e($usuario -> nome); ?>"> <br />
        
        <label for="">E-Mail</label> <br />
        <input type="text" name = "email"  id="email" value="<?php echo e($usuario -> email); ?>"> <br />    

</body>
</html><?php /**PATH C:\p1_k\projeto_p1\resources\views/show_usuario.blade.php ENDPATH**/ ?>