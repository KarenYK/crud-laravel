<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir um Usuário</title>
</head>
<body>
    
<form action="{{route('destroy_usuario')}}" method="post">
    @csrf
    <input type="hidden" name="cod_usuarios" value="{{$usuario -> cod_usuarios}}">
    <label for="">Tem certeza que deseja excluir este usuário?</label><br />
    <input type="text" name="nome" value="{{$usuario -> nome}}"><br />
    <button>Sim</button>
</form>

</body>
</html>