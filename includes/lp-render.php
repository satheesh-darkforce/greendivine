<?php
/**
 * Stand-alone ad landing pages (lp/<name>/index.php).
 *
 * These pages are deliberately separate from the main site: no site header,
 * menu or footer, not in the sitemap, not linked from any page, and marked
 * noindex so they don't compete with the main service pages in Google.
 * Each lp/<name>/index.php builds a $lp config array and includes this file.
 *
 * Leads go to the site-wide Google Sheet ($DATA['config']['google_sheet_endpoint'])
 * using the Sheet's existing columns: name, phone, area, interest, source,
 * timestamp, page_url (see assets/lp/lp.js).
 */
if (!isset($lp) || !is_array($lp)) { http_response_code(404); exit; } // only via lp/<name>/index.php
require_once __DIR__ . '/../data.php';

$site     = $DATA['site'];
$endpoint = (string)($DATA['config']['google_sheet_endpoint'] ?? '');
$img      = fn(string $f) => gd_url('/assets/images/lp/' . $f);
$waText   = rawurlencode($lp['whatsapp_text'] ?? 'Hi Green Divine, I would like a free quote.');
$waUrl    = 'https://wa.me/' . $site['whatsapp'] . '?text=' . $waText;
$telUrl   = 'tel:' . $site['phone'];
$year     = date('Y');
$logo     = $img('logo-96.webp'); // 5 KB copy of the 132 KB site logo, shown at 40 px
$heroBg   = $lp['hero']['bg'];
$heroSrcset = $img($heroBg . '-sm.webp') . ' 640w, ' . $img($heroBg . '-lg.webp') . ' 1600w';
$lpCss    = (string)@file_get_contents(__DIR__ . '/../assets/lp/lp.css');
$iconsCss = gd_asset('/assets/vendor/bootstrap-icons-1.11.3/bootstrap-icons.css');

/* One lead form, used in the hero (full) and in the closing call-back strip (phone only). */
$leadForm = function (string $variant) use ($lp, $endpoint, $site, $telUrl) {
    $full = $variant === 'hero';
    $id   = $full ? 'lp-form' : 'lp-callback';
    ?>
    <form class="lp-form<?= $full ? '' : ' lp-form-inline' ?>" id="<?= e($id) ?>" data-lp-form
          data-endpoint="<?= e($endpoint) ?>"
          data-source="<?= e($lp['source'] . ($full ? '' : '-callback')) ?>" novalidate>
      <?php if ($full): ?>
        <input type="hidden" name="product" value="" data-lp-product>
        <p class="lp-picked" data-lp-picked hidden></p>
        <label class="lp-sr" for="lp-name">Your name</label>
        <input class="lp-input" id="lp-name" name="name" type="text" placeholder="Your name" autocomplete="name" required>
      <?php endif; ?>
      <label class="lp-sr" for="<?= e($id) ?>-phone">Phone number</label>
      <input class="lp-input" id="<?= e($id) ?>-phone" name="phone" type="tel" inputmode="tel"
             placeholder="Phone number" autocomplete="tel" required>
      <?php if ($full): ?>
        <label class="lp-sr" for="lp-area">Area / Pincode</label>
        <input class="lp-input" id="lp-area" name="area" type="text" placeholder="Area / Pincode" autocomplete="postal-code" required>
        <label class="lp-sr" for="lp-interest"><?= e($lp['form']['select_label']) ?></label>
        <select class="lp-input" id="lp-interest" name="interest" required>
          <option value="" selected disabled><?= e($lp['form']['select_label']) ?></option>
          <?php foreach ($lp['form']['options'] as $o): ?>
            <option value="<?= e($o) ?>"><?= e($o) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <input type="hidden" name="interest" value="Callback request">
      <?php endif; ?>
      <button class="lp-btn lp-btn-green lp-btn-block" type="submit"><?= e($full ? $lp['form']['button'] : 'Request a Callback') ?></button>
      <p class="lp-form-note"><i class="bi bi-lock-fill" aria-hidden="true"></i> No spam — we call once, that's it.</p>
      <p class="lp-form-error" data-lp-error hidden>
        Couldn't send — please call <a href="<?= e($telUrl) ?>"><?= e($site['phone_label']) ?></a> or WhatsApp us.
      </p>
    </form>
    <div class="lp-thanks" data-lp-thanks hidden>
      <div class="lp-thanks-ico"><i class="bi bi-check-lg" aria-hidden="true"></i></div>
      <p class="lp-thanks-title">Thank you!</p>
      <p>We've got your details — our team will call you back within 24 hours.</p>
    </div>
    <?php
};

$sectionHead = function (string $eyebrow, string $title, string $sub = '') {
    ?>
    <div class="lp-head">
      <span class="lp-eyebrow"><?= e($eyebrow) ?></span>
      <h2 class="lp-h2"><?= e($title) ?></h2>
      <?php if ($sub !== ''): ?><p class="lp-sub"><?= e($sub) ?></p><?php endif; ?>
    </div>
    <?php
};

/* Product / style / package cards. Each card's "Get Quote" button picks the
   matching option in the hero form and scrolls to it. */
$cards = function (array $sec) use ($img, $sectionHead) {
    ?>
    <section class="lp-section<?= !empty($sec['soft']) ? ' lp-soft' : '' ?>">
      <div class="lp-wrap">
        <?php $sectionHead($sec['eyebrow'], $sec['title'], $sec['sub'] ?? ''); ?>
        <div class="lp-cards lp-cards-<?= count($sec['items']) ?>">
          <?php foreach ($sec['items'] as $c): ?>
            <article class="lp-card<?= !empty($c['featured']) ? ' lp-card-featured' : '' ?>">
              <?php if (!empty($c['badge'])): ?><span class="lp-badge"><?= e($c['badge']) ?></span><?php endif; ?>
              <img class="lp-card-img" src="<?= e($img($c['image'])) ?>" alt="<?= e($c['alt']) ?>"
                   width="640" height="400" loading="lazy" decoding="async">
              <div class="lp-card-body">
                <h3 class="lp-h3"><?= e($c['title']) ?></h3>
                <p class="lp-card-price"><?= $c['price_html'] /* trusted markup from the page config */ ?></p>
                <ul class="lp-ticks">
                  <?php foreach ($c['features'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
                </ul>
                <button type="button" class="lp-btn <?= !empty($c['featured']) ? 'lp-btn-green' : 'lp-btn-outline' ?> lp-btn-block"
                        data-lp-pick="<?= e($c['pick']) ?>">Get Quote</button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
};

$render = [
  'reviews' => function () use ($lp, $sectionHead) {
    ?>
    <section class="lp-section lp-soft">
      <div class="lp-wrap">
        <?php $sectionHead('Testimonials', 'What our customers say', '★★★★★  Real reviews from our customers'); ?>
        <div class="lp-reviews">
          <?php foreach ($lp['reviews'] as $r): ?>
            <figure class="lp-review">
              <div class="lp-stars" aria-label="5 out of 5 stars">★★★★★</div>
              <blockquote><?= e($r['text']) ?></blockquote>
              <figcaption>
                <span class="lp-avatar" aria-hidden="true"><?= e(gd_initials($r['name'])) ?></span>
                <span><strong><?= e($r['name']) ?></strong><small><?= e($r['note']) ?></small></span>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
  },
  'why' => function () use ($lp, $sectionHead) {
    $w = $lp['why'];
    ?>
    <section class="lp-section">
      <div class="lp-wrap">
        <?php $sectionHead($w['eyebrow'], $w['title'], $w['sub']); ?>
        <div class="lp-why">
          <?php foreach ($w['items'] as $i): ?>
            <div class="lp-why-card">
              <span class="lp-why-ico"><i class="bi <?= e($i['icon']) ?>" aria-hidden="true"></i></span>
              <h3 class="lp-h3"><?= e($i['title']) ?></h3>
              <p><?= e($i['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
  },
  'choose'   => fn() => $cards($lp['choose']),
  'packages' => fn() => $cards($lp['packages']),
  'uses' => function () use ($lp, $img, $sectionHead) {
    $u = $lp['uses'];
    ?>
    <section class="lp-section<?= !empty($u['soft']) ? ' lp-soft' : '' ?>">
      <div class="lp-wrap">
        <?php $sectionHead($u['eyebrow'], $u['title']); ?>
        <div class="lp-tiles">
          <?php foreach ($u['items'] as $t): ?>
            <figure class="lp-tile">
              <img src="<?= e($img($t['image'])) ?>" alt="<?= e($t['alt']) ?>" width="640" height="480" loading="lazy" decoding="async">
              <figcaption><?= e($t['title']) ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
  },
  'work' => function () use ($lp, $img, $sectionHead) {
    $w = $lp['work'];
    ?>
    <section class="lp-section<?= !empty($w['soft']) ? ' lp-soft' : '' ?>">
      <div class="lp-wrap">
        <?php $sectionHead($w['eyebrow'], $w['title'], $w['sub'] ?? ''); ?>
        <div class="lp-work lp-work-<?= count($w['items']) ?>">
          <?php foreach ($w['items'] as $i => $p): ?>
            <img class="lp-work-<?= $i + 1 ?>" src="<?= e($img($p['image'])) ?>" alt="<?= e($p['alt']) ?>" loading="lazy" decoding="async">
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
  },
  'process' => function () use ($lp, $sectionHead) {
    ?>
    <section class="lp-section">
      <div class="lp-wrap">
        <?php $sectionHead('How it works', 'From enquiry to handover'); ?>
        <ol class="lp-steps">
          <?php foreach ($lp['process'] as $i => $s): ?>
            <li><span class="lp-step-num"><?= $i + 1 ?></span><h3 class="lp-h3"><?= e($s['title']) ?></h3><p><?= e($s['desc']) ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php
  },
  'cta' => function () use ($lp, $leadForm, $telUrl, $waUrl, $site) {
    ?>
    <section class="lp-cta">
      <div class="lp-wrap lp-cta-grid">
        <div>
          <h2 class="lp-cta-title"><?= e($lp['cta']['title']) ?></h2>
          <p><?= e($lp['cta']['sub']) ?></p>
          <div class="lp-actions">
            <a class="lp-btn lp-btn-gold" href="<?= e($telUrl) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> Call <?= e($site['phone_label']) ?></a>
            <a class="lp-btn lp-btn-wa" href="<?= e($waUrl) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Chat on WhatsApp</a>
          </div>
        </div>
        <div class="lp-form-card"><?php $leadForm('callback'); ?></div>
      </div>
    </section>
    <?php
  },
  'faq' => function () use ($lp, $sectionHead) {
    ?>
    <section class="lp-section">
      <div class="lp-wrap lp-narrow">
        <?php $sectionHead('FAQ', 'Frequently asked questions'); ?>
        <div class="lp-faq">
          <?php foreach ($lp['faqs'] as $i => $f): ?>
            <details<?= $i === 0 ? ' open' : '' ?>>
              <summary><?= e($f['q']) ?></summary>
              <p><?= e($f['a']) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
  },
];
?>
<!doctype html>
<html lang="en">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5KFF8KNB');</script>
<!-- End Google Tag Manager -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#1b5e20">
<title><?= e($lp['meta_title']) ?></title>
<meta name="description" content="<?= e($lp['meta_desc']) ?>">
<meta name="robots" content="noindex, follow">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($site['name']) ?>">
<meta property="og:title" content="<?= e($lp['meta_title']) ?>">
<meta property="og:description" content="<?= e($lp['meta_desc']) ?>">
<meta property="og:image" content="<?= e(GD_ORIGIN . $img($heroBg . '-lg.webp')) ?>">
<link rel="icon" type="image/webp" href="<?= e($logo) ?>">
<link rel="preload" as="image" href="<?= e($img($heroBg . '-lg.webp')) ?>" fetchpriority="high"
      imagesrcset="<?= e($heroSrcset) ?>" imagesizes="100vw">
<?php /* Page CSS is inlined (saves a round trip before first paint); the icon font loads without blocking. */ ?>
<style><?= $lpCss ?></style>
<link rel="preload" as="style" href="<?= e($iconsCss) ?>" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= e($iconsCss) ?>"></noscript>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5KFF8KNB"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header class="lp-bar">
  <div class="lp-wrap lp-bar-inner">
    <div class="lp-brand">
      <img src="<?= e($logo) ?>" alt="" width="40" height="40">
      <span><strong><?= e($site['name']) ?></strong><small><?= e($site['tagline']) ?></small></span>
    </div>
    <nav class="lp-bar-actions" aria-label="Contact">
      <a class="lp-bar-phone" href="<?= e($telUrl) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <span><?= e($site['phone_label']) ?></span></a>
      <a class="lp-btn lp-btn-wa lp-btn-sm" href="<?= e($waUrl) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i><span class="lp-hide-xs"> WhatsApp</span></a>
      <a class="lp-btn lp-btn-green lp-btn-sm lp-hide-xs" href="#lp-form" data-lp-scroll><?= e($lp['hero']['cta']) ?></a>
    </nav>
  </div>
</header>

<main>
  <section class="lp-hero">
    <img class="lp-hero-bg" src="<?= e($img($heroBg . '-lg.webp')) ?>" srcset="<?= e($heroSrcset) ?>" sizes="100vw"
         alt="<?= e($lp['hero']['alt']) ?>" width="1600" height="800" fetchpriority="high" decoding="async">
    <div class="lp-wrap lp-hero-grid">
      <div class="lp-hero-copy">
        <span class="lp-chip"><?= e($lp['hero']['eyebrow']) ?></span>
        <h1 class="lp-h1"><?= $lp['hero']['h1_html'] /* trusted markup from the page config */ ?></h1>
        <p class="lp-hero-sub"><?= e($lp['hero']['sub']) ?></p>
        <ul class="lp-hero-points">
          <?php foreach ($lp['hero']['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
        </ul>
        <div class="lp-actions">
          <a class="lp-btn lp-btn-gold" href="#lp-form" data-lp-scroll><?= e($lp['hero']['cta']) ?></a>
          <a class="lp-btn lp-btn-ghost" href="<?= e($telUrl) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> Call Now</a>
        </div>
      </div>
      <div class="lp-form-card lp-hero-form">
        <h2 class="lp-form-title"><?= e($lp['form']['title']) ?></h2>
        <p class="lp-form-lede">Free site visit • Reply within 24 hours</p>
        <?php $leadForm('hero'); ?>
      </div>
    </div>
  </section>

  <section class="lp-trust" aria-label="Why customers choose us">
    <div class="lp-wrap lp-trust-grid">
      <?php foreach ($lp['trust'] as $t): ?>
        <div class="lp-trust-item">
          <i class="bi <?= e($t['icon']) ?>" aria-hidden="true"></i>
          <span><strong><?= e($t['big']) ?></strong> <?= e($t['small']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php foreach ($lp['sections'] as $s) $render[$s](); ?>
</main>

<footer class="lp-foot">
  <div class="lp-wrap lp-foot-inner">
    <span><strong><?= e($site['name']) ?></strong> • Koramangala, Bengaluru • <a href="<?= e($telUrl) ?>"><?= e($site['phone_label']) ?></a></span>
    <span>© <?= e($year) ?> <?= e($site['name']) ?> •
      <a href="<?= e(gd_url('/privacy-policy')) ?>" target="_blank" rel="noopener">Privacy Policy</a> •
      <a href="<?= e(gd_url('/terms')) ?>" target="_blank" rel="noopener">Terms of Service</a></span>
  </div>
</footer>

<script src="<?= e(gd_asset('/assets/lp/lp.js')) ?>" defer></script>
</body>
</html>
