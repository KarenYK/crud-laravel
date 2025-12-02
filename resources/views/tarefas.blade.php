<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
</head>
<body>
    <form action="{{ route('cadastrar_tarefa')}}" method = "post">
        @csrf
        <label for="">Código do Tarefas</label> <br />
        <input type="number" name = "cod_tarefas" id="cod_tarefas"> <br />

        <label for="">Nome da Tarefa</label> <br />
        <input type="text" name = "titulo" id="titulo"> <br />
        
        <label for="">Descrição</label> <br />
        <input type="text" name = "descricao" id="descricao"> <br />
        
        <label for="">Status</label> <br />
        <label for="">Pendente</label><input type="checkbox" name="status" id="status"> 
        <label for="">Em Andamento</label><input type="checkbox" name="status" id="status">
        <label for="">Concluído</label><input type="checkbox" name="status" id="status">
        <br /><br />
        <button>Criar</button>
    </form>
</body>
</html>