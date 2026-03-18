<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuário</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900 font-sans">

    <main class="container mx-auto p-4">

        <header class="display-flex justify-between items-center mb-4 text-center">

            <h1 class="text-3xl font-bold my-5">Editar usuário</h1>
            <a href="{{ route('user.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Voltar</a>
            
        </header>

        <section>

            <form action="{{ route('users.update', ['user'=>$user->id]) }}" method="post" class="bg-white p-4 rounded my-7 w-auto text-center mx-auto">
            @csrf
            @method('PUT')

            <label for="name" class="font-bold mx-2">Nome:</label>
            <input type="text" id="name" name="name" value="{{ $user->name }}"> <br><br>

            <label for="email" class="font-bold mx-2">Email:</label>
            <input type= "email" id="email" name="email" placeholder = "Digite seu email" value="{{ $user->email }}"> <br><br>

            <label for="password" class="font-bold mx-2">Senha:</label>
            <input type="password" id="password" name="password" placeholder = "Digite sua senha"> <br><br>
            
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Cadastrar</button>

            </form>
        </section>
    </main>

</body>
</html>