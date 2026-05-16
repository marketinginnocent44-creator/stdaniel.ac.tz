<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Registration;

$r = Registration::find(1);
if ($r) {
    $academicYear = date('Y');
    $studentId = $r->student_id ?? 'STDVTC' . $academicYear . str_pad($r->id, 4, '0', STR_PAD_LEFT);
    $r->update([
        'status' => 'accepted',
        'admission_date' => now(),
        'student_id' => $studentId
    ]);
    echo "SUCCESS: Student " . $r->first_name . " " . $r->last_name . " accepted.\n";
    echo "ID: " . $r->student_id . "\n";
    echo "Status: " . $r->status . "\n";
} else {
    echo "ERROR: Student not found.\n";
}
