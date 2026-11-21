<x-site-layout title="File terlalu besar">
    <div class="app-page">
        <div class="wrap narrow-wrap">
            <div class="app-page__head">
                <h1>File terlalu besar</h1>
                <p class="t-lead">File yang diunggah melebihi batas {{ $maxMb }} MB, jadi belum tersimpan. Kecilkan ukuran PDF-nya (misalnya dengan kompres PDF), lalu unggah lagi.</p>
            </div>
            <div class="btn-row"><a class="btn btn--primary" href="{{ $back }}">Kembali ke formulir</a></div>
        </div>
    </div>
</x-site-layout>
