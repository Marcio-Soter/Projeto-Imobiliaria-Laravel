@extends('layout-admin')

@section('content')

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6">

        <div class="text-gray-500">
            Imóveis
        </div>

        <div class="text-4xl font-bold mt-2">
            <div class="text-4xl font-bold mt-2">{{ $totalImoveis }}</div>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="text-gray-500">
            Corretores
        </div>

        <div class="text-4xl font-bold mt-2">
            18
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="text-gray-500">
            Mensagens
        </div>

        <div class="text-4xl font-bold mt-2">
            53
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="text-gray-500">
            Usuários
        </div>

        <div class="text-4xl font-bold mt-2">
           <div class="text-4xl font-bold mt-2">{{ $totalUsuarios }}</div>
        </div>

    </div>

</div>

<div class="bg-white mt-10 rounded-xl shadow">

    <div class="p-6 border-b font-bold">

        Últimos imóveis cadastrados

    </div>

    <table class="w-full">

        <thead>

            <tr class="bg-gray-100">

                <th class="p-4 text-left">Imóvel</th>
                <th class="p-4 text-left">Cidade</th>
                <th class="p-4 text-left">Valor</th>
                <th class="p-4 text-left">Status</th>

            </tr>

        </thead>

        <tbody>
            @forelse($ultimosImoveis as $imovel)
            <tr>
                <td class="p-4">{{$imovel->titulo}}</td>
                <td class="p-4">{{$imovel->cidade}}</td>
                <td class="p-4">R$ {{ number_format($imovel->valor, 2, ',', '.') }}</td>
                <td class="p-4 {{ $imovel->ativo ? 'text-green-600' : 'text-gray-500' }}">
                {{ $imovel->ativo ? 'Publicado' : 'Inativo' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="p-4 text-center text-gray-500">
                    Nenhum imóvel cadastrado.
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection