<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // gates
        Gate::define('user_is_admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('user_is_user', function (User $user) {
            return $user->role === 'user';
        });

        // gate para verificar permissoes especificas
        // verificar se o usuario pode fazer insert
        Gate::define('user_can_insert', function (User $user) {
            // verifica se no array de permissoes do usuario existe a permissao insert
            return in_array('insert', json_decode($user->permissions));
        });

        // verificar se o usuario pode fazer delete
        Gate::define('user_can_delete', function (User $user) {
            // verifica se no array de permissoes do usuario existe a permissao delete
            return in_array('delete', json_decode($user->permissions));
        });


        // forma com parametros
        Gate::define('user_has_permissions', function (User $user, $permission) {
            $userPermissions = json_decode($user->permissions) ?? [];
            return in_array($permission, $userPermissions);
        });

        // // outra forma com parametros, mais de uma permissao, recebedno um array
        // Gate::define('user_has_permissions', function (User $user, $permissions) {
        //     // 1. Decodifica as permissões do usuário (garantindo que seja um array)
        //     // O segundo parâmetro 'true' força o retorno como array associativo, não objeto.
        //     $userPermissions = json_decode($user->permissions, true) ?? [];

        //     // 2. Garante que as permissões solicitadas sejam um array (caso passe string única)
        //     $requiredPermissions = (array) $permissions;

        //     // 3. Verifica a interseção
        //     // Se o número de permissões que coincidem for igual ao número de permissões exigidas,
        //     // significa que o usuário tem TODAS elas.
        //     return count(array_intersect($requiredPermissions, $userPermissions)) === count($requiredPermissions);
        // });

    }


}
