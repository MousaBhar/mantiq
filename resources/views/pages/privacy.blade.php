@extends('layouts.app')
@section('title', __('Privacy policy'))
@section('content')
<x-page-head :title="__('Privacy policy')" />
<div class="container-x container-narrow section"><div class="card card-pad prose">
@if (is_rtl())
<h2>البيانات التي نجمعها</h2><p>الاسم والبريد الإلكتروني ورقم الهاتف (اختياري) وتقدّمك في الدورات ونتائج الاختبارات، وبيانات الدفع التي ترسلها لنا (رقم العملية أو صورة الإيصال).</p>
<h2>كيف نستخدمها</h2><p>لتشغيل حسابك وتفعيل الدورات وإصدار الشهادات وتحسين تجربتك. لا نبيع بياناتك لأي طرف.</p>
<h2>الخدمات الخارجية</h2><p>قد تُعرض مقاطع فيديو مضمّنة من يوتيوب (بوضع الخصوصية المحسّن). كما يمكن تفعيل المساعد الذكي بمزوّد خارجي، وعندها تُرسل أسئلتك إلى ذلك المزوّد لتوليد الإجابة.</p>
<h2>الأمان</h2><p>نخزّن كلمات المرور بصيغة مشفّرة، ونحمي الاتصال عبر HTTPS، ونقيّد الوصول إلى إيصالات الدفع على الإدارة فقط.</p>
<h2>حقوقك</h2><p>يمكنك طلب تصحيح بياناتك أو حذف حسابك في أي وقت عبر صفحة <a href="{{ route('pages.contact') }}">التواصل</a>.</p>
@else
<h2>Data we collect</h2><p>Your name, email, optional phone number, course progress and quiz results, and the payment details you send us (transaction number or receipt image).</p>
<h2>How we use it</h2><p>To run your account, unlock courses, issue certificates and improve your experience. We never sell your data.</p>
<h2>Third-party services</h2><p>Lessons may embed YouTube videos (in privacy-enhanced mode). If the AI mentor is enabled with an external provider, your questions are sent to that provider to generate answers.</p>
<h2>Security</h2><p>Passwords are stored hashed, connections are protected with HTTPS, and payment receipts are only visible to administrators.</p>
<h2>Your rights</h2><p>You can ask to correct your data or delete your account at any time through the <a href="{{ route('pages.contact') }}">contact page</a>.</p>
@endif
</div></div>
@endsection
