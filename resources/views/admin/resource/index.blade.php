@extends('layouts.admin')

@section('title', $config['title'])

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>{{ $config['title'] }}</h1>
            <a class="btn btn-gold" href="{{ route('admin.resource.create', $resource) }}">+ افزودن</a>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @php
            $columns = [];
            foreach ($config['fields'] as $field) {
                if (in_array($field['type'], ['json', 'checkbox', 'image', 'pairs', 'strings', 'case_study']) || ($field['input'] ?? '') === 'textarea') {
                    continue;
                }
                if (in_array($field['name'], ['icon', 'cover', 'visual', 'case_study', 'body', 'excerpt'])) {
                    continue;
                }
                $columns[] = $field;
                if (count($columns) >= 4) { break; }
            }
        @endphp

        <div class="card" style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        @foreach ($columns as $field)
                            <th>{{ $field['label'] }}</th>
                        @endforeach
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            @foreach ($columns as $field)
                                @php
                                    $name = $field['name'];
                                    if ($field['type'] === 'translatable') {
                                        $value = $item->tr($name);
                                    } elseif ($field['type'] === 'select') {
                                        $value = $field['options'][$item->{$name}] ?? $item->{$name};
                                    } else {
                                        $value = $item->{$name};
                                    }
                                @endphp
                                <td>
                                    {{ \Illuminate\Support\Str::limit((string) $value, 70) }}
                                </td>
                            @endforeach
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('admin.resource.edit', [$resource, $item->id]) }}">ویرایش</a>
                                    <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('این مورد حذف شود؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 2 }}" style="color:var(--gray-500)">هنوز موردی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">{{ $items->links('admin.partials.pagination') }}</div>
        </div>
    </main>
</div>
@endsection
