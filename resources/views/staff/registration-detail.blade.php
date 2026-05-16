<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registration Details - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('staff.partials.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Registration Details'])

        <!-- Content Area -->
        <div class="content-area">
            <div class="card">
                <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; padding: 1.5rem 2rem;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        @if($registration->profile_photo)
                            <div style="width: 70px; height: 70px; border-radius: 16px; overflow: hidden; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                <img src="{{ asset('storage/' . $registration->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @else
                            <div style="width: 70px; height: 70px; border-radius: 16px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                <i class="fas fa-user" style="font-size: 30px;"></i>
                            </div>
                        @endif
                        <div>
                            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: #1e293b;">Registration #{{ $registration->id }}</h2>
                            <p style="margin: 0; color: #64748b; font-weight: 600;">{{ $registration->first_name }} {{ $registration->last_name }}</p>
                        </div>
                    </div>
                    <a href="{{ route('staff.registrations') }}" class="btn-secondary" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>First Name</label>
                            <p>{{ $registration->first_name }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Last Name</label>
                            <p>{{ $registration->last_name }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <p>{{ $registration->email }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Phone</label>
                            <p>{{ $registration->phone }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Date of Birth</label>
                            <p>{{ \Carbon\Carbon::parse($registration->date_of_birth)->format('F d, Y') }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Gender</label>
                            <p>{{ ucfirst($registration->gender) }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Address</label>
                            <p>{{ $registration->address }}</p>
                        </div>
                        <div class="detail-item">
                            <label>City</label>
                            <p>{{ $registration->city }}</p>
                        </div>
                        <div class="detail-item">
                            <label>State</label>
                            <p>{{ $registration->state }}</p>
                        </div>
                        <div class="detail-item">
                            <label>ZIP Code</label>
                            <p>{{ $registration->zip_code }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Course</label>
                            @if($registration->course)
                                <p>
                                    <span class="badge" style="font-size: 1rem; padding: 8px 16px;">
                                        <i class="fas fa-graduation-cap"></i> {{ $registration->course->code }} - {{ $registration->course->name }}
                                    </span>
                                </p>
                                <p style="margin-top: 8px; color: #64748b;">
                                    <strong>Category:</strong> {{ $registration->course->category }} | 
                                    <strong>Duration:</strong> {{ $registration->course->duration }}
                                </p>
                            @else
                                <p><span class="badge">{{ $registration->program }}</span></p>
                            @endif
                        </div>
                        <div class="detail-item">
                            <label>Previous Education</label>
                            <p>{{ $registration->previous_education }}</p>
                        </div>
                        <div class="detail-item full-width">
                            <label>Additional Message</label>
                            <p>{{ $registration->message ?? 'No message provided' }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Registration Date</label>
                            <p>{{ $registration->created_at->format('F d, Y - h:i A') }}</p>
                        </div>
                        <div class="detail-item">
                            <label>Current Status</label>
                            <p>
                                @if($registration->status === 'accepted')
                                    <span class="badge" style="background: #059669; font-size: 0.9rem;">Accepted</span>
                                @elseif($registration->status === 'rejected')
                                    <span class="badge" style="background: #dc2626; font-size: 0.9rem;">Rejected</span>
                                @else
                                    <span class="badge" style="background: #d97706; font-size: 0.9rem;">Pending</span>
                                @endif
                            </p>
                        </div>
                        <div class="detail-item">
                            <label>Admission Batch</label>
                            <p>{{ $registration->batch ? $registration->batch->name : 'N/A' }}</p>
                        </div>
                    </div>

                    @if(session('error'))
                    <div class="alert alert-danger" style="margin-top: 20px; background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; border: 1px solid #fecaca;">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                    @endif

                    @if(session('success'))
                    <div class="alert alert-success" style="margin-top: 20px; background: #ecfdf5; color: #065f46; padding: 15px; border-radius: 8px; border: 1px solid #a7f3d0;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif

                    <div style="margin-top: 3rem; display: flex; flex-wrap: wrap; gap: 15px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
                        @if($registration->status === 'pending')
                            @if(session('staff_role') === 'admission' || session('staff_role') === 'admin')
                                <form action="{{ route('staff.registration.accept', $registration->id) }}" method="POST" style="display: flex; align-items: flex-end; gap: 10px;">
                                    @csrf
                                    <div class="form-group" style="margin: 0;">
                                        <label style="font-size: 0.7rem; color: #64748b; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; display: block;">Select Target Batch</label>
                                        <select name="batch_id" required class="form-control" style="padding: 8px 12px; height: 45px; border-radius: 8px; font-weight: 600;">
                                            @foreach($activeBatches as $b)
                                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->prefix }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-primary" style="background: #059669; border: none; padding: 0 24px; height: 45px; font-weight: 700; border-radius: 8px; cursor: pointer; color: white; display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-check"></i> Accept Admission
                                    </button>
                                </form>

                                <form action="{{ route('staff.registration.reject', $registration->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this admission?');">
                                    @csrf
                                    <button type="submit" class="btn-secondary" style="background: #dc2626; border: none; padding: 12px 24px; font-weight: 700; border-radius: 8px; cursor: pointer; color: white;">
                                        <i class="fas fa-times"></i> Reject Admission
                                    </button>
                                </form>
                            @else
                                <div style="background: #f8fafc; padding: 15px; border-radius: 8px; color: #64748b; font-size: 0.9rem; border: 1px solid #e2e8f0; width: 100%;">
                                    <i class="fas fa-info-circle text-blue-500"></i> Decision Pending: The Admission Office has not yet finalized this student's status.
                                </div>
                            @endif
                        @endif

                        <form action="{{ route('staff.registration.delete', $registration->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this registration?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="background: transparent; color: #dc2626; border: 1px solid #fecaca; padding: 12px 24px; font-weight: 600; border-radius: 8px; cursor: pointer;">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>

                    <!-- New Admission Suite Modules -->
                    <div style="margin-top: 4rem;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
                            
                            <!-- Document Verification Module -->
                            <div class="card" style="box-shadow: none; border: 1px solid #e2e8f0;">
                                <div class="card-header" style="background: #f8fafc; padding: 1rem 1.5rem;">
                                    <h3 style="font-size: 1rem; margin: 0;"><i class="fas fa-check-double" style="color: #3b82f6;"></i> Document Verification Module</h3>
                                </div>
                                <div class="card-body" style="padding: 1.5rem;">
                                    @if($registration->documents->count() > 0)
                                        <div style="display: flex; flex-direction: column; gap: 15px;">
                                            @foreach($registration->documents as $doc)
                                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px; background: #f1f5f9; border-radius: 8px;">
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <i class="fas fa-file-alt" style="color: #64748b; font-size: 1.2rem;"></i>
                                                        <div>
                                                            <div style="font-weight: 600; font-size: 0.9rem;">{{ ucwords(str_replace('_', ' ', $doc->document_type)) }}</div>
                                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" style="font-size: 0.8rem; color: #3b82f6;">View Document</a>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        @if($doc->status === 'verified')
                                                            <span class="badge" style="background: #dcfce7; color: #166534; font-size: 0.75rem;">Verified</span>
                                                        @elseif($doc->status === 'rejected')
                                                            <span class="badge" style="background: #fee2e2; color: #991b1b; font-size: 0.75rem;">Invalid</span>
                                                        @else
                                                            <div style="display: flex; gap: 5px;">
                                                                <form action="{{ route('staff.document.verify', $doc->id) }}" method="POST" style="display: inline;">
                                                                    @csrf
                                                                    <button type="submit" class="btn-action" title="Verify" style="background: #10b981; color: white; width: 24px; height: 24px; border: none; cursor: pointer;">
                                                                        <i class="fas fa-check" style="font-size: 0.7rem;"></i>
                                                                    </button>
                                                                </form>
                                                                <form action="{{ route('staff.document.reject', $doc->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Flag this document as invalid?');">
                                                                    @csrf
                                                                    <button type="submit" class="btn-action" title="Reject" style="background: #ef4444; color: white; width: 24px; height: 24px; border: none; cursor: pointer;">
                                                                        <i class="fas fa-times" style="font-size: 0.7rem;"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div style="text-align: center; color: #94a3b8; padding: 20px;">
                                            <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                            No documents uploaded yet.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Applicant Evaluation Module -->
                            @if(in_array(session('staff_role'), ['admin', 'admission']))
                            <div class="card" style="box-shadow: none; border: 1px solid #e2e8f0;">
                                <div class="card-header" style="background: #f8fafc; padding: 1rem 1.5rem;">
                                    <h3 style="font-size: 1rem; margin: 0;"><i class="fas fa-star-half-alt" style="color: #f59e0b;"></i> Evaluation & Qualification Scoring</h3>
                                </div>
                                <div class="card-body" style="padding: 1.5rem;">
                                    <form action="{{ route('staff.registration.evaluate', $registration->id) }}" method="POST">
                                        @csrf
                                        <div class="form-group" style="margin-bottom: 15px;">
                                            <label>Qualification Score (1-100)</label>
                                            <input type="number" name="qualification_score" class="form-control" value="{{ $registration->qualification_score ?? 0 }}" min="0" max="100">
                                            <small style="color: #64748b;">Grade candidate based on academic records.</small>
                                        </div>
                                        <div class="form-group" style="margin-bottom: 15px;">
                                            <label>Evaluation Notes (Internal)</label>
                                            <textarea name="internal_notes" class="form-control" rows="3" placeholder="Additional observations...">{{ $registration->internal_notes }}</textarea>
                                        </div>
                                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; background: #1e293b; border: none; cursor: pointer; color: white; padding: 10px; border-radius: 8px;">
                                            <i class="fas fa-save"></i> Save Evaluation
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endif

                            <!-- Communication Module -->
                            @if(in_array(session('staff_role'), ['admin', 'admission']) || $registration->messages()->where('assigned_office', session('staff_role'))->exists())
                            <div class="card" style="box-shadow: none; border: 1px solid #e2e8f0;">
                                <div class="card-header" style="background: #f8fafc; padding: 1rem 1.5rem;">
                                    <h3 style="font-size: 1rem; margin: 0;"><i class="fas fa-comments" style="color: #8b5cf6;"></i> Communication Hub</h3>
                                </div>
                                <div class="card-body" style="padding: 1.5rem;">
                                    <div style="height: 250px; overflow-y: auto; background: #f8fafc; border-radius: 8px; padding: 15px; margin-bottom: 15px; border: 1px solid #f1f5f9; display: flex; flex-direction: column; gap: 10px;">
                                        @forelse($registration->messages as $msg)
                                            <div style="padding: 10px; border-radius: 12px; max-width: 85%; {{ $msg->sender_type === 'staff' ? 'align-self: flex-end; background: #8b5cf6; color: white;' : 'align-self: flex-start; background: #e2e8f0; color: #1e293b;' }}">
                                                <div style="font-size: 0.7rem; opacity: 0.8; margin-bottom: 4px; font-weight: 600;">{{ $msg->sender_type === 'staff' ? 'Admissions Office' : 'Applicant' }} • {{ $msg->created_at->diffForHumans() }}</div>
                                                <div style="font-size: 0.9rem;">{{ $msg->message }}</div>
                                            </div>
                                        @empty
                                            <div style="text-align: center; color: #94a3b8; font-size: 0.85rem; margin-top: 40px;">No messages exchanged yet.</div>
                                        @endforelse
                                    </div>
                                    <form action="{{ route('staff.messages.store', $registration->id) }}" method="POST">
                                        @csrf
                                        <div style="margin-bottom: 15px;">
                                            <label style="display: block; font-size: 0.75rem; font-weight: bold; color: #64748b; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;">Refer this query to:</label>
                                            <select name="assigned_office" class="form-control" style="font-size: 0.85rem; padding: 10px; border-radius: 10px; border: 2px solid #f1f5f9; width: 100%; background: #fff;">
                                                <option value="">Direct Response (No Referral)</option>
                                                <option value="accountant">Accountant Office (Fees/Payments)</option>
                                                <option value="examination_officer">Examination Officer (Results/Exams)</option>
                                                <option value="library">Library (Books/Resources)</option>
                                                <option value="warden">Warden (Hostel/Accommodation)</option>
                                                <option value="workshop">Workshop (Technical Issues)</option>
                                                <option value="computer_lab">Computer Lab (IT Support)</option>
                                            </select>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <input type="text" name="message" class="form-control" placeholder="Type a message or referral note..." style="flex: 1; padding: 12px; border-radius: 10px; border: 2px solid #f1f5f9;" required>
                                            <button type="submit" class="btn-primary" style="padding: 0 20px; background: #8b5cf6; border: none; cursor: pointer; color: white; border-radius: 10px; transition: all 0.3s;" onmouseover="this.style.background='#7c3aed'" onmouseout="this.style.background='#8b5cf6'"><i class="fas fa-paper-plane"></i></button>
                                        </div>
                                    </form>
                                    <div style="margin-top: 10px; display: flex; align-items: center; gap: 5px; color: #64748b; font-size: 0.8rem;">
                                        <input type="checkbox" checked> Also send as SMS
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Enrollment Management -->
                            <div class="card" style="box-shadow: none; border: 1px solid #e2e8f0;">
                                <div class="card-header" style="background: #f8fafc; padding: 1rem 1.5rem;">
                                    <h3 style="font-size: 1rem; margin: 0;"><i class="fas fa-id-badge" style="color: #ef4444;"></i> Enrollment Management</h3>
                                </div>
                                <div class="card-body" style="padding: 1.5rem;">
                                    <div style="display: flex; flex-direction: column; gap: 15px;">
                                        <div style="padding: 15px; background: #f0f7ff; border-radius: 8px; border: 1px solid #dbeafe;">
                                            <label style="font-size: 0.8rem; color: #1e40af; font-weight: 600; text-transform: uppercase;">Generated Student ID</label>
                                            <div style="font-size: 1.5rem; font-weight: 800; color: #1e3a8a; margin-top: 5px;">
                                                @if($registration->student_id)
                                                    {{ $registration->student_id }}
                                                @else
                                                    <span style="color: #94a3b8; font-size: 1.2rem;">PENDING</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        @if($registration->status === 'accepted' && !$registration->student_id)
                                            <form action="{{ route('staff.registration.enroll', $registration->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; background: #3b82f6; border: none; cursor: pointer; color: white; padding: 12px; border-radius: 8px; font-weight: 600;">
                                                    <i class="fas fa-id-card"></i> Finalize Enrollment & Generate ID
                                                </button>
                                            </form>
                                        @elseif(!$registration->student_id)
                                            <div style="font-size: 0.85rem; color: #64748b; font-style: italic; text-align: center;">
                                                Applicant must be "Accepted" before enrollment can be finalized.
                                            </div>
                                        @else
                                            <div style="text-align: center; color: #059669; font-weight: 600;">
                                                <i class="fas fa-check-circle"></i> Student Officially Enrolled
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staff-dashboard.js') }}"></script>
</body>
</html>
