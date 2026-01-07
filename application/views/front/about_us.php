<?php $this->load->view('front/header'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>About Us – ZapCart Electronics</title>
    <meta name="description" content="ZapCart Electronics – India’s trusted destination for mobiles, laptops, accessories & smart gadgets. Learn our story, mission and values." />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Remix Icon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">


    <style>
        .about-hero {
            background: #0f172a;
            color: #fff;
        }

        .about-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #22c55e;
            color: #0f172a;
            font-weight: 600;
        }

        .stat {
            text-align: center;
            padding: 20px 10px;
            border-radius: 12px;
            background: #f8fafc;
        }

        .checklist li {
            margin-bottom: 8px;
        }
    </style>
    <!-- Optional: JSON-LD for SEO -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "ZapCart Electronics",
            "url": "<?= base_url(); ?>",
            "logo": "<?= base_url('assets_front/img/logo.png'); ?>",
            "sameAs": [
                "https://facebook.com/yourpage",
                "https://twitter.com/yourhandle",
                "https://www.linkedin.com/company/yourcompany"
            ]
        }
    </script>
</head>

<body>
    <main>

        <!-- Hero / Breadcrumb -->
        <section class="breadcrumb__area include-bg text-center pt-25 pb-30 about-hero">
            <div class="container">
                <div class="breadcrumb__content p-relative z-index-1">
                    <h1 class="breadcrumb__title mt-10 text-light">Smart Tech. Smarter Shopping.</h1>
                    <p class="mt-10 text-light" style="max-width:720px;margin:10px auto 0;">
                        We’re India’s home for trusted electronics — from smartphones to smart homes —
                        with fast delivery, genuine warranties and friendly support.
                    </p>
                </div>
            </div>
        </section>

        <!-- Our Story -->
        <section class="pb-60 pt-40">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <img src="<?= base_url('assets_front/img/about/about-story.jpg'); ?>" alt="ZapCart Electronics" class="img-fluid rounded-3">

                    </div>
                    <div class="col-lg-6">
                        <h2>Our Story</h2>
                        <p class="mt-2">
                            ZapCart started with a simple idea — buying electronics should be joyful, not confusing.
                            From a small Ahmedabad office, we’ve grown into a pan-India storefront
                            curating 100% genuine products at fair prices, backed by quick after-sales support.
                        </p>
                        <ul class="checklist">
                            <li>Authorised partnerships with leading brands</li>
                            <li>Pan-India shipping & easy returns</li>
                            <li>Transparent pricing & seasonal offers</li>
                            <li>Dedicated support via chat, email & phone</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="pb-60">
            <div class="container">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat">
                            <h3>1000 +</h3>
                            <p>Happy Customers</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat">
                            <h3>1K+</h3>
                            <p>Products Listed</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat">
                            <h3>100+</h3>
                            <p>Trusted Brands</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat">
                            <h3>24×7</h3>
                            <p>Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="pb-80">
            <div class="container">
                <h2 class="text-center mb-30">Why Choose ZapCart?</h2>
                <!-- Use align-items-stretch -->
                <div class="row g-4 align-items-stretch">

                    <!-- Genuine -->
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 text-center h-100" style="background:#f1f5f9;">
                            <i class="ri-shield-check-line" style="font-size:42px; color:#16a34a;"></i>
                            <h5 class="mt-3">100% Genuine</h5>
                            <p>Brand-new, sealed products with official warranties — no surprises.</p>
                        </div>
                    </div>

                    <!-- Fast Delivery -->
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 text-center h-100" style="background:#f1f5f9;">
                            <i class="ri-truck-line" style="font-size:42px; color:#2563eb;"></i>
                            <h5 class="mt-3">Fast Delivery</h5>
                            <p>Pan-India shipping with real-time tracking.</p>
                        </div>
                    </div>

                    <!-- Friendly Support -->
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 text-center h-100" style="background:#f1f5f9;">
                            <i class="ri-customer-service-2-line" style="font-size:42px; color:#f59e0b;"></i>
                            <h5 class="mt-3">Friendly Support</h5>
                            <p>Experts who actually pick up the phone and solve your issue.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>



        <!-- CTA -->
        <section class="pb-100">
            <div class="container text-center">
                <h3>Got Questions?</h3>
                <p class="mb-20">We’d love to help you pick the right gadget.</p>
                <a class="btn btn-primary" href="<?= base_url('contact'); ?>">Contact Us</a>
            </div>
        </section>

    </main>
</body>

</html>
<?php $this->load->view('front/footer'); ?>