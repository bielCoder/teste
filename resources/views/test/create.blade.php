<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-6">

<div class="grid md:grid-cols-2 gap-8 w-full max-w-6xl">

    <!-- FORMULÁRIO -->
    <div class="bg-gray-800 shadow-xl rounded-2xl p-8">

        <h2 class="text-2xl font-bold text-white mb-6 text-center">
            Contato
        </h2>

        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('form.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-300 mb-1">Nome</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full px-3 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-indigo-500">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full px-3 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-indigo-500">
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Mensagem</label>
                <textarea name="message" rows="4"
                          class="w-full px-3 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-indigo-500">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-semibold transition">
                Enviar
            </button>
        </form>
    </div>

    <!-- CARD CONTATOS -->
    <div class="bg-gray-800 shadow-xl rounded-2xl p-8">

        <h2 class="text-2xl font-bold text-white mb-6 text-center">
            Contatos Registrados
        </h2>

        <div class="space-y-4 max-h-[400px] overflow-y-auto">

            @forelse($contatos as $contato)
                <div class="bg-gray-700 p-4 rounded-xl border border-gray-600">
                    <p class="text-indigo-400 font-semibold">
                        {{ $contato->name }}
                    </p>
                    <p class="text-gray-300 text-sm">
                        {{ $contato->email }}
                    </p>
                    <p class="text-gray-400 text-sm mt-2">
                        {{ $contato->message }}
                    </p>
                </div>
            @empty
                <p class="text-gray-400">
                    Nenhum contato registrado ainda.
                </p>
            @endforelse

        </div>

    </div>

</div>

</body>
</html>
