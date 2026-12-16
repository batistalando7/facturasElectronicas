<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Catálogo global de permissões da aplicação.
     */
    private array $permissions = [

        // Comercial
        [
            'name' => 'customers.view',
            'display_name' => 'Consultar clientes',
            'module' => 'Comercial',
            'description' => 'Permite consultar os clientes da empresa.',
        ],
        [
            'name' => 'customers.create',
            'display_name' => 'Criar clientes',
            'module' => 'Comercial',
            'description' => 'Permite registar novos clientes.',
        ],
        [
            'name' => 'customers.update',
            'display_name' => 'Editar clientes',
            'module' => 'Comercial',
            'description' => 'Permite atualizar os dados dos clientes.',
        ],
        [
            'name' => 'customers.delete',
            'display_name' => 'Eliminar clientes',
            'module' => 'Comercial',
            'description' => 'Permite eliminar clientes.',
        ],

        // Facturação
        [
            'name' => 'invoices.view',
            'display_name' => 'Consultar facturas',
            'module' => 'Facturação',
            'description' => 'Permite consultar facturas emitidas.',
        ],
        [
            'name' => 'invoices.create',
            'display_name' => 'Emitir facturas',
            'module' => 'Facturação',
            'description' => 'Permite emitir novas facturas.',
        ],
        [
            'name' => 'invoices.update',
            'display_name' => 'Editar facturas',
            'module' => 'Facturação',
            'description' => 'Permite editar documentos de facturação.',
        ],
        [
            'name' => 'invoices.cancel',
            'display_name' => 'Anular facturas',
            'module' => 'Facturação',
            'description' => 'Permite solicitar ou executar a anulação de facturas, respeitando as regras legais.',
        ],

        // Produtos
        [
            'name' => 'products.view',
            'display_name' => 'Consultar produtos',
            'module' => 'Produtos',
            'description' => 'Permite consultar produtos e serviços.',
        ],
        [
            'name' => 'products.create',
            'display_name' => 'Criar produtos',
            'module' => 'Produtos',
            'description' => 'Permite registar produtos e serviços.',
        ],
        [
            'name' => 'products.update',
            'display_name' => 'Editar produtos',
            'module' => 'Produtos',
            'description' => 'Permite atualizar produtos e serviços.',
        ],
        [
            'name' => 'products.delete',
            'display_name' => 'Eliminar produtos',
            'module' => 'Produtos',
            'description' => 'Permite eliminar produtos e serviços.',
        ],

        // Inventário
        [
            'name' => 'inventory.view',
            'display_name' => 'Consultar inventário',
            'module' => 'Inventário',
            'description' => 'Permite consultar o inventário.',
        ],
        [
            'name' => 'inventory.manage',
            'display_name' => 'Gerir inventário',
            'module' => 'Inventário',
            'description' => 'Permite gerir movimentos e existências.',
        ],

        // Financeiro
        [
            'name' => 'finance.view',
            'display_name' => 'Consultar financeiro',
            'module' => 'Financeiro',
            'description' => 'Permite consultar informação financeira.',
        ],
        [
            'name' => 'finance.manage',
            'display_name' => 'Gerir financeiro',
            'module' => 'Financeiro',
            'description' => 'Permite gerir operações financeiras.',
        ],

        // Relatórios
        [
            'name' => 'reports.view',
            'display_name' => 'Consultar relatórios',
            'module' => 'Relatórios',
            'description' => 'Permite consultar relatórios da empresa.',
        ],
        [
            'name' => 'reports.export',
            'display_name' => 'Exportar relatórios',
            'module' => 'Relatórios',
            'description' => 'Permite exportar relatórios.',
        ],

        // Administração
        [
            'name' => 'users.view',
            'display_name' => 'Consultar utilizadores',
            'module' => 'Administração',
            'description' => 'Permite consultar utilizadores da empresa.',
        ],
        [
            'name' => 'users.manage',
            'display_name' => 'Gerir utilizadores',
            'module' => 'Administração',
            'description' => 'Permite gerir utilizadores e respetivas associações.',
        ],
        [
            'name' => 'roles.view',
            'display_name' => 'Consultar papéis',
            'module' => 'Administração',
            'description' => 'Permite consultar papéis e permissões.',
        ],
        [
            'name' => 'roles.manage',
            'display_name' => 'Gerir papéis',
            'module' => 'Administração',
            'description' => 'Permite criar e gerir papéis e respetivas permissões.',
        ],
        [
            'name' => 'company.manage',
            'display_name' => 'Gerir empresa',
            'module' => 'Administração',
            'description' => 'Permite gerir as configurações da empresa.',
        ],
    ];

    /**
     * Executa o seeder.
     */
    public function run(): void
    {
        DB::transaction(function () {

            // 1. Registar ou atualizar o catálogo global.
            foreach ($this->permissions as $permission) {

                Permission::updateOrCreate(
                    ['name' => $permission['name']],
                    [
                        'display_name' => $permission['display_name'],
                        'module' => $permission['module'],
                        'description' => $permission['description'],
                    ]
                );
            }

            // 2. Recuperar todas as permissões.
            $permissionIds = Permission::pluck('id')->all();

            // 3. Atribuir todas as permissões aos proprietários.
            Role::where('name', 'owner')
                ->where('is_system', true)
                ->each(function (Role $role) use ($permissionIds) {

                    $role->permissions()->sync($permissionIds);
                });
        });
    }
}
