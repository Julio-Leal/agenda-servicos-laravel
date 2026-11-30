
@extends('layouts.app')

@section('title', 'Gerenciamento de usuários | AgendaPro')

@section('content')

    <section class="usuarios">

        <div class="usuarios__header">
            <div>
                <h1>Gerenciamento de usuários</h1>
                <p>Gerencie as contas de acesso ao sistema.</p>
            </div>

            <a href="#" class="usuarios__button">
                Cadastrar usuário
            </a>
        </div>

        <div class="usuarios__content">

            <div class="usuarios__table-header">
                <h2>Usuários cadastrados</h2>
                <span>Total: {{ $usuarios->count() }}</span>
            </div>

            <table class="usuarios__table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo de usuário</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                {{ ucfirst($usuario->tipo) }}
                            </td>
                            <td>
                                <a href="#">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                Nenhum usuário cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </section>

@endsection
