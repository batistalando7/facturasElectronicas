<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\CountryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Admin;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    /* inicio dashboard routes */
    Route::get('/dashboard/filter-by-category/{categoryId}/{academicLevel?}', [DashboardController::class, 'filterByCategory'])->name('dashboard.filterByCategory');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    /* fim dashboard routes */

    //esta rota serve para todos os eventos que de momento estão em desenvolvimento e que não estão disponíveis para o usuário final.
    Route::get('/pendente', function () {
        return redirect()->back()->with('warning', 'Evento Indisponível! Entre em contato com o administrador do sistema para mais informações.');
    })->name('pendente');

    /* inicio Activity Routes */
    Route::get('activity', [ActivityController::class, 'index'])->name('activity');
    /* fim Activity routes */

    /* inicio profile routes */
    Route::prefix('perfil')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/editar', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/atualizar', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/alterar-senha', [ProfileController::class, 'changePassword'])->name('profile.changePassword');
        Route::put('/atualizar-senha', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    });
    /* fim profile routes */

    //navbarSearch
    Route::get('/pesquisar', ['as' => 'navbarSearch', 'uses' => 'Admin\EmployeeController@navbarSearch']);

    //notificações como lidas
    Route::post('/lidas', ['as' => 'admin.notification.readAll', 'uses' => 'Admin\NotificationController@readAll']);

    /* inicio de Rotas do menu relatorios */
    Route::get('/relatorios', ['as' => 'reports.index', 'uses' => 'Admin\ReportsController@index']);

    /* fim de Rotas do menu relatorios */

    /* countries routes */
    Route::get('/paises', [CountryController::class, 'index'])->name('countries.index');


    /* Inicio de Rotas para admin */
    Route::name('admin.')->group(function () {

        /* inicio tenant routes */
        Route::prefix('empresas')->name('tenants.')->group(function () {

            Route::get('/', [TenantController::class, 'index'])->name('list');
            Route::get('/criar', [TenantController::class, 'create'])->name('create');
            Route::post('/salvar', [TenantController::class, 'store'])->name('store');
            Route::get('/{tenant}/editar', [TenantController::class, 'edit'])->name('edit');
            Route::put('/{tenant}/actualizar', [TenantController::class, 'update'])->name('update');
            Route::delete('/{tenant}/apagar', [TenantController::class, 'destroy'])->name('destroy');
        });
        /* fim tenant routes */

        /* inicio setting routes */
        Route::prefix('configuracoes')->group(function () {

            Route::get('/lista', [SettingController::class, 'index'])->name('settings.index');
            Route::get('/criar', [SettingController::class, 'create'])->name('settings.create');
            Route::post('/salvar', [SettingController::class, 'store'])->name('settings.store');
            Route::get('/editar/{setting:slug}', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/atualizar/{setting:slug}', [SettingController::class, 'update'])->name('settings.update');
            Route::delete('/{setting:slug}/delete', [SettingController::class, 'destroy'])->name('settings.destroy');
        });
        /* fim setting routes */

        // inicio users routes
        Route::prefix('usuários')->group(function () {

            Route::get('/listar', ['as' => 'user.index', 'uses' => 'Admin\UserController@index']);
            Route::get('/criar', ['as' => 'user.create', 'uses' => 'Admin\UserController@create']);
            Route::post('/salvar', ['as' => 'user.store', 'uses' => 'Admin\UserController@store']);
            Route::get('/detalhes/{user:slug}', ['as' => 'user.show', 'uses' => 'Admin\UserController@show']);
            Route::get('/editar/{user:slug}', ['as' => 'user.edit', 'uses' => 'Admin\UserController@edit']);
            Route::put('/atualizar/{user:slug}', ['as' => 'user.update', 'uses' => 'Admin\UserController@update']);
            Route::delete('/apagar/{user:slug}', ['as' => 'user.destroy', 'uses' => 'Admin\UserController@destroy']);
            /* Route::post('/login', ['as' => 'user.login','uses' => 'Admin\UserController@login']); */

            //salar assinatura
            Route::put('/assinatura/{user:slug}/salvar', ['as' => 'user.saveSignature', 'uses' => 'Admin\UserController@saveSignature']);

            //cotrato em pdf
            Route::get('/{user:slug}/contract', ['as' => 'user.contract', 'uses' => 'Admin\UserController@contractPdf']);
        });
        // fim users routes
    });
    /* Fim de Rotas para admin */
});
