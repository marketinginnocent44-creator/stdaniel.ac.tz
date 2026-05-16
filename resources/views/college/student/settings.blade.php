@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .settings-section {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        border: 1px solid #e2e8f0;
    }
    .settings-section h4 { color: #1e3a5f; margin: 0 0 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e3a5f; }
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
    }
    .form-input:focus { border-color: #2563eb; outline: none; }
    .toggle-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .toggle-label { font-weight: 600; color: #1e3a5f; }
    .toggle-switch {
        width: 50px;
        height: 26px;
        background: #e2e8f0;
        border-radius: 13px;
        position: relative;
        cursor: pointer;
    }
    .toggle-switch.active { background: #059669; }
    .toggle-switch::after {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        background: #fff;
        border-radius: 50%;
        top: 2px;
        left: 2px;
        transition: 0.3s;
    }
    .toggle-switch.active::after { left: 26px; }
    .save-btn {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        padding: 15px 30px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
    }
</style>

<div class="section-header">
    <h2><i class="fas fa-cog" style="margin-right: 10px; color: #2563eb;"></i>Settings</h2>
    <p>Manage your account preferences</p>
</div>

<div class="settings-section">
    <h4><i class="fas fa-lock" style="margin-right: 8px;"></i>Security</h4>
    <div class="form-group">
        <label>Current Password</label>
        <input type="password" class="form-input" placeholder="Enter current password">
    </div>
    <div class="form-group">
        <label>New Password</label>
        <input type="password" class="form-input" placeholder="Enter new password">
    </div>
    <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" class="form-input" placeholder="Confirm new password">
    </div>
    <button class="save-btn">Update Password</button>
</div>

<div class="settings-section">
    <h4><i class="fas fa-bell" style="margin-right: 8px;"></i>Notification Preferences</h4>
    <div class="toggle-row">
        <span class="toggle-label">Email Notifications</span>
        <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
    </div>
    <div class="toggle-row">
        <span class="toggle-label">SMS Notifications</span>
        <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
    </div>
    <div class="toggle-row">
        <span class="toggle-label">Assignment Reminders</span>
        <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
    </div>
    <div class="toggle-row">
        <span class="toggle-label">Fee Alerts</span>
        <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
    </div>
</div>

<div class="settings-section">
    <h4><i class="fas fa-moon" style="margin-right: 8px;"></i>Appearance</h4>
    <div class="toggle-row">
        <span class="toggle-label">Dark Mode</span>
        <div class="toggle-switch" onclick="this.classList.toggle('active')"></div>
    </div>
</div>
@endsection