<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Usuário</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900 font-sans">
    <main class="container mx-auto p-4">
    
        <header class="display-flex justify-between items-center mb-4 text-center">
    
            <h1 class="text-3xl font-bold my-5">Detalhes do Usuário</h1>
            <a href="{{ route('user.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded my-5">Voltar</a>
    
        </header>
    
        <section class="mx-auto bg-white p-4 rounded my-7">

            <table class="text-center w-auto mx-auto">

                <thead class="my-3">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody class="text-center">
                    <tr>
                        <td class="border px-4 py-2">{{ $user->id }}</td>
                        <td class="border px-4 py-2">{{ $user->name }}</td>
                        <td class="border px-4 py-2">{{ $user->email }}</td>
                    </tr>
                </tbody>
                
            </table>

        </section>
    
    
    
    
        <div class="display-flex space-between items-center gap-4 text-center">
            <form action="{{ route('users.destroy', ['user' => $user->id]) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja deletar este usuário?');"class="inline bg-red-500 hover:bg-red-700 py-1 px-3 mx-3 rounded">
                @csrf
                @method('DELETE')
                <button type="submit">Deletar</button>
            </form>
            <a href="{{ route('users.edit', ['user'=>$user->id]) }}" class="bg-yellow-500 hover:bg-yellow-700 py-1 px-3 rounded">Editar</a>
        </div>

</main>
</body>
</html>