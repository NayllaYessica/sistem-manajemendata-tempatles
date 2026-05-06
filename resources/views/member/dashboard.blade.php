@extends('layouts.simple')

@section('content')
    <div style="background: #FF9800; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h1 style="margin: 0;">Dashboard Member</h1>
    </div>
    
    <div style="background: #fff3e0; padding: 20px; border-radius: 5px;">
        <h3>Selamat datang, {{ Auth::user()->name }}!</h3>
        <p>Email: {{ Auth::user()->email }}</p>
    </div>
    
    <div style="margin-top: 20px;">
        <h3>Menu Member:</h3>
        <ul>
            <li>🔍 Cari Tutor</li>
            <li>📅 Booking Les</li>
            <li>⭐ Beri Feedback</li>
            <li>📋 Lihat Riwayat</li>
        </ul>
    </div>
@endsection