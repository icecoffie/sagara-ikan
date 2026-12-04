<?php if (!defined('SAGARA_APP')) { http_response_code(403); exit('Forbidden'); } ?>
<div class="panel" style="max-width:720px;">
  <div class="panel-head">
    <h2>Detail Masukan</h2>
    <a href="<?= url('feedback') ?>" class="btn secondary sm"><ion-icon name="arrow-back-outline"></ion-icon> Kembali</a>
  </div>
  <div class="panel-body">
    <div class="detail-grid">
      <div class="detail-row"><span class="detail-label">Nama</span><span><?= e($item['name']) ?></span></div>
      <div class="detail-row"><span class="detail-label">Email</span><span><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a></span></div>
      <div class="detail-row"><span class="detail-label">Telepon</span><span><?= $item['phone'] !== '' ? e($item['phone']) : '-' ?></span></div>
      <div class="detail-row"><span class="detail-label">Waktu</span><span><?= e(date('d M Y H:i', strtotime($item['created_at']))) ?></span></div>
    </div>
    <div style="margin-top:18px;">
      <span class="detail-label" style="display:block;margin-bottom:6px;">Pesan</span>
      <div class="message-box"><?= nl2br(e($item['message'])) ?></div>
    </div>
    <div style="margin-top:20px;display:flex;gap:10px;">
      <a class="btn" href="mailto:<?= e($item['email']) ?>?subject=Balasan%20untuk%20<?= rawurlencode($item['name']) ?>"><ion-icon name="mail-outline"></ion-icon> Balas via Email</a>
      <?php if (!empty($item['phone']) && can('feedback.view')): ?>
        <a class="btn secondary" target="_blank" href="https://wa.me/<?= e(preg_replace('/^0/', '62', preg_replace('/\D/', '', $item['phone']))) ?>"><ion-icon name="logo-whatsapp"></ion-icon> WhatsApp</a>
      <?php endif; ?>
      <?php if (can('feedback.delete')): ?>
        <form method="post" action="<?= url('feedback/delete/' . $item['id']) ?>" style="margin-left:auto" onsubmit="return confirm('Hapus masukan ini?')"><?= Csrf::field() ?><button class="btn danger"><ion-icon name="trash-outline"></ion-icon> Hapus</button></form>
      <?php endif; ?>
    </div>
  </div>
</div>
