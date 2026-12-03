@extends('layouts.app')
@section('title', __('Terms of use'))
@section('content')
<x-page-head :title="__('Terms of use')" />
<div class="container-x container-narrow section"><div class="card card-pad prose">
@if (is_rtl())
<h2>١. القبول</h2><p>باستخدامك منصة «منطق» فإنك توافق على هذه الشروط. إن لم توافق فيرجى عدم استخدام المنصة.</p>
<h2>٢. الحساب</h2><p>أنت مسؤول عن سرّية بيانات دخولك وعن كل نشاط يتم عبر حسابك. يجب أن تكون المعلومات التي تقدّمها صحيحة.</p>
<h2>٣. المحتوى</h2><p>جميع الدورات والمواد محمية بحقوق النشر. يُسمح بالاستخدام الشخصي للتعلّم فقط، ويُمنع نسخ المحتوى أو إعادة بيعه أو مشاركته. قد تتضمّن الدروس مقاطع فيديو مضمّنة من مواقع خارجية وتخضع لشروط أصحابها.</p>
<h2>٤. المدفوعات والاسترداد</h2><p>الدورات المدفوعة تُفعَّل بعد تأكيد الدفع من إدارة المنصة. يمكن طلب الاسترداد خلال ٧ أيام من الشراء إذا لم يتجاوز إنجازك ٢٠٪ من الدورة.</p>
<h2>٥. الشهادات</h2><p>تُمنح الشهادة بعد إكمال جميع دروس الدورة، ويمكن لأي شخص التحقق من صحتها عبر رمز QR أو رمز الشهادة. نحتفظ بحق إلغاء أي شهادة تم الحصول عليها بطريقة غير نزيهة.</p>
<h2>٦. التعديلات</h2><p>قد نحدّث هذه الشروط من وقت لآخر، واستمرارك في الاستخدام يعني قبولك للنسخة المحدّثة.</p>
@else
<h2>1. Acceptance</h2><p>By using Mantiq you agree to these terms. If you do not agree, please do not use the platform.</p>
<h2>2. Your account</h2><p>You are responsible for keeping your login details secret and for all activity under your account. The information you provide must be accurate.</p>
<h2>3. Content</h2><p>All courses and materials are protected by copyright. They are licensed for your personal learning only; copying, reselling or sharing them is not allowed. Lessons may embed videos from third-party sites that are subject to their owners' terms.</p>
<h2>4. Payments & refunds</h2><p>Paid courses are activated after the platform team confirms your payment. Refunds can be requested within 7 days of purchase if you completed no more than 20% of the course.</p>
<h2>5. Certificates</h2><p>A certificate is issued after you complete every lesson of a course and can be verified by anyone through its QR code or certificate code. We may revoke certificates obtained dishonestly.</p>
<h2>6. Changes</h2><p>We may update these terms from time to time; continuing to use the platform means you accept the updated version.</p>
@endif
</div></div>
@endsection
