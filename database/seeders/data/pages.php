<?php

/*
 * Seed data: pages.
 *
 * @author abdullah
 */
// The home page and "about" page are ordinary builder pages, fully editable from the dashboard.
$media = 'https://amanusuniversity.com/wp-content/uploads/';
// English twins: every Arabic text below that appears in english.php's "pages" dictionary gets a
// matching "<prop>_en" value. List props ("a | b | c") are translated cell by cell.
$dictionary = (require __DIR__.'/english.php')['pages'];
$translate = function (string $text) use ($dictionary): string {
    if (isset($dictionary[$text])) {
        return $dictionary[$text];
    }
    $lines = array_map(fn (string $line) => implode(' | ', array_map(fn (string $cell) => $dictionary[trim($cell)] ?? trim($cell), explode('|', $line))), preg_split('/\R/u', $text));

    return implode("\n", $lines);
};
$w = function (string $type, array $props) use ($translate, $dictionary) {
    foreach ($props as $name => $value) {
        $isText = is_string($value) && (isset($dictionary[$value]) || str_contains($value, '|') || str_contains($value, "\n"));
        if ($isText && ($english = $translate($value)) !== $value) {
            $props[$name.'_en'] = $english;
        }
    }

    return ['type' => $type, 'props' => $props];
};
$s = fn (array $columns, array $settings = []) => ['settings' => $settings, 'columns' => $columns];

$about = '<p>أنشئت جامعة الأمانوس عام 2023 في مدينة عفرين، وهي جامعة مرخّصة تعمل بالتعاون مع جامعة ميديبول أنقرة في تركيا لتبادل الخبرات والأكاديميين واعتماد الشهادات بعد اجتياز امتحان الكوريكيلوم واللغة التركية، مع إمكانية متابعة الدراسة في ميديبول.</p>'
    .'<p>تضم الجامعة كليات التمريض والقبالة والعلوم الصحية (4 سنوات)، إضافة إلى معاهد طبية (سنتان).</p>'
    .'<p>ويعد مشفى الأمانوس في عفرين مشفى جامعياً ومركزاً للتدريب السريري، إلى جانب التعاون مع مشافٍ في إعزاز وعفرين لتأمين تدريب سريري مكثف يبدأ من السنة الأولى. يتلقى الطلاب تعليمهم بنظام الفصلين، ويحظى الخريجون بأولوية التوظيف في المراكز الطبية لمنظمة الأطباء المستقلين.</p>';

return [
    [
        'title' => 'الصفحة الرئيسية', 'slug' => 'home', 'is_home' => true,
        // Section order follows a university landing page: hero, quick links, about,
        // figures, academics, programmes, campus life, study system, staff, news, contact.
        'blocks' => [
            $s([[$w('hero', [
                'chip' => 'جامعة الأمانوس – عفرين',
                'title' => 'معاً نحو التميز والنجاح',
                'subtitle' => 'كليات ومعاهد صحية، وتدريب سريري يبدأ من السنة الأولى في مشفى الأمانوس الجامعي.',
                'primary_label' => 'استعرض الأفرع الدراسية', 'primary_url' => '/programs',
                'secondary_label' => 'بوابة الطالب', 'secondary_url' => '/login',
                'image' => $media.'2024/12/s1.jpg',
                'badge_number' => '2023', 'badge_label' => 'سنة التأسيس',
            ])]], ['padding' => 0, 'width' => 'full', 'background' => '#0b0e12']),
            $s([[$w('quick_links', ['items' => "التقويم الجامعي | مواعيد الفصلين والامتحانات | /calendar\nالجداول الدراسية | برنامج المحاضرات لكل فصل | /schedules\nالخطط الدرسية | مقررات كل كلية ومعهد | /plans\nأخبار الجامعة | إعلانات ومفاضلة ومحاضرات | /news"])]], ['padding' => 0]),
            $s([[$w('about', [
                'title' => 'جامعة مرخّصة وتعاون مع ميديبول أنقرة',
                'text' => 'أنشئت جامعة الأمانوس عام 2023 في مدينة عفرين، وتعمل بالتعاون مع جامعة ميديبول أنقرة في تركيا لتبادل الخبرات والأكاديميين واعتماد الشهادات.',
                'mission' => 'تعليم علمي وعملي حديث، وكادر مؤهل، ومخابر تدريبية، وخدمة للبحث العلمي والمجتمع.',
                'vision' => 'أن تكون الجامعة من المؤسسات الرائدة في سوريا في الكليات والمعاهد الطبية.',
                'image' => $media.'2024/12/s2.jpg',
                'badge_number' => '8', 'badge_label' => 'كليات ومعاهد',
                'button_label' => 'تعرّف على الجامعة', 'button_url' => '/p/about',
            ])]], ['padding' => 88]),
            $s([[$w('stats', ['items' => "4 | كليات\n4 | معاهد طبية\n22 | عضو كادر تدريسي\n70% | الحد الأدنى للحضور"])]], ['background' => '#264264', 'text_color' => '#ffffff', 'padding' => 48]),
            $s([[$w('academics', [
                'title' => 'الدراسة في الجامعة',
                'subtitle' => 'اختر الكلية أو المعهد، وتصفّح مقرراته وكادره التدريسي.',
                'services_title' => 'الخدمات الطلابية',
                'services' => "الخطط الدرسية | /plans\nالجداول الدراسية | /schedules\nالتقويم الجامعي | /calendar\nبوابة الطالب | /login",
            ])]], ['background' => '#0b0e12', 'text_color' => '#ffffff', 'padding' => 80]),
            $s([[$w('programs', ['title' => 'اختر طريقك في المهن الصحية'])]], ['padding' => 80]),
            $s([[$w('tiles', [
                'title' => 'الحياة الجامعية والتدريب',
                'subtitle' => 'محاضرات ومخابر وتدريب سريري مكثف من السنة الأولى.',
                'items' => "محاضرات علمية | فيزيولوجيا القلب لطلاب السنة الأولى | {$media}2025/09/%D9%85%D8%AD%D8%A7%D8%B6%D8%B1%D8%A9-%D9%81%D8%B2%D9%8A%D9%88%D9%84%D9%88%D8%AC%D9%8A%D8%A7-004.jpg | /news\nاللغة الإنكليزية | ساعات إضافية لتهيئة الطلاب | {$media}2025/09/%D9%85%D8%AD%D8%A7%D8%B6%D8%B1%D8%A9-%D9%84%D8%BA%D8%A9-%D8%A5%D9%86%D9%83%D9%84%D9%8A%D8%B2%D9%8A%D8%A9-004.jpg | /news\nالامتحانات | جولة رئيس الجامعة في الفصل الأول | {$media}slider8/777.png | /news",
            ])]], ['background' => '#ffffff', 'padding' => 80]),
            $s([[$w('cards', ['items' => "فصلان في العام | 14 أسبوعاً لكل فصل، منها أسبوعان للامتحان العملي | /programs\nتوزيع العلامات | 40 للعملي و60 للنظري | /programs\nحد النجاح | 60 من 100 في كل مقرر | /programs\nالحضور | لا يقل عن 70% من المحاضرات | /programs"])]], ['padding' => 80]),
            $s([[$w('faculty', ['title' => 'الكادر التدريسي', 'count' => 8])]], ['background' => '#ffffff', 'padding' => 80]),
            $s([[$w('posts', ['title' => 'آخر الأخبار والإعلانات', 'count' => 4])]], ['padding' => 80]),
            $s([[$w('cta', [
                'title' => 'ابدأ رحلتك الجامعية معنا',
                'text' => 'تواصل مع إدارة الجامعة لمعرفة شروط القبول والمفاضلة وموعد التسجيل.',
                'button_label' => 'اطلع على آخر الإعلانات', 'button_url' => '/news',
                'image' => $media.'2024/12/s1.jpg',
            ])]], ['padding' => 0, 'width' => 'full']),
        ],
    ],
    [
        'title' => 'عن الجامعة', 'slug' => 'about', 'is_home' => false,
        'blocks' => [
            $s([[$w('heading', ['text' => 'عن الجامعة', 'level' => 'h1', 'size' => 44]), $w('text', ['html' => $about, 'html_en' => (require __DIR__.'/english.php')['about_html']])]]),
            $s([
                [$w('heading', ['text' => 'الرؤية', 'size' => 28]), $w('text', ['html' => '<p>أن تكون الجامعة من المؤسسات الرائدة في سوريا في الكليات والمعاهد الطبية.</p>'])],
                [$w('heading', ['text' => 'الرسالة', 'size' => 28]), $w('text', ['html' => '<p>تعليم علمي وعملي حديث، وكادر مؤهل، ومخابر تدريبية، وخدمة للبحث العلمي والمجتمع.</p>'])],
            ], ['background' => '#ffffff']),
            $s([[$w('accordion', ['items' => "ما مدة الدراسة؟ | أربع سنوات في الكليات وسنتان في المعاهد.\nما نظام الفصل الدراسي؟ | 14 أسبوعاً: 12 أسبوع تدريس وأسبوعان للامتحان العملي، يليها الامتحان النظري النهائي.\nما حد النجاح؟ | 60 من 100، مقسمة إلى 40 للعملي و60 للنظري، مع حضور لا يقل عن 70%."]), $w('contact', [])]]),
        ],
    ],
];
