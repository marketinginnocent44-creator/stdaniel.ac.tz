<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Control Number - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    <style>
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
        .btn-submit { background: #dc2626; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s; }
        .btn-submit:hover { background: #b91c1c; transform: translateY(-2px); }
    </style>
</head>
<body>
    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Generate Payment Control Number'])

        <div class="content-area">
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <div class="card-header">
                    <h2><i class="fas fa-plus-circle"></i> New Payment Generation</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('staff.bursar.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="payee_name">Payee Name (Student or Activity Name)</label>
                            <input type="text" id="payee_name" name="payee_name" class="form-control" placeholder="e.g., John Doe or Annual Sports Day" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label for="type">Payment Category</label>
                                <select id="type" name="type" class="form-control" required>
                                    <option value="tuition">Student Fees (Tuition)</option>
                                    <option value="activity">College Activity</option>
                                    <option value="work">Staff Work / Salary</option>
                                    <option value="other">Other Payments</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="amount">Amount (TZS)</label>
                                <input type="number" id="amount" name="amount" class="form-control" placeholder="e.g., 450000" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Payment Description / Remarks</label>
                            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Briefly describe the purpose of this payment..."></textarea>
                        </div>

                        <div style="text-align: right; margin-top: 30px;">
                            <a href="{{ route('staff.bursar.index') }}" style="margin-right: 20px; color: #64748b; text-decoration: none;">Cancel</a>
                            <button type="submit" class="btn-submit">Generate Control Number</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
</body>
</html>
