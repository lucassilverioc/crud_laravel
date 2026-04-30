<!DOCTYPE html>
<html lang="pt-BR">
 
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contatos</title>
   <!-- Acessar https://tailwindcss.com/ -> Docs -> Play CDN -->
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
 
<body class="bg-gray-100 py-10">
   <div class="max-w-6xl mx-auto px-4">
       
       <div class="flex justify-between items-center mb-8">
           <h1 class="text-3xl font-bold text-gray-800">Lista de Contatos</h1>
           <a href="{{ route('contatos.create') }}" 
              class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow transition duration-200">
              + Novo Contato
           </a>
       </div>
 
       <div class="bg-white shadow-md rounded-lg overflow-hidden">
           <table class="min-w-full leading-normal">
               <thead>
                   <tr class="bg-gray-800 text-white">
                       <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase tracking-wider">
                           Nome
                       </th>
                       <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase tracking-wider">
                           E-mail
                       </th>
                       <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase tracking-wider">
                           Telefone
                       </th>
                       <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold uppercase tracking-wider">
                           Ações
                       </th>
                   </tr>
               </thead>
               <tbody>
                   @foreach($contatos as $contato)
                   <tr class="hover:bg-gray-50 transition duration-150">
                       <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                           <p class="text-gray-900 whitespace-no-wrap">{{ $contato->nome }}</p>
                       </td>
                       <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                           <p class="text-gray-900 whitespace-no-wrap">{{ $contato->email }}</p>
                       </td>
                       <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                           <p class="text-gray-900 whitespace-no-wrap">{{ $contato->telefone }}</p>
                       </td>
                       <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                           <div class="flex justify-center items-center space-x-3">
                               <a href="{{ route('contatos.edit', $contato) }}" 
                                  class="bg-blue-600 text-white  font-semibold py-2 px-4 rounded hover:bg-blue-800">
                                  Editar
                               </a>
                               
                               <form action="{{ route('contatos.destroy', $contato) }}" method="POST" class="inline">
                                   @csrf @method('DELETE')
                                   <button type="submit" 
                                           class="bg-red-600 text-white font-semibold py-2 px-4 rounded hover:bg-red-800 cursor-pointer" 
                                           onclick="return confirm('Tem certeza?')">
                                       Excluir
                                   </button>
                               </form>
                           </div>
                       </td>
                   </tr>
                   @endforeach
               </tbody>
           </table>
       </div>
       
   </div>
</body>
 
</html>