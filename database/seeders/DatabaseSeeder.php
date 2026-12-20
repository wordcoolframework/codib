<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\MenuItem;
use App\Models\Stat;
use App\Models\WhyItem;
use App\Models\ProcessStep;
use App\Models\Value;
use App\Models\ApproachItem;
use App\Models\MenuItem as MenuItemModel;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Settings already inserted in migration

        // Menu items
        MenuItemModel::insert([
            // Header navigation
            ['location' => 'header', 'label_en' => 'Home', 'label_fa' => 'خانه', 'url' => '#home', 'sort' => 1, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'Services', 'label_fa' => 'خدمات', 'url' => '#services', 'sort' => 2, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'Solutions', 'label_fa' => 'راهکارها', 'url' => '#solutions', 'sort' => 3, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'Our Work', 'label_fa' => 'نمونه‌کارها', 'url' => '#work', 'sort' => 4, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'Insights', 'label_fa' => 'دانش و مقالات', 'url' => '#insights', 'sort' => 5, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'About', 'label_fa' => 'درباره ما', 'url' => '#about', 'sort' => 6, 'is_active' => true],
            ['location' => 'header', 'label_en' => 'Contact', 'label_fa' => 'تماس با ما', 'url' => '#contact', 'sort' => 7, 'is_active' => true],
            // Footer columns
            ['location' => 'footer_services', 'label_en' => 'Services', 'label_fa' => 'خدمات', 'url' => '#services', 'sort' => 1, 'is_active' => true],
            ['location' => 'footer_services', 'label_en' => 'Website Development', 'label_fa' => 'توسعه وب‌سایت', 'url' => '#services', 'sort' => 2, 'is_active' => true],
            ['location' => 'footer_services', 'label_en' => 'Custom Software', 'label_fa' => 'نرم‌افزار اختصاصی', 'url' => '#services', 'sort' => 3, 'is_active' => true],
            ['location' => 'footer_services', 'label_en' => 'AI Solutions', 'label_fa' => 'راهکارهای هوش مصنوعی', 'url' => '#services', 'sort' => 4, 'is_active' => true],
            ['location' => 'footer_services', 'label_en' => 'Automation', 'label_fa' => 'اتوماسیون', 'url' => '#services', 'sort' => 5, 'is_active' => true],
            ['location' => 'footer_company', 'label_en' => 'Company', 'label_fa' => 'شرکت', 'url' => '#about', 'sort' => 1, 'is_active' => true],
            ['location' => 'footer_company', 'label_en' => 'About Us', 'label_fa' => 'درباره ما', 'url' => '#about', 'sort' => 2, 'is_active' => true],
            ['location' => 'footer_company', 'label_en' => 'Our Work', 'label_fa' => 'نمونه‌کارها', 'url' => '#work', 'sort' => 3, 'is_active' => true],
            ['location' => 'footer_company', 'label_en' => 'Insights', 'label_fa' => 'دانش و مقالات', 'url' => '#insights', 'sort' => 4, 'is_active' => true],
            ['location' => 'footer_company', 'label_en' => 'Contact', 'label_fa' => 'تماس با ما', 'url' => '#contact', 'sort' => 5, 'is_active' => true],
            // Footer connect
            ['location' => 'footer_connect', 'label_en' => 'Connect', 'label_fa' => 'ارتباط', 'url' => '#contact', 'sort' => 1, 'is_active' => true],
            ['location' => 'footer_connect', 'label_en' => 'codib.ir', 'label_fa' => 'codib.ir', 'url' => '#contact', 'sort' => 2, 'is_active' => true],
            ['location' => 'footer_connect', 'label_en' => 'Request a Consultation', 'label_fa' => 'درخواست مشاوره', 'url' => '#contact', 'sort' => 3, 'is_active' => true],
            ['location' => 'footer_connect', 'label_en' => 'Start a Project', 'label_fa' => 'ثبت درخواست پروژه', 'url' => '#contact', 'sort' => 4, 'is_active' => true],
        ]);

        // Stats
        Stat::insert([
            ['num' => '06', 'label_en' => 'Core Services', 'label_fa' => 'خدمات اصلی', 'sort' => 1],
            ['num' => '04', 'label_en' => 'Solution Areas', 'label_fa' => 'حوزه‌های راهکار', 'sort' => 2],
            ['num' => '02', 'label_en' => 'Languages', 'label_fa' => 'زبان‌ها', 'sort' => 3],
            ['num' => '01', 'label_en' => 'Clear Process', 'label_fa' => 'فرایند شفاف', 'sort' => 4],
        ]);

        // Why items
        WhyItem::insert([
            ['title_en' => 'Tailored Solutions', 'title_fa' => 'راهکارهای متناسب', 'desc_en' => 'Solutions shaped around the real needs of each business.', 'desc_fa' => 'راهکارهایی که بر اساس نیاز واقعی هر کسب‌وکار شکل می‌گیرند.', 'sort' => 1],
            ['title_en' => 'Engineering Excellence', 'title_fa' => 'تعالی مهندسی', 'desc_en' => 'Attention to technical quality, architecture, and performance.', 'desc_fa' => 'توجه به کیفیت فنی، معماری و عملکرد.', 'sort' => 2],
            ['title_en' => 'Scalable Technology', 'title_fa' => 'فناوری توسعه‌پذیر', 'desc_en' => 'Systems designed to grow with your business.', 'desc_fa' => 'سیستم‌هایی که برای رشد همراه کسب‌وکار شما طراحی شده‌اند.', 'sort' => 3],
            ['title_en' => 'AI-Driven Innovation', 'title_fa' => 'نوآوری مبتنی بر هوش مصنوعی', 'desc_en' => 'Purposeful use of intelligent technologies.', 'desc_fa' => 'استفاده هدفمند از فناوری‌های هوشمند.', 'sort' => 4],
            ['title_en' => 'Transparent Collaboration', 'title_fa' => 'همکاری شفاف', 'desc_en' => 'A clear, trackable process from start to finish.', 'desc_fa' => 'فرایندی شفاف و قابل پیگیری از ابتدا تا انتها.', 'sort' => 5],
        ]);

        // Process steps
        ProcessStep::insert([
            ['num' => '01', 'title_en' => 'Discovery', 'title_fa' => 'شناخت نیازها', 'desc_en' => 'Understanding needs, goals, and constraints.', 'desc_fa' => 'شناخت نیازها، اهداف و محدودیت‌ها.', 'sort' => 1],
            ['num' => '02', 'title_en' => 'Strategy', 'title_fa' => 'تدوین استراتژی', 'desc_en' => 'Defining approach, scope, and success criteria.', 'desc_fa' => 'تعیین رویکرد، دامنه و معیارهای موفقیت.', 'sort' => 2],
            ['num' => '03', 'title_en' => 'Design', 'title_fa' => 'طراحی', 'desc_en' => 'Experience and interface design.', 'desc_fa' => 'طراحی تجربه و رابط کاربری.', 'sort' => 3],
            ['num' => '04', 'title_en' => 'Development', 'title_fa' => 'توسعه', 'desc_en' => 'Engineering and implementation.', 'desc_fa' => 'مهندسی و پیاده‌سازی.', 'sort' => 4],
            ['num' => '05', 'title_en' => 'Testing', 'title_fa' => 'آزمایش و کنترل کیفیت', 'desc_en' => 'Quality control and validation.', 'desc_fa' => 'کنترل کیفیت و اعتبارسنجی.', 'sort' => 5],
        ]);

        // Values
        Value::insert([
            ['num' => '01', 'title_en' => 'Innovation', 'title_fa' => 'نوآوری مستمر', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'We explore new technologies — but only adopt them when they earn their place.', 'desc_fa' => 'ما فناوری‌های نو را بررسی می‌کنیم — اما تنها زمانی می‌پذیریم که جای خود را اثبات کنند.', 'sort' => 1],
            ['num' => '02', 'title_en' => 'Quality', 'title_fa' => 'کیفیت مهندسی', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'Code reviews, automated tests, documentation, and architectural discipline are non-negotiable.', 'desc_fa' => 'بازبینی کد، تست‌های خودکار، مستندسازی و انضباط معماری قابل مذاکره نیستند.', 'sort' => 2],
            ['num' => '03', 'title_en' => 'Integrity', 'title_fa' => 'صداقت و شفافیت', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'Systems are designed for the next stage of growth.', 'desc_fa' => 'سیستم‌ها برای مرحله بعدی رشد طراحی شده‌اند.', 'sort' => 3],
            ['num' => '04', 'title_en' => 'Customer Focus', 'title_fa' => 'مشتری‌محوری', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'Every decision starts with the person who will use the system.', 'desc_fa' => 'هر تصمیم با کسی آغاز می‌شود که از سیستم استفاده خواهد کرد.', 'sort' => 4],
            ['num' => '05', 'title_en' => 'Reliability', 'title_fa' => 'قابلیت اعتماد', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'A system that fails silently is worse than one that does not exist.', 'desc_fa' => 'سیستمی که بی‌صدا از کار می‌افتد از سیستمی که وجود ندارد بدتر است.', 'sort' => 5],
            ['num' => '06', 'title_en' => 'Scalability', 'title_fa' => 'قابلیت مقیاس‌پذیری', 'subtitle_en' => 'In Practice', 'subtitle_fa' => 'در عمل', 'desc_en' => 'Systems designed for growth when usage triples.', 'desc_fa' => 'سیستم‌ها برای رشد وقتی استفاده سه‌برابر شود طراحی شده‌اند.', 'sort' => 6],
        ]);

        // Approach items
        ApproachItem::insert([
            ['num' => '01', 'title_en' => 'Understand the need first', 'title_fa' => 'ابتدا نیاز را بشناسید', 'desc_en' => 'We start with the business problem, the workflow, and the constraints — not the technology.', 'desc_fa' => 'ما با مسئله کسب‌وکار، گردش کار و محدودیت‌ها آغاز می‌کنیم — نه با فناوری.', 'sort' => 1],
            ['num' => '02', 'title_en' => 'Engineer reliably', 'title_fa' => 'مهندسی قابل اعتماد', 'desc_en' => 'Reliable systems are engineered for correctness, scale, and maintainability from the start.', 'desc_fa' => 'سیستم‌های قابل اعتماد از ابتدا برای درستی، مقیاس و نگهداشت‌پذیری مهندسی می‌شوند.', 'sort' => 2],
            ['num' => '03', 'title_en' => 'Create long-term value', 'title_fa' => 'خلق ارزش بلندمدت', 'desc_en' => 'Every solution is measured by its durable impact, not its launch date.', 'desc_fa' => 'هر راهکار با اثر پایدارش سنجیده می‌شود، نه تاریخ راه‌اندازی‌اش.', 'sort' => 3],
        ]);

        // Process step 06 (final) and editable page texts
        ProcessStep::updateOrCreate(['num' => '06'], [
            'title_en' => 'Launch & Support', 'title_fa' => 'راه‌اندازی و پشتیبانی',
            'desc_en' => 'Deployment and ongoing support.', 'desc_fa' => 'استقرار و پشتیبانی مستمر.', 'sort' => 6,
        ]);

        $this->call([
            ContentSeeder::class,
            CatalogSeeder::class,
        ]);
    }
}
