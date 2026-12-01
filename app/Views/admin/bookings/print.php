<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Reservasi <?= esc($booking['booking_code']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@1,800&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Plus Jakarta Sans', Arial, sans-serif;
      margin: 0;
      padding: 24px 16px;
      background-color: #f1f5f9;
      color: #0f172a;
      font-size: 14px;
    }
    .toolbar {
      max-width: 640px;
      margin: 0 auto 18px auto;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 12px 16px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }
    .toolbar-title {
      font-size: 13px;
      font-weight: 700;
      color: #334155;
    }
    .toolbar-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .btn {
      padding: 9px 16px;
      border: none;
      cursor: pointer;
      border-radius: 7px;
      font-weight: 700;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      transition: opacity 0.15s ease;
    }
    .btn:hover {
      opacity: 0.9;
    }
    .btn:disabled {
      opacity: 0.65;
      cursor: wait;
    }
    .btn-pdf {
      background: #dc2626;
      color: #ffffff;
    }
    .btn-print {
      background: #ea580c;
      color: #ffffff;
    }
    .btn-close {
      background: #475569;
      color: #ffffff;
    }
    .receipt-box {
      max-width: 640px;
      margin: 0 auto;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      padding: 28px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    }
    .header {
      text-align: center;
      border-bottom: 2px solid #0f172a;
      padding-bottom: 14px;
      margin-bottom: 18px;
    }
    .header h2 {
      margin: 0 0 4px 0;
      font-family: 'Kanit', Arial, sans-serif;
      font-style: italic;
      font-weight: 800;
      letter-spacing: -0.02em;
      font-size: 28px;
      color: #0f172a;
    }
    .meta-row {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 8px;
      font-size: 13.5px;
    }
    .table-detail {
      width: 100%;
      border-collapse: collapse;
      margin: 18px 0;
    }
    .table-detail th, .table-detail td {
      border-bottom: 1px solid #e2e8f0;
      padding: 10px 8px;
      text-align: left;
    }
    .table-detail th {
      background-color: #f8fafc;
      color: #334155;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }
    .badge-status {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 700;
    }
    .badge-paid {
      background: #dcfce7;
      color: #166534;
    }
    .badge-unpaid {
      background: #fee2e2;
      color: #991b1b;
    }
    .badge-dp {
      background: #e0f2fe;
      color: #075985;
    }
    .total-row {
      font-size: 17px;
      font-weight: 800;
      text-align: right;
      padding-top: 12px;
      margin-top: 8px;
      border-top: 2px solid #0f172a;
      color: #0f172a;
    }
    .footer {
      text-align: center;
      font-size: 12px;
      color: #64748b;
      margin-top: 22px;
      border-top: 1px dashed #cbd5e1;
      padding-top: 12px;
      line-height: 1.6;
    }
    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }
      .no-print {
        display: none !important;
      }
      .receipt-box {
        border: none;
        box-shadow: none;
        padding: 0;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="toolbar no-print">
    <div class="toolbar-title">Pratinjau Struk Reservasi</div>
    <div class="toolbar-actions">
      <button type="button" id="btnDownloadPdf" class="btn btn-pdf" onclick="downloadReceiptPdf()">
        &#128196; Download PDF
      </button>
      <button type="button" class="btn btn-print" onclick="window.print()">
        &#128424; Print Langsung
      </button>
      <button type="button" class="btn btn-close" onclick="window.close()">
        Tutup
      </button>
    </div>
  </div>

  <div class="receipt-box" id="receiptPdfArea">
    <div class="header">
      <h2>Arena<span style="color:#ea580c;">Sport</span></h2>
      <div style="font-weight:600; color:#334155;">Pusat Gelanggang Olahraga Modern</div>
      <div style="font-size:12px; color:#64748b; margin-top:2px;">Jl. Gelanggang Olahraga No. 88 &bull; Telp: 0812-3456-7890</div>
    </div>

    <div class="meta-row">
      <span>Kode Booking: <strong><?= esc($booking['booking_code']) ?></strong></span>
      <span>Tanggal Cetak: <?= date('d/m/Y H:i') ?></span>
    </div>

    <div class="meta-row">
      <span>Nama Pemesan: <strong><?= esc($booking['customer_name']) ?></strong></span>
      <span>No. HP: <?= esc($booking['customer_phone']) ?></span>
    </div>

    <table class="table-detail">
      <thead>
        <tr>
          <th>Keterangan</th>
          <th>Jadwal Main</th>
          <th>Durasi</th>
          <th style="text-align:right;">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <strong><?= esc($booking['court_name']) ?></strong><br>
            <span style="font-size:12px; color:#64748b;"><?= esc($booking['category_name']) ?> (<?= esc($booking['court_type']) ?>)</span>
          </td>
          <td>
            <?= date('d/m/Y', strtotime($booking['booking_date'])) ?><br>
            <?= substr($booking['start_time'], 0, 5) ?> - <?= substr($booking['end_time'], 0, 5) ?> WIB
          </td>
          <td><?= (int) $booking['total_hours'] ?> Jam</td>
          <td style="text-align:right; font-weight:700;"><?= rupiah($booking['total_price']) ?></td>
        </tr>
      </tbody>
    </table>

    <?php
      $payLabel = 'BELUM LUNAS';
      $payClass = 'badge-unpaid';
      if ($booking['payment_status'] === 'paid') {
        $payLabel = 'LUNAS';
        $payClass = 'badge-paid';
      } elseif ($booking['payment_status'] === 'dp') {
        $payLabel = 'DP (UANG MUKA)';
        $payClass = 'badge-dp';
      }
    ?>
    <div class="meta-row" style="margin-top:12px; align-items:center;">
      <span>Metode Bayar: <strong><?= esc($booking['payment_method']) ?></strong></span>
      <span>Status: <span class="badge-status <?= $payClass ?>"><?= $payLabel ?></span></span>
    </div>

    <div class="total-row">
      TOTAL TAGIHAN: <?= rupiah($booking['total_price']) ?>
    </div>

    <div class="footer">
      <div><strong>Terima kasih atas kunjungan Anda di ArenaSport!</strong></div>
      <div>Harap hadir 15 menit sebelum waktu pemesanan dimulai. Selamat berolahraga!</div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/html2pdf.bundle.min.js') ?>"></script>
  <script>
    function downloadReceiptPdf() {
      const btn = document.getElementById('btnDownloadPdf');
      const element = document.getElementById('receiptPdfArea');
      const filename = 'Struk_ArenaSport_<?= esc($booking['booking_code']) ?>.pdf';

      if (typeof html2pdf === 'undefined') {
        alert('Library PDF gagal dimuat. Silakan coba refresh halaman.');
        return;
      }

      btn.disabled = true;
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Membuat PDF...';

      const opt = {
        margin:       [12, 12, 12, 12],
        filename:     filename,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };

      html2pdf().set(opt).from(element).save().then(function () {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }).catch(function () {
        btn.disabled = false;
        btn.innerHTML = originalText;
        alert('Gagal membuat file PDF. Silakan coba kembali.');
      });
    }
  </script>
</body>
</html>
