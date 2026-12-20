@php
    $t = function ($name, $value, $ph = '', $ltr = false) {
        return '<input type="text" name="' . e($name) . '"' . ($ltr ? ' dir="ltr"' : '') . ' value="' . e((string) $value) . '" placeholder="' . e($ph) . '" />';
    };
    $pair = function ($name, $val, $ph = '') use ($t) {
        $val = is_array($val) ? $val : [];
        return $t($name . '[fa]', $val['fa'] ?? '', $ph ?: 'فارسی') . $t($name . '[en]', $val['en'] ?? '', 'English', true);
    };
    $longPair = function ($name, $val) use ($t) {
        $val = is_array($val) ? $val : [];
        return '<textarea name="' . e($name . '[fa]') . '" rows="2" placeholder="فارسی">' . e($val['fa'] ?? '') . '</textarea>'
             . '<textarea name="' . e($name . '[en]') . '" dir="ltr" rows="2" placeholder="English">' . e($val['en'] ?? '') . '</textarea>';
    };
    $row = function ($inner) {
        return '<div class="rep-row">' . $inner . '<button type="button" class="rep-del" title="حذف" aria-label="حذف">×</button></div>';
    };
@endphp

<div class="cs-wrap">
    <div class="hint" style="margin-bottom:12px">هر بخش را می‌توانید ویرایش کنید و با دکمه «+ افزودن» ردیف جدید اضافه کنید. اگر پروژه مطالعه موردی ندارد، همه بخش‌ها را خالی بگذارید.</div>

    {{-- Overview lead --}}
    <div class="cs-block">
        <h3>معرفی کلی (Overview) — متن اصلی</h3>
        <div class="rep-row">{!! $longPair('case_study[overview][lead]', $cs['overview']['lead'] ?? []) !!}</div>

        <div class="cs-sub">اطلاعات کوتاه (مثل مشتری، بخش، مدت، تیم)</div>
        <div class="rep-rows" id="cs-meta" data-next="{{ count($cs['overview']['meta'] ?? []) }}">
            @foreach (($cs['overview']['meta'] ?? []) as $i => $item)
                {!! $row($pair("case_study[overview][meta][$i][k]", $item['k'] ?? [], 'عنوان (فارسی)').$pair("case_study[overview][meta][$i][v]", $item['v'] ?? [], 'مقدار (فارسی)')) !!}
            @endforeach
        </div>
        <template id="tpl-cs-meta">{!! $row($pair('case_study[overview][meta][__IDX__][k]', [], 'عنوان (فارسی)').$pair('case_study[overview][meta][__IDX__][v]', [], 'مقدار (فارسی)')) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-meta" data-tpl="#tpl-cs-meta">+ افزودن مورد</button>

        <div class="cs-sub">شاخص‌ها (KPI)</div>
        <div class="rep-rows" id="cs-kpis" data-next="{{ count($cs['overview']['kpis'] ?? []) }}">
            @foreach (($cs['overview']['kpis'] ?? []) as $i => $item)
                {!! $row($pair("case_study[overview][kpis][$i][label]", $item['label'] ?? [], 'برچسب').$pair("case_study[overview][kpis][$i][value]", $item['value'] ?? [], 'مقدار').$pair("case_study[overview][kpis][$i][hint]", $item['hint'] ?? [], 'توضیح کوتاه')) !!}
            @endforeach
        </div>
        <template id="tpl-cs-kpis">{!! $row($pair('case_study[overview][kpis][__IDX__][label]', [], 'برچسب').$pair('case_study[overview][kpis][__IDX__][value]', [], 'مقدار').$pair('case_study[overview][kpis][__IDX__][hint]', [], 'توضیح کوتاه')) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-kpis" data-tpl="#tpl-cs-kpis">+ افزودن شاخص</button>
    </div>

    {{-- Background --}}
    <div class="cs-block">
        <h3>زمینه (Background) — پاراگراف‌ها</h3>
        <div class="rep-rows" id="cs-background" data-next="{{ count($cs['background'] ?? []) }}">
            @foreach (($cs['background'] ?? []) as $i => $item)
                {!! $row($longPair("case_study[background][$i]", $item)) !!}
            @endforeach
        </div>
        <template id="tpl-cs-background">{!! $row($longPair('case_study[background][__IDX__]', [])) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-background" data-tpl="#tpl-cs-background">+ افزودن پاراگراف</button>
    </div>

    {{-- Challenge --}}
    <div class="cs-block">
        <h3>چالش (Challenge)</h3>
        <div class="cs-sub">برچسب و متن اصلی</div>
        <div class="rep-row">{!! $pair('case_study[challenge][label]', $cs['challenge']['label'] ?? [], 'برچسب (فارسی)') !!}</div>
        <div class="rep-row" style="margin-top:8px">{!! $longPair('case_study[challenge][lead]', $cs['challenge']['lead'] ?? []) !!}</div>

        <div class="cs-sub">پاراگراف‌های تکمیلی</div>
        <div class="rep-rows" id="cs-challenge-paragraphs" data-next="{{ count($cs['challenge']['paragraphs'] ?? []) }}">
            @foreach (($cs['challenge']['paragraphs'] ?? []) as $i => $item)
                {!! $row($longPair("case_study[challenge][paragraphs][$i]", $item)) !!}
            @endforeach
        </div>
        <template id="tpl-cs-challenge-paragraphs">{!! $row($longPair('case_study[challenge][paragraphs][__IDX__]', [])) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-challenge-paragraphs" data-tpl="#tpl-cs-challenge-paragraphs">+ افزودن پاراگراف</button>
    </div>

    {{-- Approach --}}
    <div class="cs-block">
        <h3>رویکرد (Approach) — مراحل</h3>
        <div class="rep-rows" id="cs-approach" data-next="{{ count($cs['approach'] ?? []) }}">
            @foreach (($cs['approach'] ?? []) as $i => $item)
                {!! $row($t("case_study[approach][$i][num]", $item['num'] ?? '', 'شماره', true).$pair("case_study[approach][$i][title]", $item['title'] ?? [], 'عنوان (فارسی)').$longPair("case_study[approach][$i][desc]", $item['desc'] ?? [])) !!}
            @endforeach
        </div>
        <template id="tpl-cs-approach">{!! $row($t('case_study[approach][__IDX__][num]', '', 'شماره', true).$pair('case_study[approach][__IDX__][title]', [], 'عنوان (فارسی)').$longPair('case_study[approach][__IDX__][desc]', [])) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-approach" data-tpl="#tpl-cs-approach">+ افزودن مرحله</button>
    </div>

    {{-- Solution --}}
    <div class="cs-block">
        <h3>راهکار (Solution) — پاراگراف‌ها</h3>
        <div class="rep-rows" id="cs-solution" data-next="{{ count($cs['solution'] ?? []) }}">
            @foreach (($cs['solution'] ?? []) as $i => $item)
                {!! $row($longPair("case_study[solution][$i]", $item)) !!}
            @endforeach
        </div>
        <template id="tpl-cs-solution">{!! $row($longPair('case_study[solution][__IDX__]', [])) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-solution" data-tpl="#tpl-cs-solution">+ افزودن پاراگراف</button>
    </div>

    {{-- Stack --}}
    <div class="cs-block">
        <h3>پشته فناوری (Stack)</h3>
        <div class="rep-rows" id="cs-stack" data-next="{{ count($cs['stack'] ?? []) }}">
            @foreach (($cs['stack'] ?? []) as $i => $item)
                {!! $row($pair("case_study[stack][$i][label]", $item['label'] ?? [], 'دسته (فارسی)').$t("case_study[stack][$i][chips]", implode(', ', (array) ($item['chips'] ?? [])), 'ابزارها با کاما جدا شوند؛ مثال: React, Next.js', true)) !!}
            @endforeach
        </div>
        <template id="tpl-cs-stack">{!! $row($pair('case_study[stack][__IDX__][label]', [], 'دسته (فارسی)').$t('case_study[stack][__IDX__][chips]', '', 'ابزارها با کاما جدا شوند؛ مثال: React, Next.js', true)) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-stack" data-tpl="#tpl-cs-stack">+ افزودن گروه</button>
    </div>

    {{-- Process --}}
    <div class="cs-block">
        <h3>فرایند (Process) — فازها</h3>
        <div class="rep-rows" id="cs-process" data-next="{{ count($cs['process'] ?? []) }}">
            @foreach (($cs['process'] ?? []) as $i => $item)
                {!! $row($pair("case_study[process][$i][tag]", $item['tag'] ?? [], 'برچسب فاز').$pair("case_study[process][$i][title]", $item['title'] ?? [], 'عنوان فاز').$longPair("case_study[process][$i][desc]", $item['desc'] ?? [])) !!}
            @endforeach
        </div>
        <template id="tpl-cs-process">{!! $row($pair('case_study[process][__IDX__][tag]', [], 'برچسب فاز').$pair('case_study[process][__IDX__][title]', [], 'عنوان فاز').$longPair('case_study[process][__IDX__][desc]', [])) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-process" data-tpl="#tpl-cs-process">+ افزودن فاز</button>
    </div>

    {{-- Results --}}
    <div class="cs-block">
        <h3>نتایج (Results)</h3>
        <div class="rep-rows" id="cs-results" data-next="{{ count($cs['results'] ?? []) }}">
            @foreach (($cs['results'] ?? []) as $i => $item)
                {!! $row($pair("case_study[results][$i][value]", $item['value'] ?? [], 'مقدار').$pair("case_study[results][$i][label]", $item['label'] ?? [], 'برچسب').$pair("case_study[results][$i][hint]", $item['hint'] ?? [], 'توضیح کوتاه')) !!}
            @endforeach
        </div>
        <template id="tpl-cs-results">{!! $row($pair('case_study[results][__IDX__][value]', [], 'مقدار').$pair('case_study[results][__IDX__][label]', [], 'برچسب').$pair('case_study[results][__IDX__][hint]', [], 'توضیح کوتاه')) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-results" data-tpl="#tpl-cs-results">+ افزودن نتیجه</button>

        <div class="cs-sub">توضیح زیر بخش نتایج (Results note)</div>
        <div class="rep-row">{!! $longPair('case_study[results_note]', $cs['results_note'] ?? []) !!}</div>
    </div>

    {{-- Related --}}
    <div class="cs-block">
        <h3>مرتبط‌ها (Related) — کارت‌های پایین صفحه</h3>
        <div class="rep-rows" id="cs-related" data-next="{{ count($cs['related'] ?? []) }}">
            @foreach (($cs['related'] ?? []) as $i => $item)
                {!! $row($pair("case_study[related][$i][label]", $item['label'] ?? [], 'برچسب').$pair("case_study[related][$i][title]", $item['title'] ?? [], 'عنوان').$pair("case_study[related][$i][desc]", $item['desc'] ?? [], 'توضیح').$t("case_study[related][$i][href]", $item['href'] ?? '', 'لینک؛ مثال: services.html#s2 یا work/atlas', true)) !!}
            @endforeach
        </div>
        <template id="tpl-cs-related">{!! $row($pair('case_study[related][__IDX__][label]', [], 'برچسب').$pair('case_study[related][__IDX__][title]', [], 'عنوان').$pair('case_study[related][__IDX__][desc]', [], 'توضیح').$t('case_study[related][__IDX__][href]', '', 'لینک؛ مثال: services.html#s2 یا work/atlas', true)) !!}</template>
        <button type="button" class="rep-add" data-rows="#cs-related" data-tpl="#tpl-cs-related">+ افزودن کارت</button>
    </div>
</div>
