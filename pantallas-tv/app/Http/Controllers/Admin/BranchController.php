<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with('lastVideo')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:branches,code'],
            'name' => ['required', 'string', 'max:120', 'unique:branches,name'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Branch::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Sucursal creada correctamente.');
    }

    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:branches,code,' . $branch->id],
            'name' => ['required', 'string', 'max:120', 'unique:branches,name,' . $branch->id],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $branch->update([
            'code' => $data['code'],
            'name' => $data['name'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()->route('admin.branches.index')
            ->with('success', 'Sucursal eliminada correctamente.');
    }

    /**
     * Forzar recarga remota (una sucursal)
     */
    public function forceReload(Branch $branch)
    {
        $branch->reload_version = (int)($branch->reload_version ?? 1) + 1;
        $branch->save();

        return redirect()->route('admin.branches.index')
            ->with('success', "Recarga enviada a {$branch->name}.");
    }

    /**
     * ✅ Forzar recarga remota (todas)
     */
    public function forceReloadAll()
    {
        // incrementa en DB sin traer todos los registros
        DB::table('branches')->update([
            'reload_version' => DB::raw('COALESCE(reload_version, 1) + 1'),
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Recarga enviada a todas las sucursales.');
    }
}
