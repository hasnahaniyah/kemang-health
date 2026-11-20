<div class="correction-history" style="margin-top:30px;">
    <h2>Riwayat Permintaan Koreksi</h2>

    @forelse($permintaanKoreksi as $permintaan)
        <div style="background:#f4f8ff; padding:20px; border-radius:12px; margin-bottom:20px; border:1px solid #dbeafe;">

            <h3>Permintaan Pemeriksaan
                {{ $permintaan->examination->tanggal_periksa ?? '-' }}
            </h3>

            <p>
                <strong>Pesan Anda:</strong><br>
                {{ $permintaan->pesan }}
            </p>

            <p>
                <strong>Status:</strong>
                @if($permintaan->status == 'pending')
                    <span style="color:#b45309;">Pending</span>
                @elseif($permintaan->status == 'diproses')
                    <span style="color:#2563eb;">Diproses</span>
                @elseif($permintaan->status == 'selesai')
                    <span style="color:#15803d;">Selesai</span>
                @elseif($permintaan->status == 'ditolak')
                    <span style="color:#dc2626;">Ditolak</span>
                @endif
            </p>

            @if($permintaan->catatan_admin)
                <div style="background:white; padding:15px; border-radius:8px; margin-top:10px;">
                    <strong>Tanggapan Admin:</strong>
                    <p style="margin-top:8px;">
                        {{ $permintaan->catatan_admin }}
                    </p>
                </div>
            @else
                <p style="color:#64748b;">
                    Belum ada tanggapan dari admin.
                </p>
            @endif

            <small style="color:#64748b;">
                Dikirim:
                {{ $permintaan->created_at->format('d-m-Y H:i') }}
            </small>

        </div>
    @empty
        <p>Belum ada permintaan koreksi.</p>
    @endforelse
</div>