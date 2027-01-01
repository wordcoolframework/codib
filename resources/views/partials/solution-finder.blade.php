{{-- Three-question "Solution Finder" quiz. Uses radio inputs + local JS in solutions.js. --}}
@php
    $finderLang = is_fa() ? 'fa' : 'en';
    $finderCopy = [
        'enterprise' => [
            'q1' => ['en' => 'Bring internal systems and data into one place', 'fa' => 'یکپارچه کردن سامانه‌ها و داده‌های داخلی در یک جا'],
            'q2' => ['en' => 'Coordination between departments', 'fa' => 'هماهنگی میان بخش‌ها'],
            'q3' => ['en' => 'One clear view for every decision', 'fa' => 'یک نمای واحد و روشن برای هر تصمیم'],
            'reason' => [
                'en' => 'Your answers show that the main gap is coordination, so we start by connecting systems and giving every team one shared view.',
                'fa' => 'پاسخ‌های شما نشان می‌دهد گلوگاه اصلی هماهنگی است؛ پس از اتصال سامانه‌ها و ساختن یک نمای مشترک برای همه بخش‌ها شروع می‌کنیم.',
            ],
        ],
        'ecommerce' => [
            'q1' => ['en' => 'Grow online sales', 'fa' => 'رشد فروش آنلاین'],
            'q2' => ['en' => 'Orders, payments, and delivery', 'fa' => 'سفارش‌ها، پرداخت‌ها و تحویل'],
            'q3' => ['en' => 'A faster path from cart to delivery', 'fa' => 'مسیر سریع‌تر از سبد خرید تا تحویل'],
            'reason' => [
                'en' => 'Your priority is sales and order flow, so we focus on a storefront and order process that work as one smooth path.',
                'fa' => 'اولویت شما فروش و مسیر سفارش است؛ پس روی فروشگاه و فرایند سفارشی تمرکز می‌کنیم که مثل یک مسیر روان کار کنند.',
            ],
        ],
        'ai' => [
            'q1' => ['en' => 'Reduce repetitive manual work', 'fa' => 'کاهش کارهای تکراری و دستی'],
            'q2' => ['en' => 'Documents, replies, and analysis', 'fa' => 'اسناد، پاسخ‌ها و تحلیل‌ها'],
            'q3' => ['en' => 'Faster answers with less manual work', 'fa' => 'پاسخ‌های سریع‌تر با کار دستی کمتر'],
            'reason' => [
                'en' => 'Most of your delay is in repetitive work, so we start with assistants and automation for documents, replies, and analysis.',
                'fa' => 'بیشتر کندی شما از کارهای تکراری است؛ پس با دستیار هوشمند و خودکارسازی اسناد، پاسخ‌ها و تحلیل‌ها شروع می‌کنیم.',
            ],
        ],
        'operations' => [
            'q1' => ['en' => 'Make daily workflows run smoothly', 'fa' => 'روان کردن گردش کارهای روزانه'],
            'q2' => ['en' => 'Systems that do not share data', 'fa' => 'سامانه‌هایی که داده‌ها را رد و بدل نمی‌کنند'],
            'q3' => ['en' => 'Work that moves without gaps', 'fa' => 'کارهایی که بدون وقفه پیش می‌روند'],
            'reason' => [
                'en' => 'Your systems do not talk to each other, so we connect them and build workflows that move work without gaps.',
                'fa' => 'سامانه‌های شما با هم ارتباط ندارند؛ پس آن‌ها را به هم وصل می‌کنیم و گردش کارهایی می‌سازیم که کار را بدون وقفه پیش ببرند.',
            ],
        ],
    ];
    $finderQuestions = [
        1 => ['en' => 'What is your main goal?', 'fa' => 'هدف اصلی شما چیست؟'],
        2 => ['en' => 'Where is the biggest delay today?', 'fa' => 'بزرگ‌ترین کندی امروز کجاست؟'],
        3 => ['en' => 'What should improve first?', 'fa' => 'اول چه چیزی باید بهتر شود؟'],
    ];
    $finderSolutions = collect($solutions ?? [])->filter(function ($solution) use ($finderCopy) {
        return isset($finderCopy[$solution->slug]);
    });
@endphp

@if ($finderSolutions->isNotEmpty())
<section class="band band-surface sol-finder" id="finder" aria-labelledby="finderTitle">
    <div class="container">
        <div class="finder reveal" data-finder>
            <div class="finder-head">
                <div>
                    <p class="label">{{ $finderLang === 'fa' ? 'راهکار مناسب شما' : 'Solution Finder' }}</p>
                    <h2 class="finder-title" id="finderTitle">
                        {{ $finderLang === 'fa' ? 'در سه پرسش، نقطه شروع درست را پیدا کنید.' : 'Find the right starting point in three questions.' }}
                    </h2>
                </div>
                <p class="finder-lead">
                    {{ $finderLang === 'fa' ? 'برای هر پرسش یک گزینه را انتخاب کنید. راهکاری را که با اولویت شما جور است نشان می‌دهیم — بدون فرم و بدون ایمیل.' : 'Choose one answer per question. We will point you to the solution that fits your priority — no form, no email.' }}
                </p>
            </div>

            <form class="finder-form" data-finder-form>
                @foreach ($finderQuestions as $qi => $question)
                    <div class="finder-q" role="group" aria-labelledby="finderQ{{ $qi }}">
                        <p class="finder-legend" id="finderQ{{ $qi }}">
                            <span class="finder-qnum">0{{ $qi }}</span>
                            <span>{{ $question[$finderLang] }}</span>
                        </p>
                        <div class="finder-opts">
                            @foreach ($finderSolutions as $solution)
                                <label class="finder-opt">
                                    <input type="radio" name="finder_q{{ $qi }}" value="{{ $solution->slug }}" data-weight="{{ $qi === 1 ? 2 : 1 }}" />
                                    <span class="finder-opt-box">
                                        <span class="finder-opt-text">{{ $finderCopy[$solution->slug]['q' . $qi][$finderLang] }}</span>
                                        <span class="finder-opt-check" aria-hidden="true"></span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </form>

            <p class="finder-status" data-finder-status aria-live="polite">
                <span class="finder-count" data-finder-count>0 / 3</span>
                <span>{{ $finderLang === 'fa' ? 'به هر سه پرسش پاسخ دهید تا پیشنهاد را ببینید.' : 'Answer all three questions to see your result.' }}</span>
            </p>

            <div class="finder-result" data-finder-result aria-live="polite" hidden>
                @foreach ($finderSolutions as $solution)
                    <div class="finder-panel" data-finder-panel="{{ $solution->slug }}" hidden>
                        <p class="label">{{ $finderLang === 'fa' ? 'پیشنهاد برای شما' : 'Recommended for you' }}</p>
                        <h3 class="finder-panel-title">
                            <span class="finder-panel-num">{{ $solution->num }}</span>
                            <span>{{ $solution->tr('title') }}</span>
                        </h3>
                        <p class="finder-panel-reason">{{ $finderCopy[$solution->slug]['reason'][$finderLang] }}</p>
                        <div class="finder-panel-actions">
                            <a class="btn btn-ink" href="#{{ $solution->slug }}">
                                <span>{{ $finderLang === 'fa' ? 'دیدن این راهکار' : 'View this solution' }}</span>
                                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <a class="btn btn-line" href="{{ route('start-project') }}">
                                <span>{{ $finderLang === 'fa' ? 'شروع پروژه' : 'Start a Project' }}</span>
                            </a>
                        </div>
                    </div>
                @endforeach
                <button type="button" class="finder-reset" data-finder-reset>
                    {{ $finderLang === 'fa' ? 'از نو' : 'Start over' }}
                </button>
            </div>
        </div>
    </div>
</section>
@endif
