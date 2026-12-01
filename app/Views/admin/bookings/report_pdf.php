<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Laporan Reservasi ArenaSport') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
      font-size: 13px;
    }
    .toolbar {
      max-width: 1020px;
      margin: 0 auto 18px auto;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 12px 18px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }
    .toolbar-title {
      font-size: 14px;
      font-weight: 700;
      color: #1e293b;
    }
    .toolbar-sub {
      font-size: 12px;
      color: #64748b;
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
    .report-sheet {
      max-width: 1020px;
      margin: 0 auto;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 28px 32px;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
    }
    .report-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 2.5px solid #0f172a;
      padding-bottom: 14px;
      margin-bottom: 18px;
      gap: 16px;
    }
    .brand-title {
      margin: 0;
      font-family: 'Kanit', Arial, sans-serif;
      font-style: italic;
      font-weight: 800;
      font-size: 28px;
      letter-spacing: -0.02em;
      color: #0f172a;
      line-height: 1;
    }
    .brand-sub {
      margin-top: 4px;
      font-size: 12px;
      color: #475569;
    }
    .report-meta {
      text-align: right;
      font-size: 12px;
      color: #334155;
      line-height: 1.6;
    }
    .report-meta h3 {
      margin: 0 0 4px 0;
      font-size: 16px;
      font-weight: 800;
      color: #0f172a;
      text-transform: uppercase;
    }
    .filter-info {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 8px 12px;
      margin-bottom: 16px;
      font-size: 12px;
      color: #334155;
    }
    .summary-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 18px;
    }
    .summary-card {
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      border-radius: 8px;
      padding: 10px 14px;
    }
    .summary-label {
      font-size: 11px;
      font-weight: 600;
      color: #64748b;
      text-transform: uppercase;
      margin-bottom: 4px;
    }
    .summary-value {
      font-size: 17px;
      font-weight: 800;
      color: #0f172a;
    }
    .summary-value.revenue {
      color: #15803d;
    }
    table.report-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 11.5px;
    }
    table.report-table th,
    table.report-table td {
      border: 1px solid #cbd5e1;
      padding: 7px 8px;
      text-align: left;
      vertical-align: top;
    }
    table.report-table th {
      background-color: #0f172a;
      color: #ffffff;
      font-weight: 700;
      font-size: 10.5px;
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }
    table.report-table tbody tr:nth-child(even) {
      background-color: #f8fafc;
    }
    .text-right {
      text-align: right !important;
    }
    .text-center {
      text-align: center !important;
    }
    .pill {
      display: inline-block;
      padding: 2px 7px;
      border-radius: 4px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
    }
    .pill-confirmed { background: #dcfce7; color: #166534; }
    .pill-completed { background: #dbeafe; color: #1e40af; }
    .pill-pending   { background: #fef3c7; color: #92400e; }
    .pill-cancelled { background: #fee2e2; color: #991b1b; }
    .pill-paid      { background: #dcfce7; color: #166534; }
    .pill-dp        { background: #e0f2fe; color: #075985; }
    .pill-unpaid    { background: #fee2e2; color: #991b1b; }
    .report-footer {
      margin-top: 22px;
      padding-top: 12px;
      border-top: 1px dashed #cbd5e1;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      font-size: 11.5px;
      color: #64748b;
    }
    .sign-box {
      text-align: center;
      color: #0f172a;
    }
    .sign-line {
      margin-top: 42px;
      border-top: 1px solid #334155;
      padding-top: 4px;
      min-width: 170px;
      font-weight: 700;
    }
    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }
      .no-print {
        display: none !important;
      }
      .report-sheet {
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
    <div>
      <div class="toolbar-title">Pratinjau Laporan Reservasi PDF</div>
      <div class="toolbar-sub">Klik "Download PDF" untuk langsung menyimpan laporan sebagai file PDF.</div>
    </div>
    <div class="toolbar-actions">
      <button type="button" id="btnDownloadReportPdf" class="btn btn-pdf" onclick="downloadReportPdf()">
        &#128196; Download PDF
      </button>
      <button type="button" class="btn btn-print" onclick="window.print()">
        &#128424; Print Browser
      </button>
      <button type="button" class="btn btn-close" onclick="window.close()">
        Tutup
      </button>
    </div>
  </div>

  <div class="report-sheet" id="reportPdfArea">
    <div class="report-header">
      <div>
        <h1 class="brand-title">Arena<span style="color:#ea580c;">Sport</span></h1>
        <div class="brand-sub">Pusat Gelanggang Olahraga Modern &bull; Jl. Gelanggang Olahraga No. 88</div>
      </div>
      <div class="report-meta">
        <h3>Laporan Data Reservasi</h3>
        <div>Dicetak: <?= date('d/m/Y H:i') ?> WIB</div>
        <div>Admin: <?= esc(session()->get('full_name') ?? 'Administrator') ?></div>
      </div>
    </div>

    <?php
      $activeFilters = [];
      if (!empty($filters['date'])) {
        $activeFilters[] = 'Tanggal: <strong>' . esc($filters['date']) . '</strong>';
      }
      if (!empty($courtName)) {
        $activeFilters[] = 'Lapangan: <strong>' . esc($courtName) . '</strong>';
      }
      if (!empty($filters['status'])) {
        $activeFilters[] = 'Status: <strong>' . esc(ucfirst($filters['status'])) . '</strong>';
      }
      if (!empty($filters['search'])) {
        $activeFilters[] = 'Kata Kunci: <strong>' . esc($filters['search']) . '</strong>';
      }
    ?>
    <div class="filter-info">
      <strong>Cakupan Data:</strong>
      <?= !empty($activeFilters) ? implode(' &nbsp;|&nbsp; ', $activeFilters) : 'Seluruh Data Reservasi' ?>
    </div>

    <div class="summary-grid">
      <div class="summary-card">
        <div class="summary-label">Total Reservasi</div>
        <div class="summary-value"><?= count($bookings) ?> Data</div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Terkonfirmasi / Selesai</div>
        <div class="summary-value"><?= (int) $confirmedCount ?></div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Menunggu / Batal</div>
        <div class="summary-value"><?= (int) $pendingCount ?> / <?= (int) $cancelledCount ?></div>
      </div>
      <div class="summary-card">
        <div class="summary-label">Total Pendapatan (Lunas)</div>
        <div class="summary-value revenue"><?= rupiah($totalRevenue) ?></div>
      </div>
    </div>

    <table class="report-table">
      <thead>
        <tr>
          <th class="text-center" style="width:32px;">No</th>
          <th style="width:125px;">Kode Booking</th>
          <th>Lapangan</th>
          <th style="width:130px;">Jadwal Main</th>
          <th>Pemesan &amp; HP</th>
          <th class="text-center" style="width:88px;">Pembayaran</th>
          <th class="text-center" style="width:88px;">Status</th>
          <th class="text-right" style="width:105px;">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($bookings)): ?>
          <tr>
            <td colspan="8" class="text-center" style="padding:24px; color:#64748b;">
              Tidak ada data reservasi pada cakupan filter ini.
            </td>
          </tr>
        <?php else: ?>
          <?php $no = 1; foreach ($bookings as $b): ?>
            <?php
              $statusMap = [
                'confirmed' => ['Terkonfirmasi', 'pill-confirmed'],
                'completed' => ['Selesai', 'pill-completed'],
                'pending'   => ['Menunggu', 'pill-pending'],
                'cancelled' => ['Dibatalkan', 'pill-cancelled'],
              ];
              $st = $statusMap[$b['status']] ?? [ucfirst($b['status']), 'pill-pending'];

              $payMap = [
                'paid'   => ['Lunas', 'pill-paid'],
                'dp'     => ['DP', 'pill-dp'],
                'unpaid' => ['Belum Lunas', 'pill-unpaid'],
              ];
              $py = $payMap[$b['payment_status']] ?? ['Belum Lunas', 'pill-unpaid'];
            ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td>
                <strong style="font-family:Consolas, monospace;"><?= esc($b['booking_code']) ?></strong>
                <div style="font-size:10px; color:#64748b;"><?= date('d/m/Y H:i', strtotime($b['created_at'])) ?></div>
              </td>
              <td>
                <strong><?= esc($b['court_name']) ?></strong>
                <div style="font-size:10px; color:#64748b;"><?= esc($b['category_name']) ?></div>
              </td>
              <td>
                <strong><?= date('d/m/Y', strtotime($b['booking_date'])) ?></strong>
                <div style="font-size:10.5px; color:#334155;">
                  <?= substr($b['start_time'], 0, 5) ?> - <?= substr($b['end_time'], 0, 5) ?> WIB (<?= (int) $b['total_hours'] ?>j)
                </div>
              </td>
              <td>
                <strong><?= esc($b['customer_name']) ?></strong>
                <div style="font-size:10.5px; color:#475569;"><?= esc($b['customer_phone']) ?></div>
              </td>
              <td class="text-center">
                <span class="pill <?= $py[1] ?>"><?= $py[0] ?></span>
                <div style="font-size:9.5px; color:#64748b; margin-top:2px;"><?= esc($b['payment_method']) ?></div>
              </td>
              <td class="text-center">
                <span class="pill <?= $st[1] ?>"><?= $st[0] ?></span>
              </td>
              <td class="text-right" style="font-weight:700; white-space:nowrap;">
                <?= rupiah($b['total_price']) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="report-footer">
      <div>
        <div>Dokumen ini dihasilkan secara otomatis oleh Sistem Reservasi ArenaSport.</div>
        <div>Waktu cetak sistem: <?= date('d F Y, H:i:s') ?> WIB</div>
      </div>
      <div class="sign-box">
        <div>Mengetahui,</div>
        <div class="sign-line"><?= esc(session()->get('full_name') ?? 'Administrator ArenaSport') ?></div>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/html2pdf.bundle.min.js') ?>"></script>
  <script>
    function downloadReportPdf() {
      const btn = document.getElementById('btnDownloadReportPdf');
      const element = document.getElementById('reportPdfArea');
      const filename = 'Laporan_Reservasi_ArenaSport_<?= date('Y-m-d') ?>.pdf';

      if (typeof html2pdf === 'undefined') {
        alert('Library PDF gagal dimuat. Silakan coba refresh halaman.');
        return;
      }

      btn.disabled = true;
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Membuat PDF...';

      const opt = {
        margin:       [10, 10, 10, 10],
        filename:     filename,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' },
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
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
