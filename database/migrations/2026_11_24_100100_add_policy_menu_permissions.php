<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Side-menu permissions are matched by menu title (role_permissions.menu_name).
     * Every role sees "My Policies"; only admin roles see "Manage Policies".
     * Further changes are made from Settings > Role-Permission > Assign Permission.
     */
    private array $adminRoles = ['System Admin', 'Information Technology'];

    public function up()
    {
        $now = now();

        foreach (DB::table('roles')->get(['id', 'name_en']) as $role) {
            $menus = ['Policy & Advisory', 'My Policies'];
            if (in_array($role->name_en, $this->adminRoles, true)) {
                $menus[] = 'Manage Policies';
            }

            foreach ($menus as $menu) {
                $exists = DB::table('role_permissions')
                    ->where('role_id', $role->id)
                    ->where('menu_name', $menu)
                    ->exists();

                if (! $exists) {
                    DB::table('role_permissions')->insert([
                        'menu_name'  => $menu,
                        'role_id'    => $role->id,
                        'created_by' => 'migration',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        DB::table('role_permissions')
            ->whereIn('menu_name', ['Policy & Advisory', 'My Policies', 'Manage Policies'])
            ->delete();
    }
};
