<header class="absolute top-0 left-0 w-full z-50">

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-6 flex justify-between items-center">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-white text-xl md:text-3xl font-bold tracking-wide">
            IMOBILIÁRIA
        </a>

        <!-- Menu (computador) -->
        <nav class="hidden md:flex items-center gap-10 text-white font-medium">

            <a href="{{ route('home', ['finalidade' => 'Venda']) }}#resultados" class="hover:text-yellow-400 transition">
                Comprar
            </a>

            <a href="{{ route('home', ['finalidade' => 'Aluguel']) }}#resultados" class="hover:text-yellow-400 transition">
                Alugar
            </a>

            <a href="{{ route('home') }}#resultados" class="hover:text-yellow-400 transition">
                Imóveis
            </a>

            <a href="{{ route('sobre') }}" class="hover:text-yellow-400 transition">
                Sobre
            </a>

            <a href="{{ route('contato') }}" class="hover:text-yellow-400 transition">
                Contato
            </a>

            @if(session('usuario_tipo') === 'admin')

                <a href="{{ route('dashboard') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Dashboard
                </a>

            @endif

        </nav>

        <!-- Área do usuário -->
        <div class="flex items-center gap-4">

            <!-- Botão hambúrguer (só no celular) -->
            <button
                type="button"
                onclick="toggleMenuMobile()"
                class="md:hidden text-white text-2xl"
                aria-label="Abrir menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            @if(session('usuario_id'))

                <span class="text-white hidden sm:inline">
                    {{ session('usuario_nome') }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="bg-red-600 text-white px-5 py-2 rounded-full hover:bg-red-700 transition">
                        Sair
                    </button>

                </form>

            @else

                <button
                    onclick="abrirModal()"
                    class="bg-white text-black px-6 py-2 rounded-full hover:bg-gray-200 transition">

                    Entrar

                </button>

            @endif

        </div>

    </div>

    <!-- Menu mobile -->
    <nav id="menuMobile" class="hidden md:hidden bg-black/90 text-white px-6 py-4 flex flex-col gap-4">

        <a href="{{ route('home', ['finalidade' => 'Venda']) }}#resultados">Comprar</a>
        <a href="{{ route('home', ['finalidade' => 'Aluguel']) }}#resultados">Alugar</a>
        <a href="{{ route('home') }}#resultados">Imóveis</a>
        <a href="{{ route('sobre') }}">Sobre</a>
        <a href="{{ route('contato') }}">Contato</a>

        @if(session('usuario_tipo') === 'admin')
            <a href="{{ route('dashboard') }}" class="text-blue-400 font-semibold">Dashboard</a>
        @endif

    </nav>

</header>

<script>
    function toggleMenuMobile() {
        document.getElementById('menuMobile').classList.toggle('hidden');
    }

    // Fecha o menu ao clicar em um link
    document.querySelectorAll('#menuMobile a').forEach(function (link) {
        link.addEventListener('click', function () {
            document.getElementById('menuMobile').classList.add('hidden');
        });
    });
</script>