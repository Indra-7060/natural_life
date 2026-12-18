
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li aria-current="page">Low GI Science</li></ol></nav>
        <p class="eyebrow" data-reveal>Low GI Science</p>
        <h1 data-split style="margin-top:1rem">Science behind <em>better everyday food.</em></h1>
        <p class="lead" data-reveal>What the glycemic index measures, why families pay attention to it, and how Sugarlif applies it to the staples in an Indian kitchen.</p>

      </div>
    </section>
    <section class="section" id="what-is-gi" aria-labelledby="gi-title">
      <div class="container split">
        <div class="stack">
          <p class="eyebrow" data-reveal>01 · The basics</p>
          <?php $wt = $s['what'] ?? null; ?>
          <h2 id="gi-title" data-split><?= $wt ? esc($wt['heading']) : 'What the glycemic index means' ?></h2>
          <?php if ($wt): ?><div class="prose story-prose" data-reveal><?= rich($wt['body']) ?></div><?php else: ?>
          <p class="lead" data-reveal>The glycemic index is a ranking of carbohydrate foods by how quickly they raise blood glucose after eating.</p>
          <p data-reveal>Every food is compared with pure glucose, which is given a value of 100. A food that is digested and absorbed quickly scores high. One that is digested slowly scores low.</p><?php endif ?>
          <div data-reveal style="padding-top:1rem"><div class="gi-scale" role="img" aria-label="Glycemic index scale: low is 55 or below, medium is 56 to 69, high is 70 and above">
              <div class="gi-bar"><span>Low GI</span><span>Medium</span><span>High GI</span></div>
              <div class="gi-ticks" aria-hidden="true"><span>0 – 55</span><span>56 – 69</span><span>70 – 100</span></div>
            </div></div>
          <?php $sc = $s['scale'] ?? null; if ($sc && section_items($sc)): ?>
          <table class="fact-table" data-reveal><caption class="sr-only"><?= esc($sc['heading']) ?></caption><tbody>
            <?php foreach (section_items($sc) as $it): ?><tr><th scope="row"><?= esc($it['title'] ?? '') ?></th><td><?= esc($it['text'] ?? '') ?></td></tr><?php endforeach ?>
          </tbody></table>
          <?php if (! empty($sc['body'])): ?><p class="muted" data-reveal style="font-size:.9rem"><?= esc(plain($sc['body'])) ?></p><?php endif ?>
          <?php else: ?>
          <table class="fact-table" data-reveal><caption class="sr-only">Glycemic index ranges</caption><tbody>
            <tr><th scope="row">Low GI</th><td>55 or below. Slower, more gradual rise.</td></tr>
            <tr><th scope="row">Medium GI</th><td>56 to 69.</td></tr>
            <tr><th scope="row">High GI</th><td>70 and above. Faster, sharper rise.</td></tr>
          </tbody></table>
          <?php endif ?>
        </div>
        <div class="media media--portrait" data-img-reveal data-parallax="7"><img src="/assets/design/images/food/wheat-field-1400.webp" srcset="/assets/design/images/food/wheat-field-700.webp 700w, /assets/design/images/food/wheat-field-1400.webp 1400w, /assets/design/images/food/wheat-field-2000.webp 2000w" sizes="(max-width: 1024px) 100vw, 50vw" alt="Close-up of a field of wheat" width="1000" height="1250" loading="lazy" decoding="async"></div>
      </div>
    </section>

    <section class="section bg-forest on-dark" aria-labelledby="why-title">
      <div class="container split split--wide-left">
        <div class="science-card" data-reveal><svg class="gi-curve" viewBox="0 0 520 280" role="img" aria-labelledby="gi-curve-title gi-curve-desc">
              <title id="gi-curve-title">How blood glucose responds to high and low GI foods</title>
              <desc id="gi-curve-desc">An illustrative chart. A high GI food produces a fast, tall rise and a quick fall. A low GI food produces a slower, lower and longer rise.</desc>
              <line x1="40" y1="20" x2="40" y2="236" stroke="currentColor" stroke-opacity="0.3"/>
              <line x1="40" y1="236" x2="500" y2="236" stroke="currentColor" stroke-opacity="0.3"/>
              <path class="curve curve--high" d="M40 220 C 90 220, 110 40, 160 40 S 230 215, 290 226 S 420 230, 500 230"/>
              <path class="curve curve--low" d="M40 220 C 110 220, 150 130, 220 126 S 360 200, 500 216"/>
              <text x="172" y="44">High GI food</text>
              <text x="246" y="118">Low GI food</text>
              <text x="40" y="262">Time after eating →</text>
              <text x="48" y="32" opacity="0.7">Blood glucose</text>
            </svg><p class="muted" style="font-size:.8rem;margin-top:.6rem">Illustrative shape only, not measured data.</p></div>
        <div class="stack">
          <p class="eyebrow" data-reveal>02 · Why it matters</p>
          <?php $af = $s['affects'] ?? null; ?>
          <h2 id="why-title" data-split><?= $af ? esc($af['heading']) : 'A slower rise, <em>a steadier day.</em>' ?></h2>
          <?php if ($af): ?><div class="prose story-prose" data-reveal><?= rich($af['body']) ?></div><?php else: ?>
          <p class="lead" data-reveal>High GI foods are absorbed quickly, so blood glucose climbs fast and falls again. Low GI foods are absorbed more slowly, so the curve is lower and longer.</p>
          <p data-reveal class="muted">That is the whole idea. Low GI eating is not a medical treatment and it is not a licence to eat without limits. It is one sensible way of thinking about the carbohydrates a family eats every day.</p><?php endif ?>
        </div>
      </div>
    </section>

    <section class="section" id="gi-vs-gl" aria-labelledby="gl-title">
      <div class="container">
        <?php $ll = $s['load-link'] ?? null; $gv = $s['gi-vs-gl'] ?? null; $ld = $s['load'] ?? null; $cards = []; foreach (section_items($gv) as $it) { $cards[$it['title'] ?? ''][] = $it['text'] ?? ''; } ?>
        <div class="section-head"><div><p class="eyebrow" data-reveal>03 · Quality and quantity</p><h2 id="gl-title" data-split><?= $ll ? esc($ll['heading']) : 'Glycemic index <em>vs</em> glycemic load' ?></h2></div></div>
        <?php if ($ll): ?><div class="split story-chapter" style="margin-bottom:2.5rem"><div class="prose story-prose" data-reveal><?= rich($ll['body']) ?></div><?php if (! empty($gv['image'])): ?><figure class="media" data-img-reveal style="background:var(--paper)"><img src="<?= esc(media_url($gv['image'], 'lg'), 'attr') ?>" alt="<?= esc($gv['image_alt'] ?: $gv['heading'], 'attr') ?>" loading="lazy" style="object-fit:contain"></figure><?php endif ?></div><?php endif ?>
        <?php if ($cards): ?>
        <?php if (! empty($gv['heading'])): ?><h3 data-reveal style="margin-bottom:1.25rem"><?= esc($gv['heading']) ?></h3><?php endif ?>
        <div class="compare" data-stagger>
          <?php $tags = ['tag', 'tag tag--honey']; $ti = 0; foreach ($cards as $title => $texts): ?><div><span class="<?= $tags[$ti++ % 2] ?>"><?= esc($title) ?></span><?php foreach ($texts as $t): ?><p style="margin-top:1rem"><?= esc($t) ?></p><?php endforeach ?></div><?php endforeach ?>
        </div>
        <?php endif ?>
        <?php if ($ld): ?>
        <div class="split story-chapter" style="margin-top:clamp(2.5rem,5vw,4rem)">
          <div class="stack story-chapter__head"><?php if (! empty($ld['eyebrow'])): ?><p class="eyebrow" data-reveal><?= esc($ld['eyebrow']) ?></p><?php endif ?><h2 data-split><?= esc($ld['heading']) ?></h2></div>
          <div class="prose story-prose" data-reveal><?= rich($ld['body']) ?></div>
        </div>
        <?php endif ?>
      </div>
    </section>

    <?php $why = $s['why'] ?? null; if ($why): ?>
    <section class="section bg-paper" aria-labelledby="family-title">
      <div class="container split story-chapter">
        <div class="stack story-chapter__head"><p class="eyebrow" data-reveal>For the family</p><h2 id="family-title" data-split><?= esc($why['heading']) ?></h2></div>
        <div class="prose story-prose" data-reveal><?= rich($why['body']) ?></div>
      </div>
    </section>
    <?php endif ?>
    <section class="section bg-cream" aria-labelledby="innovation-title">
      <div class="container split">
        <div class="intro__media">
          <div class="media media--portrait" data-img-reveal><img src="/assets/design/images/lifestyle/grinding-spices-1400.webp" srcset="/assets/design/images/lifestyle/grinding-spices-700.webp 700w, /assets/design/images/lifestyle/grinding-spices-1400.webp 1400w, /assets/design/images/lifestyle/grinding-spices-2000.webp 2000w" sizes="(max-width: 1024px) 100vw, 50vw" alt="Hands grinding spices in a mortar and pestle" width="900" height="1125" loading="lazy" decoding="async"></div>
          <div class="media media--square" data-img-reveal style="background:var(--paper)"><img src="/uploads/media/original/products/sugar.png" alt="Sugarlif Low GI Sugar pack" width="600" height="600" loading="lazy" style="object-fit:contain;padding:1rem"></div>
        </div>
        <div class="stack">
          <p class="eyebrow" data-reveal>04 · Sugarlif's innovation</p>
          <h2 id="innovation-title" data-split>Real cane sugar, <em>reconsidered.</em></h2>
          <p class="lead" data-reveal>Sugarlif Low GI Sugar begins as cane sugar. It is treated with water-based extracts of herbs and spices found in most Indian kitchens.</p>
          <ul class="ingredient-list" data-reveal><li>Fenugreek</li><li>Turmeric</li><li>Black pepper</li><li>Ginger</li><li>Cinnamon</li><li>Gooseberry</li><li>Pomegranate</li></ul>
          <p data-reveal>According to Sugarlif, the process can be applied to raw, refined, granular, powdered and liquid cane sugar, with no change in flavour and no bitter aftertaste. The same thinking now extends to jaggery and whole wheat atta.</p>
          <p data-reveal><a class="link-arrow" href="/product/sugarlif-low-gi-diet-sugar">See Low GI Sugar <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p>
        </div>
      </div>
    </section>

    <section class="section bg-paper" aria-labelledby="journey-title">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow" data-reveal>05 · Research and validation</p><h2 id="journey-title" data-split>What Sugarlif reports</h2></div><p class="lead" data-reveal>These statements come from Sugarlif's own published information. Certificates and detailed reports are available from the company on request.</p></div>
        <ol class="science-steps" data-stagger style="margin-top:0">
          <li class="science-step"><h3>Research</h3><p>Developed from Dr. C. K. Nandagopalan's research into low GI formulation across carbohydrate foods.</p></li>
          <li class="science-step"><h3>Evaluation</h3><p>Evaluated by GI Labs (Canada), the Whistler Center for Carbohydrate Research (USA), and institutions in Australia and India.</p></li>
          <li class="science-step"><h3>GI value</h3><p>Sugarlif states that its Low GI Sugar has a glycemic index below 50, tested by GI Labs, Canada.</p></li>
          <li class="science-step"><h3>Manufacturing</h3><p>Made at a dedicated facility in Maharashtra that Sugarlif states is certified to the BRC Global Standard for Food Safety.</p></li>
        </ol>
        <div style="margin-top:3rem" data-reveal><div class="callout" role="note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.6v.1"/></svg><p><strong>Sugarlif products are foods, not medicines.</strong> They are not intended to diagnose, treat, cure or prevent any disease. If you are managing diabetes or another health condition, talk to your doctor before changing your diet.</p></div></div>
        <div class="btn-row" style="margin-top:2.5rem" data-reveal><a class="btn" href="/contact-us">Request certificates <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><a class="btn btn--ghost" href="/faq">Read the FAQ</a></div>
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
