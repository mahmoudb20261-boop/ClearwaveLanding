<?php
$isArabic = $locale === 'ar';
$t = fn (string $english, string $arabic): string => $isArabic ? $arabic : $english;

$features = [
    [
        'title' => ['Unified Dashboard', 'لوحة معلومات موحدة'],
        'heading' => ['Every metric, one calm surface', 'كل المؤشرات في لوحة واحدة'],
        'description' => [
            'Pull data from any source into one view and share live dashboards with your team.',
            'اجمع البيانات من مصادر مختلفة في لوحة واحدة وشاركها مباشرة مع فريقك.',
        ],
        'items' => [
            ['Drag-and-drop widget builder', 'إنشاء لوحة بالسحب والإفلات'],
            ['Real-time data sync across all sources', 'مزامنة فورية للبيانات من كل المصادر'],
            ['Role-based sharing with granular permissions', 'مشاركة حسب الأدوار وصلاحيات دقيقة'],
        ],
    ],
    [
        'title' => ['Smart Automation', 'أتمتة ذكية'],
        'heading' => ['Routines that run themselves', 'مهام تعمل تلقائيًا'],
        'description' => [
            'Build automation flows in simple language and let Clearwave suggest the next step.',
            'أنشئ مسارات أتمتة بلغة بسيطة، ودع Clearwave يقترح الخطوة التالية.',
        ],
        'items' => [
            ['Natural language automation builder', 'إنشاء أتمتة باللغة الطبيعية'],
            ['500+ pre-built trigger templates', 'أكثر من 500 قالب جاهز'],
            ['Full audit trail for every action', 'سجل كامل لكل إجراء'],
        ],
    ],
    [
        'title' => ['Team Collaboration', 'تعاون الفريق'],
        'heading' => ['Comments, context, and clarity', 'تعليقات وسياق ووضوح'],
        'description' => [
            'Assign tasks and keep discussions next to the work, without switching tabs.',
            'عيّن المهام واحتفظ بالنقاشات بجانب العمل دون التنقل بين الصفحات.',
        ],
        'items' => [
            ['Inline comments on any data point', 'تعليقات على أي نقطة بيانات'],
            ['Threaded task assignments', 'تعيين المهام ضمن محادثات'],
            ['Real-time presence and live updates', 'حضور فوري وتحديثات مباشرة'],
        ],
    ],
];

$integrations = [
    'Slack', 'Google Sheets', 'Google Drive', 'Zapier',
    'Stripe', 'GitHub', 'Notion', 'Mailchimp',
    'HubSpot', 'Airtable', 'Intercom', 'Salesforce',
    'Figma', 'Linear', 'Jira', 'Webflow',
];

$testimonials = [
    [
        'quote' => [
            'We replaced three separate tools with Clearwave and now have fewer meetings. Automation handles the handoffs our team used to sort out every morning.',
            'استبدلنا ثلاث أدوات بـ Clearwave وأصبح لدينا اجتماعات أقل. تتولى الأتمتة المهام التي كان فريقنا ينظمها كل صباح.',
        ],
        'name' => 'Sarah Lindqvist',
        'role' => ['Head of Operations · Stratum IO', 'رئيسة العمليات · Stratum IO'],
        'initials' => 'SL',
    ],
    [
        'quote' => [
            'The mobile app alone justified the switch. I can review dashboards and approve tasks between meetings.',
            'كان تطبيق الهاتف وحده سببًا كافيًا للانتقال. أراجع اللوحات وأعتمد المهام بين الاجتماعات.',
        ],
        'name' => 'Marcus Reyes',
        'role' => ['Product Director · Meridian', 'مدير المنتجات · Meridian'],
        'initials' => 'MR',
    ],
    [
        'quote' => [
            'Onboarding our 30-person team took one afternoon. The learning curve is simple.',
            'استغرق إعداد فريقنا المكوّن من 30 شخصًا نصف يوم. استخدام المنصة سهل.',
        ],
        'name' => 'Priya Kapoor',
        'role' => ['Engineering Lead · Vanta Labs', 'قائدة الهندسة · Vanta Labs'],
        'initials' => 'PK',
    ],
    [
        'quote' => [
            'The reporting features let us show stakeholders live data instead of preparing decks.',
            'تتيح لنا ميزات التقارير عرض بيانات مباشرة بدلًا من تجهيز العروض.',
        ],
        'name' => 'Tom Wainwright',
        'role' => ['CFO · Pulsar HQ', 'المدير المالي · Pulsar HQ'],
        'initials' => 'TW',
    ],
    [
        'quote' => [
            'Customer support answered my custom integration question in under two hours.',
            'أجاب فريق الدعم عن سؤالي حول التكامل المخصص خلال أقل من ساعتين.',
        ],
        'name' => 'Aiko Nakamura',
        'role' => ['CTO · Nexaflow', 'مدير التقنية · Nexaflow'],
        'initials' => 'AN',
    ],
];

$faqs = [
    [
        'question' => ['Is there a free trial?', 'هل توجد تجربة مجانية؟'],
        'answer' => [
            'Yes. Every plan starts with a 14-day free trial, with no credit card required.',
            'نعم. تبدأ كل باقة بتجربة مجانية لمدة 14 يومًا، دون الحاجة إلى بطاقة.',
        ],
    ],
    [
        'question' => ['How does pricing work for larger teams?', 'كيف تُحسب الأسعار للفرق الكبيرة؟'],
        'answer' => [
            'Starter and Professional plans are per workspace. Enterprise plans are priced according to your needs.',
            'تُحسب باقتا المبتدئة والاحترافية لكل مساحة عمل. ويُحدد سعر باقة المؤسسات حسب احتياجاتك.',
        ],
    ],
    [
        'question' => ['Can I migrate data from another tool?', 'هل يمكن نقل البيانات من أداة أخرى؟'],
        'answer' => [
            'We support CSV imports and migration from Notion, Airtable, Asana, and Trello.',
            'ندعم استيراد ملفات CSV والنقل من Notion وAirtable وAsana وTrello.',
        ],
    ],
    [
        'question' => ['What does the 99.9% uptime SLA mean?', 'ماذا يعني ضمان تشغيل بنسبة 99.9%؟'],
        'answer' => [
            'Clearwave monitors availability around the clock and publishes service incidents on its status page.',
            'تراقب Clearwave توفر الخدمة على مدار الساعة وتنشر الحوادث على صفحة حالة الخدمة.',
        ],
    ],
    [
        'question' => ['Is my data secure?', 'هل بياناتي آمنة؟'],
        'answer' => [
            'The service states that data is encrypted in transit and at rest. Contact the company for its security documentation.',
            'تذكر الخدمة أن البيانات مشفّرة أثناء النقل والتخزين. تواصل مع الشركة للحصول على وثائق الأمان.',
        ],
    ],
    [
        'question' => ['Can I cancel anytime?', 'هل يمكنني الإلغاء في أي وقت؟'],
        'answer' => [
            'Monthly plans can be cancelled at any time. Annual plans can be cancelled to stop renewal.',
            'يمكن إلغاء الباقات الشهرية في أي وقت، وإيقاف تجديد الباقات السنوية.',
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clearwave | {{ $t('Your workflow, finally clear', 'سير عملك أصبح واضحًا أخيرًا') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,600&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('templatemo-622-clearwave.css') }}">

    <style>
        .reveal { opacity: 1 !important; transform: none !important; }
        .server-toggle { display: inline-flex; align-items: center; justify-content: center; text-decoration: none; }
        .phone-static-row { display: flex; justify-content: center; align-items: center; gap: 18px; flex-wrap: wrap; }
        .phone-static-row .phone-card { position: static; transform: none; }
        .faq-item summary { cursor: pointer; list-style: none; }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item[open] .faq-answer { display: block; }
        .mobile-links { display: none; }
        .mobile-links summary { cursor: pointer; }
        .mobile-links details[open] .mobile-menu { display: flex; }
        .mobile-menu { display: none; }
        .mobile-menu a { display: block; padding: 12px; }
        @media (max-width: 800px) {
            .mobile-links { display: block; }
            .nav-links { display: none !important; }
        }
    </style>
</head>
<body>

<nav class="nav" id="mainNav" aria-label="{{ $t('Main navigation', 'القائمة الرئيسية') }}">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-logo">clear<span>wave</span></a>

        <ul class="nav-links" role="list">
            <li><a href="#screens">{{ $t('App', 'التطبيق') }}</a></li>
            <li><a href="#features">{{ $t('Features', 'المميزات') }}</a></li>
            <li><a href="#pricing">{{ $t('Pricing', 'الأسعار') }}</a></li>
            <li><a href="#testimonials">{{ $t('Reviews', 'آراء العملاء') }}</a></li>
            <li><a href="#faq">{{ $t('FAQ', 'الأسئلة الشائعة') }}</a></li>
        </ul>

        <div class="nav-cta">
            <a class="btn-ghost" href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL($isArabic ? 'en' : 'ar', null, [], true) }}">
                {{ $isArabic ? 'English' : 'العربية' }}
            </a>
            <a href="#pricing" class="btn-primary">{{ $t('Start Free Trial', 'ابدأ التجربة المجانية') }}</a>
        </div>

        <div class="mobile-links">
            <details>
                <summary>{{ $t('Menu', 'القائمة') }}</summary>
                <div class="mobile-menu">
                    <a href="#screens">{{ $t('App', 'التطبيق') }}</a>
                    <a href="#features">{{ $t('Features', 'المميزات') }}</a>
                    <a href="#pricing">{{ $t('Pricing', 'الأسعار') }}</a>
                    <a href="#testimonials">{{ $t('Reviews', 'آراء العملاء') }}</a>
                    <a href="#faq">{{ $t('FAQ', 'الأسئلة الشائعة') }}</a>
                    <a href="{{\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL($isArabic ? 'en' : 'ar', null, [], true) }}">{{ $isArabic ? 'English' : 'العربية' }}</a>
                </div>
            </details>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content">
                <div class="hero-badge">
                    <div class="hero-badge-dot">✦</div>
                    <span>{{ $t('Rated', 'حاصل على تقييم') }} <strong>#1 {{ $t('Productivity SaaS', 'منصة إنتاجية') }}</strong> {{ $t('of 2024', 'لعام 2024') }}</span>
                </div>

                <h1 class="hero-title">
                    {{ $t('Your workflow,', 'سير عملك،') }}<br>
                    <em>{{ $t('finally clear.', 'أصبح واضحًا أخيرًا.') }}</em>
                </h1>

                <p class="hero-sub">
                    {{ $t(
                        "Clearwave unifies your team's projects, data, and communication into one calm, focused surface. Less noise, more done.",
                        'يجمع Clearwave مشاريع فريقك وبياناته وتواصله في مساحة واحدة منظمة وهادئة. فوضى أقل وإنجاز أكثر.'
                    ) }}
                </p>

                <div class="hero-actions">
                    <a href="#pricing" class="btn-primary-lg">
                        {{ $t('Start Free — No Card', 'ابدأ مجانًا — دون بطاقة') }}
                        <span class="btn-arrow">→</span>
                    </a>
                    <a href="#screens" class="btn-outline-lg">
                        <span>▶</span> {{ $t('See it in action', 'شاهد طريقة العمل') }}
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="trust-item">✓ {{ $t('SOC 2 Certified', 'معتمد وفق SOC 2') }}</div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">↗ {{ $t('99.9% Uptime SLA', 'ضمان تشغيل بنسبة 99.9%') }}</div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">♧ {{ $t('50k+ Teams', 'أكثر من 50 ألف فريق') }}</div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-dashboard">
                    <div class="dashboard-bar"><div class="db-dot"></div><div class="db-dot"></div><div class="db-dot"></div></div>
                    <div class="dashboard-body">
                        <div class="db-header">
                            <div class="db-title">{{ $t('Team Performance', 'أداء الفريق') }}</div>
                            <div class="db-tag">{{ $t('Live', 'مباشر') }}</div>
                        </div>
                        <div class="db-chart">
                            <div class="db-bar" style="height:35%"></div>
                            <div class="db-bar" style="height:55%"></div>
                            <div class="db-bar" style="height:42%"></div>
                            <div class="db-bar active" style="height:75%"></div>
                            <div class="db-bar" style="height:60%"></div>
                            <div class="db-bar active" style="height:88%"></div>
                            <div class="db-bar" style="height:70%"></div>
                            <div class="db-bar active" style="height:92%"></div>
                        </div>
                        <div class="db-stats">
                            <div class="db-stat"><div class="db-stat-val">94%</div><div class="db-stat-label">{{ $t('Task Rate', 'معدل إنجاز المهام') }}</div><div class="db-stat-change">+12%</div></div>
                            <div class="db-stat"><div class="db-stat-val">2.4k</div><div class="db-stat-label">{{ $t('Active Users', 'المستخدمون النشطون') }}</div><div class="db-stat-change">+8%</div></div>
                            <div class="db-stat"><div class="db-stat-val">18h</div><div class="db-stat-label">{{ $t('Saved / week', 'ساعات موفرة أسبوعيًا') }}</div><div class="db-stat-change">+24%</div></div>
                        </div>
                    </div>
                </div>
                <div class="hero-float-badge">
                    <div class="float-badge-icon">✦</div>
                    <div class="float-badge-text"><strong>{{ $t('New integration', 'تكامل جديد') }}</strong><span>Slack · {{ $t('just now', 'الآن') }}</span></div>
                </div>
                <div class="hero-float-badge-2"><div class="float-badge-2-val">↑ 34%</div><div class="float-badge-2-label">{{ $t('Output this week', 'الإنتاج هذا الأسبوع') }}</div></div>
            </div>
        </div>
    </div>
</section>

<div class="ticker-section">
    <div class="ticker-label">{{ $t('Trusted by forward-thinking teams at', 'تثق به فرق رائدة مثل') }}</div>
    <div class="ticker-track-wrap">
        <div class="ticker-track">
            <?php foreach (['Nexaflow', 'Meridian', 'Vanta Labs', 'Pulsar HQ', 'Arclight', 'Korova Co.', 'Stratum IO', 'Lumiq'] as $company): ?>
                <div class="ticker-item">{{ $company }}</div><div class="ticker-dot"></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<section class="carousel-section" id="screens">
    <div class="container">
        <div class="carousel-header">
            <div class="section-label">{{ $t('Mobile App', 'تطبيق الهاتف') }}</div>
            <h2 class="section-title">{{ $t('Your workspace,', 'مساحة عملك،') }}<br><em>{{ $t('in your pocket', 'بين يديك') }}</em></h2>
            <p class="section-sub">{{ $t('The Clearwave mobile app brings every dashboard, task, and notification to you on any screen.', 'يضع تطبيق Clearwave لوحات المعلومات والمهام والتنبيهات بين يديك، بتصميم يناسب كل شاشة.') }}</p>
        </div>
    </div>

    <div class="carousel-stage">
        <div class="phone-static-row">
            <?php foreach (range(1, 5) as $number): ?>
                <div class="phone-card">
                    <div class="phone-shell">
                        <div class="phone-screen">
                            <img src="{{ asset(sprintf('images/tm-622-screen-%02d.jpg', $number)) }}"
                                 alt="{{ $t('App screen', 'شاشة التطبيق') }} {{ $number }}"
                                 style="width:100%;height:100%;object-fit:cover;display:block"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features-section" id="features">
    <div class="container">
        <div class="features-header">
            <div class="section-label">{{ $t('Platform Features', 'مميزات المنصة') }}</div>
            <h2 class="section-title">{{ $t('Built for clarity at every scale', 'مصمم لتحقيق الوضوح في كل حجم') }}</h2>
            <p class="section-sub">{{ $t('Every feature is designed to reduce friction and surface what matters.', 'صُممت كل ميزة لتسهيل العمل وإبراز المهم.') }}</p>
        </div>

        <?php foreach ($features as $index => $feature): ?>
            <div class="feature-row {{ $index % 2 === 1 ? 'reverse' : '' }}">
                <div class="feature-content">
                    <div class="feature-number">0{{ $index + 1 }} — {{ $t($feature['title'][0], $feature['title'][1]) }}</div>
                    <h3 class="feature-title">{{ $t($feature['heading'][0], $feature['heading'][1]) }}</h3>
                    <p class="feature-desc">{{ $t($feature['description'][0], $feature['description'][1]) }}</p>
                    <div class="feature-checklist">
                        <?php foreach ($feature['items'] as $item): ?>
                            <div class="feature-check"><div class="check-icon">✓</div><span>{{ $t($item[0], $item[1]) }}</span></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="feature-visual">
                    <div class="feature-visual-inner">
                        <div class="fv-card">
                            <div class="fv-card-label">{{ $t('Recent Activity', 'النشاط الأخير') }}</div>
                            <div class="fv-list" style="margin-top:8px">
                                <div class="fv-list-item"><span class="fv-list-name">{{ $t('Q3 Report synced', 'تمت مزامنة تقرير الربع الثالث') }}</span><span class="fv-pill green">{{ $t('Done', 'مكتمل') }}</span></div>
                                <div class="fv-list-item"><span class="fv-list-name">{{ $t('Team review pending', 'مراجعة الفريق قيد الانتظار') }}</span><span class="fv-pill blue">{{ $t('Active', 'نشط') }}</span></div>
                                <div class="fv-list-item"><span class="fv-list-name">{{ $t('Analytics export', 'تصدير التحليلات') }}</span><span class="fv-pill dim">{{ $t('Queued', 'في قائمة الانتظار') }}</span></div>
                            </div>
                        </div>
                        <div class="fv-row">
                            <div class="fv-card"><div class="fv-card-label">{{ $t('Monthly Revenue', 'الإيرادات الشهرية') }}</div><div class="fv-card-val">$84.2k</div></div>
                            <div class="fv-card"><div class="fv-card-label">{{ $t('Active Users', 'المستخدمون النشطون') }}</div><div class="fv-card-val">12,481</div></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-rule"></div><div class="stat-value">50k+</div><div class="stat-label">{{ $t('Teams Worldwide', 'فرق حول العالم') }}</div><div class="stat-sublabel">{{ $t('Across 80+ countries', 'في أكثر من 80 دولة') }}</div></div>
            <div class="stat-card"><div class="stat-rule"></div><div class="stat-value">34%</div><div class="stat-label">{{ $t('Avg. Productivity Gain', 'متوسط زيادة الإنتاجية') }}</div><div class="stat-sublabel">{{ $t('Measured in first 30 days', 'خلال أول 30 يومًا') }}</div></div>
            <div class="stat-card"><div class="stat-rule"></div><div class="stat-value">99.9%</div><div class="stat-label">{{ $t('Uptime SLA', 'ضمان وقت التشغيل') }}</div><div class="stat-sublabel">{{ $t('Guaranteed and monitored', 'مضمون وتحت المراقبة') }}</div></div>
            <div class="stat-card"><div class="stat-rule"></div><div class="stat-value">18h</div><div class="stat-label">{{ $t('Saved Per Team Weekly', 'ساعات موفرة أسبوعيًا لكل فريق') }}</div><div class="stat-sublabel">{{ $t('On average across all plans', 'بالمتوسط في كل الباقات') }}</div></div>
        </div>
    </div>
</section>

<section class="pricing-section" id="pricing">
    <div class="container">
        <?php $isAnnual = $billing === 'annual'; ?>

        <div class="pricing-header">
            <div class="section-label">{{ $t('Pricing', 'الأسعار') }}</div>
            <h2 class="section-title">{{ $t('Simple, transparent pricing', 'أسعار بسيطة وواضحة') }}</h2>
            <p class="section-sub">{{ $t('No hidden fees. Cancel anytime.', 'بدون رسوم مخفية. ألغِ في أي وقت.') }}</p>
        </div>

        <div class="pricing-toggle">
            <span class="toggle-label {{ !$isAnnual ? 'active' : '' }}">{{ $t('Monthly', 'شهري') }}</span>
            <a class="toggle-switch server-toggle {{ $isAnnual ? 'annual' : '' }}"
               href="{{ route('billing.switch', $isAnnual ? 'monthly' : 'annual') }}#pricing"
               role="switch"
               aria-checked="{{ $isAnnual ? 'true' : 'false' }}"
               aria-label="{{ $t('Change billing period', 'تغيير مدة الفوترة') }}"></a>
            <span class="toggle-label {{ $isAnnual ? 'active' : '' }}">{{ $t('Annual', 'سنوي') }}</span>
            <div class="toggle-badge">{{ $t('Save 35%', 'وفّر 35%') }}</div>
        </div>

        <div class="pricing-grid">
            <?php foreach ($plans as $plan): ?>
                <?php
                    $price = $isAnnual ? $plan->annual_price : $plan->monthly_price;
                    $planName = $isArabic ? $plan->name_ar : $plan->name_en;
                    $planDescription = $isArabic ? $plan->description_ar : $plan->description_en;
                    $planFeatures = $isArabic ? $plan->features_ar : $plan->features_en;
                ?>

                <div class="pricing-card{{ $plan->featured ? ' featured' : '' }}">
                    <?php if ($plan->featured): ?>
                        <div class="pricing-badge">{{ $t('Most Popular', 'الأكثر شيوعًا') }}</div>
                    <?php endif; ?>

                    <div class="pricing-tier">{{ $planName }}</div>
                    <div class="pricing-price">
                        <span class="price-currency">$</span>
                        <span class="price-amount">{{ number_format($price, 0) }}</span>
                        <span class="price-period">{{ $t('/ month', 'شهريًا') }}</span>
                    </div>

                    <?php if ($isAnnual): ?>
                        <div class="price-annual-note">
                            {{ $t('Billed annually: $', 'الإجمالي السنوي: $') }}{{ number_format($plan->annual_total, 0) }}
                        </div>
                    <?php else: ?>
                        <div class="price-annual-note">&nbsp;</div>
                    <?php endif; ?>

                    <p class="pricing-desc">{{ $planDescription }}</p>
                    <div class="pricing-divider"></div>

                    <div class="pricing-features">
                        <?php foreach ($planFeatures as $feature): ?>
                            <div class="pricing-feature"><div class="pricing-check">✓</div><span>{{ $feature }}</span></div>
                        <?php endforeach; ?>
                    </div>

                    <a href="#pricing" class="pricing-cta">
                        {{ $plan->slug === 'ent' ? $t('Contact Sales', 'تواصل مع المبيعات') : $t('Start Free Trial', 'ابدأ التجربة المجانية') }}
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="testimonials-section" id="testimonials">
    <div class="container">
        <div class="testimonials-header">
            <div class="section-label">{{ $t('Customer Stories', 'آراء العملاء') }}</div>
            <h2 class="section-title">{{ $t('Teams that love Clearwave', 'فرق تحب Clearwave') }}</h2>
            <p class="section-sub">{{ $t("Here's what teams say after using Clearwave.", 'إليك تجارب فرق استخدمت Clearwave.') }}</p>
        </div>

        <div class="testimonials-grid">
            <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="testimonial-card {{ $index === 0 ? 'tall' : '' }}">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-quote">“{{ $t($testimonial['quote'][0], $testimonial['quote'][1]) }}”</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">{{ $testimonial['initials'] }}</div>
                        <div>
                            <div class="author-name">{{ $testimonial['name'] }}</div>
                            <div class="author-role">{{ $t($testimonial['role'][0], $testimonial['role'][1]) }}</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="integrations-section" id="integrations">
    <div class="container">
        <div class="integrations-header">
            <div class="section-label">{{ $t('Integrations', 'التكاملات') }}</div>
            <h2 class="section-title">{{ $t('Connects with your existing stack', 'يتصل بالأدوات التي تستخدمها') }}</h2>
            <p class="section-sub">{{ $t('Connect the tools your team already uses.', 'اربط الأدوات التي يستخدمها فريقك.') }}</p>
        </div>
        <div class="integrations-grid">
            <?php foreach ($integrations as $integration): ?>
                <div class="integration-tile"><div class="integration-name">{{ $integration }}</div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="faq-section" id="faq">
    <div class="container">
        <div class="faq-inner">
            <div class="faq-sidebar">
                <div class="section-label">{{ $t('FAQ', 'الأسئلة الشائعة') }}</div>
                <h2 class="section-title">{{ $t('Questions, answered', 'أسئلة وإجابات') }}</h2>
                <p class="section-sub">{{ $t('Contact our team at hello@clearwave.io.', 'تواصل مع فريقنا عبر hello@clearwave.io.') }}</p>
            </div>

            <div class="faq-list">
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq-item">
                        <summary class="faq-question">
                            {{ $t($faq['question'][0], $faq['question'][1]) }}
                            <span class="faq-icon">+</span>
                        </summary>
                        <div class="faq-answer"><div class="faq-answer-inner">{{ $t($faq['answer'][0], $faq['answer'][1]) }}</div></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-content">
                <div class="cta-label">✦ {{ $t('Get Started Today', 'ابدأ اليوم') }}</div>
                <h2 class="cta-title">{{ $t('Ready for a clearer workflow?', 'هل أنت مستعد لسير عمل أكثر وضوحًا؟') }}</h2>
                <p class="cta-sub">{{ $t('Join teams who replaced chaos with clarity.', 'انضم إلى فرق اختارت الوضوح بدل الفوضى.') }}</p>
            </div>
            <div class="cta-actions">
                <a href="#pricing" class="btn-cta-primary">{{ $t('Start Free Trial', 'ابدأ التجربة المجانية') }} <span>→</span></a>
                <a href="mailto:hello@clearwave.io" class="btn-cta-ghost">{{ $t('Schedule a demo', 'احجز عرضًا تجريبيًا') }}</a>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="nav-logo">clear<span style="color:var(--accent-light)">wave</span></a>
                <p class="footer-brand-desc">{{ $t('The calm, powerful workspace for teams that want to focus on work.', 'مساحة عمل هادئة وقوية للفرق التي تريد التركيز على العمل.') }}</p>
                <div class="footer-socials">
                    <a href="#" class="social-btn" aria-label="X">X</a>
                    <a href="#" class="social-btn" aria-label="LinkedIn">in</a>
                    <a href="#" class="social-btn" aria-label="YouTube">▶</a>
                </div>
            </div>

            <div>
                <div class="footer-col-label">{{ $t('Product', 'المنتج') }}</div>
                <div class="footer-links">
                    <a href="#features">{{ $t('Features', 'المميزات') }}</a>
                    <a href="#screens">{{ $t('Mobile App', 'تطبيق الهاتف') }}</a>
                    <a href="#pricing">{{ $t('Pricing', 'الأسعار') }}</a>
                    <a href="#integrations">{{ $t('Integrations', 'التكاملات') }}</a>
                </div>
            </div>

            <div>
                <div class="footer-col-label">{{ $t('Company', 'الشركة') }}</div>
                <div class="footer-links">
                    <a href="#">{{ $t('About', 'من نحن') }}</a>
                    <a href="#">{{ $t('Careers', 'الوظائف') }}</a>
                    <a href="#">{{ $t('Status', 'حالة الخدمة') }}</a>
                </div>
            </div>

            <div>
                <div class="footer-col-label">{{ $t('Support', 'الدعم') }}</div>
                <div class="footer-links">
                    <a href="#faq">{{ $t('Help Center', 'مركز المساعدة') }}</a>
                    <a href="#faq">{{ $t('Documentation', 'التوثيق') }}</a>
                    <a href="mailto:hello@clearwave.io">{{ $t('Contact', 'تواصل معنا') }}</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-copy">© 2026 Clearwave. Design by <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></div>
            <div class="footer-legal">
                <a href="#">{{ $t('Privacy Policy', 'سياسة الخصوصية') }}</a>
                <a href="#">{{ $t('Terms of Service', 'شروط الخدمة') }}</a>
                <a href="#">{{ $t('Cookie Policy', 'سياسة ملفات الارتباط') }}</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>