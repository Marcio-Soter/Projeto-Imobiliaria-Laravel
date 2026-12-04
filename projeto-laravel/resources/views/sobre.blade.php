@extends('layout')

@section('title', 'Sobre nós')

@section('content')

@php
    // Para adicionar um corretor, copie uma linha e preencha. A grade se ajusta sozinha.
    // 'foto': nome do arquivo dentro de public/images/corretores/ (null = mostra as iniciais)
    $corretores = [
        ['nome' => 'Ana Souza',     'cargo' => 'Corretora de Imóveis',    'creci' => 'CRECI 00000', 'foto' => null],
        ['nome' => 'Carlos Lima',   'cargo' => 'Corretor de Imóveis',     'creci' => 'CRECI 00000', 'foto' => null],
        ['nome' => 'Mariana Alves', 'cargo' => 'Especialista em Locação', 'creci' => 'CRECI 00000', 'foto' => null],
        ['nome' => 'Rafael Costa',  'cargo' => 'Consultor de Vendas',     'creci' => 'CRECI 00000', 'foto' => null],
    ];

    $cores = [
        'from-blue-500 to-indigo-600',
        'from-emerald-500 to-teal-600',
        'from-amber-500 to-orange-600',
        'from-rose-500 to-pink-600',
    ];
@endphp

<!-- HERO -->
<section class="relative h-[50vh] min-h-[360px] bg-gray-900">

    <img
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600"
        alt=""
        class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-6">

        <p class="uppercase tracking-widest text-yellow-400 text-sm font-semibold mb-3">
            Sobre nós
        </p>

        <h1 class="text-4xl md:text-6xl font-bold text-white">
            Mais que imóveis,<br class="hidden md:block"> realizamos planos
        </h1>

        <p class="text-gray-200 text-lg md:text-xl mt-5 max-w-2xl">
            Atendimento próximo, transparência e as melhores opções da região.
        </p>

    </div>

</section>

<!-- HISTÓRIA -->
<section class="py-20 bg-white">

    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <div class="relative">
            <img
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1000"
                alt="Imóvel"
                class="rounded-2xl shadow-xl w-full h-80 object-cover">

            <div class="hidden md:block absolute -bottom-6 -right-6 bg-yellow-400 text-black rounded-2xl shadow-lg px-6 py-4">
                <div class="text-3xl font-bold">Desde 20XX</div>
                <div class="text-sm font-medium">Feira de Santana e região</div>
            </div>
        </div>

        <div>
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Nossa história</h2>

            <p class="text-gray-600 text-lg mb-4">
                Escreva aqui como a imobiliária começou, quem a fundou e o que a motivou.
                Um texto curto e verdadeiro conquista mais confiança do que frases prontas.
            </p>

            <p class="text-gray-600 text-lg">
                Conte também como vocês trabalham: da primeira conversa à entrega das chaves,
                acompanhando cada etapa de perto.
            </p>
        </div>

    </div>

</section>

<!-- VALORES -->
<section class="py-20 bg-gray-100">

    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">Nossos valores</h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white rounded-2xl shadow-md p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Transparência</h3>
                <p class="text-gray-600">Informações claras sobre valores, condições e documentação.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Segurança</h3>
                <p class="text-gray-600">Negociações conduzidas com cuidado, do início ao fim.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Atendimento próximo</h3>
                <p class="text-gray-600">Entendemos o que você procura e indicamos o imóvel certo.</p>
            </div>

        </div>

    </div>

</section>

<!-- NÚMEROS (valores de exemplo: troque pelos reais ou apague esta seção) -->
<section class="py-16 bg-gray-900 text-white">

    <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">

        <div>
            <div class="text-4xl md:text-5xl font-bold text-yellow-400">00</div>
            <div class="mt-2 text-gray-300">Imóveis negociados</div>
        </div>

        <div>
            <div class="text-4xl md:text-5xl font-bold text-yellow-400">00</div>
            <div class="mt-2 text-gray-300">Clientes atendidos</div>
        </div>

        <div>
            <div class="text-4xl md:text-5xl font-bold text-yellow-400">00</div>
            <div class="mt-2 text-gray-300">Anos de mercado</div>
        </div>

        <div>
            <div class="text-4xl md:text-5xl font-bold text-yellow-400">{{ count($corretores) }}</div>
            <div class="mt-2 text-gray-300">Corretores</div>
        </div>

    </div>

</section>



<!-- LOGO ANIMADO -->
<section class="py-16 bg-white">

    <div class="flex justify-center px-6">

        <div class="w-64 h-64 md:w-80 md:h-80 rounded-full overflow-hidden bg-white shadow-xl">

            <video
                class="w-full h-full object-cover translate-x-[2%] scale-[1.11]"
                autoplay
                muted
                loop
                playsinline
                preload="auto"
                aria-label="Logotipo animado">

                <source src="{{ asset('videos/video.corretora.mp4') }}" type="video/mp4">

            </video>

        </div>

    </div>

</section>



<!-- EQUIPE -->
<section class="py-20 bg-gray-100">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Nossa equipe</h2>
        <p class="text-gray-600 text-center text-lg mb-12">Profissionais prontos para ajudar você.</p>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @foreach($corretores as $c)

                @php
                    $iniciais = collect(explode(' ', $c['nome']))
                        ->map(fn ($p) => mb_substr($p, 0, 1))
                        ->take(2)
                        ->implode('');
                @endphp

                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transition p-8 text-center">

                    @if(!empty($c['foto']))
                        <img
                            src="{{ asset('images/corretores/' . $c['foto']) }}"
                            alt="{{ $c['nome'] }}"
                            class="w-32 h-32 mx-auto rounded-full object-cover ring-4 ring-gray-100">
                    @else
                        <div class="w-32 h-32 mx-auto rounded-full bg-gradient-to-br {{ $cores[$loop->index % count($cores)] }} flex items-center justify-center text-white text-4xl font-bold ring-4 ring-gray-100">
                            {{ $iniciais }}
                        </div>
                    @endif

                    <h3 class="mt-6 text-xl font-bold">{{ $c['nome'] }}</h3>
                    <p class="text-gray-500">{{ $c['cargo'] }}</p>
                    <p class="text-sm text-gray-400 mt-1">{{ $c['creci'] }}</p>

                </div>

            @endforeach

        </div>

    </div>

</section>

<!-- CHAMADA FINAL -->
<section class="py-20 bg-white">

    <div class="max-w-3xl mx-auto px-6 text-center">

        <h2 class="text-3xl md:text-4xl font-bold mb-4">Vamos encontrar o seu imóvel?</h2>

        <p class="text-gray-600 text-lg mb-8">
            Veja as opções disponíveis ou fale com a nossa equipe.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}#resultados"
               class="bg-black hover:bg-gray-800 text-white px-8 py-3 rounded-lg transition">
                Ver imóveis
            </a>

            <a href="{{ route('contato') }}"
               class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-8 py-3 rounded-lg transition">
                Falar com a equipe
            </a>
        </div>

    </div>

</section>

@endsection