@extends('layouts.app')
@section('title', 'FAQ - Pertanyaan Umum | DiProperti')

@push('styles')
<style>
.faq-header {
    background: linear-gradient(135deg, var(--blue-900) 0%, var(--blue-700) 100%);
    padding: 7rem 2rem 5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.faq-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 70% at 50% 50%, rgba(59,130,246,0.15) 0%, transparent 70%);
}
.faq-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 3rem);
    color: white;
    position: relative; z-index: 1;
    margin-bottom: 0.8rem;
}
.faq-header p {
    color: rgba(255,255,255,0.65);
    font-family: 'Times New Roman', serif;
    font-size: 1.05rem;
    position: relative; z-index: 1;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.7;
}

.faq-body {
    max-width: 800px;
    margin: 0 auto;
    padding: 5rem 2rem;
}

.faq-category {
    margin-bottom: 3rem;
}
.faq-category-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--blue-800);
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.faq-category-title i { color: var(--blue-500); font-size: 1rem; }

.faq-item {
    border: 1.5px solid var(--gray-100);
    border-radius: 14px;
    margin-bottom: 0.8rem;
    overflow: hidden;
    transition: border-color 0.25s, box-shadow 0.25s;
    background: white;
}
.faq-item.open {
    border-color: var(--blue-200);
    box-shadow: 0 4px 20px rgba(37,99,235,0.08);
}
.faq-question {
    padding: 1.2rem 1.4rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--gray-900);
    user-select: none;
    font-family: 'Times New Roman', serif;
    transition: color 0.2s;
}
.faq-item.open .faq-question { color: var(--blue-700); }
.faq-icon {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: var(--blue-50);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--blue-500);
    font-size: 0.75rem;
    flex-shrink: 0;
    transition: all 0.3s;
}
.faq-item.open .faq-icon {
    background: var(--blue-600);
    color: white;
    transform: rotate(45deg);
}
.faq-answer {
    display: none;
    padding: 0 1.4rem 1.3rem;
    color: var(--gray-600);
    font-size: 0.9rem;
    line-height: 1.8;
    font-family: 'Times New Roman', serif;
    border-top: 1px solid var(--gray-100);
    padding-top: 1rem;
}
.faq-item.open .faq-answer { display: block; }

.faq-cta {
    background: var(--blue-50);
    border: 1.5px solid var(--blue-100);
    border-radius: 18px;
    padding: 2.5rem;
    text-align: center;
    margin-top: 3rem;
}
.faq-cta h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--blue-900);
    margin-bottom: 0.8rem;
}
.faq-cta p {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
    font-family: 'Times New Roman', serif;
}
</style>
@endpush

@section('content')
<div class="faq-header">
    <div class="section-label" style="margin-bottom:1rem;position:relative;z-index:1;">
        <i class="fas fa-question-circle"></i> FAQ
    </div>
    <h1>Pertanyaan yang Sering Ditanyakan</h1>
    <p>Temukan jawaban untuk pertanyaan umum seputar DiProperti dan cara kerja platform kami.</p>
</div>

<div class="faq-body">

    <div class="faq-category" data-aos="fade-up">
        <div class="faq-category-title"><i class="fas fa-info-circle"></i> Tentang DiProperti</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Apa itu DiProperti?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                DiProperti adalah platform properti online yang menghubungkan pencari properti langsung dengan pemilik atau penjual properti di seluruh Indonesia. Kami menyediakan listing rumah, apartemen, tanah, ruko, villa, dan kost untuk dijual maupun disewa.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Apakah menggunakan DiProperti berbayar?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Tidak! DiProperti 100% gratis untuk pencari properti. Anda bisa melihat semua listing, menghubungi pemilik, dan menggunakan semua fitur pencarian tanpa biaya apapun.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana cara kerja DiProperti?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Cara kerjanya sangat mudah: (1) Cari properti menggunakan filter yang tersedia, (2) Pilih properti yang menarik perhatian Anda, (3) Klik tombol WhatsApp untuk langsung terhubung dengan pemilik tanpa perantara. Tidak ada biaya, tidak ada agen.
            </div>
        </div>
    </div>

    <div class="faq-category" data-aos="fade-up" data-aos-delay="100">
        <div class="faq-category-title"><i class="fas fa-search"></i> Pencarian Properti</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana cara mencari properti yang sesuai?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Gunakan fitur pencarian di halaman utama atau halaman Properti. Anda bisa filter berdasarkan: status (dijual/disewa), tipe properti (rumah, apartemen, tanah, dll), kota, harga minimum & maksimum, dan jumlah kamar tidur. Hasil pencarian diperbarui secara otomatis.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Apakah informasi properti selalu up-to-date?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Kami berupaya menjaga informasi tetap akurat. Namun kami selalu menyarankan untuk mengkonfirmasi ketersediaan properti langsung kepada pemilik melalui tombol WhatsApp yang tersedia di setiap listing.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Kota mana saja yang tersedia di DiProperti?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                DiProperti mencakup properti dari seluruh Indonesia, mulai dari Jakarta, Surabaya, Bandung, Bali, Yogyakarta, Medan, Makassar, dan kota-kota lainnya. Pilihan kota terus bertambah seiring bertambahnya properti yang terdaftar.
            </div>
        </div>
    </div>

    <div class="faq-category" data-aos="fade-up" data-aos-delay="150">
        <div class="faq-category-title"><i class="fab fa-whatsapp" style="color:#25d366;"></i> Kontak & Transaksi</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana cara menghubungi pemilik properti?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Sangat mudah! Di halaman detail setiap properti, terdapat tombol hijau "Hubungi via WhatsApp". Klik tombol tersebut dan Anda akan langsung terhubung dengan pemilik properti melalui WhatsApp. Pesan otomatis sudah disiapkan agar lebih mudah.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Apakah ada biaya komisi atau perantara?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Tidak ada! DiProperti menghubungkan Anda langsung ke pemilik properti tanpa perantara. Tidak ada komisi, tidak ada biaya tersembunyi. Negosiasi dan transaksi dilakukan langsung antara Anda dan pemilik.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana jika nomor WhatsApp pemilik tidak aktif?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Jika nomor tidak aktif atau tidak ada balasan, properti tersebut mungkin sudah terjual/tersewa. Silakan hubungi kami melalui halaman Kontak agar kami bisa menindaklanjuti dan memperbarui listing tersebut.
            </div>
        </div>
    </div>

    <div class="faq-category" data-aos="fade-up" data-aos-delay="200">
        <div class="faq-category-title"><i class="fas fa-building"></i> Pasang Iklan Properti</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana cara memasang iklan properti saya?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Anda bisa memasang iklan melalui panel Admin DiProperti. Isi formulir dengan informasi lengkap properti Anda, upload foto-foto berkualitas, dan masukkan nomor WhatsApp yang aktif. Properti Anda akan langsung tampil di website setelah disimpan.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Berapa banyak foto yang bisa di-upload?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Anda bisa meng-upload beberapa foto sekaligus (format JPG, PNG, atau WEBP, maksimal 5MB per foto). Foto pertama yang diupload akan otomatis menjadi foto utama yang tampil di daftar properti.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                Bagaimana cara properti saya bisa menjadi "Unggulan"?
                <div class="faq-icon"><i class="fas fa-plus"></i></div>
            </div>
            <div class="faq-answer">
                Status Unggulan bisa diaktifkan melalui panel Admin saat membuat atau mengedit listing. Properti unggulan akan tampil di bagian khusus di halaman beranda dengan label bintang emas, sehingga lebih mudah dilihat oleh calon pembeli/penyewa.
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="faq-cta" data-aos="fade-up">
        <h3>Masih Ada Pertanyaan?</h3>
        <p>Tim kami siap membantu Anda. Hubungi kami langsung via WhatsApp.</p>
        <a href="https://wa.me/628123456789?text=Halo+DiProperti,+saya+ingin+bertanya..." target="_blank" class="btn btn-wa">
            <i class="fab fa-whatsapp"></i> Chat WhatsApp Kami
        </a>
    </div>

</div>
@endsection

@push('scripts')
<script>
function toggleFaq(el) {
    const item = el.closest('.faq-item');
    const isOpen = item.classList.contains('open');

    // Close all
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));

    // Open clicked if it was closed
    if (!isOpen) item.classList.add('open');
}
</script>
@endpush
