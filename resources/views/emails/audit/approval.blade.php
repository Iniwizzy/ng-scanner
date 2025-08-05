@component('mail::message')
# Permohonan Persetujuan Log Audit

Halo,

Anda diminta untuk meninjau dan menyetujui unggahan log audit dengan detail sebagai berikut:

- **Nama File:** {{ $upload->original_filename }}
- **Tahun Audit:** {{ $upload->year }}
- **Periode:** Semester {{ $upload->period }}
- **Pengunggah:** {{ $upload->uploader->name }}

Silakan klik tombol di bawah ini untuk melihat ringkasan dan detail dari log audit yang telah diunggah.

@component('mail::button', ['url' => $url, 'color' => 'success'])
Lihat & Tinjau Log Audit
@endcomponent

Tautan ini akan kedaluwarsa dalam 48 jam untuk alasan keamanan.

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent