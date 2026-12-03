<?php

namespace App\Services;

use App\Models\Certificate;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

/**
 * Renders a certificate as an A4-landscape PDF with a QR code and a Code128
 * barcode that both lead to the public verification page.
 */
class CertificatePdf
{
    public function render(Certificate $certificate, string $lang): string
    {
        $lang = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';

        $certificate->loadMissing(['user:id,name', 'content:id,title,title_ar,instructor_id', 'content.instructor:id,name']);

        $previous = app()->getLocale();
        app()->setLocale($lang);

        try {
            $html = view('certificates.pdf', [
                'certificate' => $certificate,
                'lang' => $lang,
                'verifyUrl' => route('certificates.verify', $certificate->code),
                'courseTitle' => $lang === 'ar'
                    ? ($certificate->content?->title_ar ?: $certificate->course_title ?: $certificate->content?->title)
                    : ($certificate->course_title ?: $certificate->content?->title),
                'recipient' => $certificate->recipient_name ?: $certificate->user?->name,
            ])->render();
        } finally {
            app()->setLocale($previous);
        }

        $mpdf = $this->makePdf();
        $mpdf->SetTitle('Mantiq Certificate ' . $certificate->code);
        $mpdf->SetAuthor('Mantiq');
        $mpdf->SetDirectionality($lang === 'ar' ? 'rtl' : 'ltr');
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    private function makePdf(): Mpdf
    {
        $defaults = (new FontVariables())->getDefaults();
        $fontDirs = (new ConfigVariables())->getDefaults()['fontDir'];

        $temp = storage_path('framework/mpdf');
        if (! is_dir($temp)) {
            mkdir($temp, 0775, true);
        }

        return new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'margin_left' => 0, 'margin_right' => 0, 'margin_top' => 0, 'margin_bottom' => 0,
            'tempDir' => $temp,
            'fontDir' => array_merge($fontDirs, [storage_path('fonts')]),
            'fontdata' => $defaults['fontdata'] + [
                'tajawal' => [
                    'R' => 'Tajawal-Regular.ttf',
                    'B' => 'Tajawal-Bold.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
            ],
            'default_font' => 'tajawal',
            'autoScriptToLang' => true,
            'autoLangToFont' => false,
        ]);
    }
}
