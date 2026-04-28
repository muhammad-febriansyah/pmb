<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Peserta — {{ $mhs->no_peserta ?? '-' }}</title>
    <style>
        @page { margin: 0; size: 105mm 148mm; }
        body { font-family: DejaVu Sans, sans-serif; margin: 0; padding: 0; color: #0f172a; }

        .card {
            width: 101mm; height: 144mm; margin: 1.5mm;
            border: 1.2px solid #0d7c3f;
            border-radius: 3mm;
            position: relative;
            overflow: hidden;
            background: #ffffff;
        }

        /* watermark stripe kiri */
        .stripe {
            position: absolute; top: 0; bottom: 0; left: 0; width: 2.5mm;
            background: #fbbf24;
        }

        /* Header */
        .header {
            background: #0d7c3f;
            color: #fff;
            padding: 3mm 4mm 2.5mm 6.5mm;
            position: relative;
        }
        .header::after {
            content: ""; position: absolute; left: 0; right: 0; bottom: 0;
            height: 0.8mm; background: #fbbf24;
        }
        .header .institusi {
            font-size: 7.5pt; font-weight: bold; letter-spacing: 1.5px;
            text-transform: uppercase; opacity: 0.95;
        }
        .header .title {
            font-size: 11.5pt; font-weight: bold; margin-top: 0.5mm;
            letter-spacing: 0.6px;
        }
        .header .periode {
            font-size: 6.8pt; opacity: 0.9; margin-top: 0.5mm;
            text-transform: uppercase; letter-spacing: 0.8px;
        }

        /* Body */
        .body { padding: 3mm 4mm 2mm 6mm; }

        .row { display: table; width: 100%; }
        .col-foto { display: table-cell; width: 26mm; vertical-align: top; padding-right: 2.5mm; }
        .col-info { display: table-cell; vertical-align: top; padding-top: 0.5mm; }

        .foto {
            width: 24mm; height: 31mm;
            border: 1px solid #cbd5e1;
            background: #f0fdf4;
            text-align: center;
            line-height: 31mm;
            color: #16a34a;
            font-size: 7pt;
            border-radius: 1mm;
            box-sizing: border-box;
        }

        .nama {
            font-size: 10pt; font-weight: bold;
            color: #052e1a;
            margin-bottom: 0.5mm;
            line-height: 1.15;
        }
        .nama-sub {
            font-size: 6.5pt; color: #16a34a;
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 1.5mm; font-weight: 600;
        }
        .info-row { font-size: 7pt; margin-bottom: 0.5mm; line-height: 1.25; }
        .info-row .lbl { color: #64748b; display: inline-block; width: 14mm; }
        .info-row .val { color: #0f172a; font-weight: bold; }

        /* Bottom: no peserta + QR side by side */
        .bottom-row { display: table; width: 100%; margin-top: 2.5mm; }
        .bottom-left {
            display: table-cell; vertical-align: middle;
            padding-right: 2mm; width: 56%;
        }
        .bottom-right {
            display: table-cell; vertical-align: middle;
            text-align: center; width: 44%;
        }

        .no-peserta-box {
            background: #dcfce7;
            border: 1px dashed #0d7c3f;
            padding: 2mm 1.5mm;
            text-align: center;
            border-radius: 1.5mm;
        }
        .no-peserta-box .lbl {
            font-size: 5.8pt; color: #064e2a;
            letter-spacing: 1.8px; font-weight: 700;
        }
        .no-peserta-box .val {
            font-size: 13pt; font-weight: bold;
            color: #0d7c3f;
            font-family: 'Courier New', monospace;
            letter-spacing: 2.5px;
            margin-top: 0.5mm;
        }
        .nim-row {
            font-size: 6pt; color: #475569;
            text-align: center; margin-top: 1mm;
        }
        .nim-row strong { color: #052e1a; }

        .qr-wrap {
            display: inline-block;
            padding: 1mm;
            background: #fff;
            border: 1px solid #dcfce7;
            border-radius: 1.5mm;
        }
        .qr-wrap svg { width: 19mm; height: 19mm; display: block; }
        .qr-cap {
            font-size: 5.5pt; color: #64748b;
            margin-top: 0.5mm; letter-spacing: 0.5px;
        }

        /* Footer */
        .footer {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: #f0fdf4;
            padding: 1.8mm 4mm 1.8mm 6mm;
            font-size: 5.8pt;
            color: #475569;
            border-top: 1px solid #dcfce7;
        }
        .footer .ttd { display: table; width: 100%; }
        .footer .ttd .left { display: table-cell; width: 55%; vertical-align: top; }
        .footer .ttd .right { display: table-cell; width: 45%; vertical-align: top; text-align: right; }
        .footer strong { color: #064e2a; }
    </style>
</head>
<body>
    <div class="card">
        <div class="stripe"></div>

        <div class="header">
            <div class="institusi">{{ $institusi }}</div>
            <div class="title">KARTU PESERTA PMB</div>
            <div class="periode">T.A. {{ $mhs->tahun_ajaran ?? '-' }} · Gelombang {{ $mhs->gelombang_daftar ?? '-' }}</div>
        </div>

        <div class="body">
            <div class="row">
                <div class="col-foto">
                    <div class="foto">
                        @if (! empty($fotoPath))
                            <img src="{{ $fotoPath }}" style="width:24mm;height:31mm;object-fit:cover;border-radius:1mm;">
                        @else
                            FOTO 3×4
                        @endif
                    </div>
                </div>
                <div class="col-info">
                    <div class="nama">{{ $mhs->nama_lengkap }}</div>
                    <div class="nama-sub">Calon Mahasiswa Baru</div>
                    <div class="info-row"><span class="lbl">NIK</span><span class="val">{{ $mhs->nik ?? '-' }}</span></div>
                    <div class="info-row"><span class="lbl">Email</span><span class="val">{{ $mhs->email }}</span></div>
                    <div class="info-row"><span class="lbl">No. WA</span><span class="val">{{ $mhs->no_wa ?? '-' }}</span></div>
                    <div class="info-row"><span class="lbl">Jenjang</span><span class="val">{{ $mhs->jenjangStudi?->nama ?? '-' }}</span></div>
                    <div class="info-row"><span class="lbl">Jalur</span><span class="val">{{ $mhs->jalurPendaftaran?->nama ?? '-' }}</span></div>
                    <div class="info-row"><span class="lbl">Pilihan 1</span><span class="val">{{ $mhs->pilihanProdi->where('urutan', 1)->first()?->programStudi?->nama ?? '-' }}</span></div>
                    <div class="info-row"><span class="lbl">Pilihan 2</span><span class="val">{{ $mhs->pilihanProdi->where('urutan', 2)->first()?->programStudi?->nama ?? '-' }}</span></div>
                </div>
            </div>

            <div class="bottom-row">
                <div class="bottom-left">
                    <div class="no-peserta-box">
                        <div class="lbl">NOMOR PESERTA</div>
                        <div class="val">{{ $mhs->no_peserta ?? '-' }}</div>
                    </div>
                    @if (! empty($mhs->nim))
                        <div class="nim-row">NIM: <strong>{{ $mhs->nim }}</strong></div>
                    @endif
                </div>
                <div class="bottom-right">
                    @if (! empty($qrSvg))
                        <div class="qr-wrap">
                            {!! $qrSvg !!}
                        </div>
                        <div class="qr-cap">Scan untuk verifikasi</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="ttd">
                <div class="left">
                    <strong>Wajib dibawa</strong> saat tes TPA,<br>wawancara &amp; verifikasi berkas.
                </div>
                <div class="right">
                    {{ $alamat }}<br>
                    {{ $kontak }} · Cetak {{ now()->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
