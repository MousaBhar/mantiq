<?php

$yt = fn (string $id) => 'https://www.youtube.com/watch?v=' . $id;

return [

    [
        'key' => 'communication', 'track' => 'business', 'category' => 'Communication Skills', 'level' => 'beginner', 'featured' => true,
        'title' => 'Communication Skills That Work', 'title_ar' => 'مهارات تواصل تُحدث فرقًا',
        'description' => 'Speak so people listen, hold better conversations and project confidence — with short expert talks and practical notes.',
        'description_ar' => 'تحدّث ليُصغي إليك الناس، وأدِر حوارات أفضل، واكتسب حضورًا واثقًا — عبر محاضرات قصيرة لخبراء وملاحظات عملية.',
        'cover' => 'eIho2S0ZahI',
        'lessons' => [
            [
                'title' => 'How to speak so that people want to listen', 'title_ar' => 'كيف تتحدث ليرغب الناس في الاستماع',
                'video' => $yt('eIho2S0ZahI'), 'min' => 10, 'preview' => true,
                'description' => 'Sound expert Julian Treasure on the power of your voice.', 'description_ar' => 'خبير الصوت جوليان تريجر عن قوة الصوت.',
                'notes' => "## Take-aways\n\n- Avoid gossip, judging, negativity, complaining and exaggeration.\n- Be honest, authentic, direct and loving in your speech.\n- Vary pitch, pace, volume and tone.",
                'notes_ar' => "## خلاصة\n\n- تجنّب النميمة والحكم على الآخرين والسلبية والتذمر والمبالغة.\n- كن صادقًا وأصيلًا ومباشرًا ولطيفًا في كلامك.\n- نوّع في النبرة والسرعة وعلوّ الصوت.",
                'quiz' => [['Which habit weakens how people hear you?', 'أي عادة تُضعف إصغاء الناس إليك؟', ['Constant complaining', 'Speaking honestly', 'Varying your tone', 'Being direct'], ['التذمر المستمر', 'الصدق في الحديث', 'تنويع النبرة', 'المباشرة'], 0, 'Complaining and negativity push listeners away.', 'التذمر والسلبية ينفّران المستمع.']],
            ],
            [
                'title' => '10 ways to have a better conversation', 'title_ar' => 'عشر طرق لحوار أفضل',
                'video' => $yt('R1vskiVDwl4'), 'min' => 12, 'preview' => false,
                'description' => 'Radio host Celeste Headlee on listening.', 'description_ar' => 'المذيعة سيليست هيدلي عن فن الإصغاء.',
                'notes' => "## Practice\n\n- Don't multitask while talking.\n- Ask **open** questions: who, what, when, where, why, how.\n- Listen to understand, not to reply.",
                'notes_ar' => "## تدرّب\n\n- لا تنشغل بشيء آخر أثناء الحديث.\n- اسأل أسئلة **مفتوحة**: من وماذا ومتى وأين ولماذا وكيف.\n- أنصت لتفهم لا لترد.",
                'quiz' => [['A good open question starts with…', 'السؤال المفتوح الجيد يبدأ بـ…', ['How or what', 'Is or are', 'Do you', 'Can you'], ['كيف أو ماذا', 'هل (نعم/لا)', 'هل تفعل', 'هل تستطيع'], 0, 'Open questions invite longer, richer answers.', 'الأسئلة المفتوحة تستدعي إجابات أغنى.']],
            ],
            [
                'title' => 'Your body language may shape who you are', 'title_ar' => 'لغة جسدك قد تشكّل شخصيتك',
                'video' => $yt('Ks-_Mh1QhMc'), 'min' => 21, 'preview' => false,
                'description' => 'Social psychologist Amy Cuddy on "power poses".', 'description_ar' => 'عالمة النفس إيمي كادي عن وضعيات القوة.',
                'notes' => "## Idea\n\n- Open, expansive posture before a stressful moment can help you feel more confident.\n- Practice in private for two minutes before a meeting or interview.",
                'notes_ar' => "## الفكرة\n\n- وضعية الجسد المنفتحة قبل موقف مُجهد قد تساعدك على الشعور بثقة أكبر.\n- تدرّب على انفراد دقيقتين قبل اجتماع أو مقابلة.",
                'quiz' => [],
            ],
        ],
    ],

    [
        'key' => 'leadership', 'price' => 29, 'track' => 'business', 'category' => 'Leadership', 'level' => 'intermediate', 'featured' => true,
        'title' => 'Leadership & Motivation', 'title_ar' => 'القيادة والتحفيز',
        'description' => 'Learn what inspires people to follow and what truly motivates teams, through three landmark talks.',
        'description_ar' => 'تعرّف على ما يُلهم الناس ليتبعوا قائدًا وما يحفّز الفرق حقًا، عبر ثلاث محاضرات مؤثرة.',
        'cover' => 'qp0HIF3SfI4',
        'lessons' => [
            [
                'title' => 'How great leaders inspire action', 'title_ar' => 'كيف يُلهم القادة العظماء الآخرين',
                'video' => $yt('qp0HIF3SfI4'), 'min' => 18, 'preview' => true,
                'description' => 'Simon Sinek introduces the "Golden Circle".', 'description_ar' => 'سايمون سينك يقدّم «الدائرة الذهبية».',
                'notes' => "## Start with Why\n\n- Most organizations explain **what** they do; inspiring ones start with **why**.\n- People don't buy what you do, they buy why you do it.",
                'notes_ar' => "## ابدأ بالـ«لماذا»\n\n- معظم المؤسسات تشرح **ماذا** تفعل، أما الملهمة فتبدأ بـ**لماذا**.\n- الناس لا يشترون ما تفعله، بل يشترون سبب فعلك له.",
                'quiz' => [['In the Golden Circle, inspiring leaders start with…', 'في «الدائرة الذهبية» يبدأ القادة الملهمون بـ…', ['Why', 'What', 'How much', 'When'], ['لماذا', 'ماذا', 'بكم', 'متى'], 0, 'They communicate purpose first.', 'يبدأون بالغاية أولًا.']],
            ],
            [
                'title' => 'The puzzle of motivation', 'title_ar' => 'لغز التحفيز',
                'video' => $yt('rrkrvAUbU9Y'), 'min' => 19, 'preview' => false,
                'description' => 'Dan Pink on autonomy, mastery and purpose.', 'description_ar' => 'دان بينك عن الاستقلالية والإتقان والغاية.',
                'notes' => "## Three drivers\n\n- **Autonomy**: direct your own work.\n- **Mastery**: get better at something that matters.\n- **Purpose**: serve something larger than yourself.",
                'notes_ar' => "## ثلاثة محرّكات\n\n- **الاستقلالية**: أن توجّه عملك بنفسك.\n- **الإتقان**: أن تتحسّن في شيء يهمّك.\n- **الغاية**: أن تخدم ما هو أكبر منك.",
                'quiz' => [['Which is NOT one of Pink\'s three drivers?', 'أي مما يلي ليس من محرّكات بينك الثلاثة؟', ['Autonomy', 'Mastery', 'Purpose', 'Punishment'], ['الاستقلالية', 'الإتقان', 'الغاية', 'العقاب'], 3, 'Autonomy, mastery and purpose.', 'الاستقلالية والإتقان والغاية.']],
            ],
            [
                'title' => 'Stanford commencement address', 'title_ar' => 'كلمة التخرّج في جامعة ستانفورد',
                'video' => $yt('UF8uR6Z6KLc'), 'min' => 15, 'preview' => false,
                'description' => 'Steve Jobs on connecting dots, love and loss.', 'description_ar' => 'ستيف جوبز عن ربط النقاط والحب والفقد.',
                'notes' => "## Reflect\n\n- You can only connect the dots looking backward: trust the journey.\n- Do work you love; keep looking until you find it.",
                'notes_ar' => "## تأمّل\n\n- لا نستطيع ربط النقاط إلا بالنظر إلى الوراء: ثق بالرحلة.\n- اعمل ما تحب، واستمر في البحث حتى تجده.",
                'quiz' => [],
            ],
        ],
    ],

    [
        'key' => 'mindset', 'track' => 'business', 'category' => 'Business Management', 'level' => 'beginner', 'featured' => false,
        'title' => 'Productivity & Growth Mindset', 'title_ar' => 'الإنتاجية وعقلية النمو',
        'description' => 'Beat procrastination, build grit and adopt a growth mindset to reach your goals.',
        'description_ar' => 'تغلّب على التسويف، وابنِ المثابرة، واعتمد عقلية النمو لتحقيق أهدافك.',
        'cover' => 'arj7oStGLkU',
        'lessons' => [
            [
                'title' => 'Inside the mind of a master procrastinator', 'title_ar' => 'داخل عقل المماطل المحترف',
                'video' => $yt('arj7oStGLkU'), 'min' => 14, 'preview' => true,
                'description' => 'Tim Urban explains why we put things off.', 'description_ar' => 'تيم أوربان يشرح لماذا نؤجّل الأمور.',
                'notes' => "## Tactics\n\n- Break big tasks into the first tiny step.\n- Work in short, focused blocks (for example 25 minutes).\n- Remove distractions before you start.",
                'notes_ar' => "## تكتيكات\n\n- قسّم المهام الكبيرة إلى أول خطوة صغيرة.\n- اعمل في فترات قصيرة مركّزة (مثل ٢٥ دقيقة).\n- أزل المشتّتات قبل البدء.",
                'quiz' => [['A good way to beat procrastination is to…', 'من أفضل طرق التغلب على التسويف…', ['Start with one tiny step', 'Wait for motivation', 'Do everything at once', 'Skip planning'], ['البدء بخطوة صغيرة', 'انتظار الحماس', 'فعل كل شيء دفعة واحدة', 'ترك التخطيط'], 0, 'Small starts build momentum.', 'البدايات الصغيرة تصنع الزخم.']],
            ],
            [
                'title' => 'Grit: the power of passion and perseverance', 'title_ar' => 'المثابرة: قوة الشغف والصبر',
                'video' => $yt('H14bBuluwB8'), 'min' => 6, 'preview' => false,
                'description' => 'Angela Duckworth on what predicts success.', 'description_ar' => 'أنجيلا داكورث عمّا يتنبأ بالنجاح.',
                'notes' => "## Grit\n\n- Sticking with a goal for years matters more than talent alone.\n- Treat failure as information, not as a verdict.",
                'notes_ar' => "## المثابرة\n\n- الاستمرار على هدف لسنوات أهم من الموهبة وحدها.\n- تعامل مع الفشل كمعلومة لا كحكم نهائي.",
                'quiz' => [],
            ],
            [
                'title' => 'The power of believing that you can improve', 'title_ar' => 'قوة الإيمان بأنك تستطيع التحسّن',
                'video' => $yt('_X0mgOOSpLU'), 'min' => 10, 'preview' => false,
                'description' => 'Carol Dweck on the growth mindset.', 'description_ar' => 'كارول دويك عن عقلية النمو.',
                'notes' => "## Growth mindset\n\n- Say **\"not yet\"** instead of \"I can't\".\n- Praise effort and strategy, not just results.",
                'notes_ar' => "## عقلية النمو\n\n- قل **«ليس بعد»** بدل «لا أستطيع».\n- امدح الجهد والاستراتيجية لا النتيجة فقط.",
                'quiz' => [['A growth mindset says…', 'عقلية النمو تقول…', ['I can\'t do it… yet', 'Talent is everything', 'Avoid challenges', 'Mistakes mean failure'], ['لا أستطيع… بعد', 'الموهبة هي كل شيء', 'تجنّب التحديات', 'الأخطاء تعني الفشل'], 0, 'Abilities grow with effort.', 'القدرات تنمو بالجهد.']],
            ],
        ],
    ],
];
