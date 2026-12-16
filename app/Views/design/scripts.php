  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.14/dist/lenis.min.js"></script>
  <?php if ($isHome): ?>
  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
  <?php endif ?>
  <script defer src="<?= asset_url('design/js/main.js') ?>"></script>
  <script defer src="<?= asset_url('design/js/products.js') ?>"></script>
  <?php if ($isHome): ?>
  <script defer src="<?= asset_url('design/js/home.js') ?>"></script>
  <?php endif ?>
  <script defer src="<?= asset_url('design/js/navigation.js') ?>"></script>
  <script defer src="<?= asset_url('design/js/interactions.js') ?>"></script>
  <script defer src="<?= asset_url('design/js/animations.js') ?>"></script>
