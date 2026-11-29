<?php if (session()->getFlashdata('success')): ?>
  <div class="rounded-lg border border-success bg-success-container px-4 py-3 flex items-start gap-2.5" role="status">
    <span class="material-symbols-outlined text-success text-title-lg shrink-0" aria-hidden="true">check_circle</span>
    <span class="font-body text-label-md text-on-success-container"><?= esc(session()->getFlashdata('success')) ?></span>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="rounded-lg border border-danger bg-danger-container px-4 py-3 flex items-start gap-2.5" role="alert">
    <span class="material-symbols-outlined text-danger text-title-lg shrink-0" aria-hidden="true">error</span>
    <span class="font-body text-label-md text-on-danger-container"><?= esc(session()->getFlashdata('error')) ?></span>
  </div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (is_array($errors) && $errors !== []): ?>
  <div class="rounded-lg border border-danger bg-danger-container p-4 flex items-start gap-3" role="alert">
    <span class="material-symbols-outlined text-danger text-title-lg shrink-0" aria-hidden="true">error</span>
    <div class="flex flex-col gap-1">
      <span class="font-body text-label-lg text-on-danger-container">Mohon periksa kembali isian berikut:</span>
      <ul class="list-disc pl-4 font-body text-body-sm text-on-danger-container">
        <?php foreach ($errors as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>

