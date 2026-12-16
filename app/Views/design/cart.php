
    <section class="page-hero" data-hero>
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li><a href="/shop">Shop</a></li><li aria-current="page">Your bag</li></ol></nav>
        <p class="eyebrow" data-reveal>Shopping bag</p>
        <h1 data-split style="margin-top:1rem">Your bag</h1>
        <p class="lead" data-reveal>Review your items before checkout.</p>

      </div>
    </section>
    <section class="section section--tight">
      <div class="container" data-cart>
        <?= view('design/bag', ['lines' => $lines, 'totals' => $totals]) ?>
      </div>
    </section>
    <section class="section bg-cream" aria-labelledby="sugg-title">
      <div class="container">
        <div class="section-head"><div><p class="eyebrow">Kitchen staples</p><h2 id="sugg-title" style="font-size:var(--step-3)">Add to your order</h2></div></div>
        <div class="product-grid" data-stagger>
          <?= view('design/card', ['entry' => $catalogue['low-gi-sugar'] ?? null, 'order' => 0, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-atta'] ?? null, 'order' => 1, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-jaggery'] ?? null, 'order' => 2, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['honey'] ?? null, 'order' => 3, 'homeCard' => false]) ?>
        </div>
      </div>
    </section>
