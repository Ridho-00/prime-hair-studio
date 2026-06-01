<div style="font-family: sans-serif; padding: 20px; background: #f4f4f5; color: #333;">
    <div style="max-w-md; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; border-top: 4px solid #22c55e;">
        <h2>Terima kasih, {{ $appointment->user->name }}! 💇‍♂️</h2>
        <p>Kami harap kamu puas dengan hasil potongan dari kapster <strong>{{ $appointment->barber->name }}</strong> hari ini.</p>
        
        <p>Bantu kami dan pelanggan lain dengan memberikan penilaian (Bintang) dan ulasan singkat tentang pengalamanmu.</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('booking.show', $appointment->id) }}" style="background: #22c55e; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: bold;">
                Beri Ulasan Bintang 5 ⭐
            </a>
        </div>

        <p>Sampai jumpa di jadwal cukur bulan depan!</p>
        <p>Salam Ganteng,<br><strong>Prime Hair Studio</strong></p>
    </div>
</div>