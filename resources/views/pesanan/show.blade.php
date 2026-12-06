<x-layout-publik>
    @section('judul', 'Detail Pesanan ' . $pesanan->kode_pesanan)

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <a href="{{ route('pesanan.index') }}" class="text-sm font-semibold text-primary hover:text-primary-dark">← Kembali ke Daftar Pesanan</a>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-aksen text-3xl font-bold text-primary">{{ $pesanan->kode_pesanan }}</h1>
                <p class="mt-1 text-sm text-gray-500">Dibuat {{ $pesanan->tanggal_pesanan?->format('d M Y, H:i') }} WIB</p>
            </div>
            <x-badge-status :status="$pesanan->status_pesanan" />
        </div>

        {{-- KODE AMBIL / STATUS --}}
        @if ($pesanan->metode_pemenuhan === 'ambil_di_toko')
            <div class="mt-6 kartu overflow-hidden">
                <div class="bg-navy p-6 text-center text-white">
                    <p class="text-sm text-primary-soft">Kode Pengambilan untuk Kasir Toko</p>
                    <p class="mt-2 font-aksen text-4xl font-bold tracking-[0.2em]">{{ $pesanan->kode_pesanan }}</p>
                    <p class="mt-3 text-sm text-primary-soft/90">*Tunjukkan kode ini ke Kasir Toko Maya saat datang mengambil barang. Pesanan ambil di toko tidak dikenakan ongkir.</p>
                </div>
                <div class="grid gap-4 p-6 sm:grid-cols-3">
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-400">Langkah 1 — Gudang Mengemas</p>
                        <p class="mt-1 text-sm text-gray-600">Staf gudang menyiapkan barang perkakas pesanan Anda.</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-400">Langkah 2 — Datang ke Kasir</p>
                        <p class="mt-1 text-sm text-gray-600">Kunjungi toko fisik Toko Maya dan sebutkan kode pengambilan.</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-400">Langkah 3 — Kasir Menyerahkan</p>
                        <p class="mt-1 text-sm text-gray-600">Kasir mencocokkan kode, menyerahkan barang, dan menandai selesai.</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- PELACAKAN --}}
        @if ($pesanan->metode_pemenuhan === 'kurir')
            <div class="mt-6 kartu p-6">
                <h2 class="font-aksen text-lg font-bold">Pengiriman & Pelacakan</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg bg-surface p-4">
                        <p class="text-xs font-semibold uppercase text-gray-400">Kurir / Ekspedisi</p>
                        <p class="mt-1 font-semibold">{{ $pesanan->ekspedisi ?? '—' }}</p>
                    </div>
                    <div class="rounded-lg bg-surface p-4">
                        <p class="text-xs font-semibold uppercase text-gray-400">Nomor Resi</p>
                        <p class="mt-1 font-aksen font-bold tracking-wide">{{ $pesanan->no_resi ?? 'Belum tersedia' }}</p>
                    </div>
                </div>
                @if ($pesanan->alamat_pengiriman)
                    <div class="mt-4 rounded-lg bg-surface p-4">
                        <p class="text-xs font-semibold uppercase text-gray-400">Alamat Tujuan</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $pesanan->alamat_pengiriman }}</p>
                    </div>
                @endif
                @if ($pesanan->status_pesanan === 'dikirim')
                    <form action="{{ route('pesanan.diterima', $pesanan->kode_pesanan) }}" method="POST" class="mt-4"
                        x-data @submit.prevent="if (confirm('Konfirmasi pesanan sudah diterima dengan lengkap?')) $el.submit()">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-lg bg-sukses px-6 py-3.5 font-aksen text-sm font-bold text-white transition hover:bg-emerald-600 sm:w-auto">
                            ✔ Pesanan Diterima
                        </button>
                    </form>
                @endif
            </div>
        @endif

        {{-- STATUS PEMBAYARAN --}}
        <div class="mt-6 kartu p-6">
            <h2 class="font-aksen text-lg font-bold">Status Pembayaran</h2>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-surface p-4">
                <div>
                    <p class="text-sm text-gray-500">Metode: <span class="font-semibold text-gray-800">{{ $pesanan->metode_pembayaran ? ['midtrans_qris' => 'QRIS Online', 'midtrans_va_bca' => 'BCA Virtual Account', 'midtrans_va_bni' => 'BNI Virtual Account', 'midtrans_va_bri' => 'BRI Virtual Account'][$pesanan->metode_pembayaran] ?? $pesanan->metode_pembayaran : '—' }}</span></p>
                    @if ($pesanan->status_pesanan === 'menunggu_pembayaran')
                        <p class="mt-1 text-sm text-bahaya">Selesaikan pembayaran sebelum <strong>{{ $pesanan->expired_at?->format('d M Y, H:i') }}</strong> atau pesanan otomatis dibatalkan.</p>
                    @endif
                </div>
                @if ($pesanan->status_pesanan === 'menunggu_pembayaran' && Route::has('pembayaran.show'))
                    <a href="{{ route('pembayaran.show', $pesanan->kode_pesanan) }}"
                        class="rounded-lg bg-primary px-6 py-3 font-aksen text-sm font-bold text-white transition hover:bg-primary-dark">
                        Bayar Sekarang
                    </a>
                @endif
            </div>
        </div>

        {{-- DAFTAR BARANG --}}
        <div class="mt-6 kartu p-6">
            <h2 class="font-aksen text-lg font-bold">Daftar Barang</h2>
            <div class="mt-4 divide-y divide-garis/70">
                @foreach ($pesanan->detail as $d)
                    <div class="flex items-center gap-4 py-3">
                        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg bg-primary-mist text-xl">🔧</div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold">{{ $d->produk->nama_produk }}</p>
                            <p class="text-xs text-gray-500">{{ $d->jumlah }} × Rp {{ number_format($d->harga, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-aksen font-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
            <dl class="mt-4 space-y-2 border-t border-garis pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd class="font-semibold">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Ongkir</dt><dd class="font-semibold">{{ $pesanan->ongkir > 0 ? 'Rp ' . number_format($pesanan->ongkir, 0, ',', '.') : 'Gratis' }}</dd></div>
                <div class="flex justify-between text-base"><dt class="font-bold">Total Tagihan</dt><dd class="font-aksen font-bold text-primary">Rp {{ number_format($pesanan->totalTagihan, 0, ',', '.') }}</dd></div>
            </dl>
        </div>
    </div>

    @if ($pesanan->status_pesanan === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
        {{-- POP-UP NOTIFIKASI STATUS PEMBAYARAN --}}
        <div id="modalNotifStatusPesanan" style="display: none;"
            class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4"
            role="dialog" aria-modal="true" aria-labelledby="judulNotifStatusPesanan">
            <div class="w-full max-w-md rounded-kartu bg-white p-6 text-center shadow-terangkat">
                <div id="ikonStatusBerhasil" class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-sukses/10 text-sukses-teks">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-8 w-8 text-sukses">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div id="ikonStatusBatal" style="display: none;" class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-bahaya/10 text-bahaya">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-8 w-8 text-bahaya">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </div>

                <h2 id="judulNotifStatusPesanan" class="mt-4 font-aksen text-2xl font-bold text-gray-900">Pembayaran Berhasil!</h2>
                <p id="pesanNotifStatusPesanan" class="mt-2 text-sm text-gray-600">
                    Pembayaran untuk pesanan <b>{{ $pesanan->kode_pesanan }}</b> sebesar
                    <b>Rp {{ number_format($pesanan->totalTagihan, 0, ',', '.') }}</b> telah terverifikasi. Pesanan Anda segera diproses.
                </p>
                <p id="hitungMundurStatusPesanan" class="mt-3 text-xs text-gray-400">Memperbarui status halaman dalam 3 detik…</p>

                <button id="tombolMuatUlangStatus" type="button"
                    class="mt-5 w-full rounded-lg bg-primary px-6 py-3 font-aksen text-sm font-bold text-white transition hover:bg-primary-dark">
                    Lihat Status Pesanan →
                </button>
            </div>
        </div>

        @push('skrip')
        <script>
            (() => {
                const urlStatus = '{{ route('pesanan.status', $pesanan->kode_pesanan, false) }}';
                let sedangCek = false;
                let sudahSelesai = false;
                let timerReload = null;

                function tampilkanPopUp(status) {
                    if (sudahSelesai) return;
                    sudahSelesai = true;

                    const modal = document.getElementById('modalNotifStatusPesanan');
                    const ikonBerhasil = document.getElementById('ikonStatusBerhasil');
                    const ikonBatal = document.getElementById('ikonStatusBatal');
                    const judul = document.getElementById('judulNotifStatusPesanan');
                    const pesan = document.getElementById('pesanNotifStatusPesanan');
                    const infoDetik = document.getElementById('hitungMundurStatusPesanan');

                    if (status === 'batal') {
                        ikonBerhasil.style.display = 'none';
                        ikonBatal.style.display = 'grid';
                        judul.textContent = 'Pembayaran Dibatalkan';
                        pesan.innerHTML = 'Batas waktu pembayaran untuk pesanan <b>{{ $pesanan->kode_pesanan }}</b> telah berakhir atau dibatalkan.';
                    } else {
                        ikonBerhasil.style.display = 'grid';
                        ikonBatal.style.display = 'none';
                        judul.textContent = 'Pembayaran Berhasil!';
                    }

                    modal.style.display = 'grid';

                    let sisa = 3;
                    infoDetik.textContent = 'Memperbarui status halaman dalam ' + sisa + ' detik…';

                    timerReload = setInterval(() => {
                        sisa -= 1;
                        if (sisa <= 0) {
                            clearInterval(timerReload);
                            window.location.reload();
                            return;
                        }
                        infoDetik.textContent = 'Memperbarui status halaman dalam ' + sisa + ' detik…';
                    }, 1000);

                    document.getElementById('tombolMuatUlangStatus').addEventListener('click', () => {
                        if (timerReload) clearInterval(timerReload);
                        window.location.reload();
                    });
                }

                async function cekStatus() {
                    if (sedangCek || sudahSelesai) return;
                    sedangCek = true;

                    try {
                        const res = await fetch(urlStatus, {
                            headers: { 'Accept': 'application/json' },
                            cache: 'no-store',
                        });
                        if (! res.ok) return;

                        const data = await res.json();
                        if (data.status && data.status !== 'menunggu_pembayaran') {
                            clearInterval(timer);
                            tampilkanPopUp(data.status);
                        }
                    } catch (_) {
                    } finally {
                        sedangCek = false;
                    }
                }

                const timer = setInterval(cekStatus, 3000);
                document.addEventListener('visibilitychange', () => {
                    if (! document.hidden) cekStatus();
                });
            })();
        </script>
        @endpush
    @endif
</x-layout-publik>