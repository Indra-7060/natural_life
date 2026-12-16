    <section class="bag-section">
      <div class="container">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li><a href="/">Home</a></li><li><a href="/shop">Shop</a></li><li aria-current="page">Your bag</li></ol></nav>
        <div data-cart>
          <?= view('design/bag', ['lines' => $lines, 'totals' => $totals]) ?>
        </div>
      </div>
    </section>
    <section class="section bg-cream bag-suggestions" aria-labelledby="sugg-title">
      <div class="container">
        <h2 id="sugg-title">Kitchen staples</h2>
        <div class="product-grid">
          <?= view('design/card', ['entry' => $catalogue['low-gi-sugar'] ?? null, 'order' => 0, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-atta'] ?? null, 'order' => 1, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['low-gi-jaggery'] ?? null, 'order' => 2, 'homeCard' => false]) ?>
          <?= view('design/card', ['entry' => $catalogue['honey'] ?? null, 'order' => 3, 'homeCard' => false]) ?>
        </div>
      </div>
    </section>
