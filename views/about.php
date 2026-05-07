<?php /* views/about.php */ ?>

<div class="accordion card-custom" id="accordionAbout">

  <!-- HOBBY -->
  <div class="accordion-item border-0">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobby">
        <i class="bi bi-controller me-2" style="color:var(--gold)"></i> Hobi Saya
      </button>
    </h2>
    <div id="collapseHobby" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <?php
          $hobbies = [
            ['Coding', 'bi-laptop-fill', 'Membangun aplikasi web dan eksplorasi teknologi baru'],
            ['Photography', 'bi-camera-fill', 'Mengabadikan momen dan keindahan alam sekitar'],
            ['Reading', 'bi-book-fill', 'Buku, comic, novel, fiksi ilmiah, dan pengembangan diri'],
            ['Gaming', 'bi bi-joystick', 'Bermain puzzles games dan games lainnya di waktu senggang'],
          ];
          foreach($hobbies as $h): ?>
          <div class="col-md-6">
            <div class="d-flex gap-3 align-items-start p-3 rounded" style="background:rgba(201,168,76,0.07); border-left:3px solid var(--gold)">
              <i class="bi <?= $h[1] ?>" style="font-size:1.5rem; color:var(--gold); margin-top:2px"></i>
              <div>
                <strong style="color:var(--navy)"><?= $h[0] ?></strong>
                <p class="text-muted mb-0" style="font-size:0.85rem"><?= $h[2] ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- FAVORITE MENU -->
  <div class="accordion-item border-0 border-top">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFood">
        <i class="bi bi-egg-fried me-2" style="color:var(--gold)"></i> Favorite Menu
      </button>
    </h2>
    <div id="collapseFood" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <?php
          $foods = [
            ['Nasi Goreng Spesial', '🍳', 'Comfort food terbaik sepanjang masa'],
            ['Bakso Daging', '🍜', 'Hangat dan menyegarkan ketika hujan'],
            ['Mie Ayam Jamur', '🍝', 'Favorit saat hujan deras'],
            ['Jus Alpukat', '🧋', 'Minuman wajib setiap hari'],
          ];
          foreach($foods as $f): ?>
          <div class="col-md-6">
            <div class="d-flex gap-3 align-items-center p-3 rounded" style="background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.06)">
              <span style="font-size:1.8rem"><?= $f[1] ?></span>
              <div>
                <strong style="color:var(--navy); font-size:0.92rem"><?= $f[0] ?></strong>
                <p class="text-muted mb-0" style="font-size:0.8rem"><?= $f[2] ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- PENGALAMAN ORGANISASI -->
  <div class="accordion-item border-0 border-top">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrg">
        <i class="bi bi-people-fill me-2" style="color:var(--gold)"></i> Pengalaman Organisasi
      </button>
    </h2>
    <div id="collapseOrg" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="timeline">
          <?php
          $orgs = [
            ['2026 – Sekarang', 'Staff Litbang', 'LDK Senada', 'Mengembangkan program dan kegiatan keagamaan kampus serta melakukan riset untuk peningkatan kualitas organisasi'],
            ['2026 – 2027', 'Anggota Aktif', 'LDK Senada', 'Berpartisipasi aktif dalam perkembangan organisasi dan kegiatan keagamaan kampus'],
            ['2024 – 2025', 'Staff Media', 'PeTIK Jombang', 'Mengelola media sosial dan desain publikasi pondok pesantren'],
          ];
          foreach($orgs as $o): ?>
          <div class="d-flex gap-3 mb-3 p-3 rounded" style="background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.06)">
            <div style="min-width:110px">
              <span class="badge badge-gold" style="white-space:normal; font-size:0.72rem"><?= $o[0] ?></span>
            </div>
            <div>
              <strong style="color:var(--navy)"><?= $o[1] ?></strong>
              <div style="color:var(--gold); font-size:0.82rem"><?= $o[2] ?></div>
              <p class="text-muted mb-0" style="font-size:0.82rem"><?= $o[3] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

</div>