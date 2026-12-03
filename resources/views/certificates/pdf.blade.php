<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: tajawal, sans-serif; color: #0f172a; margin: 0; padding: 0; }
    .page { margin: 10mm; padding: 5mm; border: 3mm solid #d4a017; background-color: #fffdf7; height: 186mm; }
    .inner { border: 0.5mm solid #e8c96a; padding: 12mm 14mm 6mm 14mm; height: 163mm; text-align: center; }
    .brand { font-size: 24pt; font-weight: bold; color: #312e81; }
    .brand span { color: #d4a017; }
    .title { font-size: 40pt; font-weight: bold; color: #7c5a00; margin: 6mm 0 3mm 0; }
    .sub { font-size: 15pt; color: #64748b; }
    .name { font-size: 36pt; font-weight: bold; color: #1e1b4b; border-bottom: 0.6mm solid #d4a017; padding: 1mm 14mm; display: inline-block; margin: 6mm 0 5mm 0; }
    .course { font-size: 25pt; font-weight: bold; color: #4338ca; margin-top: 3mm; }
    .orn { font-size: 14pt; color: #d4a017; margin: 2mm 0; }
    .foot td { vertical-align: bottom; }
    .lbl { font-size: 9pt; color: #64748b; }
    .val { font-size: 12pt; font-weight: bold; }
    .code { font-size: 12pt; font-weight: bold; letter-spacing: 1px; direction: ltr; }
</style>
</head>
<body>
<div class="page"><div class="inner">
    <div class="brand">{{ $lang === 'ar' ? 'منصة' : 'The' }} <span>{{ __('Mantiq') }}</span> {{ $lang === 'ar' ? '' : 'Platform' }}</div>
    <div style="width:40mm;margin:3mm auto 0 auto;border-top:0.8mm solid #d4a017;"></div>
    <div class="title">{{ __('Certificate of Completion') }}</div>
    <div class="sub">{{ __('This certificate is proudly presented to') }}</div>
    <div class="name">{{ $recipient }}</div>
    <div class="sub">{{ __('for successfully completing all lessons of the course') }}</div>
    <div class="course">{{ $courseTitle }}</div>

    <table class="foot" width="100%" style="margin-top: 16mm;">
        <tr>
            <td width="34%" style="text-align: {{ $lang === 'ar' ? 'right' : 'left' }};">
                <div class="lbl">{{ __('Issued on') }}</div>
                <div class="val">{{ $certificate->issued_at?->locale($lang)->translatedFormat('j F Y') }}</div>
                <div class="lbl" style="margin-top: 3mm;">{{ __('Certificate code') }}</div>
                <div class="code">{{ $certificate->code }}</div>
            </td>
            <td width="32%" style="text-align: center;">
                <barcode code="{{ $certificate->code }}" type="C128B" height="0.9" size="0.9" />
                <div class="lbl" style="margin-top: 1mm;">{{ __('Scan to verify') }}</div>
            </td>
            <td width="34%" style="text-align: {{ $lang === 'ar' ? 'left' : 'right' }};">
                <img src="data:image/svg+xml;base64,{{ base64_encode(\App\Support\Qr::svg($verifyUrl, 300, 1)) }}" width="105" height="105" alt="QR">
                <div class="lbl" style="direction: ltr;">{{ preg_replace('#^https?://#', '', config('app.url')) }}/verify</div>
            </td>
        </tr>
    </table>
</div></div>
</body>
</html>
