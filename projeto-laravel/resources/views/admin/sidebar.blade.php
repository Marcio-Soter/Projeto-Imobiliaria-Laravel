<aside class="w-72 bg-slate-900 text-white">

    <div class="p-6 text-2xl font-bold border-b border-slate-700">

        IMOBILIÁRIA

    </div>

    <nav class="mt-6">

        <a href="{{ route('dashboard') }}" class="block px-6 py-4 hover:bg-slate-800">
            🏠 Dashboard
        </a>

        <a href="{{ route('imoveis.index') }}"
        class="flex items-center px-6 py-3 hover:bg-slate-800 transition">

            🏘
            <span class="ml-3">Imóveis</span>

        </a>

        <a href="#" class="block px-6 py-4 hover:bg-slate-800">
            👤 Corretores
        </a>

        <a href="#" class="block px-6 py-4 hover:bg-slate-800">
            📅 Visitas
        </a>

        <a href="#" class="block px-6 py-4 hover:bg-slate-800">
            💬 Mensagens
        </a>

        <a href="{{ route('usuarios.index') }}" class="block px-6 py-4 hover:bg-slate-800">
            👥 Usuários
        </a>

        <a href="#" class="block px-6 py-4 hover:bg-slate-800">
            ⚙ Configurações
        </a>

    </nav>

</aside>