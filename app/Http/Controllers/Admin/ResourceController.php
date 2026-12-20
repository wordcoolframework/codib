<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    protected function resourceConfig(string $resource): array
    {
        $resources = config('admin.resources');

        abort_unless(isset($resources[$resource]), 404);

        return $resources[$resource];
    }

    public function index(string $resource)
    {
        $config = $this->resourceConfig($resource);
        $model = $config['model'];
        $items = $model::orderBy($config['order'] ?? 'id')->paginate(20);

        return view('admin.resource.index', compact('resource', 'config', 'items'));
    }

    public function create(string $resource)
    {
        $config = $this->resourceConfig($resource);

        return view('admin.resource.form', [
            'resource' => $resource,
            'config' => $config,
            'item' => new $config['model'](),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->resourceConfig($resource);
        $model = $config['model'];

        $this->validateUploads($request, $config);

        $data = $this->validatedData($request, $config);
        $data = array_merge($data, $this->handleUploads($request, $config, null));

        $model::create($data);

        return redirect()->route('admin.resource.index', $resource)->with('status', 'با موفقیت ایجاد شد.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->resourceConfig($resource);
        $model = $config['model'];
        $item = $model::findOrFail($id);

        return view('admin.resource.form', compact('resource', 'config', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->resourceConfig($resource);
        $model = $config['model'];
        $item = $model::findOrFail($id);

        $this->validateUploads($request, $config);

        $data = $this->validatedData($request, $config);
        $data = array_merge($data, $this->handleUploads($request, $config, $item));

        $item->update($data);

        return redirect()->route('admin.resource.index', $resource)->with('status', 'با موفقیت ذخیره شد.');
    }

    public function destroy(string $resource, int $id)
    {
        $config = $this->resourceConfig($resource);
        $model = $config['model'];
        $item = $model::findOrFail($id);

        // Remove uploaded files of this item.
        foreach ($config['fields'] as $field) {
            if ($field['type'] === 'image' && ! empty($item->{$field['name']})) {
                Storage::disk('public')->delete($item->{$field['name']});
            }
        }

        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', 'با موفقیت حذف شد.');
    }

    protected function validateUploads(Request $request, array $config): void
    {
        $rules = [];

        foreach ($config['fields'] as $field) {
            if ($field['type'] === 'image') {
                $rules[$field['name']] = 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096';
            }
        }

        if ($rules) {
            $request->validate($rules, [], $this->fieldAttributeNames($config));
        }
    }

    protected function fieldAttributeNames(array $config): array
    {
        $names = [];
        foreach ($config['fields'] as $field) {
            $names[$field['name']] = $field['label'];
        }

        return $names;
    }

    /**
     * Store uploaded images and return the attributes to merge into the model data.
     */
    protected function handleUploads(Request $request, array $config, ?object $item): array
    {
        $data = [];

        foreach ($config['fields'] as $field) {
            if ($field['type'] !== 'image') {
                continue;
            }

            $name = $field['name'];
            $old = $item ? $item->{$name} : null;

            if ($request->hasFile($name)) {
                $dir = $field['dir'] ?? 'uploads';
                $path = $request->file($name)->store($dir, 'public');
                $data[$name] = $path;

                if ($old && $old !== $path) {
                    Storage::disk('public')->delete($old);
                }
            } elseif ($item && $request->boolean('remove_' . $name)) {
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                $data[$name] = null;
            }
        }

        return $data;
    }

    protected function validatedData(Request $request, array $config): array
    {
        $data = [];

        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'];

            if ($type === 'image') {
                continue; // handled in handleUploads()
            } elseif ($type === 'translatable') {
                $data[$name . '_en'] = $request->input($name . '_en');
                $data[$name . '_fa'] = $request->input($name . '_fa');
            } elseif ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'number') {
                $data[$name] = (int) $request->input($name, 0);
            } elseif ($type === 'pairs') {
                $data[$name] = $this->pairRows($request->input($name, [])) ?: null;
            } elseif ($type === 'strings') {
                $items = [];
                $rows = $request->input($name, []);
                if (is_array($rows)) {
                    foreach ($rows as $v) {
                        $v = trim((string) (is_array($v) ? ($v['value'] ?? '') : $v));
                        if ($v !== '') {
                            $items[] = $v;
                        }
                    }
                }
                $data[$name] = $items ?: null;
            } elseif ($type === 'case_study') {
                $data[$name] = $this->caseStudyData($request->input($name, []));
            } elseif ($type === 'json') {
                $raw = trim((string) $request->input($name, ''));
                if ($raw === '') {
                    $data[$name] = null;
                } else {
                    $decoded = json_decode($raw, true);
                    $data[$name] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }
            } else {
                $data[$name] = $request->input($name);
            }
        }

        return $data;
    }

    /**
     * Normalize one {fa, en} row.
     */
    protected function locPair($row): array
    {
        $row = is_array($row) ? $row : [];

        return [
            'en' => trim((string) ($row['en'] ?? '')),
            'fa' => trim((string) ($row['fa'] ?? '')),
        ];
    }

    protected function isFilled(array $pair): bool
    {
        return $pair['en'] !== '' || $pair['fa'] !== '';
    }

    /**
     * List of localized pairs, empty rows are removed.
     */
    protected function pairRows($rows): array
    {
        $out = [];

        foreach ((array) $rows as $row) {
            $pair = $this->locPair($row);
            if ($this->isFilled($pair)) {
                $out[] = $pair;
            }
        }

        return $out;
    }

    /**
     * Build the case study array from the structured admin form fields.
     */
    protected function caseStudyData($input): ?array
    {
        $input = is_array($input) ? $input : [];
        $ov = is_array($input['overview'] ?? null) ? $input['overview'] : [];

        $meta = [];
        foreach ((array) ($ov['meta'] ?? []) as $row) {
            $k = $this->locPair($row['k'] ?? []);
            $v = $this->locPair($row['v'] ?? []);
            if ($this->isFilled($k) || $this->isFilled($v)) {
                $meta[] = ['k' => $k, 'v' => $v];
            }
        }

        $kpis = [];
        foreach ((array) ($ov['kpis'] ?? []) as $row) {
            $label = $this->locPair($row['label'] ?? []);
            $value = $this->locPair($row['value'] ?? []);
            $hint = $this->locPair($row['hint'] ?? []);
            if ($this->isFilled($label) || $this->isFilled($value) || $this->isFilled($hint)) {
                $kpis[] = compact('label', 'value', 'hint');
            }
        }

        $ch = is_array($input['challenge'] ?? null) ? $input['challenge'] : [];
        $challenge = [
            'label' => $this->locPair($ch['label'] ?? []),
            'lead' => $this->locPair($ch['lead'] ?? []),
            'paragraphs' => $this->pairRows($ch['paragraphs'] ?? []),
        ];

        $approach = [];
        foreach ((array) ($input['approach'] ?? []) as $row) {
            $num = trim((string) ($row['num'] ?? ''));
            $title = $this->locPair($row['title'] ?? []);
            $desc = $this->locPair($row['desc'] ?? []);
            if ($num !== '' || $this->isFilled($title) || $this->isFilled($desc)) {
                $approach[] = ['num' => $num, 'title' => $title, 'desc' => $desc];
            }
        }

        $stack = [];
        foreach ((array) ($input['stack'] ?? []) as $row) {
            $label = $this->locPair($row['label'] ?? []);
            $chipsRaw = $row['chips'] ?? '';
            if (is_array($chipsRaw)) {
                $parts = $chipsRaw;
            } else {
                $parts = preg_split('/[,،]/u', (string) $chipsRaw) ?: [];
            }
            $chips = array_values(array_filter(array_map(fn ($c) => trim((string) $c), $parts), fn ($c) => $c !== ''));
            if ($this->isFilled($label) || $chips) {
                $stack[] = ['label' => $label, 'chips' => $chips];
            }
        }

        $process = [];
        foreach ((array) ($input['process'] ?? []) as $row) {
            $tag = $this->locPair($row['tag'] ?? []);
            $title = $this->locPair($row['title'] ?? []);
            $desc = $this->locPair($row['desc'] ?? []);
            if ($this->isFilled($tag) || $this->isFilled($title) || $this->isFilled($desc)) {
                $process[] = compact('tag', 'title', 'desc');
            }
        }

        $results = [];
        foreach ((array) ($input['results'] ?? []) as $row) {
            $value = $this->locPair($row['value'] ?? []);
            $label = $this->locPair($row['label'] ?? []);
            $hint = $this->locPair($row['hint'] ?? []);
            if ($this->isFilled($value) || $this->isFilled($label) || $this->isFilled($hint)) {
                $results[] = compact('value', 'label', 'hint');
            }
        }

        $related = [];
        foreach ((array) ($input['related'] ?? []) as $row) {
            $label = $this->locPair($row['label'] ?? []);
            $title = $this->locPair($row['title'] ?? []);
            $desc = $this->locPair($row['desc'] ?? []);
            $href = trim((string) ($row['href'] ?? ''));
            if ($this->isFilled($label) || $this->isFilled($title) || $this->isFilled($desc) || $href !== '') {
                $related[] = ['label' => $label, 'title' => $title, 'desc' => $desc, 'href' => $href];
            }
        }

        $cs = [
            'overview' => ['lead' => $this->locPair($ov['lead'] ?? []), 'meta' => $meta, 'kpis' => $kpis],
            'background' => $this->pairRows($input['background'] ?? []),
            'challenge' => $challenge,
            'approach' => $approach,
            'solution' => $this->pairRows($input['solution'] ?? []),
            'stack' => $stack,
            'process' => $process,
            'results' => $results,
            'results_note' => $this->locPair($input['results_note'] ?? []),
            'related' => $related,
        ];

        $hasContent = false;
        array_walk_recursive($cs, function ($value) use (&$hasContent) {
            if (is_string($value) && trim($value) !== '') {
                $hasContent = true;
            }
        });

        return $hasContent ? $cs : null;
    }
}
