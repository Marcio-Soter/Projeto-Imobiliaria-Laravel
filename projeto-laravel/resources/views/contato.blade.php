@extends('layout')

@section('title', 'Contato')

@section('content')

@php
    // Troque pelos dados reais da imobiliária
    $whatsapp  = '5575900000000';   // formato: 55 + DDD + número, só dígitos
    $telefone  = '(75) 90000-0000';
    $email     = 'contato@imobiliaria.com';
    $endereco  = 'Rua Exemplo, 000 - Centro, Feira de Santana - BA';
@endphp

<!-- HERO -->
<section class="relative h-[45vh] min-h-[320px] bg-gray-900">

    <img
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600"
        alt=""
        class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-6">

        <p class="uppercase tracking-widest text-yellow-400 text-sm font-semibold mb-3">
            Contato
        </p>

        <h1 class="text-4xl md:text-6xl font-bold text-white">
            Fale com a gente
        </h1>

        <p class="text-gray-200 text-lg md:text-xl mt-5 max-w-2xl">
            Tire dúvidas, peça informações ou agende uma visita.
        </p>

    </div>

</section>

<!-- CARDS DE CONTATO -->
<section class="py-20 bg-gray-100">

    <div class="max-w-6xl mx-auto px-6">

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 -mt-32 relative z-10">

            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
               class="bg-white rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-3xl">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h3 class="font-bold text-lg">WhatsApp</h3>
                <p class="text-gray-600 mt-1">{{ $telefone }}</p>
            </a>

            <a href="tel:+{{ $whatsapp }}"
               class="bg-white rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <h3 class="font-bold text-lg">Telefone</h3>
                <p class="text-gray-600 mt-1">{{ $telefone }}</p>
            </a>

            <a href="mailto:{{ $email }}"
               class="bg-white rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h3 class="font-bold text-lg">E-mail</h3>
                <p class="text-gray-600 mt-1 break-all">{{ $email }}</p>
            </a>

            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($endereco) }}" target="_blank" rel="noopener"
               class="bg-white rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3 class="font-bold text-lg">Endereço</h3>
                <p class="text-gray-600 mt-1">{{ $endereco }}</p>
            </a>

        </div>

    </div>

</section>

<!-- ATENDIMENTO -->
<section class="pb-20 bg-gray-100">

    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-8">

        <!-- Horários -->
        <div class="bg-white rounded-2xl shadow-md p-8">

            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                <i class="fa-solid fa-clock text-yellow-500"></i>
                Horário de atendimento
            </h2>

            <ul class="divide-y">
                <li class="flex justify-between py-3">
                    <span class="text-gray-600">Segunda a sexta</span>
                    <span class="font-semibold">08h às 18h</span>
                </li>
                <li class="flex justify-between py-3">
                    <span class="text-gray-600">Sábado</span>
                    <span class="font-semibold">08h às 12h</span>
                </li>
                <li class="flex justify-between py-3">
                    <span class="text-gray-600">Domingo e feriados</span>
                    <span class="font-semibold text-gray-400">Fechado</span>
                </li>
            </ul>

        </div>

        <!-- Chamada para ação -->
        <div class="bg-gray-900 text-white rounded-2xl shadow-md p-8 flex flex-col justify-center">

            <h2 class="text-2xl font-bold mb-3">Prefere uma resposta rápida?</h2>

            <p class="text-gray-300 mb-8">
                Converse agora com o nosso atendente virtual ou chame um corretor pelo WhatsApp.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">

                <button type="button"
                        onclick="document.getElementById('chatAbrir').click()"
                        class="bg-yellow-400 hover:bg-yellow-500 text-black font-semibold px-6 py-3 rounded-lg transition">
                    <i class="fa-solid fa-comments mr-2"></i> Abrir o chat
                </button>

                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg text-center transition">
                    <i class="fa-brands fa-whatsapp mr-2"></i> WhatsApp
                </a>

            </div>

        </div>

    </div>

</section>

@endsection