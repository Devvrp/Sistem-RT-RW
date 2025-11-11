<!-- views/surat/print.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat - <?= htmlspecialchars($surat['jenis_surat']) ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            
            @page {
                margin: 2cm;
            }
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            max-width: 21cm;
            margin: 0 auto;
            padding: 20px;
        }
        
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        .kop-surat h2 {
            margin: 5px 0;
            font-size: 18pt;
            font-weight: bold;
        }
        
        .kop-surat p {
            margin: 2px 0;
            font-size: 11pt;
        }
        
        .nomor-surat {
            text-align: center;
            margin: 20px 0;
        }
        
        .nomor-surat u {
            font-weight: bold;
        }
        
        .isi-surat {
            text-align: justify;
            margin: 20px 0;
        }
        
        .isi-surat p {
            margin: 15px 0;
            text-indent: 50px;
        }
        
        .identitas {
            margin-left: 100px;
        }
        
        .identitas table {
            border-collapse: collapse;
        }
        
        .identitas td {
            padding: 3px 10px;
            vertical-align: top;
        }
        
        .ttd {
            margin-top: 50px;
            margin-left: 50%;
            text-align: center;
        }
        
        .ttd-space {
            margin: 80px 0 10px 0;
        }
        
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn-print:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print no-print">🖨️ Cetak Surat</button>
    
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>PEMERINTAH KOTA [NAMA KOTA]</h2>
        <h2>KECAMATAN [NAMA KECAMATAN]</h2>
        <h2>KELURAHAN [NAMA KELURAHAN]</h2>
        <p><strong>RT 001 / RW 005</strong></p>
        <p>Alamat: Jl. Contoh No. 123, Kode Pos 12345</p>
        <p>Email: rt001@email.com | Telp: (021) 12345678</p>
    </div>
    
    <!-- NOMOR SURAT -->
    <div class="nomor-surat">
        <p>
            <u><strong><?= strtoupper(htmlspecialchars($surat['jenis_surat'])) ?></strong></u>
        </p>
        <p>
            Nomor: <?= $surat['nomor_surat'] ?? sprintf('%03d/RT-001/SK/%s', $surat['id'], date('m/Y')) ?>
        </p>
    </div>
    
    <!-- ISI SURAT -->
    <div class="isi-surat">
        <p>Yang bertanda tangan di bawah ini Ketua RT 001 / RW 005 Kelurahan [Nama Kelurahan], 
           Kecamatan [Nama Kecamatan], Kota [Nama Kota], dengan ini menerangkan bahwa:</p>
        
        <div class="identitas">
            <table>
                <tr>
                    <td width="150">Nama</td>
                    <td width="20">:</td>
                    <td><strong><?= strtoupper(htmlspecialchars($warga['nama'])) ?></strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($warga['nik']) ?></td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($warga['tempat_lahir']) ?>, <?= date('d F Y', strtotime($warga['tanggal_lahir'])) ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td><?= $warga['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($warga['pekerjaan'] ?: '-') ?></td>
                </tr>
                <tr>
                    <td>Status Perkawinan</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($warga['status_perkawinan'] ?: '-') ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($warga['alamat']) ?>, RT <?= htmlspecialchars($warga['rt']) ?> / RW <?= htmlspecialchars($warga['rw']) ?></td>
                </tr>
            </table>
        </div>
        
        <?php if ($surat['jenis_surat'] === 'Surat Keterangan Domisili'): ?>
        <p>Bahwa benar yang bersangkutan adalah warga RT 001 / RW 005 dan berdomisili di alamat tersebut di atas.</p>
        
        <?php elseif ($surat['jenis_surat'] === 'Surat Pengantar Nikah'): ?>
        <p>Bahwa benar yang bersangkutan adalah warga RT 001 / RW 005 dan bermaksud untuk melangsungkan pernikahan.</p>
        
        <?php elseif ($surat['jenis_surat'] === 'Surat Keterangan Usaha'): ?>
        <p>Bahwa benar yang bersangkutan adalah warga RT 001 / RW 005 dan memiliki usaha di alamat tersebut di atas.</p>
        
        <?php elseif ($surat['jenis_surat'] === 'Surat Keterangan Tidak Mampu'): ?>
        <p>Bahwa benar yang bersangkutan adalah warga RT 001 / RW 005 yang kurang mampu secara ekonomi dan layak mendapat bantuan.</p>
        
        <?php else: ?>
        <p>Bahwa benar yang bersangkutan adalah warga RT 001 / RW 005.</p>
        <?php endif; ?>
        
        <p>Surat keterangan ini dibuat untuk keperluan: <strong><?= htmlspecialchars($surat['keperluan']) ?></strong></p>
        
        <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>
    
    <!-- TANGGAL & TTD -->
    <div class="ttd">
        <p>[Nama Kota], <?= date('d F Y') ?></p>
        <p><strong>Ketua RT 001</strong></p>
        
        <div class="ttd-space">
            <!-- Materai & TTD -->
        </div>
        
        <p class="ttd-nama">( [NAMA KETUA RT] )</p>
    </div>
    
    <!-- FOOTER INFO -->
    <div style="margin-top: 50px; font-size: 10pt; text-align: center; color: #666;">
        <p style="border-top: 1px solid #ddd; padding-top: 10px;">
            Surat ini dicetak pada: <?= date('d F Y, H:i') ?> WIB | 
            Diproses oleh: <?= htmlspecialchars(AuthHelper::user()['nama']) ?>
        </p>
    </div>
    
    <script>
        // Auto print dialog on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>