<?php if (!defined('SAGARA_APP')) { http_response_code(403); exit('Forbidden'); } ?>
<div class="panel">
  <div class="panel-head">
    <h2>Masukan Pelanggan</h2>
    <div class="toolbar">
      <form method="get" action="<?= url('feedback') ?>">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama/email/pesan...">
        <button class="btn secondary sm" type="submit"><ion-icon name="search-outline"></ion-icon></button>
      </form>
    </div>
  </div>
  <div class="panel-body" style="padding:0;">
    <div class="table-wrap"><table class="data">
      <thead><tr><th>Status</th><th>Nama</th><th>Kontak</th><th>Pesan</th><th>Waktu</th><th class="actions">Aksi</th></tr></thead>
      <tbody>
        <?php if ($items): foreach ($items as $f): ?>
          <tr>
            <td>
              <?php if ((int) $f['is_read'] === 0): ?>
                <span class="badge amber">Baru</span>
              <?php else: ?>
                <span class="badge gray">Dibaca</span>
              <?php endif; ?>
            </td>
            <td><b<?= (int) $f['is_read'] === 0 ? ' style="color:var(--clr-secondary)"' : '' ?>><?= e($f['name']) ?></b></td>
            <td style="font-size:13px;">
              <div><?= e($f['email']) ?></div>
              <?php if (!empty($f['phone'])): ?><div style="color:var(--clr-muted)"><?= e($f['phone']) ?></div><?php endif; ?>
            </td>
            <td style="color:var(--clr-muted);font-size:13px;max-width:360px;">
              <?= e(mb_strimwidth($f['message'], 0, 90, '…')) ?>
            </td>
            <td style="font-size:13px;"><?= e(date('d M Y H:i', strtotime($f['created_at']))) ?></td>
            <td class="actions">
              <a class="btn secondary sm" href="<?= url('feedback/show/' . $f['id']) ?>"><ion-icon name="eye-outline"></ion-icon></a>
              <?php if (can('feedback.delete')): ?>
                <form method="post" action="<?= url('feedback/delete/' . $f['id']) ?>" style="display:inline" onsubmit="return confirm('Hapus masukan ini?')"><?= Csrf::field() ?><button class="btn danger sm"><ion-icon name="trash-outline"></ion-icon></button></form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; else: ?>
          <tr><td colspan="6" class="empty">Belum ada masukan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?= pagination_links($p, 'feedback') ?>
