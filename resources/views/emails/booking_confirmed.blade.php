<div style="font-family: sans-serif; padding: 20px; background: #f4f4f5; color: #333;">
    <div style="max-w-md; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; border-top: 4px solid #3b82f6;">
        <h2>Halo, {{ $appointment->user->name }}! 🎉</h2>
        <p>Kabar baik! Pembayaran atau pesananmu untuk layanan <strong>{{ $appointment->service->name }}</strong> telah kami <strong>KONFIRMASI</strong>.</p>
        
        <div style="background: #f8fafc; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Kapster:</strong> {{ $appointment->barber->name }}</p>
            <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($appointment->booking_date)->translatedFormat('d F Y') }} | {{ \Carbon\Carbon::parse($appointment->booking_time)->format('H:i') }} WIB</p>
            <p><strong>Tipe:</strong> {{ $appointment->booking_type == 'home_service' ? 'Panggilan ke Rumah (Sesuai Alamat)' : 'Datang ke Studio' }}</p>
        </div>

        <p>Silakan bersiap pada waktu yang ditentukan. Kami tunggu kehadiranmu!</p>
        <p>Salam Ganteng,<br><strong>Prime Hair Studio</strong></p>
    </div>
</div>