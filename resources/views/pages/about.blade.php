@extends('layouts.app')
@section('title', __('About us'))
@section('content')
<x-page-head :title="__('About us')" :subtitle="__('A learning platform built with care in Palestine.')" />
<div class="container-x container-narrow section">
    <div class="card card-pad prose">
        @if (is_rtl())
            <h2>رسالتنا</h2>
            <p>«منطق» منصة تعليمية تؤمن بأن المعرفة المنظّمة تصنع الفرق. نقدّم دورات عملية في التقنية والأعمال، بأسلوب واضح ومنظّم، مع اختبارات قصيرة ومراجعة ذكية تساعدك على تثبيت ما تتعلمه.</p>
            <h2>ماذا نقدّم؟</h2>
            <ul><li>دورات بالعربية والإنجليزية بدروس فيديو ومواد مكتوبة.</li><li>اختبارات بعد كل درس ونظام مراجعة متباعدة.</li><li>شهادات إتمام بصيغة PDF تحمل رمز QR وباركود للتحقق من صحتها.</li><li>دفع محلي مرن عبر الحوالات البنكية والمحافظ الإلكترونية الفلسطينية.</li></ul>
            <h2>انضم إلينا</h2>
            <p>إن كنت مدرّبًا وترغب بنشر دورتك على المنصة، <a href="{{ route('pages.contact') }}">تواصل معنا</a>.</p>
        @else
            <h2>Our mission</h2>
            <p>Mantiq ("logic" in Arabic) is a learning platform built on the belief that well-structured knowledge changes lives. We offer practical courses in technology and business with short quizzes and smart review to help what you learn stick.</p>
            <h2>What we offer</h2>
            <ul><li>Courses in Arabic and English with video lessons and written notes.</li><li>Quizzes after every lesson and a spaced-review system.</li><li>PDF completion certificates carrying a QR code and barcode for instant verification.</li><li>Flexible local payment through bank transfer and Palestinian e-wallets.</li></ul>
            <h2>Join us</h2>
            <p>If you are an instructor and would like to publish a course, <a href="{{ route('pages.contact') }}">get in touch</a>.</p>
        @endif
    </div>
</div>
@endsection
