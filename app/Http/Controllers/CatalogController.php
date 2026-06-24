<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

final class CatalogController extends Controller
{
    public function index(): View
    {
        $type = $this->currentType();
        $config = $this->config($type);
        /** @var Model $model */
        $model = $config['model'];

        $query = $model::query()->alphabetical();

        if ($config['has_active']) {
            $query->active();
        }

        foreach ($config['usage_relations'] ?? [] as $relation) {
            $query->withCount($relation);
        }

        $items = $query->paginate(30);

        return view('catalogs.index', [
            'type' => $type,
            'config' => $config,
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        $type = $this->currentType();

        return view('catalogs.create', [
            'type' => $type,
            'config' => $this->config($type),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $this->currentType();
        $config = $this->config($type);
        $this->validateName($request, $config);

        /** @var Model $model */
        $model = $config['model'];
        $data = ['name' => $request->string('name')];

        if ($config['has_active']) {
            $data['active'] = true;
        }

        $model::query()->create($data);

        return redirect()->route("catalogs.{$type}.index")
            ->with('success', "{$config['label']} creado.");
    }

    public function edit(int $id): View
    {
        $type = $this->currentType();
        $config = $this->config($type);
        $item = $this->find($type, $id);

        return view('catalogs.edit', compact('type', 'config', 'item'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $type = $this->currentType();
        $config = $this->config($type);
        $item = $this->find($type, $id);
        $this->validateName($request, $config, $item);

        $item->update(['name' => $request->string('name')]);

        return redirect()->route("catalogs.{$type}.index")
            ->with('success', "{$config['label']} actualizado.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $type = $this->currentType();
        $config = $this->config($type);
        $item = $this->find($type, $id);
        $action = $config['has_active'] ? 'desactivar' : 'eliminar';

        if ($this->isInUse($item, $config)) {
            return redirect()->route("catalogs.{$type}.index")
                ->with('error', "No se puede {$action}: el registro está en uso.");
        }

        if ($config['has_active']) {
            $item->update(['active' => false, 'deactivated_at' => now()]);
            $message = "{$config['label']} desactivado.";
        } else {
            $item->delete();
            $message = "{$config['label']} eliminado.";
        }

        return redirect()->route("catalogs.{$type}.index")
            ->with('success', $message);
    }

    private function currentType(): string
    {
        $type = request()->segment(2);

        if (! is_string($type) || ! config("catalogs.{$type}")) {
            throw new InvalidArgumentException("Catálogo desconocido: {$type}");
        }

        return $type;
    }

    private function config(string $type): array
    {
        $config = config("catalogs.{$type}");

        if (! $config) {
            throw new InvalidArgumentException("Catálogo desconocido: {$type}");
        }

        return $config;
    }

    private function find(string $type, int $id): Model
    {
        $config = $this->config($type);
        /** @var Model $model */
        $model = $config['model'];

        return $model::query()->findOrFail($id);
    }

    private function validateName(Request $request, array $config, ?Model $item = null): void
    {
        /** @var Model $model */
        $model = $config['model'];
        $table = $model->getTable();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique($table)->ignore($item?->id),
            ],
        ]);
    }

    private function isInUse(Model $item, array $config): bool
    {
        foreach ($config['usage_relations'] ?? [] as $relation) {
            $countAttribute = Str::snake($relation).'_count';

            if (isset($item->{$countAttribute})) {
                if ($item->{$countAttribute} > 0) {
                    return true;
                }

                continue;
            }

            if ($item->{$relation}()->exists()) {
                return true;
            }
        }

        return false;
    }
}
