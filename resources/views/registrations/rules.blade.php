@extends('layouts.app')

@section('title', 'Ketentuan Lomba - Fun Aquatic')

@section('content')
<main class="registration-page">
    <div class="registration-container">
        <div class="registration-heading">
            <p class="registration-kicker">Pendaftaran</p>
            <h1 class="registration-title">Ketentuan Lomba</h1>
            <p class="registration-copy">Baca juknis terlebih dahulu agar kategori lomba, usia, dan data peserta yang dikirim sudah sesuai.</p>
        </div>

        <div class="rules-layout">
            <aside class="registration-card rules-aside">
                <p class="form-section-title">Sebelum Daftar</p>
                <ul class="rules-list">
                    <li>Pastikan kelompok usia peserta sudah sesuai dengan tanggal lahir.</li>
                    <li>Pilih nomor lomba yang benar sebelum mengirim formulir.</li>
                    <li>Siapkan data swimschool dan foto peserta jika ingin dilampirkan.</li>
                </ul>

                <label class="agreement-box">
                    <input type="checkbox" id="syaratCheck">
                    <span>Saya telah membaca seluruh ketentuan perlombaan dan menyatakan peserta memenuhi seluruh syarat yang berlaku untuk mengikuti Fun Aquatic Competition Series II.</span>
                </label>
                <label class="agreement-box">
                    <input type="checkbox" id="syaratCheck">
                    <span>Saya menyatakan bahwa seluruh data yang diisi sudah benar dan menjadi tanggung jawab pribadi peserta.</span>
                </label>

                <a href="{{ route('registrations.choose') }}" class="rules-next-button"> LANJUT KE FORMULIR PENDAFTARAN </a>
            </aside>

            <section class="registration-card pdf-panel" aria-label="Dokumen ketentuan lomba">
                <div class="pdf-actions">
                    <a
                        class="download-guide-button"
                        href="{{ asset('juknis.pdf') }}"
                        download="juknis-fun-aquatic.pdf"
                    >
                        <span aria-hidden="true">↓</span>
                        Download PDF Guide
                    </a>
                </div>
                <iframe src="{{ asset('juknis.pdf') }}" title="Ketentuan Lomba"></iframe>
            </section>
            @push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/rules-button.css') }}">
<style>
    .pdf-actions {
        padding: 16px 16px 0;
    }

    .download-guide-button {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        border-radius: 12px;
        background: #0ea5e9;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
    }

    .download-guide-button:hover {
        background: #0284c7;
    }

    .download-guide-button:focus-visible {
        outline: 3px solid #bae6fd;
        outline-offset: 3px;
    }

    @media (max-width: 640px) {
        .pdf-actions {
            padding: 14px 14px 0;
        }

        .download-guide-button {
            display: flex;
            width: 100%;
        }
    }
</style>
@endpush
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const checkBox = document.getElementById('syaratCheck');
    const btnDaftar = document.getElementById('btnDaftar');

    checkBox.addEventListener('change', () => {
        btnDaftar.classList.toggle('pointer-events-none', !checkBox.checked);
        btnDaftar.classList.toggle('opacity-45', !checkBox.checked);
    });
</script>
@endpush
