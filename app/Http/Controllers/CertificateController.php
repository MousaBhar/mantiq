<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificatePdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        return view('certificates.index', [
            'certificates' => $request->user()
                ->certificates()
                ->with('content:id,title,title_ar')
                ->latest('issued_at')
                ->get(),
        ]);
    }

    public function show(Request $request, Certificate $certificate): View
    {
        $this->authorizeOwner($request, $certificate);

        $certificate->load(['user:id,name', 'content:id,title,title_ar']);

        return view('certificates.show', ['certificate' => $certificate]);
    }

    /** Download the certificate as a PDF (Arabic or English version). */
    public function download(Request $request, Certificate $certificate, CertificatePdf $pdf): Response
    {
        $this->authorizeOwner($request, $certificate);

        $lang = $request->query('lang', app()->getLocale());
        $binary = $pdf->render($certificate, $lang);

        $filename = 'mantiq-certificate-' . Str::slug($certificate->code) . '-' . $lang . '.pdf';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($request->boolean('inline') ? 'inline' : 'attachment') . '; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    /** Public verification page: confirms a certificate code is genuine. */
    public function verify(string $code): View
    {
        $certificate = Certificate::with(['user:id,name', 'content:id,title,title_ar'])
            ->where('code', strtoupper(trim($code)))
            ->first();

        return view('certificates.verify', [
            'certificate' => $certificate,
            'code' => $code,
        ]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);

        return redirect()->route('certificates.verify', strtoupper(trim($data['code'])));
    }

    private function authorizeOwner(Request $request, Certificate $certificate): void
    {
        abort_unless(
            $certificate->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );
    }
}
