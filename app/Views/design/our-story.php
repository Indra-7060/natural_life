<?php
// Story content is edited in Admin → Pages → "Our Profile" (sections hero, story-1…, journey).
[$storyPage, $story] = page_content('about-naturalife');
$chapters = array_values(array_filter($story, static fn ($k) => str_starts_with((string) $k, 'story-'), ARRAY_FILTER_USE_KEY));
$first    = array_shift($chapters);
$hero     = $story['hero'] ?? null;
$journey  = $story['journey'] ?? null;
$words    = ['One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten'];
?>
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">Our Story</li></ol></nav>
        <p class="eyebrow" data-reveal>Our Story</p>
        <?php if (! empty($hero['heading'])): ?>
        <h1 data-split style="margin-top:1rem;max-width:22ch"><?= esc($hero['heading']) ?></h1>
        <?php if (! empty($hero['body'])): ?><p class="lead" data-reveal><?= esc(plain($hero['body'])) ?></p><?php endif ?>
        <?php else: ?>
        <h1 data-split style="margin-top:1rem">An innovation inspired by <em>a better tomorrow.</em></h1>
        <p class="lead" data-reveal>Sugarlif did not start in a boardroom. It started with a mother&#x27;s question about her son.</p>
        <?php endif ?>
      </div>
    </section>
    <?php if ($first): ?>
    <section class="section" aria-labelledby="chapter-1-title">
      <div class="container split" style="align-items:start">
        <div class="media media--portrait" data-img-reveal data-parallax="7"><img src="/assets/design/images/lifestyle/rustic-kitchen-1400.webp" srcset="/assets/design/images/lifestyle/rustic-kitchen-700.webp 700w, /assets/design/images/lifestyle/rustic-kitchen-1400.webp 1400w, /assets/design/images/lifestyle/rustic-kitchen-2000.webp 2000w" sizes="(max-width: 1024px) 100vw, 50vw" alt="An elderly woman preparing food in a rustic kitchen" width="1000" height="1250" loading="lazy" decoding="async"></div>
        <div class="stack">
          <p class="eyebrow" data-reveal>01 · Chapter One</p>
          <h2 id="chapter-1-title" data-split><?= esc($first['heading']) ?></h2>
          <div class="prose story-prose story-prose--lead" data-reveal><?= rich($first['body']) ?></div>
        </div>
      </div>
    </section>
    <?php endif ?>
    <?php foreach ($chapters as $i => $c): $no = $i + 2; ?>
    <section class="section<?= $i % 2 === 0 ? ' bg-cream' : '' ?>" aria-labelledby="chapter-<?= $no ?>-title">
      <div class="container split story-chapter">
        <div class="stack story-chapter__head">
          <p class="eyebrow" data-reveal><?= str_pad((string) $no, 2, '0', STR_PAD_LEFT) ?> · Chapter <?= $words[$no - 1] ?? $no ?></p>
          <h2 id="chapter-<?= $no ?>-title" data-split><?= esc($c['heading']) ?></h2>
        </div>
        <div class="prose story-prose" data-reveal><?= rich($c['body']) ?></div>
      </div>
    </section>
    <?php endforeach ?>
    <?php if ($journey): ?>
    <section class="section bg-forest on-dark" aria-labelledby="journey-title">
      <div class="container split story-chapter">
        <div class="stack story-chapter__head">
          <?php if (! empty($journey['eyebrow'])): ?><p class="eyebrow" data-reveal><?= esc($journey['eyebrow']) ?></p><?php endif ?>
          <h2 id="journey-title" data-split><?= esc($journey['heading']) ?></h2>
        </div>
        <div class="prose story-prose" data-reveal><?= rich($journey['body']) ?></div>
      </div>
    </section>
    <?php endif ?>

    <?php $belief = $story['ourstory-belief'] ?? null; if ($belief): ?>
    <section class="section" aria-labelledby="belief-title">
      <div class="container split split--wide-left">
        <div class="stack">
          <?php if ($belief['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($belief['eyebrow']) ?></p><?php endif ?>
          <h2 id="belief-title" data-split><?= accent($belief['heading']) ?></h2>
          <?= lead_body($belief['body']) ?>
          <?php if ($btns = section_items($belief)): ?><div class="btn-row" data-reveal><?php foreach ($btns as $k => $b): if (empty($b['label'])) { continue; } ?><a class="btn<?= $k ? ' btn--ghost' : '' ?>" href="<?= esc($b['url'] ?? '/', 'attr') ?>"><?= esc($b['label']) ?><?= $k ? '' : ' <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>' ?></a><?php endforeach ?></div><?php endif ?>
        </div>
        <?php if ($belief['image']): ?><div class="media media--landscape" data-img-reveal><img src="<?= esc(media_url($belief['image'], 'lg'), 'attr') ?>" alt="<?= esc((string) $belief['image_alt'], 'attr') ?>" loading="lazy"></div><?php else: ?><div class="media media--landscape" data-img-reveal><img src="/assets/design/images/food/indian-meal-platter-1400.webp" srcset="/assets/design/images/food/indian-meal-platter-700.webp 700w, /assets/design/images/food/indian-meal-platter-1400.webp 1400w, /assets/design/images/food/indian-meal-platter-2000.webp 2000w" sizes="(max-width: 1024px) 100vw, 50vw" alt="Indian meal served on a platter" width="1200" height="900" loading="lazy" decoding="async"></div><?php endif ?>
      </div>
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
