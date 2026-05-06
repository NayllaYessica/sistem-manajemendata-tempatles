@extends('layouts.simple')

@section('content')
    <div style="background: #2196F3; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h1 style="margin: 0;">Dashboard Admin</h1>
    </div>
    
    <div style="background: #e3f2fd; padding: 20px; border-radius: 5px;">
        <h3>Selamat datang, Admin {{ Auth::user()->name }}!</h3>
        <p>Email: {{ Auth::user()->email }}</p>
        <p>Anda memiliki akses penuh ke sistem.</p>
    </div>
    
    <div style="margin-top: 20px;">
        <h3>Menu Admin:</h3>
        <ul>
            <li>✅ Verifikasi Tutor</li>
            <li>✅ Verifikasi Member</li>
            <li>✅ Generate PKS</li>
            <li>✅ Proses Payroll</li>
        </ul>
    </div>
@endsection