<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/material-policy.functions.php';


require dirname(__DIR__) . '/component/administrator/src/Infrastructure/MaterialUploadLimitExceeded.php';
require dirname(__DIR__) . '/component/administrator/src/Infrastructure/MaterialFilePolicy.php';
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialFilePolicy;
use Jlms\Component\Jlms\Administrator\Infrastructure\MaterialUploadLimitExceeded;
$root = dirname(__DIR__) . '/.runtime/material-policy';
if (!is_dir($root)) {
    mkdir($root, 0700, true);
}
$checks = 0;


foreach (
    ['../evil.pdf', 'bad.php.pdf', 'bad.html', "bad\0.pdf", 'bad\\name.pdf', '.hidden.txt',
    "appunti\u{202E}fdp.exe", "materiale\u{202A}.txt", "test\u{2066}notes\u{2069}.txt",
    "note\u{200F}.txt", "report\u{061C}.pdf"] as $bad
) {
    materialReject(fn () => MaterialFilePolicy::name($bad), 'Unsafe name rejected');
}
materialExpect(
    MaterialFilePolicy::name('Lezione àèìòù – résumé.pdf') === 'Lezione àèìòù – résumé.pdf',
    'Legitimate Unicode filename accepted'
);
file_put_contents($root . '/text', "Materiale didattico: à è ì ò ù\n");
materialExpect(
    MaterialFilePolicy::inspect($root . '/text', 'appunti.txt')['mime_type'] === 'text/plain',
    'Text accepted'
);
materialReject(fn () => MaterialFilePolicy::inspect($root . '/text', 'fake.pdf'), 'MIME mismatch rejected');
try {
    MaterialFilePolicy::inspect($root . '/text', 'large.txt', 2);
    materialExpect(false, 'Effective size limit enforced');
} catch (MaterialUploadLimitExceeded $error) {
    materialExpect(
        $error->getCode() === 413 && $error->getMessage() === 'COM_JLMS_FILE_SIZE',
        'Only upper size violation has the recoverable type and keeps the size error code'
    );
}
file_put_contents($root . '/empty', '');
try {
    MaterialFilePolicy::inspect($root . '/empty', 'empty.txt');
    materialExpect(false, 'Empty file rejected');
} catch (\RuntimeException $error) {
    materialExpect(
        !($error instanceof MaterialUploadLimitExceeded) && $error->getCode() === 413,
        'Empty file is not a recoverable upper-limit violation'
    );
}
file_put_contents($root . '/pdf', "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\n%%EOF\n");
materialExpect(
    MaterialFilePolicy::inspect($root . '/pdf', 'manuale.pdf')['mime_type'] === 'application/pdf',
    'PDF signature accepted'
);
file_put_contents($root . '/html', '<html><script>alert(1)</script></html>');
materialReject(fn () => MaterialFilePolicy::inspect($root . '/html', 'disguised.txt'), 'Active MIME rejected');

materialZip($root . '/safe.zip', ['notes.txt' => 'Course notes']);
materialExpect(
    MaterialFilePolicy::inspect($root . '/safe.zip', 'notes.zip')['mime_type'] === 'application/zip',
    'ZIP accepted without extraction'
);
// Unix archive entries must be ordinary files or directories, not links or devices.
foreach (['link' => 0120777, 'fifo' => 0010644] as $entryName => $mode) {
    $special = $root . '/' . $entryName . '.zip';
    materialZip($special, [$entryName => 'fixture payload']);
    $zip = new \ZipArchive();
    materialExpect($zip->open($special) === true, 'Open archive for metadata fixture');
    materialExpect(
        $zip->setExternalAttributesName($entryName, \ZipArchive::OPSYS_UNIX, $mode << 16),
        'Set Unix file type fixture'
    );
    materialExpect($zip->close(), 'Close archive metadata fixture');
    materialReject(fn () => MaterialFilePolicy::inspect($special, 'special.zip'), 'Special ZIP entry rejected');
}
materialZip($root . '/traversal.zip', ['../evil.txt' => 'no']);
materialReject(
    fn () => MaterialFilePolicy::inspect($root . '/traversal.zip', 'evil.zip'),
    'Archive traversal rejected'
);
materialZip($root . '/bomb.zip', ['bomb.txt' => str_repeat('0', 2097152)]);
materialReject(fn () => MaterialFilePolicy::inspect($root . '/bomb.zip', 'bomb.zip'), 'Expansion ratio bounded');
$parts = ['[Content_Types].xml' => ('<Types xmlns="http://schemas.' .
    'openxmlformats.org/package/2006/content-types"><Override PartName="/' .
    'word/document.xml" ContentType="application/vnd.openxmlformats-' .
    'officedocument.wordprocessingml.document.main+xml"/></Types>'),
    '_rels/.rels' => '<Relationships/>', 'word/document.xml' => '<document/>'];
materialZip($root . '/document.docx', $parts);
materialExpect(MaterialFilePolicy::inspect(
    $root . '/document.docx',
    'document.docx'
)['mime_type'] === ('application/vnd.openxmlformats-officedocument.' .
    'wordprocessingml.document'), 'OpenXML bounded structure accepted');
materialZip($root . '/macro.docx', $parts + ['word/vbaProject.bin' => 'macro']);
materialReject(fn () => MaterialFilePolicy::inspect($root . '/macro.docx', 'macro.docx'), 'Hidden macro rejected');
materialReject(
    fn () => MaterialFilePolicy::inspect($root . '/safe.zip', 'fake.docx'),
    'Incomplete office structure rejected'
);
echo json_encode(['material_policy_checks' => $checks, 'status' => 'passed'], JSON_THROW_ON_ERROR) . PHP_EOL;
