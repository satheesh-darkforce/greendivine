<?php
/**
 * Stand-alone ad landing page: Artificial Grass in Bangalore.
 * URL: /lp/artificial-grass/  — not linked from the main site, noindex.
 * Layout from the "GreenDivine Landing Page UI Mockups" PDF (page 1). Figures,
 * prices and claims come from the site's own artificial-grass page
 * (data/landing/artificial-grass.php); reviews are real customer reviews.
 */
$lp = [
  'source'        => 'lp-artificial-grass',
  'meta_title'    => 'Artificial Grass in Bangalore | Free Site Visit | Green Divine',
  'meta_desc'     => 'Soft, pet-safe, UV-stable artificial grass for balconies, lawns and terraces in Bangalore. Free site visit and a no-obligation quote from Green Divine.',
  'whatsapp_text' => 'Hi Green Divine, I would like a free quote for artificial grass.',

  'hero' => [
    'eyebrow' => 'Home & commercial grass',
    'h1_html' => 'Artificial Grass in <span>Bangalore</span> — Installed in 1–2 Days',
    'sub'     => 'Soft, pet-safe, UV-stable grass for balconies, lawns and terraces. Free site visit and a no-obligation quote.',
    'points'  => ['4-tone realistic yarn', 'Pet & child safe — lead-free', 'Drainage-ready backing', 'UV-stabilised, 10-year colour fastness'],
    'cta'     => 'Get Free Quote',
    'bg'      => 'grass-bg', // grass-bg-lg.webp (desktop) / grass-bg-sm.webp (phone)
    'alt'     => 'Villa lawn in artificial grass installed by Green Divine',
  ],
  'form' => [
    'title'        => 'Get a free quote',
    'select_label' => 'Where will it go?',
    'options'      => ['Balcony', 'Lawn / garden', 'Terrace', 'Villa or apartment', 'Office or cafe', "Kids' play area", 'Not sure yet'],
    'button'       => 'Get My Free Quote',
  ],
  'trust' => [
    ['icon' => 'bi-house-check-fill', 'big' => '500+',     'small' => 'Lawns installed'],
    ['icon' => 'bi-people-fill',      'big' => 'In-house', 'small' => 'Install crew, no sub-contractors'],
    ['icon' => 'bi-rulers',           'big' => 'Free',     'small' => 'Site survey within 48 hours'],
    ['icon' => 'bi-sun-fill',         'big' => '10-year',  'small' => 'UV colour fastness'],
  ],
  'reviews' => [
    ['name' => 'CHANDRU A S',      'note' => 'Balcony artificial grass', 'text' => 'Very professional. The entire process, from enquiry to installation, took less than 20 hours. My balcony is now completely green. I am extremely satisfied with their overall quality of service.'],
    ['name' => 'Krishna Murthy K', 'note' => 'Balcony artificial grass', 'text' => 'Used their services for balcony artificial grass installation. I found their services very prompt, reasonable price and good quality.'],
    ['name' => 'Ankur Mahajan',    'note' => 'Artificial grass & vertical garden', 'text' => 'Great product and service. Got vertical garden from them last year and artificial grass for my second balcony this week. Hari was very helpful with selection and installation process. Good pricing.'],
  ],
  'why' => [
    'eyebrow' => 'Why Green Divine',
    'title'   => 'Grass that looks real and lasts',
    'sub'     => 'Premium yarn, proper base preparation and an in-house team.',
    'items'   => [
      ['icon' => 'bi-flower1',        'title' => 'Realistic 4-tone yarn', 'desc' => 'Multi-tone, UV-stabilised yarn that looks like a healthy, freshly-mowed lawn.'],
      ['icon' => 'bi-sun-fill',       'title' => 'UV stabilised',         'desc' => 'Specialised yarn coating resists fade for 10+ years in direct Bangalore sun.'],
      ['icon' => 'bi-droplet-fill',   'title' => 'Drains fast',           'desc' => 'Double PU permeable backing handles up to 60 L/min/sqm — no puddles, ever.'],
      ['icon' => 'bi-heart-fill',     'title' => 'Soft & safe',           'desc' => 'Lead-free, antimicrobial fibres tested safe for skin contact, pets and kids.'],
      ['icon' => 'bi-piggy-bank-fill','title' => 'Pays back in 3 yrs',    'desc' => 'Save on water, mowing, fertilising and replanting — cost recovered in ~3 years.'],
      ['icon' => 'bi-shield-check',   'title' => 'Genuine guarantee',     'desc' => 'Industry-leading colour guarantee on the Pro 40mm range.'],
    ],
  ],
  'choose' => [
    'eyebrow' => 'Choose your grass',
    'title'   => 'Popular grass types',
    'sub'     => 'Pick a grade or let us recommend one on the free site visit.',
    'items'   => [
      ['title' => 'Eco 25mm Grass', 'pick' => 'Eco 25mm', 'image' => 'grass-type-eco.webp', 'alt' => 'Hand on soft artificial grass',
       'price_html' => 'From <b>₹55</b> / sq ft',
       'features' => ['25 mm pile', 'Lead-free & antimicrobial', 'UV-stabilised yarn']],
      ['title' => 'Pro 40mm Grass', 'pick' => 'Pro 40mm', 'image' => 'grass-type-pro.webp', 'alt' => 'Close-up of 40 mm artificial grass', 'featured' => true, 'badge' => 'Colour guarantee',
       'price_html' => 'From <b>₹85</b> / sq ft incl. base prep & labour',
       'features' => ['40 mm pile', '4-tone realistic yarn', 'Lasts 12–15 years outdoors']],
      ['title' => 'Pet-Pro Antimicrobial Turf', 'pick' => 'Pet-Pro', 'image' => 'grass-type-pet.webp', 'alt' => 'Dog sitting on artificial grass beside its owner',
       'price_html' => 'Price after the free site visit',
       'features' => ['Built for dog runs', 'Odour-neutral, easy to hose', 'Instantly dry']],
    ],
  ],
  'uses' => [
    'eyebrow' => 'Where we install',
    'title'   => 'Perfect for every space',
    'soft'    => true,
    'items'   => [
      ['title' => 'Balconies',           'image' => 'grass-use-balcony.webp', 'alt' => 'Apartment balcony with artificial grass'],
      ['title' => 'Home lawns',          'image' => 'grass-use-lawn.webp',    'alt' => 'Home garden lawn in artificial grass'],
      ['title' => 'Terraces',            'image' => 'grass-use-terrace.webp', 'alt' => 'Terrace walkway covered in artificial grass'],
      ['title' => 'Villas & apartments', 'image' => 'grass-use-villa.webp',   'alt' => 'Villa side garden with artificial grass'],
      ['title' => 'Offices & cafes',     'image' => 'grass-use-office.webp',  'alt' => 'Commercial rooftop lounge with artificial grass'],
      ['title' => "Kids' play areas",    'image' => 'grass-use-play.webp',    'alt' => 'Children’s play area on artificial grass'],
    ],
  ],
  'work' => [
    'eyebrow' => 'Our work',
    'title'   => 'Completed installations',
    'sub'     => 'Recent projects from our artificial grass range in Bangalore.',
    'items'   => [
      ['image' => 'grass-work-1.webp', 'alt' => 'Balcony with artificial grass and a hanging swing chair'],
      ['image' => 'grass-work-2.webp', 'alt' => 'Pergola lounge with artificial grass'],
      ['image' => 'grass-work-3.webp', 'alt' => 'Rooftop with artificial grass between tiles'],
      ['image' => 'grass-work-4.webp', 'alt' => 'Garden lawn in artificial grass with a pet'],
      ['image' => 'grass-work-5.webp', 'alt' => 'City balcony deck with artificial grass'],
    ],
  ],
  'process' => [
    ['title' => 'Site measure',      'desc' => 'Free on-site survey within 48 hours of your enquiry.'],
    ['title' => 'Base prep',         'desc' => 'Compacted sub-base + shock pad for cushion and drainage.'],
    ['title' => 'Lay & seam',        'desc' => 'Roll, cut, seam-bond and pin — invisible joins guaranteed.'],
    ['title' => 'Brush & hand-over', 'desc' => 'Power brush, infill and walk-through with aftercare brief.'],
  ],
  'cta' => [
    'title' => 'Ready for a greener space?',
    'sub'   => 'Leave your number and our team will call you back with a free quote.',
  ],
  'faqs' => [
    ['q' => 'Is artificial grass safe for pets and kids?',  'a' => 'All our turf is lead-free, antimicrobial and tested for skin contact. Pet-grade variants are also odour-neutral and easy to hose down.'],
    ['q' => 'Does it get hot in the sun?',                  'a' => 'In shade, surface temperature stays within 4–6°C of a natural lawn. In direct mid-day sun both heat up — under a tree, pergola or open sky-light it stays comfortable.'],
    ['q' => 'How long does it last?',                       'a' => 'Our Pro 40mm range carries a genuine guarantee and typically lasts 12–15 years of outdoor use.'],
    ['q' => 'Can it be installed on a terrace or concrete?','a' => 'Yes — over tile, paver or concrete. We use a thin shock-pad layer for cushion and drainage.'],
    ['q' => 'What is the price per sq ft?',                 'a' => 'Pro 40mm starts at ₹85/sqft including base prep and labour. Eco 25mm starts at ₹55/sqft. Final quote is fixed after a free site visit.'],
  ],
  'sections' => ['reviews', 'why', 'choose', 'uses', 'work', 'process', 'cta', 'faq'],
];
require __DIR__ . '/../../includes/lp-render.php';
