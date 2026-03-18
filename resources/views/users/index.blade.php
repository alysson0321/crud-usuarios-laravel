<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Usuários</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-gray-100 text-gray-900 font-sans">
    
    <main class="container mx-auto p-4">

        <header class="display-flex justify-between items-center mb-4 text-center">

            <h1 class="font-bold text-center my-5 text-3xl text-black">Listagem de usuários</h1>
            <a href="{{ route('users.create') }}" class="bg-green-500 hover:bg-green-700 py-2 px-3 rounded my-5 font-bold">Cadastrar Usuário</a>

        </header>

        <section class="mx-auto bg-white p-4 rounded my-7">
            <h2 class="mx-auto text-center font-bold my-7 text-2xl text-black">Usuários Cadastrados</h2>

            <table class="w-full">
                
            <thead class="my-3">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($users as $user)
                    <tr>
                        <td class = "px-4 py-2 border"> {{ $user->id }}</td>
                        <td class = "px-4 py-2 border"> {{ $user->name }}</td>
                        <td class = "px-4 py-2 border"> {{ $user->email }}</td>

                        <td class = "px-4 py-2 border text-center text-black">
                            
                            <a href="{{ route('users.show', ['user' => $user->id]) }}" class="bg-blue-500 hover:bg-blue-700 py-1 px-3 rounded">Ver Detalhes</a>
                            <a href="{{ route('users.edit', ['user'=>$user->id]) }}" class="bg-yellow-500 hover:bg-yellow-700 py-1 px-3 rounded">Editar</a>
        
                            <form action="{{ route('users.destroy', ['user' => $user->id]) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja deletar este usuário?');" class="inline bg-red-500 hover:bg-red-700 py-1 px-3 rounded">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Deletar</button>
                        </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Nenhum usuário encontrado.</td>
                    </tr>
                @endforelse
            </tbody>


            </table>


        </section>


    </main>


</body>
</html>