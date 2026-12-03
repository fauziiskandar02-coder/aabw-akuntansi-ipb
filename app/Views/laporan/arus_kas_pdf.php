<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cash Flow Statement</title>
    <style>
        body { font-family: helvetica, Arial, sans-serif; font-size: 8.5pt; color: #1e293b; }
        .header { text-align: center; margin-bottom: 12px; }
        .header h2 { margin: 0; padding: 0; font-size: 14pt; color: #0f172a; font-weight: bold; }
        .header h3 { margin: 3px 0; font-size: 10.5pt; color: #334155; font-weight: bold; }
        .header p { margin: 2px 0 0 0; font-size: 8pt; color: #64748b; }
        .divider { border-bottom: 1.5px solid #0284c7; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th { background-color: #e2e8f0; border: 0.5px solid #94a3b8; padding: 5px 4px; font-size: 8.5pt; text-align: left; font-weight: bold; color: #0f172a; }
        td { border: 0.5px solid #cbd5e1; padding: 4px 5px; font-size: 8pt; color: #1e293b; }
        .sub-header td { background-color: #f8fafc; font-weight: bold; color: #334155; }
        .text-right { text-align: right; }
        .text-danger { color: #b91c1c; }
        .total-row td { background-color: #f1f5f9; font-weight: bold; border-top: 1px solid #475569; color: #0f172a; }
        .net-row td { background-color: #e0f2fe; font-weight: bold; font-size: 9pt; color: #0369a1; border-top: 1.5px solid #0284c7; border-bottom: 2px solid #0284c7; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PERUSAHAAN AKN-IPB</h2>
        <h3>CASH FLOW STATEMENT</h3>
        <p>Period: <?= !empty($tgl_awal) ? date('d F Y', strtotime($tgl_awal)) : 'Start' ?> to <?= !empty($tgl_akhir) ? date('d F Y', strtotime($tgl_akhir)) : 'End' ?></p>
    </div>
    <div class="divider"></div>

    <?php
    $totOpMasuk  = array_sum(array_column($operasionalMasuk, 'nilai'));
    $totOpKeluar = array_sum(array_column($operasionalKeluar, 'nilai'));
    $netOperasi  = $totOpMasuk - $totOpKeluar;

    $totInvMasuk  = array_sum(array_column($investasiMasuk, 'nilai'));
    $totInvKeluar = array_sum(array_column($investasiKeluar, 'nilai'));
    $netInvestasi = $totInvMasuk - $totInvKeluar;

    $netKas = $netOperasi + $netInvestasi;
    ?>

    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr style="background-color: #e2e8f0;">
                <th colspan="2"><strong>A. CASH FLOWS FROM OPERATING ACTIVITIES</strong></th>
            </tr>
        </thead>
        <tbody>
            <tr class="sub-header">
                <td colspan="2"><strong>Operating Cash Receipts:</strong></td>
            </tr>
            <?php if (empty($operasionalMasuk)) : ?>
                <tr>
                    <td colspan="2" style="color: #64748b;">No operating cash receipts recorded</td>
                </tr>
            <?php else : ?>
                <?php foreach ($operasionalMasuk as $om) : ?>
                    <tr>
                        <td width="72%">&nbsp;&nbsp;&nbsp;<?= esc($om['deskripsi']) ?></td>
                        <td width="28%" class="text-right">Rp <?= number_format($om['nilai'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <tr class="sub-header">
                <td colspan="2"><strong>Operating Cash Disbursements:</strong></td>
            </tr>
            <?php if (empty($operasionalKeluar)) : ?>
                <tr>
                    <td colspan="2" style="color: #64748b;">No operating cash disbursements recorded</td>
                </tr>
            <?php else : ?>
                <?php foreach ($operasionalKeluar as $ok) : ?>
                    <tr>
                        <td width="72%">&nbsp;&nbsp;&nbsp;<?= esc($ok['deskripsi']) ?></td>
                        <td width="28%" class="text-right text-danger">( Rp <?= number_format($ok['nilai'], 0, ',', '.') ?> )</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <tr class="total-row">
                <td width="72%"><strong>Net Cash Flows from Operating Activities</strong></td>
                <td width="28%" class="text-right"><strong>Rp <?= number_format($netOperasi, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>

        <thead>
            <tr style="background-color: #e2e8f0;">
                <th colspan="2"><strong>B. CASH FLOWS FROM INVESTING &amp; FINANCING ACTIVITIES</strong></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($investasiMasuk) && empty($investasiKeluar)) : ?>
                <tr>
                    <td colspan="2" style="color: #64748b;">No investing or financing cash flows recorded</td>
                </tr>
            <?php else : ?>
                <?php foreach ($investasiMasuk as $im) : ?>
                    <tr>
                        <td width="72%">&nbsp;&nbsp;&nbsp;<?= esc($im['deskripsi']) ?></td>
                        <td width="28%" class="text-right">Rp <?= number_format($im['nilai'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php foreach ($investasiKeluar as $ik) : ?>
                    <tr>
                        <td width="72%">&nbsp;&nbsp;&nbsp;<?= esc($ik['deskripsi']) ?></td>
                        <td width="28%" class="text-right text-danger">( Rp <?= number_format($ik['nilai'], 0, ',', '.') ?> )</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            <tr class="total-row">
                <td width="72%"><strong>Net Cash Flows from Investing / Financing Activities</strong></td>
                <td width="28%" class="text-right"><strong>Rp <?= number_format($netInvestasi, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>

        <tfoot>
            <tr class="net-row">
                <td width="72%"><strong>NET INCREASE / (DECREASE) IN CASH (ENDING BALANCE):</strong></td>
                <td width="28%" class="text-right"><strong>Rp <?= number_format($netKas, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
