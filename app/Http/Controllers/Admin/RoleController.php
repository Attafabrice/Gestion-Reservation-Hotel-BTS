<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends BaseController
{
    /** Rôles dont le nom ne peut être ni modifié ni supprimé */
    private const PROTEGES = ['admin', 'client'];

    public function index(){
        $roles = Role::withCount(['permissions', 'users'])->orderBy('name')->paginate(10);
        $total = count($this->toutesLesPermissions());
        return view('admin.roles.index', compact('roles', 'total'));
    }

    public function create(){
        return view('admin.roles.create');
    }

    public function store(Request $request){
        $request->merge(['name' => mb_strtolower(trim((string) $request->name))]);

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:50', 'regex:/^[\pL\pN _-]+$/u', Rule::unique('roles', 'name')],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => [Rule::in($this->toutesLesPermissions())],
        ], [
            'name.unique' => 'Ce rôle existe déjà.',
            'name.regex'  => 'Lettres, chiffres, espaces, tirets et underscores uniquement.',
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $this->synchroniser($role, $data['permissions'] ?? []);
        return redirect()->route('admin.roles.index')->with('success', 'Rôle créé avec succès');
    }

    public function edit(Role $role){
        $selected = old('permissions', $role->permissions->pluck('name')->all());
        $locked = $role->name === 'admin';
        $protege = in_array($role->name, self::PROTEGES, true);
        return view('admin.roles.edit', compact('role', 'selected', 'locked', 'protege'));
    }

    public function update(Request $request, Role $role){
        $protege = in_array($role->name, self::PROTEGES, true);

        // Le nom d'un rôle protégé ne change jamais
        $request->merge(['name' => $protege ? $role->name : mb_strtolower(trim((string) $request->name))]);

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:50', 'regex:/^[\pL\pN _-]+$/u', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => [Rule::in($this->toutesLesPermissions())],
        ], [
            'name.unique' => 'Ce rôle existe déjà.',
            'name.regex'  => 'Lettres, chiffres, espaces, tirets et underscores uniquement.',
        ]);

        if (!$protege) {
            $role->update(['name' => $data['name']]);
        }

        // admin garde tous les droits (Gate::before) : on ne touche pas à ses permissions
        if ($role->name !== 'admin') {
            $this->synchroniser($role, $data['permissions'] ?? []);
        }
        return redirect()->route('admin.roles.index')->with('success', 'Rôle mis à jour');
    }

    public function destroy(Role $role){
        if (in_array($role->name, self::PROTEGES, true)) {
            return back()->with('error', 'Le rôle « ' . $role->name . ' » est protégé et ne peut pas être supprimé.');
        }

        $nb = $role->users()->count();
        if ($nb > 0) {
            return back()->with('error', "Impossible de supprimer : $nb utilisateur(s) ont ce rôle.");
        }
        $role->delete();
        return back()->with('success', 'Rôle supprimé');
    }

    /** Liste à plat de toutes les permissions déclarées dans config/droits.php */
    private function toutesLesPermissions(): array{
        $noms = [];
        foreach (config('droits.modules') as $cle => $module) {
            foreach (array_keys($module['actions']) as $action) {
                $noms[] = "$cle.$action";
            }
        }
        return $noms;
    }

    /** Crée les permissions manquantes puis les attribue au rôle */
    private function synchroniser(Role $role, array $noms): void{
        foreach ($noms as $nom) {
            Permission::findOrCreate($nom, 'web');
        }
        $role->syncPermissions($noms);
    }
}
