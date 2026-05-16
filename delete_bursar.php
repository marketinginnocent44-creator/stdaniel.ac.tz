<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Delete the bursar account by email
$deleted = App\Models\Staff::where('email', 'bursar@stdaniel.ac.tz')->delete();
echo "Deleted {$deleted} bursar account(s).\n\n";

// Show all staff accounts
$staff = App\Models\Staff::all(['id', 'name', 'email', 'role']);
echo "Current Staff Accounts:\n";
foreach($staff as $member) {
    echo "ID: {$member->id} | Name: {$member->name} | Email: {$member->email} | Role: {$member->role}\n";
}
