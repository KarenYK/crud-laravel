<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
</head>
<body>
    <form action="{{ route('cadastrar_usuario')}}" method = "post">
        @csrf
        <label for="">Código do Usuário</label> <br />
        <input type="number" name = "cod_usuarios" id="cod_usuarios"> <br />

        <label for="">Nome</label> <br />
        <input type="text" name = "nome"  id="nome"> <br />
        
        <label for="">E-Mail</label> <br />
        <input type="text" name = "email"  id="email"> <br />
        
        <button>Login</button>
    </form>
</body>
</html>