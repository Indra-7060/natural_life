<?php
// Every text block here is edited in Admin → Pages → "Our Profile" (sections starting "About page —").
$hero = $s['profile-hero'] ?? null; $who = $s['profile-who'] ?? null; $values = $s['profile-values'] ?? null;
$teamHead = $s['profile-team'] ?? null; $certHead = $s['profile-certs'] ?? null; $cta = $s['profile-cta'] ?? null;
$icons = ['<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 3h6M10 3v6l-5.5 9.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/><path d="M7.5 15h9"/></svg>', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M8 20h8M9 4c0 1.5 1.5 1.5 1.5 3M13.5 4c0 1.5 1.5 1.5 1.5 3"/></svg>', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg>', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="8" cy="7" r="2.5"/><circle cx="16.5" cy="8" r="2"/><path d="M3 20c0-3.5 2.2-6 5-6s5 2.5 5 6M13.5 20c0-2.8 1.3-5 3.5-5s4 2.2 4 5"/></svg>'];
$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">About Us</li></ol></nav>
        <?php if ($hero): ?>
        <?php if ($hero['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($hero['eyebrow']) ?></p><?php endif ?>
        <h1 data-split style="margin-top:1rem"><?= accent($hero['heading'] ?: ($page['title'] ?? 'About us')) ?></h1>
        <?= lead_body($hero['body']) ?>
        <?php else: ?><h1 data-split style="margin-top:1rem"><?= esc($page['title'] ?? 'About us') ?></h1><?php endif ?>
      </div>
    </section>
    <?php if ($who): ?>
    <section class="section" aria-labelledby="who-title">
      <div class="container split">
        <div class="stack">
          <?php if ($who['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($who['eyebrow']) ?></p><?php endif ?>
          <h2 id="who-title" data-split><?= accent($who['heading']) ?></h2>
          <?= lead_body($who['body']) ?>
          <?php if ($stats = section_items($who)): ?>
          <div class="stat-row" style="margin-top:2.5rem" data-stagger>
            <?php foreach ($stats as $st): ?><div class="stat"><strong><?= esc($st['value'] ?? '') ?></strong><span><?= esc($st['label'] ?? '') ?></span></div><?php endforeach ?>
          </div>
          <?php endif ?>
        </div>
        <?php if ($who['image']): ?><div class="media media--landscape" data-img-reveal style="background:var(--cream)"><img src="<?= esc(media_url($who['image'], 'lg'), 'attr') ?>" alt="<?= esc((string) $who['image_alt'], 'attr') ?>" width="659" height="629" loading="lazy" style="object-fit:contain"></div><?php endif ?>
      </div>
    </section>
    <?php endif ?>

    <?php if ($values && section_items($values)): ?>
    <section class="section bg-cream" aria-labelledby="how-title">
      <div class="container">
        <div class="section-head section-head--center"><div><?php if ($values['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($values['eyebrow']) ?></p><?php endif ?><h2 id="how-title" data-split><?= accent($values['heading']) ?></h2></div></div>
        <div class="reasons" style="grid-template-columns:repeat(auto-fit,minmax(250px,1fr))" data-stagger>
          <?php foreach (section_items($values) as $i => $v): ?><div class="reason"><div class="reason__icon"><?= $icons[$i % count($icons)] ?></div><h3><?= esc($v['title'] ?? '') ?></h3><p><?= esc($v['text'] ?? '') ?></p></div><?php endforeach ?>
        </div>
      </div>
    </section>
    <?php endif ?>

    <?php if (! empty($members) && $teamHead): ?>
    <section class="section" aria-labelledby="team-title">
      <div class="container">
        <div class="section-head"><div><?php if ($teamHead['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($teamHead['eyebrow']) ?></p><?php endif ?><h2 id="team-title" data-split><?= accent($teamHead['heading']) ?></h2></div></div>
        <ul class="team-grid" data-stagger><?php foreach ($members ?? [] as $m): ?><li class="team-card"><div class="media"><img src="<?= esc(media_url($m['image'], 'md'), 'attr') ?>" alt="<?= esc($m['name'], 'attr') ?>" width="400" height="500" loading="lazy"></div><strong><?= esc($m['name']) ?></strong><?php if (! empty($m['designation'])): ?><span><?= esc($m['designation']) ?></span><?php endif ?></li><?php endforeach ?></ul>
      </div>
    </section>
    <?php endif ?>

    <?php $usps = $s['usps'] ?? null; if ($usps && section_items($usps)): ?>
    <section class="section bg-forest on-dark" aria-labelledby="usps-title">
      <div class="container">
        <div class="section-head"><div><?php if (! empty($usps['eyebrow'])): ?><p class="eyebrow" data-reveal><?= esc($usps['eyebrow']) ?></p><?php endif ?><h2 id="usps-title" data-split><?= esc($usps['heading']) ?></h2></div><?php if (! empty($usps['body'])): ?><div class="lead" data-reveal><?= rich($usps['body']) ?></div><?php endif ?></div>
        <ol class="science-steps" data-stagger style="margin-top:0"><?php foreach (section_items($usps) as $item): ?><li class="science-step"><?php if (! empty($item['title'])): ?><h3><?= esc($item['title']) ?></h3><?php endif ?><p><?= esc($item['text'] ?? '') ?></p></li><?php endforeach ?></ol>
      </div>
    </section>
    <?php endif ?>
    <?php if (! empty($certs) && $certHead): ?>
    <section class="section section--tight" aria-labelledby="certs-title">
      <div class="container">
        <div class="section-head"><div><?php if ($certHead['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($certHead['eyebrow']) ?></p><?php endif ?><h2 id="certs-title" data-split><?= accent($certHead['heading']) ?></h2></div><?php if ($certHead['cta_label']): ?><a class="link-arrow" href="<?= esc($certHead['cta_url'] ?: '/certification', 'attr') ?>" data-reveal><?= esc($certHead['cta_label']) ?> <?= $arrow ?></a><?php endif ?></div>
        <div class="stat-row" data-stagger><?php foreach ($certs as $c): ?><div class="stat"><strong style="font-size:var(--step-1)"><?= esc($c['name']) ?></strong><span><?= esc($c['issuer_location'] ?? '') ?></span></div><?php endforeach ?></div>
      </div>
    </section>
    <?php endif ?>

    <?php if ($cta): ?>
    <section class="section section--tight">
      <div class="container"><div class="cta-band on-dark" data-reveal><div class="stack"><h2 style="font-size:var(--step-3)"><?= accent($cta['heading']) ?></h2><?= lead_body($cta['body'], '') ?></div><?php if ($cta['cta_label']): ?><a class="btn btn--light" href="<?= esc($cta['cta_url'] ?: '/our-story', 'attr') ?>"><?= esc($cta['cta_label']) ?> <?= $arrow ?></a><?php endif ?></div></div>
    </section>
    <?php endif ?>
    <section class="section section--tight" aria-labelledby="newsletter-title">
      <div class="container">
        <div class="newsletter" data-reveal>
          <div class="stack">
            <p class="eyebrow">The Sugarlif letter</p>
            <h2 id="newsletter-title" class="h2">Stay inspired. Eat better. <em>Live better.</em></h2>
          </div>
          <div>
            <p class="muted">Seasonal recipes, kitchen ideas and plain-spoken notes on Low GI eating. Occasional, never noisy.</p>
            <form data-form action="/newsletter/subscribe" method="post" data-success="Thank you. You're on the list." style="margin-top:1.4rem">
            <?= csrf_field() ?><input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
              <div class="field-inline">
                <label class="sr-only" for="nl-email">Email address</label>
                <input id="nl-email" name="email" type="email" required placeholder="Your email address" autocomplete="email">
                <button class="btn" type="submit">Subscribe <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
              </div>
            </form>
            <p class="form-msg" role="status" aria-live="polite"></p>
          </div>
        </div>
      </div>
    </section>
