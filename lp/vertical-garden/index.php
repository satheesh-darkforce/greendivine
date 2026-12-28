<?php
/**
 * Stand-alone ad landing page: Vertical Garden in Bangalore.
 * URL: /lp/vertical-garden/  — not linked from the main site, noindex.
 * Layout from the "GreenDivine Landing Page UI Mockups" PDF (page 2). Figures,
 * prices and claims come from the site's own vertical-garden page
 * (data/landing/artificial-vertical-garden.php); reviews are real customer reviews.
 */
$lp = [
  'source'        => 'lp-vertical-garden',
  'meta_title'    => 'Vertical Garden in Bangalore | Free Design & Site Visit | Green Divine',
  'meta_desc'     => 'Natural living walls and artificial green walls for homes, offices and cafes in Bangalore. Free design consultation and site visit from Green Divine.',
  'whatsapp_text' => 'Hi Green Divine, I would like a free design and quote for a vertical garden.',

  'hero' => [
    'eyebrow' => 'Green walls & living walls',
    'h1_html' => 'Vertical Garden in <span>Bangalore</span> — Designed &amp; Installed',
    'sub'     => 'Natural or artificial green walls for homes, offices and cafes. Free design consultation and site visit.',
    'points'  => ['Live or maintenance-free options', 'Custom sizes & designs', 'Hidden drip irrigation', 'Installed in a single day'],
    'cta'     => 'Get Free Design',
    'bg'      => 'vg-bg', // vg-bg-lg.webp (desktop) / vg-bg-sm.webp (phone)
    'alt'     => 'Garden seating area with a green wall installed by Green Divine',
  ],
  'form' => [
    'title'        => 'Get a free design & quote',
    'select_label' => 'Type? Natural / Artificial / Not sure',
    'options'      => ['Natural living wall', 'Artificial green wall', 'Not sure'],
    'button'       => 'Get My Free Design',
  ],
  'trust' => [
    ['icon' => 'bi-bricks',        'big' => '120+',     'small' => 'Walls installed'],
    ['icon' => 'bi-palette-fill',  'big' => '3D',       'small' => 'Design mock-up of your wall'],
    ['icon' => 'bi-geo-alt-fill',  'big' => 'Free',     'small' => 'Site visit'],
    ['icon' => 'bi-droplet-fill',  'big' => '3–4 wk',   'small' => 'Water autonomy per fill'],
  ],
  'reviews' => [
    ['name' => 'Hari hari g',            'note' => 'Balcony greenery wall', 'text' => 'I have this beautiful greenery wall installed at my home balcony where I sit for work. This came out really well. I rate 5 on 5, Thanks green divine for this.'],
    ['name' => 'Nagaraddi Sannayarashi', 'note' => 'Balcony vertical garden & grass', 'text' => 'The team did a fantastic job with our balcony! It looks absolutely beautiful, with the combination of vertical gardening and the green grass mat on the floor. …'],
    ['name' => 'Soumi Mondal',           'note' => 'Balcony vertical garden & grass', 'text' => "Got my artificial grass and vertical garden installed today, and I'm so happy with how it turned out! The team was very polite, professional, and did a great job with the measurements and installation. My balcony looks lovely now! 😍🌿 Highly recommended! …"],
  ],
  'choose' => [
    'eyebrow' => 'Choose your style',
    'title'   => 'Natural vs Artificial green wall',
    'sub'     => 'Not sure? We will recommend the right one on the free site visit.',
    'items'   => [
      ['title' => 'Natural Living Wall', 'pick' => 'Natural living wall', 'image' => 'vg-style-natural.webp', 'alt' => 'Natural living wall of real plants', 'featured' => true,
       'price_html' => 'Real plants with hidden irrigation',
       'features' => ['Modular, pre-planted modules', 'Built-in drip + reservoir, 3–4 weeks per fill', 'Best for spaces with indirect light', 'Monthly care plan available']],
      ['title' => 'Artificial Green Wall', 'pick' => 'Artificial green wall', 'image' => 'vg-style-artificial.webp', 'alt' => 'Artificial green wall around a wooden door',
       'price_html' => 'Realistic foliage, zero upkeep',
       'features' => ['No watering, pruning or fertilising', 'Occasional cleaning is enough', 'Works where plants can’t grow', 'Indoor and outdoor variants']],
    ],
  ],
  'why' => [
    'eyebrow' => 'Why Green Divine',
    'title'   => 'Designed around your wall',
    'sub'     => '',
    'items'   => [
      ['icon' => 'bi-bezier2',        'title' => 'Custom shapes',   'desc' => 'Round, logo cut-outs, ceiling drops — designed in-house.'],
      ['icon' => 'bi-flower3',        'title' => 'Showpiece look',  'desc' => 'Reception walls, restaurants and lobbies that guests remember.'],
      ['icon' => 'bi-droplet-half',   'title' => 'Self-watering',   'desc' => 'Built-in drip + reservoir — 3-4 weeks of autonomy on a single fill.'],
      ['icon' => 'bi-shield-check',   'title' => 'Wall-safe',       'desc' => 'Mounted on a back-frame with a vapour barrier — your wall stays dry.'],
      ['icon' => 'bi-wind',           'title' => 'Cleaner air',     'desc' => 'Living plants improve indoor humidity and remove airborne particulates.'],
      ['icon' => 'bi-volume-down-fill','title' => 'Sound dampening','desc' => 'Living foliage absorbs reverb in glass-and-concrete interiors.'],
    ],
  ],
  'uses' => [
    'eyebrow' => 'Where it works',
    'title'   => 'Green walls for every space',
    'soft'    => true,
    'items'   => [
      ['title' => 'Living rooms',          'image' => 'vg-use-living.webp',   'alt' => 'Lush indoor green wall'],
      ['title' => 'Balconies',             'image' => 'vg-use-balcony.webp',  'alt' => 'Balcony seating beside a green wall'],
      ['title' => 'Offices & receptions',  'image' => 'vg-use-office.webp',   'alt' => 'Green wall in a commercial atrium'],
      ['title' => 'Cafes & restaurants',   'image' => 'vg-use-cafe.webp',     'alt' => 'Restaurant green wall with flowers and signage'],
      ['title' => 'Compound walls',        'image' => 'vg-use-compound.webp', 'alt' => 'Compound wall covered in green hedge panels'],
      ['title' => 'Retail & showrooms',    'image' => 'vg-use-retail.webp',   'alt' => 'Green wall on a commercial building facade'],
    ],
  ],
  'packages' => [
    'eyebrow' => 'Packages',
    'title'   => 'Pick a starting point',
    'sub'     => 'Final price depends on wall size, plant type and irrigation.',
    'items'   => [
      ['title' => 'Starter', 'pick' => 'Starter package', 'image' => 'vg-pkg-starter.webp', 'alt' => 'Artificial green wall panel',
       'price_html' => 'Quote after the free site visit',
       'features' => ['Balcony / small wall', 'Artificial panels or preserved moss', 'Quick install']],
      ['title' => 'Reception Wall', 'pick' => 'Reception Wall package', 'image' => 'vg-pkg-designer.webp', 'alt' => 'Feature green wall with a mirror', 'featured' => true, 'badge' => 'Office package',
       'price_html' => 'From <b>₹85,000</b> for a 40 sq ft wall',
       'features' => ['40 sq ft living wall', 'Fully designed & installed', '6 months of aftercare included']],
      ['title' => 'Statement', 'pick' => 'Statement package', 'image' => 'vg-pkg-statement.webp', 'alt' => 'Large living wall on a building facade',
       'price_html' => 'Quote after the free site visit',
       'features' => ['Lobby / large commercial walls', 'Custom shapes & logo cut-outs', 'Monthly care plan']],
    ],
  ],
  'work' => [
    'eyebrow' => 'Our work',
    'title'   => 'Recent green wall projects',
    'items'   => [
      ['image' => 'vg-work-1.webp', 'alt' => 'Autumn-tone vertical garden wall'],
      ['image' => 'vg-work-2.webp', 'alt' => 'Long green hedge wall'],
      ['image' => 'vg-work-3.webp', 'alt' => 'Green boundary wall at an entrance'],
      ['image' => 'vg-work-4.webp', 'alt' => 'Green wall around a wooden entrance door'],
      ['image' => 'vg-work-5.webp', 'alt' => 'Vertical garden beside a spiral staircase'],
      ['image' => 'vg-work-6.webp', 'alt' => 'Orange and green foliage wall panel'],
    ],
  ],
  'process' => [
    ['title' => 'Design',    'desc' => '3D mock-up of your wall with plant palette and finish.'],
    ['title' => 'Pre-plant', 'desc' => 'Modules pre-planted in our nursery and acclimatised.'],
    ['title' => 'Mount',     'desc' => 'Back-frame, vapour barrier, irrigation and panels in 1 day.'],
    ['title' => 'Care plan', 'desc' => 'Monthly visits to prune, refill and replace as needed.'],
  ],
  'cta' => [
    'title' => 'Turn your blank wall into a green statement',
    'sub'   => 'Share your number and we will call you back with design ideas and a quote.',
  ],
  'faqs' => [
    ['q' => 'Natural or artificial — which is better?', 'a' => 'Natural walls give real freshness but need light and care. Artificial walls are zero-maintenance and work anywhere indoors.'],
    ['q' => 'Will it damage my wall?',                 'a' => 'No. Panels mount on a back-frame with a vapour barrier — the wall behind stays completely dry.'],
    ['q' => 'How much water does it use?',             'a' => 'A 40 sqft living wall uses roughly 15–20 litres per week through the drip system — less than a small flower bed.'],
    ['q' => 'What if I travel often?',                 'a' => 'Choose a reservoir model (3–4 weeks autonomy) or go preserved-moss, which needs zero water.'],
    ['q' => 'Can it be installed outdoors?',           'a' => 'Yes — we have weatherproof framing and plant palettes specifically built for outdoor facades and balconies.'],
    ['q' => 'How long does installation take?',        'a' => 'A typical 40 sqft wall is mounted, planted and irrigated in a single working day.'],
  ],
  'sections' => ['reviews', 'choose', 'why', 'uses', 'packages', 'work', 'process', 'cta', 'faq'],
];
require __DIR__ . '/../../includes/lp-render.php';
