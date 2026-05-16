@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .notification-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        border: 1px solid #e2e8f0;
    }
    .notif-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .icon-fee { background: #fee2e2; color: #dc2626; }
    .icon-assign { background: #fef3c7; color: #d97706; }
    .icon-exam { background: #dbeafe; color: #2563eb; }
    .icon-info { background: #e0e7ff; color: #4f46e5; }
    .notif-content { flex: 1; }
    .notif-title { font-weight: 700; color: #1e3a5f; margin-bottom: 5px; }
    .notif-message { color: #64748b; font-size: 0.9rem; margin-bottom: 5px; }
    .notif-time { color: #94a3b8; font-size: 0.8rem; }
    .notification-card.unread { background: #eff6ff; }
</style>

<div class="section-header">
    <h2><i class="fas fa-bell" style="margin-right: 10px; color: #2563eb;"></i>Notifications</h2>
    <p>Your latest alerts and reminders</p>
</div>

<div class="notification-card unread">
    <div class="notif-icon icon-fee"><i class="fas fa-money-bill-wave"></i></div>
    <div class="notif-content">
        <div class="notif-title">Fee Payment Reminder</div>
        <div class="notif-message">Second installment of TZS 500,000 is due on April 30, 2026</div>
        <div class="notif-time">2 hours ago</div>
    </div>
</div>

<div class="notification-card unread">
    <div class="notif-icon icon-assign"><i class="fas fa-pen"></i></div>
    <div class="notif-content">
        <div class="notif-title">Assignment Due Soon</div>
        <div class="notif-message">CS101 Assignment 1 is due in 3 days</div>
        <div class="notif-time">Yesterday</div>
    </div>
</div>

<div class="notification-card">
    <div class="notif-icon icon-exam"><i class="fas fa-file-alt"></i></div>
    <div class="notif-content">
        <div class="notif-title">Examination Schedule</div>
        <div class="notif-message">Semester I exams will begin on May 1, 2026</div>
        <div class="notif-time">2 days ago</div>
    </div>
</div>

<div class="notification-card">
    <div class="notif-icon icon-info"><i class="fas fa-info-circle"></i></div>
    <div class="notif-content">
        <div class="notif-title">Library Hours Extended</div>
        <div class="notif-message">Library now open until 10 PM during exam period</div>
        <div class="notif-time">3 days ago</div>
    </div>
</div>
@endsection