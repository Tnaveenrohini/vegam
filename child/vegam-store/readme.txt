=== Vegam Store ===
Requires at least: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

A store for selling WordPress templates. Child theme for Vegam. Needs the free WooCommerce plugin, which itself needs a recent WordPress version. Install Vegam, WooCommerce, then this theme.

* Make your site look like the demo: Appearance > Demo content > Add demo content. Later, "Remove sample items" takes the samples away and keeps what you changed.
* Before you open: add the zip files to each product (Product data > General > Downloadable files). For one template, add the main Vegam zip and the template zip. An admin notice lists products that have none.
* Turn on a way to pay: install your payment company's WooCommerce plugin (for example Razorpay), then WooCommerce > Settings > Payments. Your payment keys stay in that plugin.
* A template is a product in the category "Templates". Fill in "Template details" under it: pictures, kind of business, colours, live demo, lists.
* Pictures: pictures of the six Vegam templates are included, and the visitor's shop name is drawn on them. For another template choose "Product pictures": a long phone screenshot as the product image, a long computer screenshot as the first gallery image.
* A plan is a product in the category "Plans". Write what is included, one per line. Tick "Featured" to highlight it. Tick "ask the buyer to pick a template" if the plan is for one template. "One template" is made for you from the template prices.
* Buying: the order page picks a plan, then the WooCommerce checkout asks for name, WhatsApp number and email. The checkout page must hold the shortcode [woocommerce_checkout].
* Need the full address on bills? Add this in a small plugin: add_filter( 'vegam_store_short_form', '__return_false' );
* Settings > Vegam Store: WhatsApp number, phone, email, notice at the top, setup steps in English and Telugu, questions and answers.
* The licence, refund and privacy pages hold sample text. Write your own before you sell.
* The name a visitor types is kept in that browser tab only.
* Orders, download links and emails are WooCommerce's. Set up email sending with an SMTP plugin so buyers get their links.

== Copyright ==

Pictures in assets/shots: (C) 2026 Naveen Reddy, own work, GPLv2 or later.
Andika font: Copyright (c) 2004-2022 SIL International, SIL Open Font License 1.1.
Anek Telugu font: Copyright 2021 The Anek Project Authors (https://github.com/EkType/Anek), SIL Open Font License 1.1.
Baloo Tammudu 2 font: Copyright 2019 The Baloo 2 Project Authors (https://github.com/EkType/Baloo2), SIL Open Font License 1.1.
Bricolage Grotesque font: Copyright 2022 The Bricolage Grotesque Project Authors (https://github.com/ateliertriay/bricolage), SIL Open Font License 1.1.
Hind Guntur font: Copyright (c) 2015 Indian Type Foundry (info@indiantypefoundry.com) HindGuntur-Regular.ttf: Copyright (c) 2015 Indian Type Foundry (info@indiantypefoundry.com) HindGuntur-Medium.ttf: Copyright (c) 2015 Indian Type Foundry (info@indiantypefoundry.com) HindGuntur-SemiBold.ttf: Copyright (c) 2015 Indian Type Foundry (info@indiantypefoundry.com) HindGuntur-Bold.ttf: Copyright (c) 2015 Indian Type Foundry (info@indiantypefoundry.com), SIL Open Font License 1.1.
Noto Sans Telugu font: Copyright 2022 The Noto Project Authors (https://github.com/notofonts/telugu), SIL Open Font License 1.1.
Ramabhadra font: Copyright (c) 2012 Andhra Pradesh Society for Knowledge Networks (fonts.siliconandhra.org). Digitized data copyright (c) 2010-2012 Google Corporation., SIL Open Font License 1.1.
Schibsted Grotesk font: Copyright 2023 The Schibsted-Grotesk Project Authors (https://github.com/schibsted/schibsted-grotesk) SchibstedGrotesk-Italic[wght].ttf: Copyright 2023 The Schibsted-Grotesk Project Authors (https://github.com/schibsted/schibsted-grotesk), SIL Open Font License 1.1.
Shrikhand font: Copyright (c) 2015 Jonny Pinhorn (jonpinhorn.typedesign@gmail.com), SIL Open Font License 1.1.
