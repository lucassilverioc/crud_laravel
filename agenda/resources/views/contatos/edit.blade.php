<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Editar Contato</title>
   <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
 
   <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg border border-gray-200">
       <div>
           <h1 class="text-center text-3xl font-extrabold text-gray-900">
               Editar Contato
           </h1>
           <p class="mt-2 text-center text-sm text-gray-600">
               Alterando as informações de: <span class="font-bold text-indigo-600">{{ $contato->nome }}</span>
           </p>
       </div>
 
       <form action="{{ route('contatos.update', $contato) }}" method="POST" class="mt-8 space-y-6">
           @csrf
           @method('PUT')
 
           <div>
               <label for="nome" class="block text-sm font-medium text-gray-700">Nome:</label>
               <input type="text" name="nome" id="nome"
                      value="{{ old('nome', $contato->nome) }}"
                      class="mt-1 block w-full px-3 py-2 bg-white border @error('nome') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150">
               @error('nome') 
                   <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
               @enderror
           </div>
 
           <div>
               <label for="email" class="block text-sm font-medium text-gray-700">Email:</label>
               <input type="email" name="email" id="email"
                      value="{{ old('email', $contato->email) }}"
                      class="mt-1 block w-full px-3 py-2 bg-white border @error('email') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150">
               @error('email') 
                   <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
               @enderror
           </div>
 
           <div>
               <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone (opcional):</label>
               <input type="text" name="telefone" id="telefone"
                      value="{{ old('telefone', $contato->telefone) }}"
                      class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150">
           </div>
 
           <div class="flex items-center justify-between space-x-4">
               <button type="submit" 
                       class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 cursor-pointer transition duration-150">
                   Atualizar
               </button>
               
               <a href="{{ route('contatos.index') }}" 
                  class="w-full text-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                   Cancelar
               </a>
           </div>
       </form>
   </div>
 
</body>
</html>