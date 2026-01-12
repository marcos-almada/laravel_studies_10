<x-layouts.main-layout>
    <div class="container text-center">
        <div class="row">
            <div class="col">
                <ul class="display-6">
                    @guest
                        <div>
                            <form action="{{ route('login') }}" method="POST" class="d-inline">
                                @csrf
                                {{-- <input type="hidden" name="role" value="user"> --}}
                                <button type="submit" class="btn btn-primary p-3 m-0 align-baseline" name="role" value="user">Login Usuario Comum</button>

                                {{-- <input type="hidden" name="role" value="admin"> --}}
                                <button type="submit" class="btn btn-secondary p-3 m-0 align-baseline" name="role" value="admin">Login Administrador</button>
                            </form>
                        </div>

                    @else

                        @can('user_is_admin')
                            <li><a href="{{ route('only_admin') }}">So para admin</a></li>
                        @endcan
                        @can('user_is_user')
                            <li><a href="{{ route('only_user') }}">So para user</a></li>
                        @endcan
                        @can('user_has_permissions', 'delete')
                            <li><a href="{{ route('delete') }}">Eliminar</a></li>
                        @endcan
                    @endguest
                </ul>


            </div>

        </div>

        <div class="row">
            <div class="col">

                @can('user_is_admin')
                    <h1>Pagina inicial do Administrador</h1>
                @endcan
                @can('user_is_user')
                    <h1>Pagina inicial do Usuario Comum</h1>
                @endcan

                {{-- diretiva onde mais de uma Gate pode ser usada(mais de um perfil) --}}
                @canany(['user_is_admin', 'user_is_user'])
                    <p class="text-danger">Conteudo visivel para ambos os perfis</p>

                @endcanany
            </div>
        </div>

        <hr>

        @can('user_can_insert')
            <p> O usuario {{ auth()->user()->name }} pode inserir registros.</p>
        @endcan

        @can('user_can_delete')
            <p> O usuario {{ auth()->user()->name }} pode deletar registros.</p>

        @endcan

        @can('user_can_update')
            <p> O usuario {{ auth()->user()->name }} pode atualizar registros.</p>

        @endcan

        <hr>

        @can('user_has_permissions', 'update')
            <p> O usuario {{ auth()->user()->name }} pode atualizar registros.</p>

        @endcan

    </div>

</x-layouts.main-layout>

