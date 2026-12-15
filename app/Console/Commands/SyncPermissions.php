<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SyncPermissions extends Command
{
    protected $signature = 'permissions:sync';

    protected $description = 'Crée les permissions de config/droits.php, les rôles admin/client, et donne tous les droits à admin';

    public function handle(): int{
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $noms = collect(config('droits.modules'))
            ->flatMap(function ($module, $cle) {
                return collect($module['actions'])->keys()->map(fn ($action) => "$cle.$action");
            })
            ->values();

        foreach ($noms as $nom) {
            Permission::findOrCreate($nom, 'web');
        }

        Role::findOrCreate('client', 'web');
        Role::findOrCreate('admin', 'web')->syncPermissions($noms->all());

        $this->info($noms->count() . ' permissions synchronisées ; rôles admin et client prêts.');

        return self::SUCCESS;
    }
}
