 @extends('layouts.simple')

@section('content')
    <div style="background: #4CAF50; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h1 style="margin: 0;">Dashboard Tutor</h1>
    </div>
    
    <div style="background: #e8f5e9; padding: 20px; border-radius: 5px;">
        <h3>Selamat datang, Tutor {{ Auth::user()->name }}!</h3>
        <p>Email: {{ Auth::user()->email }}</p>
    </div>
    
    <div style="margin-top: 20px;">
        <h3>Menu Tutor:</h3>
        <ul>
            <li>✏️ Edit Profil</li>
            <li>📅 Input Jadwal</li>
            <li>📖 Lihat Booking</li>
            <li>📝 Isi Laporan</li>
        </ul>
    </div>
@endsection