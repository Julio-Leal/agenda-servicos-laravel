@extends('layouts.app')

@section('title', 'Usuários | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Usuários</h1>
        <p>
            Gerencie os usuários cadastrados no estabelecimento.
        </p>
    </div>

    <a
        href="{{ route('usuarios.create') }}"
        class="primary-button"
    >
        + Novo usuário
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
            <h2>Usuários cadastrados</h2>
            <p>
                Lista de usuários do sistema.
            </p>
        </div>
    </div>

    @if ($usuarios->isEmpty())

        <div class="empty-state">
            <div class="empty-state__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="8" r="3"></circle>
                    <path d="M5 20a7 7 0 0 1 14 0"></path>
                </svg>
            </div>

            <h3>Nenhum usuário cadastrado</h3>

            <p>
                Ainda não existem usuários cadastrados no sistema.
            </p>
        </div>

    @else

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ ucfirst($usuario->tipo) }}</td>

                            <td>
                                <a
                                    href="{{ route('usuarios.edit', $usuario) }}"
                                    class="secondary-button edit"
                                >
                                    Editar
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('usuarios.destroy', $usuario) }}"
                                    class="temp-teste"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="secondary-button delete"
                                    >
                                        Excluir
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</section>

@endsection
