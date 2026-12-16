
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->unique(
                ['tenant_id', 'id'],
                'roles_tenant_id_id_unique'
            );
        });

        Schema::table('tenant_user', function (Blueprint $table) {
            $table->dropForeign(['role_id']);

            $table->foreign(
                ['tenant_id', 'role_id'],
                'tenant_user_tenant_role_foreign'
            )
                ->references(['tenant_id', 'id'])
                ->on('roles')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tenant_user', function (Blueprint $table) {
            $table->dropForeign(
                'tenant_user_tenant_role_foreign'
            );

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->restrictOnDelete();
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropUnique('roles_tenant_id_id_unique');
        });
    }
};
