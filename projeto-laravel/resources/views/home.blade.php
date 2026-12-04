@extends('layout')

@section('content')

@section('content')

{{-- Fundo fixo (aparece por trás das seções abaixo do hero) --}}
<div class="fixed inset-0 -z-10 bg-gray-900">
    <img
        src="{{ asset('images/feira-de-santana.jpg') }}"
        alt=""
        class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/60"></div>
</div>

<!-- HERO -->

<!-- HERO -->
<section class="relative h-screen">

    <img
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600"
        class="absolute inset-0 w-full h-full object-cover"
    >

    <div class="absolute inset-0 bg-black/50"></div>


    <div class="relative z-10 flex flex-col justify-center items-center h-full text-center px-6">


        <h1 class="text-6xl font-bold text-white">
            Encontre o imóvel ideal
        </h1>


        <p class="text-white text-xl mt-5">
            Casas, apartamentos e terrenos nas melhores localizações.
        </p>



            <form
        action="{{ route('home') }}#resultados"
        method="GET"
        class="bg-white rounded-2xl shadow-2xl mt-10 p-6 w-full max-w-7xl">


            <div class="grid md:grid-cols-5 gap-4">


                        <select
            name="cidade"
            class="border rounded-lg p-3">

            <option value="">Todas as cidades</option>

            <option value="Feira de Santana"
                {{ request('cidade') == 'Feira de Santana' ? 'selected' : '' }}>
                Feira de Santana
            </option>

            <option value="Salvador"
                {{ request('cidade') == 'Salvador' ? 'selected' : '' }}>
                Salvador
            </option>

            <option value="Serrinha"
                {{ request('cidade') == 'Serrinha' ? 'selected' : '' }}>
                Serrinha
            </option>

        </select>


                <select
                name="tipo"
                class="border rounded-lg p-3">

                <option value="">Tipo de imóvel (Casa, Apt, etc)</option>

                <option value="Casa"
                    {{ request('tipo') == 'Casa' ? 'selected' : '' }}>
                    Casa
                </option>

                <option value="Apartamento"
                    {{ request('tipo') == 'Apartamento' ? 'selected' : '' }}>
                    Apartamento
                </option>

                <option value="Terreno"
                    {{ request('tipo') == 'Terreno' ? 'selected' : '' }}>
                    Terreno
                </option>

            </select>


               <select
                name="finalidade"
                class="border rounded-lg p-3">

                <option value="">Comprar ou Alugar</option>

                <option value="Venda"
                    {{ request('finalidade') == 'Venda' ? 'selected' : '' }}>
                    Venda
                </option>

                <option value="Aluguel"
                    {{ request('finalidade') == 'Aluguel' ? 'selected' : '' }}>
                    Aluguel
                </option>

            </select>



            <select
                name="condominio"
                class="border rounded-lg p-3">

                <option value="">Condomínio?</option>

                <option value="1"
                    {{ request('condominio') == '1' ? 'selected' : '' }}>
                    Em condomínio
                </option>

                <option value="0"
                    {{ request('condominio') == '0' ? 'selected' : '' }}>
                    Fora de condomínio
                </option>

            </select>


                <button
                    class="bg-black text-white rounded-lg hover:bg-gray-800">

                    Pesquisar

                </button>


            </div>


        </form>


    </div>


</section>

    <div id="resultados"></div>

    @if(
        $casas->count() == 0 &&
        $casasCondominio->count() == 0 &&
        $apartamentos->count() == 0 &&
        $terrenos->count() == 0
    )

    <section class="py-20 ">

        <div class="max-w-4xl mx-auto text-center px-6">

            <div class="bg-white rounded-xl shadow p-10">

                <div class="text-5xl mb-4">
                    🔎
                </div>

                <h2 class="text-3xl font-bold mb-4">
                    Nenhum imóvel encontrado
                </h2>

                <p class="text-gray-600 text-lg">
                    Nenhum imóvel encontrado com os filtros selecionados.
                    <br>
                    Tente alterar a cidade, tipo ou finalidade da busca.
                </p>

                <a href="{{ route('home') }}"
                class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    Ver todos os imóveis

                </a>

            </div>

        </div>

    </section>

    @endif

<!-- CASAS -->

@if($casas->count() > 0)

<section class="py-20 ">


    <div class="max-w-7xl mx-auto px-6">


        <h2 class="text-4xl font-bold text-center text-white mb-12">
            Casas
        </h2>



        <div class="grid md:grid-cols-3 gap-8">


            @foreach($casas as $imovel)

                <x-card-imovel :imovel="$imovel"/>

            @endforeach


        </div>


    </div>


</section>

@endif



<!-- CASAS EM CONDOMÍNIO -->

@if($casasCondominio->count() > 0)

<section class="py-20 ">


    <div class="max-w-7xl mx-auto px-6">


        <h2 class="text-4xl font-bold text-center text-white mb-12">
            Casas em Condomínio
        </h2>



        <div class="grid md:grid-cols-3 gap-8">


            @foreach($casasCondominio as $imovel)

                <x-card-imovel :imovel="$imovel"/>

            @endforeach


        </div>


    </div>


</section>

@endif

@if($apartamentos->count() > 0)

<!-- APARTAMENTOS -->
<section class="py-20 ">


    <div class="max-w-7xl mx-auto px-6">


        <h2 class="text-4xl font-bold text-center text-white mb-12">
            Apartamentos
        </h2>



        <div class="grid md:grid-cols-3 gap-8">


            @foreach($apartamentos as $imovel)

                <x-card-imovel :imovel="$imovel"/>

            @endforeach


        </div>


    </div>


</section>

@endif

<!-- TERRENOS -->

@if ($terrenos->count() > 0)

<section class="py-20 ">


    <div class="max-w-7xl mx-auto px-6">


        <h2 class="text-4xl font-bold text-center text-white mb-12">
            Terrenos
        </h2>



        <div class="grid md:grid-cols-3 gap-8">


            @foreach($terrenos as $imovel)

                <x-card-imovel :imovel="$imovel"/>

            @endforeach


        </div>


    </div>


</section>

@endif

@endsection