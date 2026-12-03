@extends('layouts.app')

@section('title', 'Profissionais | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Profissionais</h1>
        <p>
            Gerencie os profissionais que realizam os serviços do estabelecimento.
        </p>
    </div>

    <a 
        href="{{ route('profissionais.create') }}"
        class="primary-button"
    >
        + Novo profissional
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
            <h2>Profissionais cadastrados</h2>
            <p>
                Lista de profissionais disponíveis no sistema.
            </p>
        </div>
    </div>

    @if ($profissionais->isEmpty())
        <div class="empty-state">
            <h3>Nenhum profissional cadastrado</h3>
            <p>
                Ainda não existem profissionais cadastrados no sistema.
            </p>
        </div>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Especialidade</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($profissionais as $profissional)
                        <tr>
                            <td>{{ $profissional->user->name }}</td>
                            <td>{{ $profissional->telefone ?? 'Não informado' }}</td>
                            <td>{{ $profissional->user->email }}</td>
                            <td>{{ $profissional->especialidade ?? 'Não informada' }}</td>

                            <td>
                                @if ($profissional->ativo)
                                    <span class="status status--ativo">Ativo</span>
                                @else
                                    <span class="status status--inativo">Inativo</span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('profissionais.edit', $profissional->id) }}"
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
