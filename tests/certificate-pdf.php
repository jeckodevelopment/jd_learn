<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/certificate-pdf.functions.php';


require __DIR__ . '/bootstrap.php';
use Jlms\Component\Jlms\Administrator\Infrastructure\CertificatePdf;

$identity = ['name' => 'Luca (Test)\\', 'course_title' => 'Rigoletto — Opera', 'serial' => 'ABC123',
    'completed_at' => '2026-11-13 12:00:00', 'language' => 'it-IT'];
$pdf = CertificatePdf::render($identity, ['heading' => 'Attestato', 'subheading' => 'ha completato',
    'footer' => 'JD Learn', 'accent_color' => '#315A70']);
certificatePdfExpect(str_starts_with($pdf, '%PDF-1.4'), 'PDF header missing');
certificatePdfExpect(str_ends_with($pdf, "%%EOF\n"), 'PDF trailer missing');
certificatePdfExpect(str_contains($pdf, '/MediaBox [0 0 841.89 595.28]'), 'Landscape A4 page geometry missing');
certificatePdfExpect(str_contains($pdf, 'Attestato'), 'Custom Italian heading missing');
certificatePdfExpect(str_contains($pdf, 'ha completato'), 'Custom Italian subheading missing');
certificatePdfExpect(str_contains($pdf, 'Luca \\(Test\\)\\\\'), 'PDF text escaping failed');
certificatePdfExpect(str_contains($pdf, 'Rigoletto'), 'Course title missing');
$italian = CertificatePdf::render([
    'name' => 'Studente', 'course_title' => 'Corso', 'serial' => 'ITA123',
    'completed_at' => '2026-11-13', 'language' => 'it-IT',
], []);
certificatePdfExpect(str_contains($italian, 'Attestato di completamento'), 'Italian heading fallback missing');
certificatePdfExpect(str_contains($italian, 'ha completato il corso'), 'Italian subheading fallback missing');
certificatePdfExpect(str_contains($italian, '13/11/2026'), 'Italian completion date missing');
$english = CertificatePdf::render(['name' => 'Student', 'course_title' => 'Course', 'serial' => 'XYZ',
    'completed_at' => '2026-11-13', 'language' => 'en-GB'], []);
certificatePdfExpect(str_contains($english, 'Certificate of completion'), 'English fallback missing');
certificatePdfExpect(
    str_contains($english, 'has successfully completed the course'),
    'English subheading fallback missing'
);
certificatePdfExpect(str_contains($english, 'Issued by JD Learn'), 'English footer fallback missing');
certificatePdfExpect(str_contains($english, 'November 13, 2026'), 'English date missing');
foreach (['', 'tomorrow', '2026-02-30', '2026-13-01', '2026-11-13 junk'] as $invalidDate) {
    try {
        CertificatePdf::render([
            'name' => 'Student',
            'course_title' => 'Course',
            'serial' => 'XYZ',
            'completed_at' => $invalidDate,
            'language' => 'en-GB',
        ], []);
        throw new RuntimeException('Invalid completion date accepted: ' . $invalidDate);
    } catch (RuntimeException $error) {
        certificatePdfExpect(
            $error->getMessage() === 'COM_JLMS_CERTIFICATE_RENDER_FAILED',
            'Unexpected failure for invalid completion date: ' . $invalidDate
        );
    }
}
$iso = CertificatePdf::render([
    'name' => 'Student', 'course_title' => 'Course', 'serial' => 'XYZ',
    'completed_at' => '2026-11-13T12:00:00Z', 'language' => 'en-GB',
], []);
certificatePdfExpect(str_contains($iso, 'November 13, 2026'), 'Valid ISO completion date rejected');
echo "Certificate PDF generation and escaping checks passed\n";


// New documents freeze the resolved labels; later changes to site language
// overrides cannot change the contents of an already issued PDF.
$frozen = CertificatePdf::packagedLabels('en-GB');
$frozen['heading'] = 'CORE-06 frozen heading';
$frozen['completion'] = 'CORE-06 frozen completion';
$frozen['date'] = 'CORE-06 frozen date:';
$localized = CertificatePdf::render(
    ['name' => 'Student', 'course_title' => 'Course', 'serial' => 'XYZ',
        'completed_at' => '2026-11-13 12:00:00', 'language' => 'en-GB'],
    ['pdf_labels' => $frozen]
);
certificatePdfExpect(str_contains($localized, 'CORE-06 frozen heading'), 'Frozen heading not rendered');
certificatePdfExpect(str_contains($localized, 'CORE-06 frozen completion'), 'Frozen completion not rendered');
certificatePdfExpect(str_contains($localized, 'CORE-06 frozen date:'), 'Frozen date label not rendered');
