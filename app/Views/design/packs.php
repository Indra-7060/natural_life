<div class="option-list">
  <?php $selected = false; foreach (($item['variants'] ?? []) as $variant):
      $checked = !$selected && $variant['available'];
      $selected = $selected || $checked; ?>
    <label class="option">
      <input type="radio" name="variant" value="<?= esc($variant['label']) ?>" <?= $checked ? 'checked' : '' ?> <?= $variant['available'] ? '' : 'disabled' ?>>
      <span><?= esc($variant['label']) ?></span>
    </label>
  <?php endforeach ?>
</div>
