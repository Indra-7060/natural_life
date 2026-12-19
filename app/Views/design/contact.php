
    <?php $hero = $s['contact-hero'] ?? null; ?>
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">Contact</li></ol></nav>
        <?php if ($hero && $hero['eyebrow']): ?><p class="eyebrow" data-reveal><?= esc($hero['eyebrow']) ?></p><?php endif ?>
        <h1 data-split style="margin-top:1rem"><?= accent(($hero['heading'] ?? '') ?: ($page['title'] ?? 'Contact')) ?></h1>
        <?= $hero ? lead_body($hero['body']) : '' ?>
      </div>
    </section>
    <section class="section section--tight">
      <div class="container split" style="align-items:start">
        <div>
          <?php $form = $s['contact-form'] ?? null; $topics = array_filter(array_column(section_items($form), 'topic')) ?: ['A product question', 'An order', 'Something else']; ?>
          <h2 style="font-size:var(--step-2);margin-bottom:1.5rem"><?= esc(($form['heading'] ?? '') ?: 'Send a message') ?></h2>
          <form id="enquiry" action="/contact-us" method="post" data-success="Thank you. We have your message and will reply soon.">
            <?= csrf_field() ?><input type="hidden" name="last_name" value=""><input type="text" name="website" tabindex="-1" autocomplete="off" hidden>
            <div class="form-grid">
              <div class="field"><label for="c-name">Full name</label><input id="c-name" name="first_name" minlength="2" maxlength="80" type="text" required autocomplete="name"></div>
              <div class="field"><label for="c-phone">Phone (optional)</label><input id="c-phone" name="phone" type="tel" autocomplete="tel"></div>
              <div class="field field--full"><label for="c-email">Email</label><input id="c-email" name="email" type="email" required autocomplete="email"></div>
              <div class="field field--full"><label for="c-topic">What is this about?</label><select id="c-topic" name="subject" class="select" style="border-radius:14px"><?php foreach ($topics as $t): ?><option><?= esc($t) ?></option><?php endforeach ?></select></div>
              <div class="field field--full"><label for="c-msg">Message</label><textarea id="c-msg" name="message" minlength="10" maxlength="3000" required></textarea></div>
              <div class="field field--full"><button class="btn" type="submit">Send message <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div>
            </div>
          </form>
          <p class="form-msg" role="status" aria-live="polite"></p>
        </div>
        <div class="stack-lg">
          <?php
          // Edited in Admin → Settings → Contact details / Marketplaces.
          $phone   = setting('contact_phone');
          $email   = setting('contact_email_primary');
          $sales   = setting('contact_email_sales');
          $address = implode(', ', array_filter([setting('address_line1'), trim(setting('address_city') . ' ' . setting('address_postcode')), setting('address_state')]));
          $markets = array_filter(['Amazon' => setting('marketplace_amazon'), 'Flipkart' => setting('marketplace_flipkart'), 'JioMart' => setting('marketplace_jiomart'), '1mg' => setting('marketplace_1mg')]);
          $bulk    = plain($page['body'] ?? '') ?: setting('bulk_order_note');
          ?>
          <dl class="contact-card" data-reveal>
            <?php if ($phone): ?><div><dt>Call</dt><dd><a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $phone), 'attr') ?>"><?= esc($phone) ?></a><?php if (setting('contact_whatsapp')): ?> · <a href="https://wa.me/<?= esc(preg_replace('/\D/', '', setting('contact_whatsapp')), 'attr') ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif ?></dd></div><?php endif ?>
            <?php if ($email): ?><div><dt>Email</dt><dd><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a><?php if ($sales && $sales !== $email): ?><br><a href="mailto:<?= esc($sales, 'attr') ?>"><?= esc($sales) ?></a><?php endif ?></dd></div><?php endif ?>
            <?php if ($address): ?><div><dt>Visit</dt><dd><?= esc($address) ?></dd></div><?php endif ?>
            <div><dt>Company</dt><dd><?= esc(setting('company_name', 'Natural Life Speciality Pvt. Ltd.')) ?></dd></div>
          </dl>
          <?php if ($bulk): ?><p class="note" data-reveal><?= esc($bulk) ?></p><?php endif ?>
          <?php if ($markets): ?>
          <div class="where" data-reveal><span class="muted" style="font-size:.85rem">Also on</span>
            <?php foreach ($markets as $name => $url): ?><a href="<?= esc($url, 'attr') ?>" rel="noopener" target="_blank"><?= esc($name) ?></a><?php endforeach ?>
          </div>
          <?php endif ?>
        </div>
      </div>
    </section>
    <section class="section section--tight" aria-label="Map">
      <div class="container"><?php $mapQ = setting('address_line1') . ', ' . setting('address_city') . ' ' . setting('address_postcode'); ?><iframe class="map-frame" title="Map showing <?= esc($mapQ, 'attr') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= esc(rawurlencode($mapQ), 'attr') ?>&amp;output=embed"></iframe></div>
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
