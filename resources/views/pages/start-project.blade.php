@extends('layouts.app')

@section('title', text('start.hero.title1') . ' ' . text('start.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('css', 'start-project')
@section('js', 'start-project')

@section('content')
<form id="projectForm" method="POST" action="{{ route('start-project.store') }}" enctype="multipart/form-data" novalidate>
@csrf
@if ($errors->any())
<div class="container" style="padding-top:24px">
  <div class="svc-note" style="margin:0 auto;max-width:720px">
    <strong>{{ is_fa() ? 'لطفاً خطاهای زیر را برطرف کنید:' : 'Please fix the following:' }}</strong>
    <ul style="margin:0;padding-inline-start:18px">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
</div>
@endif

<section class="mast mast--start">
  @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
  <div class="container">
    <div class="mast-top">
      <p class="label">{{ text('start.hero.eyebrow') }}</p>
      <span class="mast-code">codib.ir/start-project</span>
    </div>
    <h1 class="mast-title">
      <span class="m-line"><span class="m-line-in">{{ text('start.hero.title1') }}</span></span>
      <span class="m-line m-line-accent"><span class="m-line-in">{{ text('start.hero.title2') }}</span></span>
    </h1>
    <p class="mast-lead reveal" style="--d:.2s;margin-top:24px">{{ text('start.hero.lead') }}</p>
    @include('partials.contact-line', ['dark' => true, 'class' => 'start-contact', 'lineLabel' => is_fa() ? 'ترجیح می‌دهید تلفنی صحبت کنیم؟' : 'Prefer to talk by phone?'])
  </div>
</section>

<div class="start-wrap container">

  <!-- SIDEBAR -->
  <aside class="start-sidebar" aria-label="Progress">
    <a class="sidebar-back" href="{{ route('home') }}">
      <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 4 6 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span data-en="Back to Home" data-fa="بازگشت به خانه">Back to Home</span>
    </a>

    <div class="sidebar-progress">
      <div class="sidebar-step-badge">
        <span data-en="Step" data-fa="مرحله">Step</span>
        <strong id="sidebarStepNum">01</strong>
        <span data-en="of 03" data-fa="از ۰۳">of 03</span>
        <span class="sidebar-step-badge-line"></span>
      </div>

      <h2 class="sidebar-title" id="sidebarTitle" data-en="Tell us who you are." data-fa="بگویید شما کی هستید.">
        Tell us who you are.
      </h2>

      <p class="sidebar-desc" id="sidebarDesc"
         data-en="We need your name, email, and a way to reach you. Company name is optional — we work with individuals too."
         data-fa="ما به نام، ایمیل و راهی برای ارتباط با شما نیاز داریم. نام شرکت اختیاری است — ما با افراد هم کار می‌کنیم.">
        We need your name, email, and a way to reach you. Company name is optional — we work with individuals too.
      </p>

      <ol class="sidebar-steps" id="sidebarSteps">
        <li class="sidebar-step current" data-step="1">
          <span class="sidebar-step-dot"></span>
          <div class="sidebar-step-content">
            <span class="sidebar-step-num">01</span>
            <span class="sidebar-step-label" data-en="About You" data-fa="درباره شما">About You</span>
          </div>
        </li>
        <li class="sidebar-step" data-step="2">
          <span class="sidebar-step-dot"></span>
          <div class="sidebar-step-content">
            <span class="sidebar-step-num">02</span>
            <span class="sidebar-step-label" data-en="About the Project" data-fa="درباره پروژه">About the Project</span>
          </div>
        </li>
        <li class="sidebar-step" data-step="3">
          <span class="sidebar-step-dot"></span>
          <div class="sidebar-step-content">
            <span class="sidebar-step-num">03</span>
            <span class="sidebar-step-label" data-en="Attachments & Review" data-fa="پیوست و بازبینی">Attachments &amp; Review</span>
          </div>
        </li>
      </ol>
    </div>

    <div class="sidebar-foot">
      <span data-en="Estimated time" data-fa="زمان تخمینی">Estimated time</span>
      <strong>~3 <span data-en="min" data-fa="دقیقه">min</span></strong>
    </div>
  </aside>

  <!-- FORM AREA -->
  <div class="start-form-area" id="formArea">

    <!-- ========== STEP 1 ========== -->
    <div class="step-panel {{ session('success') ? '' : 'active' }}" data-step="1">
      <div class="step-head">
        <h2 data-en="About You" data-fa="درباره شما">About You</h2>
        <p data-en="Basic contact information so we can respond to your request." data-fa="اطلاعات تماس پایه تا بتوانیم به درخواست شما پاسخ دهیم.">
          Basic contact information so we can respond to your request.
        </p>
      </div>

      <div class="form-grid">
        <div class="field">
          <label class="field-label" for="f-name">
            <span data-en="Full Name" data-fa="نام و نام خانوادگی">Full Name</span>
            <span class="field-required">*</span>
          </label>
          <input class="field-input" type="text" id="f-name" name="name" autocomplete="name" required placeholder="Ali Rezaei" />
          <p class="field-error" data-en="Please enter your full name." data-fa="لطفاً نام کامل خود را وارد کنید.">Please enter your full name.</p>
        </div>

        <div class="field">
          <label class="field-label" for="f-company">
            <span data-en="Company Name" data-fa="نام شرکت">Company Name</span>
            <span class="field-optional" data-en="(optional)" data-fa="(اختیاری)">(optional)</span>
          </label>
          <input class="field-input" type="text" id="f-company" name="company" autocomplete="organization" placeholder="Acme Corp" />
        </div>

        <div class="field">
          <label class="field-label" for="f-email">
            <span data-en="Email Address" data-fa="ایمیل">Email Address</span>
            <span class="field-required">*</span>
          </label>
          <input class="field-input" type="email" id="f-email" name="email" autocomplete="email" required placeholder="you@company.com" />
          <p class="field-error" data-en="Please enter a valid email address." data-fa="لطفاً یک ایمیل معتبر وارد کنید.">Please enter a valid email address.</p>
        </div>

        <div class="field">
          <label class="field-label" for="f-phone">
            <span data-en="Phone Number" data-fa="شماره تماس">Phone Number</span>
            <span class="field-required">*</span>
          </label>
          <input class="field-input" type="tel" id="f-phone" name="phone" autocomplete="tel" required placeholder="+98 912 000 0000" />
          <p class="field-error" data-en="Please enter your phone number." data-fa="لطفاً شماره تماس خود را وارد کنید.">Please enter your phone number.</p>
        </div>

        <div class="field field-full">
          <label class="field-label" for="f-country">
            <span data-en="Country" data-fa="کشور">Country</span>
            <span class="field-required">*</span>
          </label>
          <select class="field-select" id="f-country" name="country" required>
            <option value="">— Select your country —</option>
            <option value="IR">Iran</option>
            <option value="AE">United Arab Emirates</option>
            <option value="TR">Turkey</option>
            <option value="DE">Germany</option>
            <option value="UK">United Kingdom</option>
            <option value="US">United States</option>
            <option value="CA">Canada</option>
            <option value="OTHER">Other</option>
          </select>
          <p class="field-error" data-en="Please select your country." data-fa="لطفاً کشور خود را انتخاب کنید.">Please select your country.</p>
        </div>
      </div>

      <div class="step-nav">
        <div class="step-nav-info">
          <span data-en="Step" data-fa="مرحله">Step</span> <strong>01</strong> / 03
        </div>
        <div class="step-nav-buttons">
          <button type="button" class="btn btn-gold" data-action="next" data-from="1">
            <span data-en="Continue" data-fa="ادامه">Continue</span>
            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ========== STEP 2 — REDESIGNED ========== -->
    <div class="step-panel" data-step="2">
      <div class="step-head">
        <h2 data-en="About the Project" data-fa="درباره پروژه">About the Project</h2>
        <p data-en="What kind of work, what it needs to do, and any constraints you're working within."
           data-fa="چه نوع کاری، چه چیزی باید انجام دهد، و چه محدودیت‌هایی دارید.">
          What kind of work, what it needs to do, and any constraints you're working within.
        </p>
      </div>

      <div class="form-grid form-grid-full">

        <!-- Project Type — cards with descriptions -->
        <div class="field field-full">
          <label class="field-label">
            <span data-en="Project Type" data-fa="نوع پروژه">Project Type</span>
            <span class="field-required">*</span>
          </label>
          <div class="type-grid" id="typeGrid">

            <label class="type-card">
              <input type="radio" name="type" value="web" required />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Website Development" data-fa="توسعه وب‌سایت">Website Development</span>
                <span class="type-card-desc" data-en="Corporate, e-commerce, landing pages" data-fa="شرکتی، فروشگاهی، لندینگ">Corporate, e-commerce, landing pages</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="software" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6 3 12l5 6"/><path d="m16 6 5 6-5 6"/><path d="M13 4l-2 16"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Custom Software" data-fa="نرم‌افزار اختصاصی">Custom Software</span>
                <span class="type-card-desc" data-en="ERP, CRM, SaaS, dashboards" data-fa="ERP، CRM، SaaS، داشبورد">ERP, CRM, SaaS, dashboards</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="ai" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><circle cx="5" cy="5" r="2"/><circle cx="19" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Artificial Intelligence" data-fa="هوش مصنوعی">Artificial Intelligence</span>
                <span class="type-card-desc" data-en="AI agents, chatbots, RAG" data-fa="عامل‌های هوشمند، چت‌بات، RAG">AI agents, chatbots, RAG</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="automation" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h6a3 3 0 0 1 3 3v4a3 3 0 0 0 3 3h4"/><circle cx="4" cy="7" r="2"/><circle cx="20" cy="17" r="2"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Business Automation" data-fa="اتوماسیون کسب‌وکار">Business Automation</span>
                <span class="type-card-desc" data-en="Workflows, integrations, CRM sync" data-fa="گردش کار، یکپارچه‌سازی، همگام‌سازی CRM">Workflows, integrations, CRM sync</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="cloud" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 18a4 4 0 0 1 0-8 5 5 0 0 1 9.6-1.5A3.5 3.5 0 0 1 17 18Z"/><path d="M9 21h6"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Cloud Infrastructure" data-fa="زیرساخت ابری">Cloud Infrastructure</span>
                <span class="type-card-desc" data-en="Deployment, DevOps, monitoring" data-fa="استقرار، DevOps، پایش">Deployment, DevOps, monitoring</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="optimization" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16"/><rect x="5" y="12" width="3" height="6" rx=".5"/><rect x="10.5" y="9" width="3" height="9" rx="2"/><rect x="16" y="5" width="3" height="13" rx=".5"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Digital Optimization" data-fa="بهینه‌سازی دیجیتال">Digital Optimization</span>
                <span class="type-card-desc" data-en="SEO, performance, analytics" data-fa="سئو، عملکرد، تحلیل">SEO, performance, analytics</span>
              </span>
              <span class="type-card-check"></span>
            </label>

            <label class="type-card">
              <input type="radio" name="type" value="other" />
              <span class="type-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 12h6M12 9v6"/></svg>
              </span>
              <span class="type-card-body">
                <span class="type-card-label" data-en="Other" data-fa="سایر">Other</span>
                <span class="type-card-desc" data-en="Something else — describe below" data-fa="چیز دیگری — در زیر شرح دهید">Something else — describe below</span>
              </span>
              <span class="type-card-check"></span>
            </label>

          </div>
          <p class="field-error" data-en="Please choose a project type." data-fa="لطفاً یک نوع پروژه انتخاب کنید.">Please choose a project type.</p>
        </div>

        <!-- Description -->
        <div class="field field-full">
          <label class="field-label" for="f-desc">
            <span data-en="Requirements Description" data-fa="شرح نیازمندی‌ها">Requirements Description</span>
            <span class="field-required">*</span>
          </label>
          <textarea class="field-textarea" id="f-desc" name="description" required minlength="50"
                    placeholder="Describe the problem you're solving, what the system needs to do, and any constraints you're working within."></textarea>
          <p class="field-helper" data-en="Minimum 50 characters. The more specific you are, the more useful our first response will be."
             data-fa="حداقل ۵۰ کاراکتر. هرچه دقیق‌تر باشید، اولین پاسخ ما مفیدتر خواهد بود.">
            Minimum 50 characters. The more specific you are, the more useful our first response will be.
          </p>
          <span class="field-counter" id="descCounter">0 / 50+</span>
          <p class="field-error" data-en="Please describe your requirements in at least 50 characters." data-fa="لطفاً نیازمندی‌های خود را در حداقل ۵۰ کاراکتر شرح دهید.">Please describe your requirements in at least 50 characters.</p>
        </div>

        <!-- Budget — pills -->
        <div class="field field-full">
          <label class="field-label">
            <span data-en="Approximate Budget" data-fa="بودجه تقریبی">Approximate Budget</span>
            <span class="field-optional" data-en="(optional)" data-fa="(اختیاری)">(optional)</span>
          </label>
          <div class="pills" id="budgetPills">
            <label class="pill">
              <input type="radio" name="budget" value="under5k" />
              <span class="pill-label" data-en="Under $5,000" data-fa="کمتر از ۵,۰۰۰ دلار">Under $5,000</span>
            </label>
            <label class="pill">
              <input type="radio" name="budget" value="5k-15k" />
              <span class="pill-label" data-en="$5,000 — $15,000" data-fa="۵,۰۰۰ تا ۱۵,۰۰۰ دلار">$5,000 — $15,000</span>
            </label>
            <label class="pill">
              <input type="radio" name="budget" value="15k-50k" />
              <span class="pill-label" data-en="$15,000 — $50,000" data-fa="۱۵,۰۰۰ تا ۵۰,۰۰۰ دلار">$15,000 — $50,000</span>
            </label>
            <label class="pill">
              <input type="radio" name="budget" value="50k-100k" />
              <span class="pill-label" data-en="$50,000 — $100,000" data-fa="۵۰,۰۰۰ تا ۱۰۰,۰۰۰ دلار">$50,000 — $100,000</span>
            </label>
            <label class="pill">
              <input type="radio" name="budget" value="over100k" />
              <span class="pill-label" data-en="Over $100,000" data-fa="بیش از ۱۰۰,۰۰۰ دلار">Over $100,000</span>
            </label>
            <label class="pill">
              <input type="radio" name="budget" value="unsure" />
              <span class="pill-label" data-en="Not sure yet" data-fa="هنوز مطمئن نیستم">Not sure yet</span>
            </label>
          </div>
        </div>

        <!-- Timeline — pills -->
        <div class="field field-full">
          <label class="field-label">
            <span data-en="Expected Timeline" data-fa="زمان مورد انتظار">Expected Timeline</span>
            <span class="field-optional" data-en="(optional)" data-fa="(اختیاری)">(optional)</span>
          </label>
          <div class="pills" id="timelinePills">
            <label class="pill">
              <input type="radio" name="timeline" value="asap" />
              <span class="pill-label" data-en="As soon as possible" data-fa="در اسرع وقت">As soon as possible</span>
            </label>
            <label class="pill">
              <input type="radio" name="timeline" value="1-3" />
              <span class="pill-label" data-en="1 — 3 months" data-fa="۱ تا ۳ ماه">1 — 3 months</span>
            </label>
            <label class="pill">
              <input type="radio" name="timeline" value="3-6" />
              <span class="pill-label" data-en="3 — 6 months" data-fa="۳ تا ۶ ماه">3 — 6 months</span>
            </label>
            <label class="pill">
              <input type="radio" name="timeline" value="6plus" />
              <span class="pill-label" data-en="6+ months" data-fa="بیش از ۶ ماه">6+ months</span>
            </label>
            <label class="pill">
              <input type="radio" name="timeline" value="flexible" />
              <span class="pill-label" data-en="Flexible" data-fa="انعطاف‌پذیر">Flexible</span>
            </label>
          </div>
        </div>

      </div>

      <div class="step-nav">
        <div class="step-nav-info">
          <span data-en="Step" data-fa="مرحله">Step</span> <strong>02</strong> / 03
        </div>
        <div class="step-nav-buttons">
          <button type="button" class="btn btn-outline" data-action="back" data-from="2">
            <span data-en="Back" data-fa="بازگشت">Back</span>
          </button>
          <button type="button" class="btn btn-gold" data-action="next" data-from="2">
            <span data-en="Continue" data-fa="ادامه">Continue</span>
            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ========== STEP 3 — REDESIGNED ========== -->
    <div class="step-panel" data-step="3">
      <div class="step-head">
        <h2 data-en="Attachments & Review" data-fa="پیوست و بازبینی">Attachments &amp; Review</h2>
        <p data-en="Attach any documents that help explain the project, then review everything before submitting."
           data-fa="هر سندی که به توضیح پروژه کمک می‌کند پیوست کنید، سپس پیش از ارسال همه چیز را بازبینی کنید.">
          Attach any documents that help explain the project, then review everything before submitting.
        </p>
      </div>

      <div class="field field-full">
        <label class="field-label">
          <span data-en="Attachments" data-fa="فایل‌های پیوست">Attachments</span>
          <span class="field-optional" data-en="(optional)" data-fa="(اختیاری)">(optional)</span>
        </label>
        <label class="upload-zone" id="uploadZone">
          <input type="file" id="f-files" name="attachments[]" multiple
                 accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.png,.jpg,.jpeg,.zip"
                 aria-label="Upload files" />
          <div class="upload-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg>
          </div>
          <p class="upload-title" data-en="Drop files here or click to browse" data-fa="فایل‌ها را این‌جا رها کنید یا کلیک کنید">Drop files here or click to browse</p>
          <p class="upload-hint" data-en="PDF, Office, images, ZIP — up to 20 MB per file" data-fa="PDF، آفیس، تصاویر، ZIP — حداکثر ۲۰ مگابایت برای هر فایل">PDF, Office, images, ZIP — up to 20 MB per file</p>
        </label>
        <div class="upload-list" id="uploadList"></div>
      </div>

      <!-- Review -->
      <div class="review" id="reviewBox">
        <div class="review-section">
          <div class="review-section-label">
            <span data-en="About You" data-fa="درباره شما">About You</span>
            <button type="button" class="review-section-edit" data-edit="1" data-en="Edit" data-fa="ویرایش">Edit</button>
          </div>
          <div class="review-row"><span class="review-row-k" data-en="Name" data-fa="نام">Name</span><span class="review-row-v" data-review="name"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Company" data-fa="شرکت">Company</span><span class="review-row-v" data-review="company"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Email" data-fa="ایمیل">Email</span><span class="review-row-v" data-review="email"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Phone" data-fa="تلفن">Phone</span><span class="review-row-v" data-review="phone"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Country" data-fa="کشور">Country</span><span class="review-row-v" data-review="country"></span></div>
        </div>

        <div class="review-section">
          <div class="review-section-label">
            <span data-en="About the Project" data-fa="درباره پروژه">About the Project</span>
            <button type="button" class="review-section-edit" data-edit="2" data-en="Edit" data-fa="ویرایش">Edit</button>
          </div>
          <div class="review-row"><span class="review-row-k" data-en="Type" data-fa="نوع">Type</span><span class="review-row-v" data-review="type"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Budget" data-fa="بودجه">Budget</span><span class="review-row-v" data-review="budget"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Timeline" data-fa="زمان">Timeline</span><span class="review-row-v" data-review="timeline"></span></div>
          <div class="review-row"><span class="review-row-k" data-en="Description" data-fa="توضیحات">Description</span><span class="review-row-v" data-review="description"></span></div>
        </div>

        <div class="review-section">
          <div class="review-section-label">
            <span data-en="Attachments" data-fa="پیوست‌ها">Attachments</span>
          </div>
          <div class="review-files" data-review="files"></div>
        </div>
      </div>

      <!-- Consent -->
      <label class="consent">
        <input type="checkbox" id="f-consent" required />
        <span class="consent-label">
          <span data-en="I confirm the information above is accurate and consent to CODIB contacting me about this request. See our "
                data-fa="تأیید می‌کنم اطلاعات بالا دقیق است و با تماس CODIB درباره این درخواست موافقم. مشاهده ">
            I confirm the information above is accurate and consent to CODIB contacting me about this request. See our
          </span>
          <span class="consent-link" data-en="Privacy Policy" data-fa="حریم خصوصی">Privacy Policy</span>.
        </span>
      </label>
      <p class="field-error" id="consentError" style="display:none" data-en="Please accept to continue." data-fa="لطفاً برای ادامه بپذیرید.">Please accept to continue.</p>

      <div class="step-nav">
        <div class="step-nav-info">
          <span data-en="Step" data-fa="مرحله">Step</span> <strong>03</strong> / 03
        </div>
        <div class="step-nav-buttons">
          <button type="button" class="btn btn-outline" data-action="back" data-from="3">
            <span data-en="Back" data-fa="بازگشت">Back</span>
          </button>
          <button type="button" class="btn btn-gold" data-action="submit">
            <span data-en="Submit Request" data-fa="ارسال درخواست">Submit Request</span>
            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
    </div>

    <!-- ========== SUCCESS ========== -->
    <div class="success-panel {{ session('success') ? 'active' : '' }}" data-step="success" id="successPanel">
      <div class="success-hero">
        <div class="success-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
        </div>
        <h2 class="success-title" data-en="Request received." data-fa="درخواست دریافت شد.">Request received.</h2>
        <p class="success-desc" data-en="Thanks for taking the time. Our team will review your request and reply within 1–2 business days. You'll receive a confirmation email shortly."
           data-fa="ممنون از زمانی که گذاشتید. تیم ما درخواست شما را بررسی می‌کند و ظرف ۱ تا ۲ روز کاری پاسخ می‌دهد. به‌زودی ایمیل تأیید دریافت خواهید کرد.">
          Thanks for taking the time. Our team will review your request and reply within 1–2 business days. You'll receive a confirmation email shortly.
        </p>
      </div>

      <div class="request-id">
        <span class="request-id-label" data-en="Your Request ID" data-fa="شناسه درخواست شما">Your Request ID</span>
        <span class="request-id-value" id="requestId">{{ session('request_id', 'CODIB-2026-XXXXX') }}</span>
        <p class="request-id-hint" data-en="Save this ID. You can use it to track your request status by contacting us."
           data-fa="این شناسه را ذخیره کنید. می‌توانید برای پیگیری وضعیت درخواست با ما تماس بگیرید.">
          Save this ID. You can use it to track your request status by contacting us.
        </p>
      </div>

      <div class="crm-timeline">
        <span class="crm-timeline-label" data-en="What happens next" data-fa="چه اتفاقی می‌افتد">What happens next</span>
        <div class="crm-steps">
          <div class="crm-step current">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="New Lead" data-fa="سرنخ جدید">New Lead</span>
            <span class="crm-step-tag" data-en="Now" data-fa="اکنون">Now</span>
          </div>
          <div class="crm-step">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="Contacted" data-fa="تماس گرفته شد">Contacted</span>
            <span class="crm-step-tag" data-en="1-2 days" data-fa="۱-۲ روز">1-2 days</span>
          </div>
          <div class="crm-step">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="Qualified" data-fa="واجد شرایط">Qualified</span>
            <span class="crm-step-tag" data-en="1 week" data-fa="۱ هفته">1 week</span>
          </div>
          <div class="crm-step">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="Proposal Sent" data-fa="پیشنهاد ارسال شد">Proposal Sent</span>
            <span class="crm-step-tag" data-en="2 weeks" data-fa="۲ هفته">2 weeks</span>
          </div>
          <div class="crm-step">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="Negotiation" data-fa="مذاکره">Negotiation</span>
            <span class="crm-step-tag" data-en="As needed" data-fa="در صورت نیاز">As needed</span>
          </div>
          <div class="crm-step">
            <span class="crm-step-dot"></span>
            <span class="crm-step-name" data-en="Won / Lost" data-fa="برد / باخت">Won / Lost</span>
            <span class="crm-step-tag" data-en="Final" data-fa="نهایی">Final</span>
          </div>
        </div>
      </div>

      <div class="success-actions">
        <a class="btn btn-dark" href="{{ route('home') }}">
          <span data-en="Back to Home" data-fa="بازگشت به خانه">Back to Home</span>
        </a>
        <a class="btn btn-outline" href="{{ route('work') }}">
          <span data-en="View Our Work" data-fa="مشاهده نمونه‌کارها">View Our Work</span>
        </a>
      </div>
    </div>

  </div>
</div>
</form>
@endsection
