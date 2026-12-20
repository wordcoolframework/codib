@extends('layouts.admin')

@section('title', ($item->exists ? 'ویرایش ' : 'افزودن ') . $config['title'])

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>{{ $item->exists ? 'ویرایش' : 'افزودن' }} {{ $config['title'] }}</h1>
            <a class="btn" href="{{ route('admin.resource.index', $resource) }}">بازگشت</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-inline-start:18px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $item->exists ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource) }}">
                @csrf
                @if ($item->exists)
                    @method('PUT')
                @endif

                @foreach ($config['fields'] as $field)
                    @php
                        $name = $field['name'];
                        $type = $field['type'];
                        $input = $field['input'] ?? 'text';
                    @endphp

                    @if ($type === 'translatable')
                        <div class="field">
                            <label>{{ $field['label'] }} (فارسی / انگلیسی)</label>
                            <div class="grid-2">
                                @if ($input === 'textarea')
                                    <textarea name="{{ $name }}_fa" placeholder="فارسی">{{ old($name . '_fa', $item->{$name . '_fa'}) }}</textarea>
                                    <textarea name="{{ $name }}_en" dir="ltr" placeholder="English">{{ old($name . '_en', $item->{$name . '_en'}) }}</textarea>
                                @else
                                    <input type="text" name="{{ $name }}_fa" value="{{ old($name . '_fa', $item->{$name . '_fa'}) }}" placeholder="فارسی" />
                                    <input type="text" name="{{ $name }}_en" dir="ltr" value="{{ old($name . '_en', $item->{$name . '_en'}) }}" placeholder="English" />
                                @endif
                            </div>
                        </div>
                    @elseif ($type === 'checkbox')
                        <div class="field">
                            <input type="hidden" name="{{ $name }}" value="0" />
                            <label style="display:flex;gap:8px;align-items:center;font-weight:500">
                                <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $item->{$name})) />
                                {{ $field['label'] }}
                            </label>
                        </div>
                    @elseif ($type === 'image')
                        @php
                            $currentImage = $item->exists ? $item->{$name} : null;
                        @endphp
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            @if ($currentImage)
                                <div style="margin-bottom:10px">
                                    <img src="{{ asset('storage/' . ltrim($currentImage, '/')) }}" alt="" style="max-width:220px;max-height:140px;border-radius:10px;border:1px solid var(--gray-200);object-fit:cover;display:block" />
                                    <label style="display:flex;gap:8px;align-items:center;font-weight:500;margin-top:8px;font-size:.8rem">
                                        <input type="checkbox" name="remove_{{ $name }}" value="1" /> حذف تصویر فعلی
                                    </label>
                                </div>
                            @endif
                            <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,image/gif" />
                            <div class="hint">فرمت‌های مجاز: JPG، PNG، WebP، GIF — حداکثر ۴ مگابایت. برای تغییر، تصویر جدید انتخاب کنید.</div>
                        </div>
                    @elseif ($type === 'pairs' || $type === 'strings')
                        @php
                            $rows = old($name, $item->{$name});
                            $rows = is_array($rows) ? array_values($rows) : [];
                            $rid = 'rep-' . $name;
                        @endphp
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <div class="rep-rows" id="{{ $rid }}" data-next="{{ count($rows) }}">
                                @foreach ($rows as $i => $rowItem)
                                    <div class="rep-row">
                                        @if ($type === 'pairs')
                                            <input type="text" name="{{ $name }}[{{ $i }}][fa]" value="{{ is_array($rowItem) ? ($rowItem['fa'] ?? '') : '' }}" placeholder="فارسی" />
                                            <input type="text" name="{{ $name }}[{{ $i }}][en]" dir="ltr" value="{{ is_array($rowItem) ? ($rowItem['en'] ?? '') : '' }}" placeholder="English" />
                                        @else
                                            <input type="text" name="{{ $name }}[{{ $i }}]" dir="ltr" value="{{ is_array($rowItem) ? ($rowItem['value'] ?? '') : $rowItem }}" placeholder="مثال: Laravel" />
                                        @endif
                                        <button type="button" class="rep-del" title="حذف" aria-label="حذف">×</button>
                                    </div>
                                @endforeach
                            </div>
                            <template id="tpl-{{ $name }}">
                                <div class="rep-row">
                                    @if ($type === 'pairs')
                                        <input type="text" name="{{ $name }}[__IDX__][fa]" placeholder="فارسی" />
                                        <input type="text" name="{{ $name }}[__IDX__][en]" dir="ltr" placeholder="English" />
                                    @else
                                        <input type="text" name="{{ $name }}[__IDX__]" dir="ltr" placeholder="مثال: Laravel" />
                                    @endif
                                    <button type="button" class="rep-del" title="حذف" aria-label="حذف">×</button>
                                </div>
                            </template>
                            <button type="button" class="rep-add" data-rows="#{{ $rid }}" data-tpl="#tpl-{{ $name }}">+ افزودن</button>
                            <div class="hint">با دکمه «+ افزودن» ردیف جدید باز می‌شود. ردیف خالی ذخیره نمی‌شود.</div>
                        </div>
                    @elseif ($type === 'case_study')
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            @php
                                $csOld = old($name, $item->case_study);
                            @endphp
                            @include('admin.resource.partials.case-study', ['cs' => is_array($csOld) ? $csOld : []])
                        </div>
                    @elseif ($type === 'select')
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <select name="{{ $name }}">
                                @foreach ($field['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected(old($name, $item->{$name}) == $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif ($type === 'json')
                        @php
                            $raw = old($name, $item->{$name});
                            if (is_array($raw) || is_object($raw)) {
                                $raw = json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                            }
                        @endphp
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <textarea name="{{ $name }}" dir="ltr">{{ $raw }}</textarea>
                            <div class="hint">باید JSON معتبر باشد. اگر استفاده نمی‌شود خالی بگذارید.</div>
                        </div>
                    @elseif ($type === 'number')
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <input type="number" name="{{ $name }}" dir="ltr" value="{{ old($name, $item->{$name} ?? 0) }}" />
                        </div>
                    @elseif ($input === 'textarea')
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <textarea name="{{ $name }}" dir="ltr">{{ old($name, $item->{$name}) }}</textarea>
                            <div class="hint">کد SVG یا متن انگلیسی را اینجا قرار دهید.</div>
                        </div>
                    @else
                        <div class="field">
                            <label>{{ $field['label'] }}</label>
                            <input type="text" name="{{ $name }}" dir="ltr" value="{{ old($name, $item->{$name}) }}" />
                        </div>
                    @endif
                @endforeach

                <button type="submit" class="btn btn-gold">{{ $item->exists ? 'ذخیره تغییرات' : 'ایجاد' }}</button>
            </form>
        </div>
    </main>
</div>

<script>
(function () {
    document.addEventListener('click', function (e) {
        var add = e.target.closest('.rep-add');
        if (add) {
            var rows = document.querySelector(add.dataset.rows);
            var tpl = document.querySelector(add.dataset.tpl);
            if (!rows || !tpl) return;
            var idx = parseInt(rows.dataset.next || String(rows.children.length), 10);
            rows.dataset.next = String(idx + 1);
            var wrap = document.createElement('div');
            wrap.innerHTML = tpl.innerHTML.replace(/__IDX__/g, String(idx)).trim();
            var node = wrap.firstElementChild;
            if (node) {
                rows.appendChild(node);
                var first = node.querySelector('input, textarea');
                if (first) first.focus();
            }
            return;
        }
        var del = e.target.closest('.rep-del');
        if (del) {
            var row = del.closest('.rep-row');
            if (row) row.remove();
        }
    });
})();
</script>
@endsection
