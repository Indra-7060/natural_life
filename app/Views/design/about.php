
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">About Us</li></ol></nav>
        <p class="eyebrow" data-reveal>About Sugarlif</p>
        <h1 data-split style="margin-top:1rem">A food company for the <em>family table.</em></h1>
        <p class="lead" data-reveal>Natural Life Speciality Pvt. Ltd. makes and sells Low GI food products under the Sugarlif brand, from Pune, Maharashtra.</p>

      </div>
    </section>
    <section class="section" aria-labelledby="who-title">
      <div class="container split">
        <div class="stack">
          <p class="eyebrow" data-reveal>Who we are</p>
          <h2 id="who-title" data-split>More than food. <em>A better way of living.</em></h2>
          <p class="lead" data-reveal>We describe ourselves as pioneers of Low GI food in India. In practice, that means working on the foods families buy every week.</p>
          <p data-reveal>Our range covers Low GI sugar, jaggery and whole wheat atta, along with forest honey and traditional sweets. Each one is meant to slot into the kitchen you already have.</p>
          <div class="stat-row" style="margin-top:2.5rem" data-stagger>
            <div class="stat"><strong>2015</strong><span>The year the Sugarlif brand began</span></div>
            <div class="stat"><strong><?= count($catalogue ?? []) ?: 7 ?></strong><span>Products in the current range</span></div>
            <div class="stat"><strong>1:1</strong><span>Swap for regular sugar in any recipe</span></div>
          </div>
        </div>
        <div class="media media--landscape" data-img-reveal style="background:var(--cream)"><img src="/uploads/media/original/pages/about-story.png" alt="Sugarlif brand image from the About page" width="659" height="629" loading="lazy" style="object-fit:contain"></div>
      </div>
    </section>

    <section class="section bg-cream" aria-labelledby="how-title">
      <div class="container">
        <div class="section-head section-head--center"><div><p class="eyebrow" data-reveal>How we work</p><h2 id="how-title" data-split>Four things we hold to</h2></div></div>
        <div class="reasons" style="grid-template-columns:repeat(auto-fit,minmax(250px,1fr))" data-stagger>
          <div class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 3h6M10 3v6l-5.5 9.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/><path d="M7.5 15h9"/></svg></div><h3>Research first</h3><p>Our technology comes from long-term research and has been evaluated by laboratories in Canada, the USA, Australia and India, as reported by Sugarlif.</p></div>
          <div class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h18a9 9 0 0 1-18 0z"/><path d="M8 20h8M9 4c0 1.5 1.5 1.5 1.5 3M13.5 4c0 1.5 1.5 1.5 1.5 3"/></svg></div><h3>Taste intact</h3><p>If it does not taste like the food you know, it has not earned a place in your kitchen.</p></div>
          <div class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg></div><h3>Careful manufacturing</h3><p>Made at a dedicated facility in Maharashtra that Sugarlif states is certified to the BRC Global Standard for Food Safety.</p></div>
          <div class="reason"><div class="reason__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="8" cy="7" r="2.5"/><circle cx="16.5" cy="8" r="2"/><path d="M3 20c0-3.5 2.2-6 5-6s5 2.5 5 6M13.5 20c0-2.8 1.3-5 3.5-5s4 2.2 4 5"/></svg></div><h3>Honest about limits</h3><p>Our products are foods, not medicines. We say so plainly.</p></div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="team-title">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow" data-reveal>Leadership</p><h2 id="team-title" data-split>The people behind Sugarlif</h2></div></div>
        <ul class="team-grid" data-stagger><?php foreach ($members ?? [] as $m): ?><li class="team-card"><div class="media"><img src="<?= esc(media_url($m['image'], 'md'), 'attr') ?>" alt="<?= esc($m['name'], 'attr') ?>" width="400" height="500" loading="lazy"></div><strong><?= esc($m['name']) ?></strong><?php if (! empty($m['designation'])): ?><span><?= esc($m['designation']) ?></span><?php endif ?></li><?php endforeach ?></ul>
      </div>
    </section>

    <?php $usps = $s['usps'] ?? null; if ($usps && section_items($usps)): ?>
    <section class="section bg-forest on-dark" aria-labelledby="usps-title">
      <div class="container">
        <div class="section-head"><div><?php if (! empty($usps['eyebrow'])): ?><p class="eyebrow" data-reveal><?= esc($usps['eyebrow']) ?></p><?php endif ?><h2 id="usps-title" data-split><?= esc($usps['heading']) ?></h2></div><?php if (! empty($usps['body'])): ?><div class="lead" data-reveal><?= rich($usps['body']) ?></div><?php endif ?></div>
        <ol class="science-steps" data-stagger style="margin-top:0"><?php foreach (section_items($usps) as $item): ?><li class="science-step"><?php if (! empty($item['title'])): ?><h3><?= esc($item['title']) ?></h3><?php endif ?><p><?= esc($item['text'] ?? '') ?></p></li><?php endforeach ?></ol>
      </div>
    </section>
    <?php endif ?>
    <?php if (! empty($certs)): ?>
    <section class="section section--tight" aria-labelledby="certs-title">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow" data-reveal>Independent validation</p><h2 id="certs-title" data-split>Certified and <em>tested.</em></h2></div><a class="link-arrow" href="/certification" data-reveal>About our certifications <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
        <div class="stat-row" data-stagger><?php foreach ($certs as $c): ?><div class="stat"><strong style="font-size:var(--step-1)"><?= esc($c['name']) ?></strong><span><?= esc($c['issuer_location'] ?? '') ?></span></div><?php endforeach ?></div>
      </div>
    </section>
    <?php endif ?>

    <section class="section section--tight">
      <div class="container"><div class="cta-band on-dark" data-reveal><div class="stack"><h2 style="font-size:var(--step-3)">Read the story behind the science.</h2><p class="lead">How one question led to years of research.</p></div><a class="btn btn--light" href="/our-story">Our story <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div></div>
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
