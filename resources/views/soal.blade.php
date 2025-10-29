<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Finance - SOAL DEVELOPER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        /* Header */
        .header-wrapper {
            background: white;
            border-bottom: 3px solid #0d6efd;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        .header-title {
            font-weight: 700;
            color: #212529;
            letter-spacing: 0.5px;
        }
        .confidential {
            background: linear-gradient(90deg, #0d6efd, #004aad);
            color: white;
            font-weight: bold;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 6px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
            margin-bottom: 1.8rem;
            overflow: hidden;
        }

        /* Modern card header style */
        .card-header {
            background: linear-gradient(90deg, #0d6efd, #003b95);
            color: #fff;
            padding: 0.9rem 1.2rem;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.2px;
            border-bottom: none;
        }

        /* Tables */
        .table {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }
        .table th {
            background-color: #e9ecef;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Boxes */
        .calc-box {
            background: #f8fafc;
            border-left: 5px solid #0d6efd;
            padding: 15px 18px;
            border-radius: 10px;
            font-family: 'Fira Code', monospace;
            font-size: 0.95rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .result-box {
            background: linear-gradient(135deg, #007bff, #004aad);
            color: white;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 700;
        }

        /* SQL Query Block */
        .query-container {
            position: relative;
            background: #1e1e1e;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            margin-top: 15px;
        }
        .query-header {
            background: #2d2d2d;
            color: #ccc;
            padding: 10px 16px;
            font-size: 0.85rem;
            font-family: 'Fira Code', monospace;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .copy-btn {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 4px 10px;
            font-size: 0.75rem;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .copy-btn:hover { background: #004aad; transform: scale(1.05); }

        pre[class*="language-"] {
            margin: 0 !important;
            padding: 15px !important;
            font-family: 'Fira Code', monospace !important;
            font-size: 0.85rem !important;
            line-height: 1.5 !important;
        }

        /* Footer */
        .footer-confidential {
            font-size: 0.85rem;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 15px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .calc-box, .result-box { font-size: 0.85rem; }
            .header-title { font-size: 1.2rem; text-align: center; width: 100%; }
        }
    </style>
</head>
<body>
<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 header-wrapper">
        <h3 class="header-title mb-2 mb-md-0">SOAL DEVELOPER</h3>
        <div class="confidential">© Vnz</div>
    </div>

    <!-- SOAL 1 -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-calculator"></i> Soal 1 — Perhitungan Kredit
        </div>
        <div class="card-body">
            <p>Pak Sugus ingin membeli mobil Avanza dengan cara kredit pada IMS Finance, dengan harga mobil 240 juta. Pak Sugus membayar Down Payment senilai 20% dari harga mobil tersebut. Kemudian akan dicicil selama 1,5 tahun. Buatlah aplikasi simple untuk menghitung angsuran yang harus dibayarkan setiap bulannya oleh Pak Sugus.</p>

            <table class="table table-bordered table-sm mb-4">
                <thead><tr><th>KONTRAK_NO</th><th>CLIENT NAME</th><th>OTR</th></tr></thead>
                <tbody><tr><td><strong>AGR00001</strong></td><td>SUGUS</td><td>Rp {{ number_format($kontrak->otr, 0, ',', '.') }}</td></tr></tbody>
            </table>

            <div class="row g-4">
                <div class="col-lg-5">
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-calculator me-1"></i> PERHITUNGAN ANGSURAN</h6>
                    <div class="calc-box">
                        <strong>OTR</strong> = Rp {{ number_format($kontrak->otr, 0, ',', '.') }}<br>
                        <strong>DP (20% × OTR)</strong> = Rp {{ number_format($dp, 0, ',', '.') }}<br>
                        <strong>Pokok Pinjaman (OTR - DP)</strong> = Rp {{ number_format($pokok, 0, ',', '.') }}<br>
                        <strong>Tenor</strong> = 1,5 tahun (18 bulan)<br>
                        <strong>Bunga</strong> = 14% per tahun <small class="text-muted">(12 bulan &lt; tenor ≤ 24 bulan)</small>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-cogs me-1"></i> RUMUS</h6>
                    <div class="calc-box">
                        Angsuran Pokok (Pokok ÷ 18 bulan) = {{ number_format($pokok, 0, ',', '.') }} ÷ 18 = <strong>Rp {{ number_format($pokok / 18, 0, ',', '.') }}</strong><br>
                        Total Bunga (Pokok × Bunga × Tenor (tahun))= {{ number_format($pokok, 0, ',', '.') }} × 14% × 1,5 = <strong>Rp {{ number_format($pokok * 0.14 * 1.5, 0, ',', '.') }}</strong><br>
                        Angsuran Bunga (Total Bunga ÷ 18 bulan) = {{ number_format($pokok * 0.14 * 1.5, 0, ',', '.') }} ÷ 18 = <strong>Rp {{ number_format(($pokok * 0.14 * 1.5) / 18, 0, ',', '.') }}</strong><br>
                        <strong>ANGSURAN TOTAL (Angsuran Pokok + Angsuran Bunga)</strong> = Rp {{ number_format($angsuran, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="result-box mt-4">
                ANGSURAN PER BULAN: <br>
                <span class="fs-3">Rp {{ number_format($angsuran, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- SOAL 2 -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-coins"></i> Soal 2 — Total Angsuran Jatuh Tempo
        </div>
        <div class="card-body">
            <p>Buat query untuk menampilkan total angsuran dengan client Sugus yang sudah jatuh tempo per tanggal 14 Agustus 2024.</p>
            <table class="table table-bordered table-sm">
                <thead><tr><th>KONTRAK NO</th><th>CLIENT NAME</th><th>TOTAL ANGSURAN JATUH TEMPO</th></tr></thead>
                <tbody><tr><td><strong>AGR00001</strong></td><td>SUGUS</td><td class="text-danger fw-bold fs-5">Rp {{ number_format($totalJatuhTempo, 0, ',', '.') }}</td></tr></tbody>
            </table>

            <div class="query-container">
                <div class="query-header">
                    <span>Query SQL (Total Jatuh Tempo)</span>
                    <button class="copy-btn" onclick="copyCode(this)">Copy</button>
                </div>
                <pre><code class="language-sql">
SELECT SUM(angsuran_per_bulan) AS total_jatuh_tempo
FROM jadwal_angsuran
WHERE kontrak_no = 'AGR00001'
  AND tanggal_jatuh_tempo &lt;= '2024-08-14';
                </code></pre>
            </div>
        </div>
    </div>

    <!-- SOAL 3 -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-clock"></i> Soal 3 — Perhitungan Denda Keterlambatan
        </div>
        <div class="card-body">
            <p>Pak Sugus sudah melakukan pembayaran tepat waktu sampai Mei 2024, namun belum membayar angsuran Juni 2024 sampai dengan 14 Agustus 2024. Denda per hari 0,1% berdasarkan angsuran yang belum dibayarkan.</p>

            <p class="text-muted small mb-3"><strong>Denda = 0,1% × Angsuran × Hari Keterlambatan</strong></p>
            <table class="table table-bordered table-sm">
                <thead><tr><th>KONTRAK NO</th><th>CLIENT NAME</th><th>INSTALLMENT NO</th><th>HARI</th><th>TOTAL DENDA</th></tr></thead>
                <tbody>
                    @forelse($denda as $d)
                    <tr>
                        <td><strong>AGR00001</strong></td>
                        <td>SUGUS</td>
                        <td class="text-center">{{ $d->installment_no }}</td>
                        <td class="text-warning text-center">{{ $d->hari_keterlambatan }}</td>
                        <td class="text-danger fw-bold">Rp {{ number_format($d->total_denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada denda</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="query-container">
                <div class="query-header">
                    <span>Query SQL (Denda Keterlambatan)</span>
                    <button class="copy-btn" onclick="copyCode(this)">Copy</button>
                </div>
                <pre><code class="language-sql">
SELECT 
    angsuran_ke AS installment_no,
    ('2024-08-14'::date - tanggal_jatuh_tempo) AS hari_keterlambatan,
    (12907000 * 0.001 * ('2024-08-14'::date - tanggal_jatuh_tempo))::int AS total_denda
FROM jadwal_angsuran
WHERE kontrak_no = 'AGR00001'
  AND tanggal_jatuh_tempo > '2024-05-25'
  AND tanggal_jatuh_tempo &lt;= '2024-08-14';
                </code></pre>
            </div>
        </div>
    </div>

    <div class="text-center footer-confidential">
        Vira Nur Zahra
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/prism.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-sql.min.js"></script>
<script>
function copyCode(button) {
    const code = button.closest('.query-container').querySelector('code').innerText;
    navigator.clipboard.writeText(code).then(() => {
        button.innerText = 'Copied!';
        setTimeout(() => button.innerText = 'Copy', 2000);
    });
}
</script>
</body>
</html>
