<?php
$navLinks = [
    'new'     => ['url' => 'admin/request',                 'label' => 'New Work Request'],
    'ongoing' => ['url' => 'admin/request/ongoing',          'label' => 'Proposed Request'],
    'open'    => ['url' => 'admin/request/open_request',     'label' => 'Open Work Request'],
    'expired' => ['url' => 'admin/request/expired_request',  'label' => 'Expired Request'],
];
$currentTab = $tab ?? '';
?>
<?php foreach ($navLinks as $key => $link): ?>
    <a class="btn btn-xs <?= $currentTab === $key ? 'btn-primary' : 'btn-default' ?>"
       href="<?= base_url($link['url']) ?>">
        <?= $link['label'] ?>
    </a>
<?php endforeach; ?>