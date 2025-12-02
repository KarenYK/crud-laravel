<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir um Usuário</title>
</head>
<body>
    
    <form action="{{route('excluir_usuarios', ['cod_usuarios' ->$usuario->cod_usuarios])}}" method="post" >
    @csrf
    <label for="">Tem certeza que deseja excluir este usuário?</label><br />
    <input type="text" name="nome" value="{{$cod_usuarios -> nome}}"><br />
    <Button>Sim</Button>

    </form>
</body>
</html>