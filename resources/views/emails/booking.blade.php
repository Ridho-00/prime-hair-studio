<div style="font-family: Arial, sans-serif; background-color: #111827; color: #ffffff; padding: 40px; border-radius: 10px; max-width: 500px; margin: auto;">
    <h2 style="color: #60a5fa; text-align: center; margin-bottom: 5px;">Prime Hair Studio</h2>
    <p style="text-align: center; color: #9ca3af; margin-top: 0;">Bukti Reservasi Kamu</p>
    
    <p>Halo <strong>{{ $bookingData['name'] }}</strong>,</p>
    <p>Terima kasih telah melakukan booking. Berikut adalah detail pesanan kamu:</p>
    
    <div style="background-color: #1f2937; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #374151;">
        <p style="margin: 5px 0;"><strong>Layanan:</strong> {{ $bookingData['service'] }}</p>
        <p style="margin: 5px 0;"><strong>Kapster:</strong> {{ $bookingData['barber'] }}</p>
        <p style="margin: 5px 0;"><strong>Jadwal:</strong> {{ $bookingData['date'] }} | {{ $bookingData['time'] }}</p>
        
        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed #4b5563;">
            <p style="font-size: 12px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; margin-top: 0;">
                Tipe Layanan & Lokasi
            </p>
            
            @if($bookingData['booking_type'] == 'home_service')
                <p style="font-weight: bold; font-size: 16px; margin: 0; color: #f97316;">
                    🛵 Panggilan ke Rumah
                </p>
                <p style="font-size: 14px; color: #d1d5db; margin-top: 5px; margin-bottom: 0; border-left: 3px solid #f97316; padding-left: 10px; line-height: 1.5;">
                    {{ $bookingData['address'] }}
                </p>
            @else
                <p style="font-weight: bold; font-size: 16px; margin: 0; color: #60a5fa;">
                    🏢 Datang ke Studio
                </p>
                <p style="font-size: 14px; color: #d1d5db; margin-top: 5px; margin-bottom: 0; border-left: 3px solid #60a5fa; padding-left: 10px; line-height: 1.5;">
                    Prime Hair Studio Pontianak
                </p>
            @endif
        </div>

        <hr style="border-color: #4b5563; margin: 15px 0;">
        <p style="margin: 5px 0; font-size: 18px;"><strong>Total: Rp {{ number_format($bookingData['total'], 0, ',', '.') }}</strong></p>
    </div>
    
    @if($bookingData['booking_type'] == 'home_service')
        <p style="color: #d1d5db; font-size: 14px; text-align: center;">Kapster kami akan datang ke lokasimu sesuai jadwal. Harap pastikan nomor HP-mu aktif.</p>
    @else
        <p style="color: #d1d5db; font-size: 14px; text-align: center;">Tunjukkan email ini kepada kasir kami saat kamu datang ke barbershop.</p>
    @endif

    <div style="text-align: center; margin-top: 30px;">
        <p style="font-size: 13px; color: #9ca3af; margin-bottom: 10px;">Ada kendala atau ingin ubah jadwal?</p>
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Prime%20Hair%20Studio,%20saya%20ingin%20bertanya%20seputar%20booking%20atas%20nama%20{{ urlencode($bookingData['name']) }}" 
            style="background-color: #25D366; color: #ffffff; padding: 12px 24px; text-decoration: none; font-weight: bold; border-radius: 5px; display: inline-block;">
            💬 Hubungi Admin via WhatsApp
        </a>
    </div>
</div>