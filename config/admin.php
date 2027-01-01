<?php

return [

    'resources' => [

        'services' => [

            'title' => 'خدمات',

            'model' => \App\Models\Service::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'slug', 'label' => 'نامک (slug)', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'short_title', 'label' => 'عنوان کوتاه (منو و فهرست)', 'type' => 'translatable'],

                ['name' => 'subtitle', 'label' => 'زیرعنوان', 'type' => 'translatable'],

                ['name' => 'short', 'label' => 'توضیح کوتاه (کارت صفحه اصلی)', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'intro', 'label' => 'مقدمه (صفحه خدمات)', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'features', 'label' => 'ظرفیت‌ها', 'type' => 'pairs'],

                ['name' => 'deliverables', 'label' => 'نکته / خروجی‌ها', 'type' => 'pairs'],

                ['name' => 'tech', 'label' => 'پشته فناوری', 'type' => 'strings'],

                ['name' => 'cta', 'label' => 'متن دکمه اقدام', 'type' => 'translatable'],

                ['name' => 'icon', 'label' => 'آیکون (کد SVG)', 'type' => 'textarea'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'solutions' => [

            'title' => 'راهکارها',

            'model' => \App\Models\Solution::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'slug', 'label' => 'نامک (slug)', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'short', 'label' => 'توضیح کوتاه (کارت صفحه اصلی)', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'challenge', 'label' => 'چالش', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'features', 'label' => 'ویژگی‌ها', 'type' => 'pairs'],

                ['name' => 'visual', 'label' => 'تصویر (کد SVG)', 'type' => 'textarea'],

                ['name' => 'cta', 'label' => 'متن دکمه اقدام', 'type' => 'translatable'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'projects' => [

            'title' => 'پروژه‌ها',

            'model' => \App\Models\Project::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'slug', 'label' => 'نامک (slug)', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'category', 'label' => 'دسته‌بندی', 'type' => 'select', 'options' => ['enterprise' => 'سازمانی', 'ecommerce' => 'تجارت الکترونیک', 'ai' => 'هوش مصنوعی', 'operations' => 'عملیات دیجیتال']],

                ['name' => 'meta', 'label' => 'اطلاعات کوتاه (مثلاً تجارت الکترونیک · ۲۰۲۶)', 'type' => 'translatable'],

                ['name' => 'tags', 'label' => 'برچسب‌ها', 'type' => 'pairs'],

                ['name' => 'summary', 'label' => 'خلاصه', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'cover_image', 'label' => 'تصویر کاور (آپلود تصویر)', 'type' => 'image', 'dir' => 'projects'],

                ['name' => 'cover_alt', 'label' => 'متن جایگزین تصویر (alt)', 'type' => 'text'],

                ['name' => 'cover', 'label' => 'کاور پیش‌فرض (کد SVG) — اگر تصویری آپلود نشود', 'type' => 'textarea'],

                ['name' => 'case_study', 'label' => 'مطالعه موردی', 'type' => 'case_study'],

                ['name' => 'is_featured', 'label' => 'پروژه شاخص', 'type' => 'checkbox'],

                ['name' => 'is_concept', 'label' => 'پروژه مفهومی', 'type' => 'checkbox'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'insights' => [

            'title' => 'دانش و مقالات',

            'model' => \App\Models\Insight::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'slug', 'label' => 'نامک (slug)', 'type' => 'text'],

                ['name' => 'category', 'label' => 'دسته‌بندی', 'type' => 'translatable'],

                ['name' => 'date', 'label' => 'تاریخ', 'type' => 'translatable'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'excerpt', 'label' => 'خلاصه', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'body', 'label' => 'متن مقاله', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'cover', 'label' => 'تصویر کاور (کد SVG)', 'type' => 'textarea'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'stats' => [

            'title' => 'آمار و ارقام',

            'model' => \App\Models\Stat::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'عدد', 'type' => 'text'],

                ['name' => 'label', 'label' => 'برچسب', 'type' => 'translatable'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'why_items' => [

            'title' => 'موارد «چرا CODIB»',

            'model' => \App\Models\WhyItem::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'process_steps' => [

            'title' => 'مراحل فرایند',

            'model' => \App\Models\ProcessStep::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'values' => [

            'title' => 'ارزش‌های سازمانی',

            'model' => \App\Models\Value::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'subtitle', 'label' => 'زیرعنوان', 'type' => 'translatable'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'approach_items' => [

            'title' => 'موارد رویکرد ما',

            'model' => \App\Models\ApproachItem::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'team_roles' => [

            'title' => 'نقش‌های تیم',

            'model' => \App\Models\TeamRole::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'num', 'label' => 'شماره', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'desc', 'label' => 'توضیحات', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'menu_items' => [

            'title' => 'منوها',

            'model' => \App\Models\MenuItem::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'location', 'label' => 'محل نمایش', 'type' => 'select', 'options' => ['header' => 'هدر', 'mobile' => 'منوی موبایل', 'footer_services' => 'فوتر: خدمات', 'footer_company' => 'فوتر: شرکت', 'footer_connect' => 'فوتر: ارتباط']],

                ['name' => 'label', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'url', 'label' => 'لینک', 'type' => 'text'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

            ],

        ],

        'settings' => [

            'title' => 'تنظیمات و متن‌های سایت',

            'model' => \App\Models\Setting::class,

            'order' => 'id',

            'fields' => [

                ['name' => 'key', 'label' => 'کلید', 'type' => 'text'],

                ['name' => 'value', 'label' => 'مقدار', 'type' => 'translatable', 'input' => 'textarea'],

            ],

        ],

        'pages' => [

            'title' => 'صفحه',

            'model' => \App\Models\Page::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'slug', 'label' => 'نامک (slug)', 'type' => 'text'],

                ['name' => 'title', 'label' => 'عنوان', 'type' => 'translatable'],

                ['name' => 'excerpt', 'label' => 'خلاصه', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'body', 'label' => 'متن اصلی', 'type' => 'translatable', 'input' => 'textarea'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

        'theme_settings' => [

            'title' => 'رنج رنگ‌ها',

            'model' => \App\Models\ThemeSetting::class,

            'order' => 'sort',

            'fields' => [

                ['name' => 'key', 'label' => 'کلید', 'type' => 'text'],

                ['name' => 'value_en', 'label' => 'Value (English)', 'type' => 'text'],

                ['name' => 'value_fa', 'label' => 'Value (فارسی)', 'type' => 'text'],

                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox'],

                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number'],

            ],

        ],

    ],

];