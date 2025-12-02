<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projetos</title>
</head>
<body>
    <form action="<?php echo e(route('cadastrar_projeto')); ?>" method = "post">
        <?php echo csrf_field(); ?>
        <label for="">Código do Projeto</label> <br />
        <input type="number" name = "cod_projetos" id="cod_projetos"> <br />

        <label for="">Nome do Projeto</label> <br />
        <input type="text" name = "nome" id="nome"> <br />
        
        <label for="">Descrição</label> <br />
        <input type="textarea" name = "descricao" id="descricao"> <br />
        
        <label for="">Inicio</label> <br />
        <input type="date" name = "data_inicio" id="data_inicio"> <br />
        
        <label for="">Fim</label> <br />
        <input type="date" name = "data_fim" id="data_fim"> <br />


        <button>Criar</button>
    </form>
</body>
</html><?php /**PATH C:\p1_k\projeto_p1\resources\views/projetos.blade.php ENDPATH**/ ?>