@php
    // Troque pelos dados reais
    $nomeMarca = 'Maricele';
    $subtitulo = 'Corretora de Imóveis';
    $creci     = 'CRECI 07859 9ª Região - BA / CNAI 026162';

    $whatsapp  = '5575900000000';   // 55 + DDD + número, só dígitos
    $telefone  = '(75) 90000-0000';
    $email     = 'contato@imobiliaria.com';
    $endereco  = 'Rua Exemplo, 000 - Centro, Feira de Santana - BA';

    $instagram = 'https://www.instagram.com/';   // coloque o link do perfil
    $facebook  = 'https://www.facebook.com/';    // coloque o link da página
@endphp

<footer class="relative bg-gray-900 text-gray-300">

    {{-- Faixa de chamada --}}
    <div class="bg-yellow-400">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">

            <div>
                <h3 class="text-xl md:text-2xl font-bold text-black">Quer vender ou alugar o seu imóvel?</h3>
                <p class="text-black/70">Fale com a nossa equipe e receba uma avaliação.</p>
            </div>

            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
               class="bg-black hover:bg-gray-800 text-white font-semibold px-8 py-3 rounded-lg transition whitespace-nowrap">
                <i class="fa-brands fa-whatsapp mr-2"></i> Chamar no WhatsApp
            </a>

        </div>
    </div>

    {{-- Conteúdo principal --}}
    <div class="max-w-7xl mx-auto px-6 py-16 min-h-[22rem] grid gap-12 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Marca --}}
        <div>

            <div class="flex items-center gap-4">

                <div class="w-28 h-28 md:w-32 md:h-32 shrink-0 rounded-full overflow-hidden bg-white shadow-lg ring-2 ring-white/10">
                    <video
                        class="w-full h-full object-cover translate-x-[2%] scale-[1.11]"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="metadata"
                        aria-label="Logotipo animado">
                        <source src="{{ asset('videos/video.corretora.mp4') }}" type="video/mp4">
                    </video>
                </div>

                <div>
                    <div class="text-white text-2xl font-bold leading-tight">{{ $nomeMarca }}</div>
                    <div class="text-sm text-gray-400">{{ $subtitulo }}</div>
                </div>

            </div>

            <p class="mt-6 text-sm leading-relaxed text-gray-400">
                Atendimento próximo e transparente para você comprar, vender ou alugar com segurança.
            </p>

            <div class="mt-6 flex gap-3">

                <a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram"
                   class="w-10 h-10 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-black flex items-center justify-center transition">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="{{ $facebook }}" target="_blank" rel="noopener" aria-label="Facebook"
                   class="w-10 h-10 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-black flex items-center justify-center transition">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                   class="w-10 h-10 rounded-full bg-white/10 hover:bg-yellow-400 hover:text-black flex items-center justify-center transition">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

            </div>

        </div>

        {{-- Navegação --}}
        <div>
            <h4 class="text-white font-semibold text-lg mb-5">Navegação</h4>

            <ul class="space-y-3 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Início</a></li>
                <li><a href="{{ route('home', ['finalidade' => 'Venda']) }}#resultados" class="hover:text-yellow-400 transition">Comprar</a></li>
                <li><a href="{{ route('home', ['finalidade' => 'Aluguel']) }}#resultados" class="hover:text-yellow-400 transition">Alugar</a></li>
                <li><a href="{{ route('sobre') }}" class="hover:text-yellow-400 transition">Sobre nós</a></li>
                <li><a href="{{ route('contato') }}" class="hover:text-yellow-400 transition">Contato</a></li>
            </ul>
        </div>

        {{-- Imóveis --}}
        <div>
            <h4 class="text-white font-semibold text-lg mb-5">Imóveis</h4>

            <ul class="space-y-3 text-sm">
                <li><a href="{{ route('home', ['tipo' => 'Casa']) }}#resultados" class="hover:text-yellow-400 transition">Casas</a></li>
                <li><a href="{{ route('home', ['tipo' => 'Apartamento']) }}#resultados" class="hover:text-yellow-400 transition">Apartamentos</a></li>
                <li><a href="{{ route('home', ['tipo' => 'Terreno']) }}#resultados" class="hover:text-yellow-400 transition">Terrenos</a></li>
                <li><a href="{{ route('home', ['condominio' => 1]) }}#resultados" class="hover:text-yellow-400 transition">Em condomínio</a></li>
            </ul>
        </div>

        {{-- Contato --}}
        <div>
            <h4 class="text-white font-semibold text-lg mb-5">Contato</h4>

            <ul class="space-y-4 text-sm">

                <li class="flex gap-3">
                    <i class="fa-solid fa-location-dot text-yellow-400 mt-1"></i>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($endereco) }}"
                       target="_blank" rel="noopener" class="hover:text-yellow-400 transition">
                        {{ $endereco }}
                    </a>
                </li>

                <li class="flex gap-3">
                    <i class="fa-solid fa-phone text-yellow-400 mt-1"></i>
                    <a href="tel:+{{ $whatsapp }}" class="hover:text-yellow-400 transition">{{ $telefone }}</a>
                </li>

                <li class="flex gap-3">
                    <i class="fa-solid fa-envelope text-yellow-400 mt-1"></i>
                    <a href="mailto:{{ $email }}" class="hover:text-yellow-400 transition break-all">{{ $email }}</a>
                </li>

                <li class="flex gap-3">
                    <i class="fa-solid fa-clock text-yellow-400 mt-1"></i>
                    <span>
                        Seg a sex: 08h às 18h<br>
                        Sábado: 08h às 12h
                    </span>
                </li>

            </ul>
        </div>

    </div>

    {{-- Barra inferior --}}
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-gray-500 text-center md:text-left">

            <p>© {{ date('Y') }} {{ $nomeMarca }} · {{ $subtitulo }}. Todos os direitos reservados.</p>

            <p>{{ $creci }}</p>

            <button type="button"
                    onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="hover:text-yellow-400 transition">
                Voltar ao topo <i class="fa-solid fa-arrow-up ml-1"></i>
            </button>

        </div>
    </div>

</footer>