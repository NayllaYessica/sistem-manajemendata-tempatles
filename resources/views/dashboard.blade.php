@extends('layouts.simple')

@section('content')
    <div style="background: #4CAF50; color: white; padding: 15px; border-radius: 5px;">
        <h1 style="margin: 0;">Dashboard</h1>
    </div>
    
    <div style="margin-top: 20px;">
        <h3>Selamat datang, {{ Auth::user()->name }}!</h3>
        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
    </div>
    
    <div style="margin-top: 20px; background: #e0e0e0; padding: 15px; border-radius: 5px;">
        <h3>Menu:</h3>
        <ul>
            <li><a href="/profile">Edit Profil</a></li>
            @if(Auth::user()->role == 'admin')
                <li><a href="/admin/dashboard">Dashboard Admin</a></li>
            @elseif(Auth::user()->role == 'tutor')
                <li><a href="/tutor/dashboard">Dashboard Tutor</a></li>
            @else
                <li><a href="/member/dashboard">Dashboard Member</a></li>
            @endif
        </ul>
    </div>
@endsection