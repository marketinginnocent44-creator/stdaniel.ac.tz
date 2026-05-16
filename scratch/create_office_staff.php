foreach ([
    ['name' => 'Chancellor', 'email' => 'chancellor@stdaniel.ac.tz'],
    ['name' => 'Vice Chancellor', 'email' => 'vicechancellor@stdaniel.ac.tz'],
    ['name' => 'Bursar', 'email' => 'bursar@stdaniel.ac.tz'],
    ['name' => 'Warden', 'email' => 'warden@stdaniel.ac.tz'],
    ['name' => 'Examinations Officer', 'email' => 'exams@stdaniel.ac.tz'],
    ['name' => 'Library', 'email' => 'library@stdaniel.ac.tz'],
    ['name' => 'Workshop', 'email' => 'workshop@stdaniel.ac.tz'],
    ['name' => 'Computer Lab', 'email' => 'computerlab@stdaniel.ac.tz'],
] as $office) {
    \App\Models\Staff::updateOrCreate(
        ['email' => $office['email']],
        [
            'name' => $office['name'],
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'staff',
            'is_active' => true
        ]
    );
}
