<?php

/*
 * Tech catalog. Videos are embedded from YouTube (not hosted on Mantiq).
 * Notes and quizzes are original Mantiq material, in Arabic and English.
 * Quiz item: [question_en, question_ar, [options_en], [options_ar], correct_index, explanation_en, explanation_ar]
 */

$yt = fn (string $id) => 'https://www.youtube.com/watch?v=' . $id;
$pl = fn (string $id) => 'https://www.youtube.com/playlist?list=' . $id;

return [

    [
        'key' => 'python', 'track' => 'tech', 'category' => 'Programming', 'level' => 'beginner', 'featured' => true,
        'title' => 'Python for Beginners', 'title_ar' => 'بايثون للمبتدئين',
        'description' => 'Start programming with Python, one of the world\'s most popular languages. Learn variables, data types, conditions, loops and functions through guided videos, notes and quizzes.',
        'description_ar' => 'ابدأ رحلتك في البرمجة مع بايثون، إحدى أشهر لغات العالم. تعلّم المتغيرات وأنواع البيانات والشروط والحلقات والدوال عبر فيديوهات وملاحظات واختبارات قصيرة.',
        'cover' => 'rfscVS0vtbw',
        'lessons' => [
            [
                'title' => 'Python full course for beginners', 'title_ar' => 'دورة بايثون الكاملة للمبتدئين',
                'video' => $yt('rfscVS0vtbw'), 'min' => 270, 'preview' => true,
                'description' => 'A complete walkthrough from installing Python to writing your first programs.',
                'description_ar' => 'شرح متكامل من تثبيت بايثون حتى كتابة أولى برامجك.',
                'notes' => "## Key ideas\n\n- A **variable** is a name that points to a value: `age = 20`.\n- Common types: `int`, `float`, `str`, `bool`, `list`, `dict`.\n- Use `if / elif / else` for decisions and `for` / `while` for repetition.\n\n> Tip: type every example yourself instead of copying it.",
                'notes_ar' => "## الأفكار الأساسية\n\n- **المتغير** اسم يشير إلى قيمة: `age = 20`.\n- أنواع شائعة: `int` و`float` و`str` و`bool` و`list` و`dict`.\n- نستخدم `if / elif / else` للقرارات و`for` و`while` للتكرار.\n\n> نصيحة: اكتب كل مثال بنفسك بدل نسخه.",
                'quiz' => [
                    ['Which line creates a variable in Python?', 'أي سطر ينشئ متغيرًا في بايثون؟', ['age = 20', 'int age = 20;', 'var age := 20', 'let age 20'], ['age = 20', 'int age = 20;', 'var age := 20', 'let age 20'], 0, 'Python needs no type keyword: just name = value.', 'بايثون لا تحتاج كلمة لتحديد النوع: الاسم = القيمة فقط.'],
                    ['Which data type stores True or False?', 'أي نوع بيانات يخزّن True أو False؟', ['str', 'bool', 'float', 'list'], ['str', 'bool', 'float', 'list'], 1, 'bool holds Boolean values.', 'النوع bool يخزّن القيم المنطقية.'],
                ],
            ],
            [
                'title' => 'Python tutorial: go deeper', 'title_ar' => 'بايثون: تعمّق أكثر',
                'video' => $yt('_uQrJ0TkZlc'), 'min' => 372, 'preview' => false,
                'description' => 'A second, deeper pass with more practice on functions and data structures.',
                'description_ar' => 'جولة ثانية أعمق مع تدريب أكثر على الدوال وهياكل البيانات.',
                'notes' => "## Functions\n\n- Define with `def name(args):` and return a value with `return`.\n- A good function does **one** thing and has a clear name.\n- Lists are ordered and changeable; dictionaries map keys to values.",
                'notes_ar' => "## الدوال\n\n- نعرّف الدالة بـ `def name(args):` ونُرجع قيمة بـ `return`.\n- الدالة الجيدة تؤدي **مهمة واحدة** ولها اسم واضح.\n- القوائم مرتّبة وقابلة للتعديل، والقواميس تربط المفاتيح بالقيم.",
                'quiz' => [
                    ['Which keyword defines a function?', 'أي كلمة تُعرّف دالة؟', ['func', 'def', 'function', 'define'], ['func', 'def', 'function', 'define'], 1, 'Functions start with def.', 'تبدأ الدوال بالكلمة def.'],
                    ['A dictionary stores…', 'القاموس (dictionary) يخزّن…', ['Only numbers', 'Key–value pairs', 'Only text', 'Nothing'], ['أرقامًا فقط', 'أزواج مفتاح–قيمة', 'نصوصًا فقط', 'لا شيء'], 1, 'Each key maps to a value.', 'كل مفتاح يشير إلى قيمة.'],
                ],
            ],
        ],
    ],

    [
        'key' => 'javascript', 'track' => 'tech', 'category' => 'Web Development', 'level' => 'beginner', 'featured' => true,
        'title' => 'JavaScript Essentials', 'title_ar' => 'أساسيات JavaScript',
        'description' => 'Make web pages interactive. Learn the language of the browser: variables, functions, arrays, objects and the DOM — in English and Arabic.',
        'description_ar' => 'اجعل صفحات الويب تفاعلية. تعلّم لغة المتصفح: المتغيرات والدوال والمصفوفات والكائنات وDOM — بشروحات بالعربية والإنجليزية.',
        'cover' => 'jS4aFq5-91M',
        'lessons' => [
            [
                'title' => 'JavaScript programming — full course', 'title_ar' => 'JavaScript — الدورة الكاملة',
                'video' => $yt('jS4aFq5-91M'), 'min' => 200, 'preview' => true,
                'description' => 'Everything you need to start: syntax, functions, objects and more.',
                'description_ar' => 'كل ما تحتاجه للبدء: الصياغة والدوال والكائنات وغيرها.',
                'notes' => "## Remember\n\n- Prefer `const`, use `let` when a value changes, avoid `var`.\n- Functions can be stored in variables and passed around.\n- `===` compares value **and** type; prefer it over `==`.",
                'notes_ar' => "## تذكّر\n\n- فضّل `const`، واستخدم `let` عند تغيّر القيمة، وتجنّب `var`.\n- يمكن تخزين الدوال في متغيرات وتمريرها.\n- `===` يقارن القيمة **والنوع** ويُفضّل على `==`.",
                'quiz' => [
                    ['Which keyword declares a constant?', 'أي كلمة تعلن عن ثابت؟', ['const', 'let', 'var', 'static'], ['const', 'let', 'var', 'static'], 0, 'const cannot be reassigned.', 'لا يمكن إعادة إسناد const.'],
                    ['What does === compare?', 'ماذا يقارن ===؟', ['Value only', 'Type only', 'Value and type', 'Nothing'], ['القيمة فقط', 'النوع فقط', 'القيمة والنوع', 'لا شيء'], 2, 'Strict equality checks both.', 'المساواة الصارمة تفحص الاثنين.'],
                ],
            ],
            [
                'title' => 'JavaScript tutorial in under an hour', 'title_ar' => 'JavaScript في أقل من ساعة',
                'video' => $yt('W6NZfCO5SIk'), 'min' => 48, 'preview' => false,
                'description' => 'A fast, practical overview to review what you learned.', 'description_ar' => 'نظرة سريعة وعملية لمراجعة ما تعلّمته.',
                'notes' => "## The DOM\n\n- The browser turns HTML into a tree you can read and change with JavaScript.\n- `document.querySelector()` finds an element; `addEventListener()` reacts to clicks.",
                'notes_ar' => "## نموذج DOM\n\n- يحوّل المتصفح HTML إلى شجرة يمكنك قراءتها وتعديلها بـ JavaScript.\n- `document.querySelector()` يجد عنصرًا، و`addEventListener()` يستجيب للنقرات.",
                'quiz' => [
                    ['What does the DOM represent?', 'ماذا يمثّل DOM؟', ['The page as a tree of elements', 'A database', 'A CSS file', 'A server'], ['الصفحة كشجرة من العناصر', 'قاعدة بيانات', 'ملف CSS', 'خادم'], 0, 'DOM = Document Object Model.', 'DOM هو نموذج كائنات المستند.'],
                ],
            ],
            [
                'title' => 'Arabic: JavaScript from zero (Elzero Web School)', 'title_ar' => 'بالعربية: JavaScript من الصفر (Elzero Web School)',
                'video' => $pl('PLDoPjvoNmBAx3kiplQR_oeDqLDBUDYwVv'), 'min' => 0, 'preview' => false,
                'description' => 'A full Arabic playlist for learners who prefer Arabic explanations.', 'description_ar' => 'قائمة تشغيل عربية كاملة لمن يفضّل الشرح بالعربية.',
                'notes' => "Use the playlist to follow the lessons in order. Practice each lesson in your own editor.",
                'notes_ar' => "تابع قائمة التشغيل بالترتيب، وطبّق كل درس في محررك الخاص.",
                'quiz' => [],
            ],
        ],
    ],

    [
        'key' => 'htmlcss', 'track' => 'tech', 'category' => 'Web Development', 'level' => 'beginner', 'featured' => true,
        'title' => 'HTML & CSS: Build Your First Website', 'title_ar' => 'HTML وCSS: ابنِ موقعك الأول',
        'description' => 'Learn the two building blocks of every website. Structure pages with HTML and style them with CSS, with Arabic and English video tracks.',
        'description_ar' => 'تعلّم اللبنتين الأساسيتين لأي موقع: هيكلة الصفحات بـ HTML وتنسيقها بـ CSS، مع مسارات فيديو بالعربية والإنجليزية.',
        'cover' => 'qz0aGYrrlhU',
        'lessons' => [
            [
                'title' => 'HTML crash course', 'title_ar' => 'HTML في دورة مكثفة',
                'video' => $yt('qz0aGYrrlhU'), 'min' => 60, 'preview' => true,
                'description' => 'Learn tags, headings, links, images and lists.', 'description_ar' => 'تعلّم الوسوم والعناوين والروابط والصور والقوائم.',
                'notes' => "## HTML in 4 lines\n\n- `<h1>`…`<h6>` are headings; `<p>` is a paragraph.\n- `<a href=\"…\">` makes a link; `<img src=\"…\" alt=\"…\">` shows an image.\n- Always write a meaningful `alt` text: it helps accessibility and SEO.",
                'notes_ar' => "## HTML في أربعة أسطر\n\n- `<h1>`…`<h6>` عناوين، و`<p>` فقرة.\n- `<a href=\"…\">` رابط، و`<img src=\"…\" alt=\"…\">` صورة.\n- اكتب دائمًا نصًا بديلًا `alt` مفيدًا: يخدم إمكانية الوصول ومحركات البحث.",
                'quiz' => [
                    ['Which tag creates a link?', 'أي وسم ينشئ رابطًا؟', ['<a>', '<link>', '<href>', '<url>'], ['<a>', '<link>', '<href>', '<url>'], 0, 'The anchor tag <a> with an href attribute.', 'وسم الرابط <a> مع الخاصية href.'],
                    ['Why add alt text to images?', 'لماذا نضيف نصًا بديلًا للصور؟', ['Accessibility and SEO', 'Make images bigger', 'Speed up the server', 'It is required by CSS'], ['لإمكانية الوصول ومحركات البحث', 'لتكبير الصور', 'لتسريع الخادم', 'لأن CSS تشترطه'], 0, 'Screen readers and search engines use it.', 'تعتمد عليه قارئات الشاشة ومحركات البحث.'],
                ],
            ],
            [
                'title' => 'Arabic: HTML from zero (Elzero Web School)', 'title_ar' => 'بالعربية: HTML من الصفر (Elzero Web School)',
                'video' => $pl('PLDoPjvoNmBAw_t_XWUFbBX-c9MafPk9ji'), 'min' => 0, 'preview' => false,
                'description' => 'Full Arabic HTML playlist.', 'description_ar' => 'قائمة تشغيل عربية كاملة لـ HTML.',
                'notes' => "Follow the playlist in order and build the small examples as you watch.", 'notes_ar' => "تابع القائمة بالترتيب وابنِ الأمثلة الصغيرة أثناء المشاهدة.", 'quiz' => [],
            ],
            [
                'title' => 'CSS tutorial: zero to hero', 'title_ar' => 'CSS من الصفر إلى الاحتراف',
                'video' => $yt('OXGznpKZ_sA'), 'min' => 360, 'preview' => false,
                'description' => 'Colors, the box model, flexbox, grid and responsive design.', 'description_ar' => 'الألوان ونموذج الصندوق وflexbox وgrid والتصميم المتجاوب.',
                'notes' => "## Layout essentials\n\n- Every element is a **box**: content, padding, border, margin.\n- `display: flex` lines items up in a row or column.\n- Use media queries to adapt the layout for phones.",
                'notes_ar' => "## أساسيات التخطيط\n\n- كل عنصر **صندوق**: محتوى ثم حشوة ثم حد ثم هامش.\n- `display: flex` يرتّب العناصر في صف أو عمود.\n- استخدم media queries لتكييف التصميم مع الهواتف.",
                'quiz' => [
                    ['Which property aligns items with Flexbox?', 'أي خاصية ترتّب العناصر باستخدام Flexbox؟', ['display: flex', 'display: table', 'float: none', 'position: fixed'], ['display: flex', 'display: table', 'float: none', 'position: fixed'], 0, 'display:flex enables the flex layout.', 'display:flex يفعّل تخطيط flex.'],
                ],
            ],
            [
                'title' => 'Arabic: CSS from zero (Elzero Web School)', 'title_ar' => 'بالعربية: CSS من الصفر (Elzero Web School)',
                'video' => $pl('PLDoPjvoNmBAzjsz06gkzlSrlev53MGotH'), 'min' => 0, 'preview' => false,
                'description' => 'Full Arabic CSS playlist.', 'description_ar' => 'قائمة تشغيل عربية كاملة لـ CSS.',
                'notes' => "Practice each lesson by restyling a page of your own.", 'notes_ar' => "طبّق كل درس بإعادة تنسيق صفحة من تصميمك.", 'quiz' => [],
            ],
        ],
    ],

    [
        'key' => 'git', 'track' => 'tech', 'category' => 'Software Engineering', 'level' => 'beginner', 'featured' => false,
        'title' => 'Git & GitHub Crash Course', 'title_ar' => 'مدخل سريع إلى Git وGitHub',
        'description' => 'Track your code history, work with branches and collaborate on GitHub like a professional developer.',
        'description_ar' => 'تتبّع تاريخ شيفرتك، واعمل مع الفروع، وتعاون على GitHub كمطوّر محترف.',
        'cover' => 'RGOj5yH7evk',
        'lessons' => [
            [
                'title' => 'Git and GitHub for beginners', 'title_ar' => 'Git وGitHub للمبتدئين',
                'video' => $yt('RGOj5yH7evk'), 'min' => 68, 'preview' => true,
                'description' => 'Repositories, commits, branches, pull requests.', 'description_ar' => 'المستودعات والـ commits والفروع وطلبات الدمج.',
                'notes' => "## Core commands\n\n- `git init` starts a repository; `git add .` stages changes; `git commit -m \"msg\"` saves a snapshot.\n- Create a branch per task: `git switch -c feature-x`.\n- Open a **Pull Request** to get your work reviewed and merged.",
                'notes_ar' => "## الأوامر الأساسية\n\n- `git init` يبدأ مستودعًا، و`git add .` يجهّز التغييرات، و`git commit -m \"msg\"` يحفظ لقطة.\n- أنشئ فرعًا لكل مهمة: `git switch -c feature-x`.\n- افتح **Pull Request** لمراجعة عملك ودمجه.",
                'quiz' => [
                    ['Which command saves a snapshot?', 'أي أمر يحفظ لقطة من المشروع؟', ['git commit', 'git status', 'git clone', 'git init'], ['git commit', 'git status', 'git clone', 'git init'], 0, 'commit records the staged changes.', 'commit يسجّل التغييرات المجهّزة.'],
                    ['What is a Pull Request for?', 'ما فائدة Pull Request؟', ['Requesting review and merge', 'Deleting a repo', 'Installing Git', 'Renaming files'], ['طلب مراجعة ودمج', 'حذف مستودع', 'تثبيت Git', 'إعادة تسمية الملفات'], 0, 'It proposes merging your branch.', 'يقترح دمج فرعك في الفرع الرئيسي.'],
                ],
            ],
        ],
    ],

    [
        'key' => 'sql', 'track' => 'tech', 'category' => 'Database Management', 'level' => 'beginner', 'featured' => false,
        'title' => 'SQL & Databases', 'title_ar' => 'قواعد البيانات وSQL',
        'description' => 'Learn to design relational databases and query them with SQL: SELECT, JOIN, GROUP BY and more.',
        'description_ar' => 'تعلّم تصميم قواعد البيانات العلائقية واستعلامها بـ SQL: SELECT وJOIN وGROUP BY وغيرها.',
        'cover' => 'HXV3zeQKqGY',
        'lessons' => [
            [
                'title' => 'SQL full database course', 'title_ar' => 'دورة SQL وقواعد البيانات الكاملة',
                'video' => $yt('HXV3zeQKqGY'), 'min' => 250, 'preview' => true,
                'description' => 'From tables and keys to complex queries.', 'description_ar' => 'من الجداول والمفاتيح إلى الاستعلامات المعقدة.',
                'notes' => "## Query anatomy\n\n```sql\nSELECT name, COUNT(*) AS total\nFROM orders\nWHERE status = 'paid'\nGROUP BY name;\n```\n\n- A **primary key** uniquely identifies each row.\n- `JOIN` combines rows from related tables.",
                'notes_ar' => "## تشريح الاستعلام\n\n```sql\nSELECT name, COUNT(*) AS total\nFROM orders\nWHERE status = 'paid'\nGROUP BY name;\n```\n\n- **المفتاح الأساسي** يعرّف كل صف بشكل فريد.\n- `JOIN` يجمع صفوفًا من جداول مترابطة.",
                'quiz' => [
                    ['Which clause filters rows?', 'أي جملة تصفّي الصفوف؟', ['WHERE', 'ORDER BY', 'LIMIT', 'AS'], ['WHERE', 'ORDER BY', 'LIMIT', 'AS'], 0, 'WHERE keeps rows matching a condition.', 'WHERE تُبقي الصفوف المطابقة للشرط.'],
                    ['What does a primary key guarantee?', 'ماذا يضمن المفتاح الأساسي؟', ['Each row is unique', 'Faster internet', 'Encrypted data', 'Sorted columns'], ['تفرّد كل صف', 'إنترنت أسرع', 'بيانات مشفّرة', 'أعمدة مرتّبة'], 0, 'No two rows share the same key.', 'لا يتكرر المفتاح في صفين.'],
                ],
            ],
            [
                'title' => 'MySQL tutorial for beginners', 'title_ar' => 'MySQL للمبتدئين',
                'video' => $yt('7S_tz1z_5bA'), 'min' => 190, 'preview' => false,
                'description' => 'Hands-on practice with MySQL.', 'description_ar' => 'تدريب عملي على MySQL.',
                'notes' => "## Practice\n\n- Install MySQL and create a small `students` table.\n- Insert 5 rows, then try `SELECT`, `UPDATE`, `DELETE`.", 'notes_ar' => "## تدريب\n\n- ثبّت MySQL وأنشئ جدول `students` صغيرًا.\n- أدخل 5 صفوف ثم جرّب `SELECT` و`UPDATE` و`DELETE`.",
                'quiz' => [['Which statement adds a row?', 'أي جملة تضيف صفًا؟', ['INSERT', 'SELECT', 'DROP', 'ALTER'], ['INSERT', 'SELECT', 'DROP', 'ALTER'], 0, 'INSERT INTO table … VALUES …', 'INSERT INTO table … VALUES …']],
            ],
        ],
    ],

    [
        'key' => 'laravel', 'price' => 49, 'track' => 'tech', 'category' => 'Web Development', 'level' => 'intermediate', 'featured' => true,
        'title' => 'Laravel PHP Framework', 'title_ar' => 'إطار Laravel لـ PHP',
        'description' => 'Build modern web applications with Laravel: routing, controllers, Eloquent, Blade, authentication and deployment.',
        'description_ar' => 'ابنِ تطبيقات ويب حديثة بإطار Laravel: التوجيه والمتحكمات وEloquent وBlade والمصادقة والنشر.',
        'cover' => 'MFh0Fd7BsjE',
        'lessons' => [
            [
                'title' => 'Laravel full course for beginners', 'title_ar' => 'دورة Laravel الكاملة للمبتدئين',
                'video' => $yt('MFh0Fd7BsjE'), 'min' => 840, 'preview' => true,
                'description' => 'Build a complete application step by step.', 'description_ar' => 'ابنِ تطبيقًا كاملًا خطوة بخطوة.',
                'notes' => "## MVC in Laravel\n\n- **Routes** map URLs to controllers; **Controllers** handle requests; **Views** (Blade) render HTML.\n- **Eloquent** models talk to the database.\n- Add `@csrf` to every POST form.",
                'notes_ar' => "## بنية MVC في Laravel\n\n- **المسارات** تربط الروابط بالمتحكمات، و**المتحكمات** تعالج الطلبات، و**العروض** (Blade) تنتج HTML.\n- نماذج **Eloquent** تتحدث مع قاعدة البيانات.\n- أضف `@csrf` لكل نموذج POST.",
                'quiz' => [
                    ['What does @csrf protect against?', 'ممَّ يحمي @csrf؟', ['Forged form submissions', 'Slow queries', 'Missing images', 'Syntax errors'], ['تزوير إرسال النماذج', 'الاستعلامات البطيئة', 'الصور المفقودة', 'أخطاء الصياغة'], 0, 'It adds a secret token to the form.', 'يضيف رمزًا سريًا إلى النموذج.'],
                    ['Which part renders HTML?', 'أي جزء ينتج HTML؟', ['Views (Blade)', 'Migrations', 'Middleware', 'Seeders'], ['العروض (Blade)', 'الهجرات', 'الوسطاء', 'الـ Seeders'], 0, 'Blade templates are the view layer.', 'قوالب Blade هي طبقة العرض.'],
                ],
            ],
        ],
    ],

    [
        'key' => 'flutter', 'price' => 59, 'track' => 'tech', 'category' => 'Mobile Development', 'level' => 'beginner', 'featured' => true,
        'title' => 'Flutter: Build Mobile Apps', 'title_ar' => 'فلاتر: بناء تطبيقات الهاتف',
        'description' => 'Create beautiful Android and iOS apps from one codebase with Flutter and Dart.',
        'description_ar' => 'أنشئ تطبيقات أندرويد وiOS جميلة من شيفرة واحدة باستخدام Flutter وDart.',
        'cover' => 'VPvVD8t02U8',
        'lessons' => [
            [
                'title' => 'Flutter course for beginners', 'title_ar' => 'دورة فلاتر للمبتدئين',
                'video' => $yt('VPvVD8t02U8'), 'min' => 2220, 'preview' => true,
                'description' => 'Widgets, layouts, navigation, state and real projects.', 'description_ar' => 'الودجات والتخطيطات والتنقل وإدارة الحالة ومشاريع حقيقية.',
                'notes' => "## Flutter basics\n\n- Everything is a **widget**: layouts, buttons, text.\n- `StatelessWidget` never changes; `StatefulWidget` rebuilds when `setState()` is called.\n- Hot reload shows changes instantly.",
                'notes_ar' => "## أساسيات فلاتر\n\n- كل شيء **ودجت**: التخطيطات والأزرار والنصوص.\n- `StatelessWidget` لا يتغيّر، و`StatefulWidget` يُعاد بناؤه عند استدعاء `setState()`.\n- Hot reload يعرض التعديلات فورًا.",
                'quiz' => [
                    ['Which language does Flutter use?', 'أي لغة يستخدمها فلاتر؟', ['Dart', 'Swift', 'Kotlin', 'Ruby'], ['Dart', 'Swift', 'Kotlin', 'Ruby'], 0, 'Flutter apps are written in Dart.', 'تُكتب تطبيقات فلاتر بلغة Dart.'],
                    ['What rebuilds a StatefulWidget?', 'ما الذي يعيد بناء StatefulWidget؟', ['setState()', 'print()', 'main()', 'dispose()'], ['setState()', 'print()', 'main()', 'dispose()'], 0, 'Calling setState marks the widget dirty.', 'استدعاء setState يطلب إعادة البناء.'],
                ],
            ],
        ],
    ],

    [
        'key' => 'docker', 'price' => 39, 'track' => 'tech', 'category' => 'DevOps', 'level' => 'intermediate', 'featured' => false,
        'title' => 'Docker for Beginners', 'title_ar' => 'دوكر للمبتدئين',
        'description' => 'Package and run applications anywhere with containers: images, containers, volumes, networks and Docker Compose.',
        'description_ar' => 'احزم تطبيقاتك وشغّلها في أي مكان بالحاويات: الصور والحاويات والمجلدات والشبكات وDocker Compose.',
        'cover' => 'fqMOX6JJhGo',
        'lessons' => [
            [
                'title' => 'Docker tutorial for beginners', 'title_ar' => 'شرح دوكر للمبتدئين',
                'video' => $yt('fqMOX6JJhGo'), 'min' => 180, 'preview' => true,
                'description' => 'Understand containers and use them in real projects.', 'description_ar' => 'افهم الحاويات واستخدمها في مشاريع حقيقية.',
                'notes' => "## Concepts\n\n- An **image** is a template; a **container** is a running instance of it.\n- `docker run`, `docker ps`, `docker build` are your daily commands.\n- **Compose** starts several services from one YAML file.",
                'notes_ar' => "## المفاهيم\n\n- **الصورة** قالب، و**الحاوية** نسخة قيد التشغيل منه.\n- `docker run` و`docker ps` و`docker build` أوامرك اليومية.\n- **Compose** يشغّل عدة خدمات من ملف YAML واحد.",
                'quiz' => [['What is a container?', 'ما هي الحاوية؟', ['A running instance of an image', 'A text editor', 'A database engine', 'A programming language'], ['نسخة قيد التشغيل من صورة', 'محرر نصوص', 'محرك قواعد بيانات', 'لغة برمجة'], 0, 'Containers run from images.', 'تُشغَّل الحاويات من الصور.']],
            ],
        ],
    ],

    [
        'key' => 'ml', 'track' => 'tech', 'category' => 'Artificial Intelligence', 'level' => 'beginner', 'featured' => false,
        'title' => 'Machine Learning for Everybody', 'title_ar' => 'تعلّم الآلة للجميع',
        'description' => 'A friendly introduction to machine learning: supervised and unsupervised learning, models and evaluation.',
        'description_ar' => 'مدخل مبسّط إلى تعلّم الآلة: التعلّم الخاضع للإشراف وغير الخاضع له، والنماذج والتقييم.',
        'cover' => 'i_LwzRVP7bg',
        'lessons' => [
            [
                'title' => 'Machine learning for everybody', 'title_ar' => 'تعلّم الآلة للجميع',
                'video' => $yt('i_LwzRVP7bg'), 'min' => 233, 'preview' => true,
                'description' => 'Concepts first, then code with Python.', 'description_ar' => 'المفاهيم أولًا ثم التطبيق بلغة بايثون.',
                'notes' => "## Big picture\n\n- **Supervised** learning learns from labeled examples.\n- **Unsupervised** learning finds patterns without labels.\n- Always evaluate on data the model has **not** seen.",
                'notes_ar' => "## الصورة الكبيرة\n\n- **التعلّم الخاضع للإشراف** يتعلّم من أمثلة ذات وسوم.\n- **غير الخاضع للإشراف** يكتشف الأنماط دون وسوم.\n- قيّم النموذج دائمًا على بيانات **لم يرها** من قبل.",
                'quiz' => [['Supervised learning uses…', 'التعلّم الخاضع للإشراف يستخدم…', ['Labeled data', 'No data', 'Only images', 'Only audio'], ['بيانات موسومة', 'لا بيانات', 'صورًا فقط', 'صوتًا فقط'], 0, 'Labels tell the model the right answer.', 'الوسوم تخبر النموذج بالإجابة الصحيحة.']],
            ],
        ],
    ],
];
