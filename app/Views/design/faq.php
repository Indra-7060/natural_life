
    <?php $hero = $s['faq-hero'] ?? null; ?>
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">FAQ</li></ol></nav>
        <?php if ($hero && $hero['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($hero['eyebrow']) ?></p><?php endif ?>
        <h1 data-split style="margin-top:1rem"><?= accent(($hero['heading'] ?? '') ?: ($page['title'] ?? 'FAQ')) ?></h1>
        <?= $hero ? lead_body($hero['body']) : '' ?>
      </div>
    </section>
    <section class="section section--tight">
      <?php
      // Questions are edited in Admin → FAQs; order details come from Admin → Settings.
      $faqItem = static function (int $n, string $q, string $answerHtml): string {
          return '<div class="accordion__item"><h3 style="font:inherit;margin:0"><button class="accordion__btn" type="button" aria-expanded="false" aria-controls="faq-' . $n . '" id="faq-btn-' . $n . '">' . esc($q) . '<span class="accordion__icon" aria-hidden="true"></span></button></h3><div class="accordion__panel" id="faq-' . $n . '" role="region" aria-labelledby="faq-btn-' . $n . '"><div class="faq-answer">' . $answerHtml . '</div></div></div>';
      };
      $free    = (float) setting('free_shipping_threshold', '0');
      $flat    = (float) setting('shipping_flat_rate', '0');
      $markets = array_filter(['Amazon' => setting('marketplace_amazon'), 'Flipkart' => setting('marketplace_flipkart'), 'JioMart' => setting('marketplace_jiomart'), '1mg' => setting('marketplace_1mg')]);
      $phone   = setting('contact_phone');
      $email   = setting('contact_email_primary');
      $orders  = [];
      $orders[] = ['Do you offer free shipping?', '<p>' . ($free > 0 ? 'Orders of ₹' . number_format($free) . ' or more qualify for free shipping.' . ($flat > 0 ? ' Smaller orders have a flat delivery charge of ₹' . number_format($flat) . '.' : '') : 'Delivery charges are shown at checkout before you pay.') . ' ' . esc(setting('shipping_region_note')) . '</p>'];
      if ($markets) {
          $orders[] = ['Where else can I buy Sugarlif?', '<p>Sugarlif products are also listed on ' . implode(', ', array_map(static fn ($n, $u) => '<a href="' . esc($u, 'attr') . '" target="_blank" rel="noopener">' . esc($n) . '</a>', array_keys($markets), $markets)) . '.</p>'];
      }
      $orders[] = ['How do I get in touch about an order?', '<p>Use the <a href="/contact-us">contact form</a>' . ($phone ? ', call <a href="tel:' . esc(preg_replace('/[^0-9+]/', '', $phone), 'attr') . '">' . esc($phone) . '</a>' : '') . ($email ? ' or email <a href="mailto:' . esc($email, 'attr') . '">' . esc($email) . '</a>' : '') . '. Please include your order number.</p>'];
      $n = 0;
      $groups = array_column(section_items($s['faq-groups'] ?? null), 'title');
      $gQ = ($groups[0] ?? '') ?: 'Sugarlif & Low GI';
      $gO = ($groups[1] ?? '') ?: 'Orders & delivery';
      ?>
      <div class="container faq-layout">
        <nav class="faq-nav" aria-label="FAQ sections"><?php if (! empty($faqs)): ?><a href="#questions"><?= esc($gQ) ?></a><?php endif ?><a href="#orders"><?= esc($gO) ?></a></nav>
        <div>
          <?php if (! empty($faqs)): ?>
          <section class="faq-group" id="questions" aria-labelledby="questions-title"><h2 id="questions-title"><?= esc($gQ) ?></h2><div class="accordion"><?php foreach ($faqs as $f): ?><?= $faqItem(++$n, $f['question'], rich($f['answer'])) ?><?php endforeach ?></div></section>
          <?php endif ?>
          <section class="faq-group" id="orders" aria-labelledby="orders-title"><h2 id="orders-title"><?= esc($gO) ?></h2><div class="accordion"><?php foreach ($orders as [$q, $a]): ?><?= $faqItem(++$n, $q, $a) ?><?php endforeach ?></div></section>
          <?php $note = $s['faq-note'] ?? null; if ($note): ?>
          <?php if ($note['body']): ?><div style="margin-top:3rem"><div class="callout" role="note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.6v.1"/></svg><div><?= rich($note['body']) ?></div></div></div><?php endif ?>
          <?php if ($note['cta_label']): ?><p style="margin-top:2rem" class="muted"><?= esc((string) $note['heading']) ?> <a class="link-arrow" href="<?= esc($note['cta_url'] ?: '/contact-us', 'attr') ?>" style="margin-left:.5rem"><?= esc($note['cta_label']) ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p><?php endif ?>
          <?php endif ?>
        </div>
      </div>
    </section>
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
