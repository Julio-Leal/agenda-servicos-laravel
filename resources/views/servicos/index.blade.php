@extends('layouts.app')

@section('title', 'Serviços | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Serviços</h1>
        <p>
            Gerencie os serviços cadastrados no estabelecimento.
        </p>
    </div>
    <a
        href="{{ route('servicos.create') }}"
        class="primary-button"
    >
        + Novo Serviço
    </a>
</header>
@if (session('success'))
    <div role="alert">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div role="alert">
        {{ session('error') }}
    </div>
@endif
<section class="content-card">
    <div class="content-card__header">
        <div>
            <h2>Serviços cadastrados</h2>
            <p>
                Lista de serviços disponíveis no sistema.
            </p>
        </div>
    </div>
    @if ($servicos->isEmpty())
        <div class="empty-state">
            <h3>Nenhum serviço cadastrado</h3>
            <p>
                Ainda não existem serviços cadastrados no sistema.
            </p>
        </div>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Duração</th>
                        <th>Preço</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($servicos as $servico)
                        <tr>
                            <td>
                                {{ $servico->nome }}
                            </td>
                            <td>
                                {{ $servico->descricao ?? '--' }}
                            </td>
                            <td>
                                {{ $servico->duracao }} min
                            </td>
                            <td>
                                R$ {{ number_format(
                                    (float) $servico->preco,
                                    2,
                                    ',',
                                    '.'
                                ) }}
                            </td>
                            <td>
                                @if ($servico->ativo)
                                    <span class="status status--ativo">Ativo</span>
                                @else
                                    <span class="status status--inativo">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <a
                                    href="{{ route('servicos.edit', $servico) }}"
                                    class="primary-button"
                                >
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
