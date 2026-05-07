<?php /* views/contact.php */ ?>

<div class="row g-3 mb-4">
  <?php
  $contacts = [
    ['Instagram',  'bi-instagram',  '#E1306C', '@_plmbani_',      'https://www.instagram.com/_plmbani_/'],
    ['GitHub',     'bi-github',     '#333',    'github.com/AzizAl-05', 'https://github.com/AzizAl-05'],
    ['LinkedIn',   'bi-linkedin',   '#0077B5', 'Abdul Aziz Al Palembani',           'https://www.linkedin.com/in/abdul-aziz-al-palembani/'],
    ['Email',      'bi-envelope-fill','#c9a84c','azizalpalembani@gmail.com',    'mailto:azizalpalembani@gmail.com'],
    ['WhatsApp',   'bi-whatsapp',   '#25D366', '+62 895-3226-92911',  'https://wa.me/62895322692911'],
    ['YouTube',    'bi-youtube',    '#FF0000', 'Abdul Aziz Al Palembani',    'https://www.youtube.com/@AzizPetik'],
  ];
  foreach($contacts as $c): ?>
  <div class="col-6 col-md-4">
    <div class="contact-icon-card h-100">
      <i class="bi <?= $c[1] ?>" style="color:<?= $c[2] ?>"></i>
      <p><?= $c[0] ?></p>
      <a href="<?= $c[4] ?>" target="_blank"><?= $c[3] ?></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

