<?php
/**
 * SVICLOUD Lumen Theme translations (English US)
 * Support phone updated 2026-06-13.
 */

return [
    'app_downloads' => [
        'hero' => [
            'eyebrow' => 'SVICLOUD app downloads',
            'title' => 'Choose an app for your TV',
            'intro' => 'Download an Android app for your TV box using the buttons below.',
            'remote_hint' => 'On your TV remote, use the arrow buttons to highlight a download, then press OK or Select.',
        ],
        'list_title' => 'Available downloads',
        'button' => 'Download APK',
        'button_accessible' => 'Download {{app}} APK',
        'apps' => [
            'yogurt_tv' => ['description' => 'Yogurt TV for your Android TV box.'],
            'cherry_tv' => ['description' => 'Cherry TV for your Android TV box.'],
            'yogurt_kids' => ['description' => 'Yogurt Kids for your Android TV box.'],
        ],
        'install' => [
            'title' => 'Install on your TV',
            'steps' => [
                'download' => 'Choose an app’s Download APK button. Orz Browser may start the download or show a save or open prompt.',
                'open' => 'When it finishes, open the APK from Orz Browser’s Downloads list. If Android asks, allow Orz Browser to install apps, then return to the installer.',
                'confirm' => 'Review Android’s installation prompt and choose Install. Android will ask you to confirm before it installs the app.',
                'cleanup' => 'After installation, open Orz Browser Downloads or Files > Downloads and delete the APK if you want to remove the installer file.',
            ],
        ],
    ],

    'announcement' => [
        'message' => 'We are currently out of stock. New inventory is on the way!',
        'cta'     => '',
        'cta_url' => '',
    ],

    'promotion' => [
        'home_sale' => [
            'label' => 'SVICLOUD 10P+ sale',
            'offer' => 'SVICLOUD 10P+ — {{price}}',
            'detail' => 'No code needed',
            'cta' => 'Shop 10P+ sale',
        ],
        'flash_15p' => [
            'aria_label' => 'SVICLOUD 15P limited-time coupon',
            'eyebrow' => '15P flash offer · Ends Oct 18',
            'offer_15p' => 'Extra 5% off SVICLOUD 15P',
            'code_label' => 'Use code {{code}} at checkout',
            'cta' => 'Shop 15P',
            'coupon_not_active' => 'This 15P offer is valid October 11–18, 2026 (Pacific time).',
            'coupon_not_eligible' => 'This coupon applies to SVICLOUD 15P only.',
        ],
        'new_year' => [
            'aria_label' => 'New Year sale',
            'eyebrow' => 'New Year Sale · Ends Jan 4',
            'offer_all' => '5% off SVICLOUD TV boxes and remotes',
            'code_label' => 'Use code {{code}} at checkout',
            'cta' => 'Shop the sale',
            'coupon_not_active' => 'NEWYEAR5 is valid December 31, 2026 – January 4, 2027 (Pacific time).',
            'coupon_not_eligible' => 'NEWYEAR5 applies to SVICLOUD 15P, 10S and the 10P+ remote only.',
        ],
        'black_november' => [
            'aria_label' => 'Black November coupon',
            'eyebrow' => 'Black November · Ends Nov 30',
            'offer_all' => 'Extra 5% off SVICLOUD TV boxes',
            'code_label' => 'Use code {{code}} at checkout',
            'cta' => 'Shop the sale',
            'coupon_not_active' => 'BLACKNOV is valid November 1-30, 2026 (Pacific time).',
            'coupon_not_eligible' => 'BLACKNOV applies to SVICLOUD TV boxes and the 10P+ remote only.',
        ],
        'july_4' => [
            'aria_label'          => 'July 4th promotion',
            'eyebrow'             => 'July 4th Holiday Sale',
            'message'             => 'Celebrate with 5% off SVICLOUD products.',
            'offers_label'        => 'July 4th eligible offer',
            'offer_10p'           => 'All SVICLOUD products save 5%',
            'offer_10s'           => 'All SVICLOUD products save 5%',
            'code_label'          => 'Code {{code}}',
            'cta'                 => 'Shop the offer',
            'coupon_not_active'   => 'JULY4 is valid on July 4, 2026.',
            'coupon_not_eligible' => 'JULY4 applies to SVICLOUD products only.',
        ],
        'google_10p' => [
            'aria_label'          => 'Google 10P promotion',
            'eyebrow'             => 'Google Special',
            'message'             => 'Save 5% on SVICLOUD 10P+.',
            'offers_label'        => 'Google 10P eligible offer',
            'offer_10p'           => 'SVICLOUD 10P+ saves 5%',
            'offer_10s'           => 'SVICLOUD 10P+ saves 5%',
            'code_label'          => '10P+ only code {{code}}',
            'cta'                 => 'Shop 10P+',
            'coupon_not_active'   => 'GOOGLE5 is valid through September 19, 2026.',
            'coupon_not_eligible' => 'GOOGLE5 applies to SVICLOUD 10P+ only.',
        ],
    ],

    'recent_shipments' => [
        'badge'                  => 'Recent Shipments',
        'aria_label'             => 'Recent shipments and estimated delivery windows',
        'disclaimer'             => 'From recent shipment labels and carrier estimates. Timing varies by destination, weekends, and holidays.',
        'item'                   => '{{location}} · est. {{time}}',
        'item_title'             => 'Carrier service: {{service}}',
        'location_city_state'    => '{{city}}, {{state}}',
        'estimated_day_singular' => '1 day',
        'estimated_day_plural'   => '{{count}} days',
    ],

    'core' => [
        'locale' => 'English (US)',
        'cart'   => [
            'adding'             => 'Adding…',
            'added'              => 'Added to cart!',
            'added_notice'       => 'has been added to your cart',
            'view_cart'          => 'View cart',
            'count_label_single' => '{{count}} item in cart',
            'count_label_plural' => '{{count}} items in cart',
            'count_label_empty'  => 'Cart is empty',
            'error'              => 'Unable to add to cart. Please try again.',
        ],
        'badges' => [
            'authorized_dealer' => 'Authorized Dealer',
            'ships_from_usa'    => 'Ships from USA',
            'one_year_warranty' => '1-Year US Warranty',
        ],
    ],

    'contact' => [
        'hero' => [
            'badge'      => 'Concierge support',
            'title'      => 'Talk to the SviCloud concierge team',
            'subtitle'   => 'English & 中文 experts help with orders, setup, Wi-Fi fixes, and app updates. Real humans reply within one business day.',
            'primary_cta'=> 'Call concierge',
            'secondary_cta' => 'Submit a support form',
        ],
        'hours' => [
            'title' => 'Concierge hours',
            'copy'  => 'Live support: Monday–Saturday · 9am–6pm Pacific',
            'note'  => 'Messages received after hours are replied to the next morning.',
        ],
        'channels' => [
            'title' => 'Contact methods',
            'items' => [
                'phone' => [
                    'label' => 'Phone',
                    'value' => '+1 (520) 641-7021',
                    'cta'   => '',
                ],
                'email' => [
                    'label' => 'Email',
                    'value' => 'support@svicloudtvbox.us',
                    'cta'   => 'Email concierge',
                ],
            ],
        ],
        'form' => [
            'title' => 'Need hands-on help?',
            'copy'  => 'Send the concierge team your order number, device, and issue—we reply within one business day.',
            'cta'   => 'Open support form',
        ],
        'faq' => [
            'title' => 'Quick answers',
            'copy'  => 'Need to self-serve first? The FAQ covers model, setup, and troubleshooting questions.',
            'cta'   => 'Visit FAQ',
        ],
    ],
    'blog' => [
        'cta' => [
            'title'           => 'Compare Your Options',
            'copy'            => 'Ready to pick the right SVICLOUD model? Explore our side-by-side comparison or chat with our concierge team for personalized advice.',
            'primary_label'   => 'Compare 10P+ vs 10S',
            'guide_compare_label' => 'Compare current models',
            'secondary_label' => 'Talk to Concierge',
        ],
        'index' => [
            'hero' => [
                'eyebrow'         => 'SVICLOUD Insights',
                'title'           => 'Guides, comparisons, and concierge updates',
                'lead'            => 'Stay current with bilingual setup walkthroughs, hardware deep dives, and US warranty tips from the SVICLOUD concierge team.',
                'primary_label'   => 'View Compare Table',
                'secondary_label' => 'Chat with Concierge',
            ],
            'highlights' => [
                'cadence' => [
                    'label' => 'Reliable cadence',
                    'copy'  => 'Two new posts every week plus a bi-weekly industry roundup.',
                ],
                'categories' => [
                    'label' => 'Core topics',
                    'copy'  => 'Setup guides, IPTV compliance, product launches, and troubleshooting playbooks.',
                ],
                'support' => [
                    'label' => 'Bilingual coverage',
                    'copy'  => 'Every article ships in English and 中文 with localized screenshots and tips.',
                ],
            ],
            'list_label'   => 'Latest posts',
            'empty_title'  => 'Blog launch in progress',
            'empty_copy'   => 'Our editorial team is finalizing cornerstone articles. Check back soon for fresh setup guides and comparisons.',
            'empty_cta'    => 'Return to homepage',
            'pagination'   => [
                'label'    => 'Blog pagination',
                'previous' => 'Newer posts',
                'next'     => 'Older posts',
            ],
        ],
        'card' => [
            'updated' => 'Updated {{date}}',
            'fallback_alt' => 'SVICLOUD blog illustration for {{title}}',
        ],
        'categories' => [
            'guides' => 'Guides',
            'comparisons' => 'Comparisons',
            'buying-checklist' => 'Buying Checklist',
        ],
        'posts' => [
            'svicloud-10p-plus-usa-launch-playbook' => [
                'title' => 'SVICLOUD 10P+ USA Launch Playbook — 10P+ USA Promotion',
            ],
            'svicloud-10p-plus-usa-launch-playbook-zh' => [
                'title' => 'SVICLOUD 10P+ USA Launch Playbook — 10P+ USA Promotion',
            ],
            'svicloud-10p-plus-vs-unblocktech-ubox-12' => [
                'title' => 'SVICLOUD 10P Plus vs UBOX 12 — Feature Comparison for 2025',
            ],
            'svicloud-10p-plus-vs-evpad-10-pro' => [
                'title' => 'SVICLOUD 10P Plus vs EVPAD 10 Pro — Feature Comparison',
            ],
            'svicloud-tv-box-us-guide' => [
                'title' => 'SVICLOUD TV Box US Guide — US Buying Checklist',
            ],
            'svicloud-tv-box-us-guide-zh' => [
                'title' => 'SVICLOUD TV Box US Guide — US Buying Checklist',
            ],
            'svicloud-stb%e7%be%8e%e5%9c%8b%e6%a9%9f%e9%a0%82%e7%9b%92-4k-hdr%e5%bd%b1%e9%99%a2' => [
                'title' => 'SviCloud STB美國機頂盒｜4K HDR影院',
            ],
            'svicloud-tv-box-4k%e4%b8%b2%e6%b5%81%e7%9b%92-2026' => [
                'title' => 'SviCloud TV Box 4K串流盒｜2026',
            ],
            '2025%e6%9c%80%e4%bd%b3android%e9%9b%bb%e8%a6%96%e7%9b%92-4k-hdr-wi' => [
                'title' => '2025最佳Android電視盒｜4K HDR+Wi',
            ],
            'svicloud%e9%9f%b3%e9%9f%bf%e6%a2%9dhdmi%e9%9f%b3%e9%a0%bb%e7%a6%81%e7%94%a8%e6%95%99%e5%ad%b8-%e9%81%99%e6%8e%a7%e8%aa%9e%e9%9f%b3' => [
                'title' => 'SVICLOUD音響條HDMI音頻禁用教學｜遙控語音',
            ],
            'svicloud-10p-plus-las-vegas-setup' => [
                'title' => '拉斯維加斯實測：SVICLOUD 10P+ 安裝到開播 35 分鐘',
            ],
            '%e4%b8%ad%e7%a7%8b%e5%ae%b6%e5%ba%ad%e8%81%9a%e6%9c%83%e9%a6%96%e9%81%b8-svicloud-4k%e5%bd%b1%e9%99%a2%e7%b4%9a%e7%95%ab%e8%b3%aa' => [
                'title' => '中秋家庭聚會首選｜SVICLOUD 4K影院級畫質+',
            ],
            'svicloud-%e4%b8%ad%e7%a7%8b%e7%8d%bb%e7%a6%ae-4k-hdr-wi' => [
                'title' => 'SVICLOUD 中秋獻禮：4K HDR + Wi-Fi 6',
            ],
            '%e9%bb%91%e4%ba%94%e6%9c%80%e5%a4%a7%e5%84%aa%e6%83%a0%e9%96%8b%e8%b7%91-svicloud-4k-hdr-%e9%a0%82' => [
                'title' => '黑五最大優惠開跑！SviCloud 4K HDR 頂',
            ],
            '%e5%b0%8f%e9%9b%b2%e9%9b%bb%e8%a6%96%e7%9b%92-vs-%e5%ae%89%e5%8d%9a-%e7%be%8e%e5%9c%8b%e7%94%a8%e6%88%b6%e5%bf%85%e7%9c%8b%e7%9a%844k%e7%95%ab%e8%b3%aa%e8%88%87%e5%94%ae%e5%be%8c' => [
                'title' => '小雲電視盒 vs 安博：美國用戶必看的4K畫質與售後',
            ],
            'svicloud-tv-box%e7%be%8e%e5%9c%8b%e4%bb%a3%e7%90%86-4k%e9%a0%82%e7%b4%9a%e7%95%ab%e8%b3%aa' => [
                'title' => 'SVICLOUD TV Box美國代理｜4K頂級畫質',
            ],
            'svicloud%e7%be%8e%e5%9c%8b%e6%9c%ac%e5%9c%b0%e6%9c%8d%e5%8b%99-4k-hdr-wi-f' => [
                'title' => 'SVICLOUD美國本地服務｜4K HDR+Wi-F 6',
            ],
            '2026%e6%96%b0%e9%81%8a%e6%88%b2%e5%a4%a7%e4%bd%9c-%e4%b8%83%e7%8e%8b%e9%a8%8e%e5%a3%ab-%e4%b8%8a%e5%b8%82-%e7%be%8b%e5%9c%8b48%e5%b0%8f%e6%99%82%e5%bf%ab%e9%80%9f' => [
                'title' => '2026《七王騎士》串流攻略｜SVICLOUD 4K HDR 模式',
            ],
            'svicloud-tv-box-2025%ef%bd%9c%e7%be%8e%e5%9c%8b%e6%8e%88%e6%ac%8a%e7%b6%93%e9%8a%b7%e5%95%86' => [
                'title' => 'SviCloud TV Box 2025｜美國授權經銷商',
            ],
            '2025%e6%9c%80%e4%bd%b3%e5%ae%89%e5%8d%93%e9%9b%bb%e8%a6%96%e7%9b%92%e6%8e%a8%e8%96%a6-svicloud-tv' => [
                'title' => '2025最佳安卓電視盒推薦｜SviCloud TV',
            ],
            '%e5%8a%a0%e5%b7%9e%e7%9c%8b%e4%b8%ad%e6%96%87%e9%9b%bb%e8%a6%96-%e5%b0%8f%e9%9b%b2%e9%9b%bb%e8%a6%96%e7%9b%92' => [
                'title' => '加州看中文電視？小雲電視盒',
            ],
            '%e6%98%93%e6%92%adevpad%e7%be%8b%e5%9c%8b%e5%ae%98%e6%96%b9%ef%bd%9c%e4%b8%80%e5%b9%b4%e4%bf%9d%e5%9b%ba' => [
                'title' => '易播EVPAD美國官方｜一年保固',
            ],
            '%e5%b0%8f%e9%9b%b2%e9%9b%bb%e8%a6%96%e7%9b%92%e7%be%8b%e5%9c%8b%e5%ae%98%e6%96%b9%ef%bd%9c%e9%9b%99%e8%aa%9e%e5%ae%a2%e6%9c%8d' => [
                'title' => '小雲電視盒美國官方｜雙語客服',
            ],
            '%e7%be%8e%e5%9c%8b%e9%99%90%e6%99%82%e5%84%aa%e6%83%a0%ef%bd%9c%e4%b8%80%e5%b9%b4%e4%bf%9d%e5%9b%ba%e6%9c%8d%e5%8b%99' => [
                'title' => '美國限時優惠｜一年保固服務',
            ],
            'svicloud-10p%2b%e7%be%8b%e5%9c%8b%e5%80%89%e5%84%b2%e9%85%8d%e9%80%81' => [
                'title' => 'SVICLOUD 10P+美國倉儲配送',
            ],
            '%e5%b0%8f%e9%9b%b2%e9%9b%bb%e8%a6%96%e7%9b%92%e7%be%8b%e5%9c%8b%e4%bb%a3%e7%90%86' => [
                'title' => '小雲電視盒美國代理 ⭐⭐⭐｜SVICLOUD 專家指南',
            ],
            'best-chinese-tv-box-north-america' => [
                'title' => 'Best Chinese TV Box for North America — Warranty, Shipping & Support',
            ],
            'lunar-new-year-karaoke-party-2026-svicloud-guide' => [
                'title' => 'Host the Perfect Lunar New Year Karaoke Party 2026 with SVICLOUD — Complete Setup Guide',
            ],
            'svicloud-tv-box-usa-guide-2026' => [
                'title' => 'SVICLOUD TV Box USA Guide 2026',
            ],
            'svicloud-10p%2bvs-evpad-10-pro-best-family-streaming-box-in-2025' => [
                'title' => 'SVICLOUD 10P+vs EVPAD 10 Pro — Best Family Streaming Box in 2025?',
            ],
        ],
    ],
    'icons' => [
        'truck'     => 'Truck icon highlighting 小雲電視盒 美國代理 48-hour U.S. shipping',
        'tool'      => 'Tools icon showing concierge setup support for 小雲盒子10P+',
        'lock'      => 'Shield icon representing secure SVICLOUD warranty protection',
        'star'      => 'Star badge icon for authorized SVICLOUD dealer status',
        'box'       => 'SVICLOUD streaming box icon for 小雲盒子10P+ hardware',
        'bolt'      => 'Lightning bolt icon for fast Wi-Fi 6 and AV1 performance',
        'handshake' => 'Handshake icon for bilingual concierge service',
        'satellite' => 'Satellite icon for activation and channel onboarding help',
        'wifi'      => 'Wi-Fi icon for network optimization assistance',
        'mic'       => 'Microphone icon for karaoke setup guidance',
        'family'    => 'Family icon representing bilingual household support',
    ],
    'return_policy' => [
        'hero' => [
            'badge'    => 'Returns & exchanges',
            'title'    => 'Return & Refund Policy',
            'subtitle' => 'We want you to love your SVICLOUD device. If something is not right, follow these steps to request a return or exchange within 14 days of delivery.',
        ],
        'timeline' => [
            'title' => 'Return timeline at a glance',
            'items' => [
                'request'  => 'Submit your return request within 14 days of the delivery date.',
                'approval' => 'We confirm eligibility within 1-2 business days.',
                'ship'     => 'Ship devices back within 7 days of receiving approval.',
                'refund'   => 'Refunds issue 3-5 business days after inspection.',
            ],
        ],
        'sections' => [
            'damage' => [
                'title' => 'Hardware warranty & customer-caused damage',
                'items' => [
                    'coverage' => 'Our 1-year U.S. hardware warranty covers manufacturing defects under normal use.',
                    'eligibility' => 'Customer-caused damage is not covered by the warranty and is not eligible for a refund, free repair, or replacement, except where required by law.',
                    'assessment' => 'We assess damage claims before determining coverage and explain the findings and available options.',
                ],
            ],
            'eligibility' => [
                'title' => 'Check eligibility before you start',
                'items' => [
                    'window'    => 'Return requests must be submitted within 14 days of the delivery date.',
                    'condition' => 'Devices must be in like-new condition with original packaging, remote, and cables.',
                    'activation'=> 'Streaming subscriptions and renewals are non-refundable once activated.',
                    'proof'     => 'Damage or defect claims should include photos or video so we can fast-track support.',
                ],
            ],
            'start' => [
                'title' => 'How to start a return',
                'steps' => [
                    'contact' => 'Contact the concierge team with your order number and describe the issue.',
                    'label'   => 'We email shipping instructions for sending the device back to us.',
                    'pack'    => 'Pack the device securely and include the RMA form we send back to you.',
                ],
            ],
            'shipping' => [
                'title' => 'Return shipping & restocking',
                'items' => [
                    'responsibility' => 'Customers are responsible for all return shipping costs. USPS Ground Advantage typically costs $7–10 depending on destination and season.',
                    'restock'        => 'Opened or used non-defective returns, and returns missing accessories, may incur a restocking fee up to 10% of the device price.',
                    'tracking'       => 'Keep the carrier tracking number until your refund is confirmed.',
                ],
            ],
            'refunds' => [
                'title' => 'Refunds & exchanges',
                'items' => [
                    'inspection' => 'We inspect returned devices within two business days of arrival.',
                    'method'     => 'Approved refunds are issued to the original payment method; shipping fees are non-refundable.',
                    'exchange'   => 'Need a replacement instead? Let us know and we can ship a replacement once the return is scanned in.',
                ],
            ],
        ],
        'support' => [
            'title' => 'Need help with a return?',
            'copy'  => 'Our bilingual concierge team can walk you through troubleshooting, exchanges, or warranty questions before you ship anything back.',
            'hours' => 'Open Monday-Saturday · 9am-6pm Pacific',
            'cta'   => 'Chat with concierge',
        ],
    ],

    'legal_disclaimer' => [
        'hero' => [
            'badge'    => 'Legal notice',
            'title'    => 'Legal & compliance disclaimer',
            'subtitle' => 'SVICLOUDTVBOX.US supplies hardware only. Please review the statements below before adding any software or content to your device.',
        ],
        'sections' => [
            'hardware' => [
                'title' => 'Hardware-only marketplace',
                'copy'  => 'We sell sealed SVICLOUD hardware, original accessories, and concierge services. We do not preload, sideload, or promote streaming software or media catalogs.',
                'items' => [
                    'line1' => 'Devices ship with the stock launcher and system firmware provided by the manufacturer.',
                    'line2' => 'No third-party streaming apps, playlists, or media files are installed before delivery.',
                    'line3' => 'Customers are responsible for choosing the software and services they add after setup.',
                ],
            ],
            'responsibilities' => [
                'title' => 'Customer responsibilities',
                'copy'  => 'You must install only those applications and services that you are legally licensed to use.',
                'items' => [
                    'line1' => 'Confirm that each provider grants you rights to view its content in your country or region.',
                    'line2' => 'Comply with all applicable copyright, communications, and import/export laws.',
                    'line3' => 'Retain proof of purchase, subscription receipts, and licensing statements for your records.',
                ],
            ],
            'prohibited' => [
                'title' => 'Prohibited uses',
                'copy'  => 'Using SVICLOUD hardware for unlicensed streaming, commercial redistribution, or other unlawful activities is strictly forbidden.',
                'items' => [
                    'line1' => 'Do not install software obtained from suspicious links, cracked marketplaces, or piracy forums.',
                    'line2' => 'Do not use the device to rebroadcast, restream, or resell copyrighted works without permission.',
                    'line3' => 'Do not tamper with serial numbers, firmware security, or DRM systems.',
                ],
            ],
            'support' => [
                'title' => 'Support limitations',
                'copy'  => 'Our concierge team assists with hardware setup, networking, and general troubleshooting. We cannot help install, configure, or reactivate unlicensed services.',
                'items' => [
                    'line1' => 'Requests involving unofficial installers, codes, or playlists will be declined.',
                    'line2' => 'For legitimate services, please contact that provider’s customer support directly.',
                    'line3' => 'If we suspect misuse, we may suspend concierge access or decline future orders.',
                ],
            ],
            'updates' => [
                'title' => 'Policy changes',
                'copy'  => 'Regulatory guidance for streaming devices evolves regularly. We may update this disclaimer without prior notice to reflect new laws or enforcement priorities.',
                'items' => [
                    'line1' => 'Visit this page periodically to stay informed about compliance expectations.',
                    'line2' => 'If we notify you about revised requirements, continued use of our products implies acceptance.',
                ],
            ],
        ],
        'contact' => [
            'title' => 'Need help staying compliant?',
            'copy'  => 'Our concierge team can answer questions about hardware setup and share resources on sourcing licensed content. We are not a legal advisor but are happy to point you in the right direction.',
            'cta'   => 'Contact concierge support',
        ],
    ],
    'cart_page' => [
        'save_failed' => 'Could not confirm the quantity update. Please update your cart and try again.',
        'save_before_checkout' => 'Quantity changed. Update cart before express payment; checkout will save your changes first.',
        'title'             => 'Your cart',
        'continue_shopping' => 'Continue shopping',
        'empty'             => 'Your cart is currently empty.',
        'empty_cta'         => 'Browse products',
        'table'             => [
            'thumbnail' => 'Item',
            'product'   => 'Product',
            'price'     => 'Price',
            'quantity'  => 'Quantity',
            'total'     => 'Total',
        ],
        'meta'              => [
            'authorized' => 'Authorized U.S. Dealer',
            'shipping'   => '48-hour U.S. shipping',
            'warranty'   => '1-Year U.S. warranty',
        ],
        'remove'            => 'Remove item',
        'remove_aria'       => 'Remove %s from cart',
        'quantity'          => [
            'decrease' => 'Decrease quantity',
            'increase' => 'Increase quantity',
        ],
        'update'            => 'Update cart',
        'coupon'            => [
            'label'       => 'Promo code',
            'placeholder' => 'Enter code',
            'apply'       => 'Apply',
            'hint'        => 'Codes are case-sensitive. Leaving this blank won’t affect checkout.',
        ],
        'summary'           => [
            'title' => 'Order summary',
            'intro'        => 'Ships from our Nevada warehouse with bilingual concierge support.',
            'empty'        => 'Add a device to see shipping speeds, warranty coverage, and your estimated total.',
            'reassurance'  => 'Secure checkout with PayPal, Visa, Mastercard, and American Express.',
        ],
        'benefits'          => [
            'shipping' => [
                'title' => 'Fast fulfillment',
                'copy'  => 'Orders leave Nevada within 48 hours on business days.',
            ],
            'warranty' => [
                'title' => 'U.S. warranty',
                'copy'  => 'Every SVICLOUD box includes a 1-year U.S. warranty.',
            ],
            'concierge' => [
                'title' => 'Concierge support',
                'copy'  => 'Bilingual experts help install, update, and troubleshoot.',
            ],
        ],
    ],
    'checkout_page' => [
        'badge'    => 'Secure checkout',
        'title'    => 'Complete your SVICLOUD order',
        'subtitle' => 'Ships from Nevada within 48 hours with bilingual concierge support.',
        'summary'  => [
            'title'         => 'Order summary',
            'intro'         => 'Review your items, totals, and payment method before placing your order.',
            'reassurance'   => 'SSL encrypted checkout with PayPal, Visa, Mastercard, and American Express.',
            'order_heading' => 'Review your order',
        ],
        'benefits' => [
            'shipping'  => '48-hour U.S. shipping',
            'warranty'  => '1-year U.S. warranty',
            'concierge' => 'English & 中文 concierge support',
        ],
        'assurance' => [
            'title' => 'Need a hand?',
            'copy'  => 'Our English & 中文 concierge will email tracking, setup tips, and live support once your order ships.',
        ],
        'payment' => [
            'title' => 'Payment & confirmation',
            'intro' => 'Choose a saved card or enter a new payment method, then place your order with secure checkout.',
            'cards_label' => 'Accepted cards: Visa, Mastercard, American Express, and Discover.',
            'unavailable_action' => 'Payment unavailable',
        ],
        'coupon' => [
            'toggle_lead' => 'Have a promo code?',
            'toggle_cta'  => 'Click to enter it',
            'toggle_aria' => 'Enter your promo code',
            'intro'       => 'Add your code to apply eligible savings before placing your order.',
            'label'       => 'Promo code',
            'placeholder' => 'Enter code',
            'apply'       => 'Apply',
            'hint'        => 'Codes are case-sensitive. You can still place your order without a code.',
            'applied_label' => 'Applied code',
            'remove'        => 'Remove',
        ],
    ],

    'order_tracking' => [
        'badge'              => 'Order lookup',
        'title'              => 'Track your order',
        'subtitle'           => 'Enter the order number and billing email from your confirmation message.',
        'order_id_label'     => 'Order number',
        'order_id_placeholder' => 'e.g. 1234 or WC-1234',
        'email_label'        => 'Billing email',
        'email_placeholder'  => 'Email used at checkout',
        'submit'             => 'Track order',
        'submit_value'       => 'Track order',
        'help_text'          => "Need help or have a new tracking number?",
        'help_link'          => "Contact concierge support",
        'support_hours'      => 'Concierge hours: 9am–6pm PT · Mon–Sat',
        'summary' => [
            'order_label'    => 'Order details',
            'shipping_label' => 'Shipping status',
            'shipping_note'  => "We'll email you as soon as tracking updates.",
            'details_heading' => 'Items in this order',
            'details_note'    => 'Here’s a breakdown of everything in your shipment, including totals and billing details.',
            'placed'         => 'Placed on {{order_date}}',
            'total'          => 'Total {{order_total}}{{dot}}{{payment_method}}',
        ],
        'status_heading'     => "Order status",
        'status'             => 'Order {{order_number}} was placed on {{order_date}} and is currently {{order_status}}.',
        'customer_label'     => "Customer:",
        'updates_heading'    => "Latest updates",
        'no_updates'         => "No updates yet. We'll email you as soon as there's news.",
      ],

    'order_thankyou' => [
        'title'        => 'Thank you — your order is confirmed',
        'email_intro'  => 'We emailed your receipt and updates to {{name}} {{dot}} {{email}}',
        'summary' => [
            'order_label'    => 'Order details',
            'next_label'     => 'Next steps',
            'placed_on'      => 'Placed on {{order_date}}',
            'total'          => 'Total {{order_total}} · {{payment_method}}',
            'tracking_note'  => "We’ll email tracking details as soon as your package ships.",
            'details_heading'=> 'Items in this order',
            'details_note'   => 'Here’s a breakdown of everything in your shipment, including totals and billing details.',
        ],
        'cta' => [
            'track'    => 'Track order',
            'continue' => 'Continue shopping',
        ],
        'review' => [
            'badge' => 'Google review invite',
            'copy'  => 'If Google Customer Reviews is available for your order, Google may email a short survey after delivery. Those reviews help strengthen our seller reputation across Google.',
        ],
        'next' => [
            'badge' => 'Helpful next steps',
            'title' => 'Set up fast, share with family, and keep support handy',
            'copy'  => 'Most customers do the same three things after ordering: bookmark the setup guide, send the compare page to family, and keep concierge support one click away.',
            'cards' => [
                'setup' => [
                    'title' => 'Open the setup guide',
                    'copy'  => 'Save the bilingual quick-start guide now so setup is easier when the box arrives.',
                    'cta'   => 'View setup guide',
                ],
                'share' => [
                    'title' => 'Need a second-room box later?',
                    'copy'  => 'Share the compare page with a family member so they can pick between 10P+ and 10S without guessing.',
                    'cta'   => 'Open compare page',
                ],
                'support' => [
                    'title' => 'Keep concierge support nearby',
                    'copy'  => 'Questions about shipping, setup, or accessories? Our English & 中文 team is ready to help.',
                    'cta'   => 'Contact concierge',
                ],
                'product_review' => [
                    'title' => 'Review your product after delivery',
                    'copy'  => 'Once the box arrives and you have tried it, leave a verified product review for future buyers.',
                    'cta'   => 'Review product',
                ],
                'review' => [
                    'title' => 'Share your Google review',
                    'copy'  => 'If everything went smoothly, your public Google review helps other U.S. families buy with confidence.',
                    'cta'   => 'Leave a Google review',
                ],
            ],
        ],
        'failed' => [
            'title'      => 'Order failed',
            'copy'       => 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.',
            'pay_now'    => 'Pay now',
            'my_account' => 'My account',
        ],
    ],

    'faq' => [
        'hero' => [
            'badge'      => 'Support center',
            'title'      => 'SviCloud TV Box FAQ',
            'subtitle'   => 'Quick answers for choosing, installing, and enjoying your SviCloud TV box.',
            'cta_primary'=> 'Read setup guide',
            'cta_secondary' => 'Compare models',
        ],
        'sections' => [
            'device_models' => [
                'title' => 'Device & models',
                'items' => [
                    'model_choice' => [
                        'question' => 'Which SviCloud model should I buy?',
                        'answer'   => 'Pick SviCloud 10P+ if you want voice search and karaoke. SviCloud 10S streams the same catalog but lacks Karaoke KTV and the mic-ready remote. Review the <a href="{{setup_guide_url}}">setup guide</a> after you choose, and compare specs on the <a href="{{compare_url}}">10P+ vs 10S page</a>.',
                    ],
                    'international_use' => [
                        'question' => 'Does the TV box work outside of Asia?',
                        'answer'   => 'Yes. SviCloud is built for international use—connect through any broadband or stable Wi-Fi network.',
                    ],
                    'box_contents' => [
                        'question' => 'What comes in the box?',
                        'answer'   => 'Every unit includes the TV box, voice remote, HDMI cable, power adapter, and a quick-start leaflet.',
                    ],
                ],
            ],
            'setup_activation' => [
                'title' => 'Setup & activation',
                'items' => [
                    'power_on' => [
                        'question' => 'How do I turn on my SviCloud TV box?',
                        'answer'   => 'Plug in the HDMI and power cables. The device boots automatically when it receives power, and the front LED confirms it is on. Follow the <a href="{{setup_guide_url}}">step-by-step setup guide</a> for screenshots.',
                    ],
                    'change_language' => [
                        'question' => 'How do I change the system language?',
                        'answer'   => 'On first boot, use the remote arrows to highlight your preferred language, press <code>OK</code>, then choose <code>Next</code>. You can revisit language settings anytime under system preferences.',
                    ],
                    'remote_pairing' => [
                        'question' => 'My remote is not responding. What should I do?',
                        'answer'   => 'Swap in fresh batteries, then hold <code>VOL-</code> and <code>VOL+</code> together to re-pair. Stay within a few feet of the box during pairing—this resolves most remote issues.',
                    ],
                ],
            ],
            'apps_content' => [
                'title' => 'Apps & content',
                'items' => [
                    'preinstalled' => [
                        'question' => 'Are SviCloud apps pre-installed?',
                        'answer'   => 'No. Devices ship with the base launcher only. Install streaming services you are licensed to use through their official stores or websites.',
                    ],
                    'third_party' => [
                        'question' => 'Can I install Netflix or other third-party apps?',
                        'answer'   => 'Yes. SviCloud runs Android, so you can install compatible streaming apps. Always obtain software from legitimate sources and confirm your use complies with each provider’s terms.',
                    ],
                    'family_content' => [
                        'question' => 'What content is available for families?',
                        'answer'   => 'Choose age-appropriate services that you are authorized to access. Look for providers that publish kid-friendly libraries and parental controls.',
                    ],
                    'adult_content' => [
                        'question' => 'Is there adult content?',
                        'answer'   => 'Adult content is not bundled with the device. Access is governed by the policies of any licensed services you add and by the laws in your region.',
                    ],
                ],
            ],
            'features_limitations' => [
                'title' => 'Features & limitations',
                'items' => [
                    'karaoke_support' => [
                        'question' => 'Does every SviCloud unit support karaoke?',
                        'answer'   => 'Only SviCloud 10P+. If karaoke is essential, select 10P+ instead of 10S.',
                    ],
                    'voice_control' => [
                        'question' => 'How does voice control work?',
                        'answer'   => 'After pairing the remote (hold <code>VOL-</code> + <code>VOL+</code>), press the mic button and say the show or movie name. Voice control is unavailable on SviCloud 10S.',
                    ],
                    'subtitle_speed' => [
                        'question' => 'Can I adjust subtitle speed?',
                        'answer'   => 'Yes. Subtitle pace and multi-language options live in the playback settings menu.',
                    ],
                ],
            ],
            'troubleshooting_support' => [
                'title' => 'Troubleshooting & support',
                'items' => [
                    'buffering' => [
                        'question' => 'Streaming looks fuzzy or keeps buffering. What should I try?',
                        'answer'   => 'Restart your router, move the box closer to Wi-Fi, or connect via Ethernet. Heavy household traffic may require a faster broadband plan. The <a href="{{setup_guide_url}}">setup guide</a> covers additional troubleshooting steps.',
                    ],
                    'orz_installer' => [
                        'question' => 'A streaming app or installer will not load. What now?',
                        'answer'   => 'Verify the service is legitimate, check your internet connection, and contact the provider directly for assistance. We cannot troubleshoot or endorse unofficial download links.',
                    ],
                    'contact_support' => [
                        'question' => 'How do I reach support?',
                        'answer'   => 'Contact our concierge team through the <a href="{{support_url}}">svicloudtvbox.us support portal</a> or the email listed in your order confirmation. English and Traditional Chinese assistance is available.',
                    ],
                ],
            ],
    ],
    ],

    'support' => [
        'guard' => [
            'policy' => 'After-sales technical and warranty support is for purchases from SVICLOUDTVBOX.US. Choose the appropriate route below; presales questions do not require an order.',
            'kind' => 'What do you need? *',
            'aftersales' => 'After-sales (purchased here)',
            'presales' => 'Before buying (presales)',
            'order-help' => 'Find or verify my order',
            'other-seller' => 'Purchased from another seller',
            'order_note' => 'After-sales: enter your order number and use the exact checkout email above. This also works for guest orders; no login is required.',
            'order_help' => 'Search your email for the SVICLOUDTVBOX.US order confirmation, or check My Account → Orders if you used an account. If you cannot find it, used a different email, or need help with an unpaid order, email support@svicloudtvbox.us with your receipt or order details for manual verification. Do not include payment-card numbers or passwords.',
            'other_seller' => 'For a device purchased elsewhere, please contact your original seller for technical or warranty support. If you believe you bought from us, use the order-help option above.',
            'presales_note' => 'This route is for product, compatibility, shipping and payment questions before purchase—not troubleshooting a device bought elsewhere.',
            'order_label' => 'Order number (required for after-sales)',
            'trap' => 'Leave this field empty',
            'verification' => 'We could not verify that order and checkout email. Check both details or use the order-help instructions below. No support request was sent.',
            'limited' => 'Too many attempts or a request is already being processed. Please wait and try again later. If the problem persists, email support@svicloudtvbox.us.',
            'duplicate' => 'We already received this message recently. No duplicate email was sent; please wait for our reply.',
            'presales_issues' => [
                'purchase' => 'Product or payment question before purchase',
                'shipping' => 'Shipping question before purchase',
                'compatibility' => 'Compatibility question before purchase',
            ],
        ],
        'hero' => [
            'badge'    => 'Support form',
            'title'    => 'Submit a concierge support request',
            'subtitle' => 'Share your device details and issue below. Our bilingual team replies within one business day.',
        ],
        'review' => [
            'title' => 'Happy with your order?',
            'copy'  => 'Google Customer Reviews is now wired into checkout. After delivery, Google may invite eligible buyers to leave a short store review.',
            'note'  => 'We only want real customer feedback, so this page explains the process instead of showing fake stars or placeholder quotes.',
            'cta'   => 'Leave a Google review',
        ],
        'form' => [
            'title'        => 'Tell us what’s happening',
            'description'  => 'Fill out the form and we’ll route your request to the right specialist.',
            'required_note'=> '* Required fields',
            'fields' => [
                'name' => [
                    'label'       => 'Full name *',
                    'placeholder' => 'e.g. Angela Lin',
                ],
                'email' => [
                    'label'       => 'Email address *',
                    'placeholder' => 'you@example.com',
                ],
                'phone' => [
                    'label'       => 'Phone',
                    'placeholder' => '+1 (520) 641-7021',
                ],
                'order' => [
                    'label'       => 'Order number *',
                    'placeholder' => 'e.g. 1532 — see your confirmation email',
                ],
                'device' => [
                    'label'       => 'Device',
                    'placeholder' => 'Select device',
                ],
                'issue' => [
                    'label'       => 'Issue type *',
                    'placeholder' => 'Choose an issue category',
                ],
                'message' => [
                    'label'       => 'How can we help? *',
                    'placeholder' => 'Share the steps to reproduce the issue or the help you need…',
                ],
            ],
            'device_options' => [
                '15p'   => 'SVICLOUD 15P',
                '10p'   => 'SVICLOUD 10P+',
                '10s'   => 'SVICLOUD 10S',
                'other' => 'Other / Not sure',
            ],
            'issue_options' => [
                'setup'     => 'Setup & activation',
                'streaming' => 'Streaming or buffering',
                'billing'   => 'Billing or order',
                'apps'      => 'Apps, account, or remote',
                'other'     => 'Something else',
            ],
            'submit' => 'Send message',
        ],
        'success' => [
            'title' => 'Message sent',
            'body'  => 'Thanks! A concierge specialist will reply from support@svicloudtvbox.us within one business day. If you do not see our email, remember to check your spam or promotions folder.',
        ],
        'error'   => 'We could not send your message. Please try again or email support@svicloudtvbox.us.',
        'order_error' => 'We could not find that order number. Our order numbers are four digits, like 1532 — please check your confirmation email. If you bought the device from another store, contact that seller: we can only look up orders placed with us.',
        'help' => [
            'contact' => [
                'title' => 'Need live concierge?',
                'copy'  => 'Call, text, or email our bilingual team for real-time assistance.',
                'cta'   => 'Go to contact page',
            ],
            'install' => [
                'title' => 'App installation guide',
                'copy'  => 'Step-by-step help for installing or updating apps before requesting a return.',
                'cta'   => 'Open app guide',
            ],
            'faq' => [
                'title' => 'Browse quick answers',
                'copy'  => 'Our FAQ covers installation basics, remote pairing, and streaming tips.',
                'cta'   => 'Open FAQ',
            ],
        ],
    ],

    'header' => [
        'nav' => [
            'home'     => 'Home',
            'compare'  => 'Compare',
            'compare_evpad'  => 'SVICLOUD 10P+ vs EVPAD 10 Pro',
            'compare_ubox12' => 'SVICLOUD 10P+ vs UBOX 12',
            'blog'     => 'Blog',
            'shop'     => 'Shop',
            'faq'      => 'FAQ',
            'fifteen_p' => 'SVICLOUD 15P',
            'ten_p'    => 'SVICLOUD 10P+',
            'ten_s'    => 'SVICLOUD 10S',
            'concierge'=> 'Concierge',
            'legal'    => 'Legal Disclaimer',
            'guides'   => 'Guides',
            'about'    => 'About',
            'return_policy' => 'Return Policy',
            'order_tracking' => 'Order Tracking',
            'account'  => 'Account',
            'my-account' => 'Account',
            'submenu_expand'   => 'Expand submenu',
            'submenu_collapse' => 'Collapse submenu',
            'skip_content'      => 'Skip to main content',
            'mobile_navigation' => 'Mobile navigation',
            'open_navigation'   => 'Open navigation',
            'close_navigation'  => 'Close navigation',
        ],
    ],


    'footer' => [
        'tagline'   => 'Authorized U.S. distributor · Nevada fulfillment',
        'summary'   => 'Stream top Chinese and global entertainment with Nevada-based fulfillment and warranty support.',
        'badges'    => [
            'ships'     => 'Ships from the USA',
            'warranty'  => '1-Year U.S. Warranty',
            'concierge' => 'English & 中文 Concierge',
        ],
        'benefits'  => [
            'shipping'  => [
                'label'       => '48-Hour U.S. Shipping',
                'description' => 'Most orders leave our Nevada warehouse within two business days.',
            ],
            'dealer'    => [
                'label'       => 'Authorized Dealer',
                'description' => 'Every SVICLOUD device is genuine with U.S. warranty support.',
            ],
            'concierge' => [
                'label'       => 'Bilingual Concierge',
                'description' => 'Live support in English & 中文 to help you install, stream, and troubleshoot.',
            ],
        ],
        'copyright' => '© {{year}} SVICLOUDTVBOX.US · All rights reserved.',
    ],
    'frontpage' => [
        'hero' => [
            'badge'   => 'Authorized U.S. Dealer · Nevada',
            'title'   => 'Meet the New SVICLOUD 15P.',
            'title_lead' => 'Meet the New SVICLOUD 15P',
            'title_separator' => '.',
            'title_tail' => '',
            'copy'    => 'Buy the SVICLOUD 15P for {15p_price} (regular {15p_regular}) with Android 14, Amlogic S905Y5, 4 GB DDR3, 64 GB eMMC, Wi-Fi 6, Bluetooth 5.4, and 4K HDR.',
            'launch'  => [
                'badge' => 'New',
                'text'  => 'SVICLOUD 15P is in stock now',
            ],
            'showcase' => [
                'kicker'  => 'SVICLOUD 15P',
                'release' => 'In stock now',
                'title'   => 'Android 14. Wi-Fi 6. 4K HDR.',
                'copy'    => 'Amlogic S905Y5, 4 GB DDR3 memory, 64 GB eMMC storage, Bluetooth 5.4, and AV1 decoding in the SVICLOUD 15P.',
                'image_alt' => 'SVICLOUD 15P TV box front view with Bluetooth voice remote',
                'points'  => [
                    'usa'     => 'Android 14',
                    'fees'    => 'Wi-Fi 6 + Bluetooth 5.4',
                    'support' => '4K HDR + AV1 decoding',
                ],
                'cta'     => 'Buy 15P',
                'compare' => 'Compare the lineup',
            ],
            'bullets' => [
                'shipping' => 'Amlogic S905Y5 quad-core processor',
                'warranty' => '4 GB DDR3 memory + 64 GB eMMC storage',
                'fees'     => 'Dual-band Wi-Fi 6 + Bluetooth 5.4',
            ],
            'cta' => [
                'primary'   => 'Buy 15P',
                'tenp'      => 'Shop 10P+',
                'bundles'   => 'View Bundles',
                'compare'   => 'See Pricing',
                'secondary' => 'See Pricing',
            ],
            'store_rating' => [
                'label' => 'Google store rating',
                'note'  => 'Verified Google store feedback',
                'aria'  => 'Google store rating 5.0 out of 5 for SVICLOUDTVBOX.US',
            ],
            'card' => [
                'badge'     => 'Live',
                'headline'  => 'SVICLOUD 10P+ hardware snapshot',
                'timestamp' => 'Latest U.S. batch · 2026',
                'stat'      => '4GB RAM · 64GB storage',
                'specs'     => [
                    'processor'    => [
                        'benefit' => 'Plays 4K live sports without buffering',
                        'label'   => 'Processor',
                        'value'   => 'Amlogic S928X · Octa-core',
                    ],
                    'connectivity' => [
                        'benefit' => 'Stable streams on crowded family Wi-Fi',
                        'label'   => 'Connectivity',
                        'value'   => 'Wi-Fi 6 dual-band + Gigabit LAN',
                    ],
                    'video'        => [
                        'benefit' => 'Movie-theater picture on any 4K TV',
                        'label'   => 'High Quality Video Decoding',
                        'value'   => 'AV1 decode · 4K HDR',
                    ],
                    'extras'       => [
                        'benefit' => 'Talk to your remote in English or 中文',
                        'label'   => 'Remote & extras',
                        'value'   => 'Bluetooth voice remote · USB 3.0 expansion',
                    ],
                ],
                'footer' => [
                    'shipping' => 'Ships from USA · 48-hour dispatch',
                    'support'  => '1-Year U.S. warranty · Concierge setup',
                ],
            ],
        ],
        'sticky_buy' => [
            'label' => 'SVICLOUD 15P',
            'cta'   => 'Shop 15P',
        ],
        'inbox' => [
            'title' => "What's in the Box",
            'items' => [
                'box'      => 'SVICLOUD TV box',
                'power'    => 'U.S. power adapter',
                'hdmi'     => 'HDMI cable',
                'remote'   => 'Bluetooth AI voice remote',
                'guide'    => 'Quick-start guide (EN/中文)',
            ],
        ],
        'traffic' => [
            'badge' => '2026 SVICLOUD 10P+ for U.S. Chinese/Asian homes',
            'title' => 'Skip the import hassle. Get your SVICLOUD set up in 中文 or English, shipped from Nevada in 48 hours.',
            'lead'  => 'Serve U.S.-based Chinese/Asian families in 2026 with fast Nevada fulfillment, 中文/English setup help, and hardware ready for 4K sports, drama marathons, karaoke, and kids profiles.',
            'bullets' => [
                'shipping'  => '48-hour U.S. shipping with localized power, HDMI, and tracking',
                'concierge' => 'Bilingual concierge: setup calls, Wi-Fi tuning, karaoke mic pairing, Kids Mode',
                'warranty'  => '1-year U.S. warranty + 14-day returns handled by the concierge team',
            ],
            'links' => [
                'pdp'     => 'Shop 15P',
                'compare' => 'Compare 10P+ vs 10S',
                'faq'     => 'Read FAQ',
                'contact' => 'Talk to concierge',
                'guide_2026' => 'Read the 2026 buying guide',
            ],
        ],
        'certification' => [
            'badge' => 'Manufacturer Certified',
            'title' => 'SVI.STUDIO Authorized Dealer Certification',
            'lead' => 'SVI.STUDIO authorizes 168 Media Group LLC (SVICLOUDTVBOX.US) as the regional wholesale and sales distributor for SVI.STUDIO series products.',
            'meta' => [
                'number' => [
                    'label' => 'Authorization No.',
                    'value' => 'US20260924101610',
                ],
                'territory' => [
                    'label' => 'Territory',
                    'value' => 'America',
                ],
                'term' => [
                    'label' => 'Effective dates',
                    'value' => 'September 24, 2026 - September 24, 2027',
                ],
            ],
            'footnote' => 'Presented exactly as issued by SVI.STUDIO to 168 Media Group LLC / SVICLOUDTVBOX.US.',
            'cta' => 'Open full certificate',
            'alt' => 'SVI.STUDIO authorized dealer certificate for 168 Media Group LLC',
        ],
        'metrics' => [
            'shipping' => [
                'title' => '48-hour shipping',
                'copy'  => 'Fast fulfillment from U.S. inventory',
            ],
            'concierge' => [
                'title' => 'White-glove setup',
                'copy'  => 'English & 中文 onboarding assistance',
            ],
            'security' => [
                'title' => 'Secure checkout',
                'copy'  => 'SSL encrypted payment and warranty',
            ],
            'dealer' => [
                'title' => 'Top-rated dealer',
                'copy'  => 'Trusted by U.S. SVICLOUD users since 2019',
            ],
        ],
        'feature_grid' => [
            'title'    => 'Why SVICLOUD Beats Generic Streaming Boxes',
            'subtitle' => 'Engineered for 2026 family streaming: crystal-clear 4K sports, drama marathons, and karaoke nights without buffering.',
            'cards'    => [
                'entertainment' => [
                    'title' => 'Complete Entertainment',
                    'copy'  => '4K live channels across Asia & North America, plus bilingual VOD, karaoke, and kids zones curated for families.',
                ],
                'hardware' => [
                    'title' => 'Next-Gen Hardware',
                    'copy'  => 'Latest Amlogic chipset, AV1 decode, and Wi-Fi 6 keep streams stable—even on crowded networks.',
                ],
                'support' => [
                    'title' => 'Local Expert Support',
                    'copy'  => 'U.S.-based SVICLOUD pros walk you through setup, updates, and your favorite channel lineup.',
                ],
            ],
        ],
        'experience' => [
            'badge'      => 'Real People. Real Support.',
            'title'      => 'White-Glove Concierge From Setup To Streaming Night',
            'lead'       => 'We configure, troubleshoot, and update your box so you can just enjoy the content. Every bundle includes priority access to our bilingual SVICLOUD specialists.',
            'card_title' => 'What We Handle For You',
            'services'   => [
                'activation' => 'Device setup & firmware checks',
                'wifi'       => 'Wi-Fi optimization tips',
                'karaoke'    => 'Karaoke playlists & mic pairing',
                'kids'       => 'Kid-safe profiles & timers',
            ],
            'cta' => 'Talk to an expert',
        ],
        'blog' => [
            'badge'      => 'From the SVICLOUD Blog',
            'title'      => 'Latest guides, comparisons, and concierge tips',
            'lead'       => 'Weekly bilingual posts covering setup walkthroughs, hardware deep dives, and IPTV compliance news curated by our concierge team.',
            'read_more'  => 'Read article',
            'cta_label'  => 'Visit the blog',
        ],
        'faq' => [
            'badge' => 'FAQ',
            'title' => 'Top questions from U.S. & Canada buyers',
            'lead'  => 'Shipping from Nevada, warranty coverage, and bilingual setup support—here are the answers before you checkout.',
            'cta'   => 'Visit support & FAQ',
            'groups' => [
                'orders' => [
                    'title' => 'Orders & shipping',
                    'items' => [
                        'fulfillment' => [
                            'question' => 'How fast do you ship in the U.S. and Canada?',
                            'answer'   => 'Orders placed before 2 p.m. Pacific leave our Nevada warehouse within 48 hours via USPS, UPS, or FedEx. Tracking is emailed automatically, and Canada deliveries typically arrive within 5–7 business days including customs clearance.',
                        ],
                        'warranty' => [
                            'question' => 'Do SVICLOUD boxes include a U.S. warranty and returns?',
                            'answer'   => 'Every device sold on SVICLOUDTVBOX.US includes a 1-year U.S. hardware warranty plus a 14-day return window. Contact the concierge team with your order number and we will arrange troubleshooting, exchanges, or returns.',
                        ],
                        'payment' => [
                            'question' => 'What payment methods do you accept?',
                            'answer'   => 'We accept all major credit and debit cards (Visa, Mastercard, Amex, Discover), PayPal, and Apple Pay through our secure checkout. No wire transfers or cryptocurrency.',
                        ],
                        'invoice' => [
                            'question' => 'Can I get an invoice or receipt for business or resale purposes?',
                            'answer'   => 'A PDF receipt is emailed automatically after payment. For a formal invoice with your business name and address, contact the concierge team with your order number and company details.',
                        ],
                    ],
                ],
                'setup' => [
                    'title' => 'Device & setup',
                    'items' => [
                        'compatibility' => [
                            'question' => 'Will SVICLOUD work with my TV and home internet?',
                            'answer'   => 'Yes—any TV with an HDMI port is supported, and you can connect via dual-band Wi-Fi or the included Gigabit Ethernet port. The box ships with the voice remote, HDMI cable, and U.S. power adapter inside the box.',
                        ],
                        'concierge' => [
                            'question' => 'Can you help me set it up in Traditional Chinese?',
                            'answer'   => 'Absolutely. Our bilingual concierge can schedule a remote session, walk you through the interface entirely in 繁體中文, and answer questions about Kids Mode, karaoke, or app updates.',
                        ],
                        'preloaded' => [
                            'question' => 'What apps and channels come pre-installed on the box?',
                            'answer'   => 'The box ships with the standard Android TV launcher and a curated set of bilingual tools, including Kids Mode and karaoke. Our concierge can guide you through safely installing the streaming services you want.',
                        ],
                        'vpn' => [
                            'question' => 'Do I need a VPN to use SVICLOUD?',
                            'answer'   => 'No VPN is needed to operate the device itself. Whether a VPN is useful depends on the specific apps or services you choose to run—not the box. Use legal, licensed services only.',
                        ],
                    ],
                ],
                'models' => [
                    'title' => 'Models & comparisons',
                    'items' => [
                        'vs_competitors' => [
                            'question' => 'How is SVICLOUD different from EVPAD, UnblockTech, or UBOX?',
                            'answer'   => 'SVICLOUD 10P+ and 10S are genuine Android TV boxes warehoused in the U.S.A. and sold with a 1-year U.S. hardware warranty and English/Chinese bilingual concierge support—versus grey-market units with no local warranty or setup help.',
                        ],
                        'after_warranty' => [
                            'question' => 'What happens after the 1-year warranty expires?',
                            'answer'   => 'The hardware keeps working normally—nothing expires. Paid support sessions remain available through the concierge team for troubleshooting or setup help in future years.',
                        ],
                    ],
                ],
            ],
        ],
        'pricing' => [
            'title'    => 'Choose Your SVICLOUD Device',
            'subtitle' => 'Pick the hardware that fits your home. No mandatory bundles—just authentic SVICLOUD boxes shipping from the USA.',
            'stock_note'           => 'In stock — ships from Nevada within 48 hours',
            'sr_sale_announcement' => 'Sale price %2$s, original price %1$s',
            'savings_label'        => 'Save %1$s (%2$s%% off)',
            'cards'    => [
                '15p' => [
                    'badge'     => 'In stock now',
                    'title'     => 'SVICLOUD 15P',
                    'image_alt' => 'SVICLOUD 15P Android 14 in-stock graphic',
                    'interval'  => 'device',
                    'copy'      => 'Android 14 with Amlogic S905Y5, 4 GB DDR3, 64 GB eMMC, Wi-Fi 6, Bluetooth 5.4, and 4K HDR playback.',
                    'stock_note' => 'In stock now',
                    'features'  => [
                        'processor' => 'Amlogic S905Y5 + Android 14',
                        'no_fees' => '4 GB DDR3 + 64 GB eMMC',
                        'support' => 'Wi-Fi 6 + Bluetooth 5.4 + AV1',
                    ],
                    'cta'      => 'Buy 15P',
                    'buy_cta'  => 'Buy 15P',
                ],
                '10p' => [
                    'badge'    => 'Most Popular',
                    'title'    => 'SVICLOUD 10P+',
                    'image_alt'=> 'SVICLOUD 10P+ product image',
                    'interval' => 'device',
                    'copy'     => 'Android 12 with 4GB RAM / 64GB storage and Kids & Karaoke apps included.',
                    'features' => [
                        'hdr'    => 'Android 12 + 4K HDR + AV1 decode',
                        'apps'   => 'Kids & Karaoke apps included',
                        'wifi'   => 'AI voice remote + dual-band Wi-Fi',
                    ],
                    'cta'      => 'View 10P+',
                    'buy_cta'  => 'Buy 10P+',
                    'meta' => [
                        'shipping'  => '✔ Ships from USA',
                        'warranty'  => '✔ 1-Year U.S. Warranty',
                        'concierge' => '✔ English/中文 support',
                    ],
                ],
                '10s' => [
                    'title'    => 'SVICLOUD 10S',
                    'image_alt'=> 'SVICLOUD 10S product image',
                    'interval' => 'device',
                    'copy'     => 'Android 12 with 2GB RAM / 32GB storage—ideal for bedrooms or secondary TVs.',
                    'features' => [
                        'hdr'    => 'Android 12 + 4K HDR + AV1 decode',
                        'remote' => 'AI voice remote',
                        'bundle' => 'Includes HDMI & power accessories',
                    ],
                    'cta'       => 'View 10S',
                    'buy_cta'   => 'Buy 10S',
                    'cta_style' => 'primary',
                    'meta' => [
                        'shipping' => '✔ Ships from USA',
                        'warranty' => '✔ 1-Year U.S. Warranty',
                        'fees'     => '✔ No monthly device fees',
                    ],
                ],
            ],
        ],
        'aria' => [
            'hero_visual'    => 'SVICLOUD voice assistant interface with Google Play, movies, and YouTube apps',
            'traffic_actions'=> 'Key SVICLOUD actions',
            'shop_now'       => 'Shop now',
            'metrics'        => 'Key SVICLOUD advantages',
        ],
        'schema' => [
            'item_list_name' => 'SVICLOUD streaming devices available in North America',
        ],
        'confidence' => [
            'badge' => 'Buy with confidence',
            'title' => 'Why order direct from SVICLOUDTVBOX.US',
            'subtitle' => 'No fake stars, no marketplace guesswork—just official U.S. inventory, bilingual help, and clear after-order support.',
            'cards' => [
                'official' => [
                    'title' => 'Official U.S. dealer',
                    'copy'  => 'Manufacturer-authorized storefront for genuine SVICLOUD hardware and warranty-backed sales.',
                ],
                'shipping' => [
                    'title' => 'Nevada fulfillment',
                    'copy'  => 'Orders ship from U.S. stock with tracking and the right power/HDMI accessories in the box.',
                ],
                'concierge' => [
                    'title' => 'English & 中文 help',
                    'copy'  => 'Our bilingual concierge can help with setup, Wi-Fi tuning, and first-time onboarding questions.',
                ],
                'warranty' => [
                    'title' => 'Warranty + returns clarity',
                    'copy'  => 'Every device includes a 1-year U.S. hardware warranty and a 14-day return window.',
                ],
            ],
            'timeline' => [
                'badge' => 'After you order',
                'aria_label' => 'What happens after you order',
                'title' => 'What happens next',
                'lead'  => 'The path is simple: secure checkout, Nevada dispatch, email tracking, and setup help if you want it.',
                'steps' => [
                    'order' => [
                        'title' => 'Place your order securely',
                        'copy'  => 'Checkout with major cards, PayPal, and available express-wallet options through our secure checkout.',
                    ],
                    'dispatch' => [
                        'title' => 'We dispatch from Nevada',
                        'copy'  => 'U.S. inventory is packed locally and usually leaves within 48 hours with tracking sent by email.',
                    ],
                    'setup' => [
                        'title' => 'Unbox and get guided setup',
                        'copy'  => 'Use the included quick-start guide or contact concierge for help in English or 中文.',
                    ],
                    'support' => [
                        'title' => 'Keep support within reach',
                        'copy'  => 'If you need hardware support later, the warranty and return process stays clear and local.',
                    ],
                ],
            ],
        ],
        'testimonials' => [
            'badge'    => 'Real Customers',
            'title'    => 'What U.S. Families Say About SVICLOUD',
            'subtitle' => 'Quotes from buyers across the U.S. who picked SVICLOUD for the channels they grew up with.',
            // TODO: Replace these placeholders with real customer quotes before
            // flipping SVIC_TESTIMONIALS_ENABLED to true. Quotes must be real
            // (FTC compliance) — short messages from email, FB, or
            // Google reviews are all fair game.
            'quotes' => [
                [
                    'quote'  => '[PLACEHOLDER] Real customer quote goes here. Should be 1-3 sentences about their experience with the box, setup help, or channels.',
                    'name'   => 'First Name L.',
                    'city'   => 'City, ST',
                    'source' => 'Verified buyer',
                ],
                [
                    'quote'  => '[PLACEHOLDER] Second customer quote — ideally about the bilingual concierge or shipping speed.',
                    'name'   => 'First Name L.',
                    'city'   => 'City, ST',
                    'source' => 'Verified buyer',
                ],
                [
                    'quote'  => '[PLACEHOLDER] Third customer quote — ideally a Chinese-speaking family talking about the 中文 support or the channels.',
                    'name'   => 'First Name L.',
                    'city'   => 'City, ST',
                    'source' => 'Verified buyer',
                ],
            ],
        ],
        'concierge' => [
            'personalized_walkthrough' => 'Personalized channel walkthroughs and favorites setup',
            'remote_updates'           => 'Firmware & app updates pushed remotely',
            'community_access'         => 'Access to community events, karaoke playlists, and seasonal sports packages',
        ],
        'inline_cta' => [
            'button'  => 'Shop 10P+',
            'trust'   => [
                'shipping' => 'Free U.S. shipping',
                'speed'    => 'Ships within 48 hours',
                'returns'  => '14-day returns',
            ],
        ],
    ],
    'shop' => [
        'hero' => [
            'badge'     => 'Shop',
            'title'     => 'SVICLOUD TV Boxes',
            'subtitle'  => 'Explore the confirmed SVICLOUD 15P specifications, or shop current models with fast domestic shipping, 1-year warranty, and English/中文 support.',
            'highlights' => [
                'shipping' => 'Free 2–4 day U.S. shipping',
                'warranty' => '1-year U.S. warranty included',
                'support'  => 'English & 中文 concierge support',
                'fees'     => 'No monthly device or channel fees',
            ],
        ],
        'cards' => [
            'price_label'    => 'One-time purchase',
            'price_note'     => 'All prices in USD · No monthly device fees',
            'best_for_label' => 'Best for',
            'rating_label'   => 'Google average rating',
            'rating_aria'    => 'Google average store rating for SVICLOUDTVBOX.US',
            'rating_note'    => 'Verified Google store feedback',
            'product_rating_label' => 'Product rating',
            'product_rating_count' => '%d product review(s)',
            'product_rating_aria'  => 'Product rating {{rating}} out of 5 from {{count}} review(s)',
            'assurance'      => [
                'shipping' => 'Ships from Nevada warehouse',
                'warranty' => 'Includes 1-year U.S. warranty',
                'support'  => 'Bilingual concierge onboarding',
            ],
            '15p' => [
                'title'   => 'SVICLOUD 15P TV Box',
                'lead'    => 'Android 14 TV box with Amlogic S905Y5, 4 GB DDR3, 64 GB eMMC, dual-band Wi-Fi 6, Bluetooth 5.4, and 4K HDR playback.',
                'button'  => 'Buy 15P',
                'badge'   => 'In stock now',
                'best_for' => 'Family rooms, sports fans, and mobile app users',
                'price_label' => 'In-stock price',
                'price_tbc'   => 'In stock now',
                'price_note'  => 'In stock now',
                'delivery_banner_label' => 'In-stock delivery',
                'delivery_banner_copy'  => 'In stock now.',
                'image_alt'   => 'SVICLOUD 15P Android 14 in-stock graphic',
                'image_tbc'   => 'SVICLOUD 15P product image',
                'features' => [
                    'hardware'     => 'Amlogic S905Y5 + Android 14',
                    'apps'         => '4 GB DDR3 + 64 GB eMMC storage',
                    'remote'       => 'Wi-Fi 6 + Bluetooth 5.4 + AV1 decoding',
                    'mobile_apps'  => 'Supports downloading mobile apps',
                ],
                'assurance' => [
                    'shipping' => 'In stock now',
                    'warranty' => '{15p_price} sale · {15p_regular} regular',
                    'support'  => 'In stock now',
                ],
            ],
            '10p' => [
                'title'   => 'SVICLOUD 10P+',
                'lead'    => 'Flagship hardware with exclusive family features and the fastest performance we ship.',
                'button'  => 'View 10P+',
                'badge'   => 'Most popular',
                'best_for' => 'Family rooms, sports fans, karaoke nights',
                'features' => [
                    'ram_storage' => 'Android 12 + 4GB RAM / 64GB storage with AV1 decode',
                    'apps'        => 'Kids Mode & Karaoke apps included',
                    'remote'      => 'Bluetooth AI voice remote + Wi-Fi 6',
                ],
            ],
            '10s' => [
                'title'   => 'SVICLOUD 10S',
                'lead'    => 'Essential 4K streaming with streamlined hardware for value-conscious homes.',
                'button'  => 'View 10S',
                'badge'   => 'Best value',
                'best_for' => 'Bedrooms, guest suites, casual streaming',
                'features' => [
                    'ram_storage' => 'Android 12 + 2GB RAM / 32GB storage for everyday streaming',
                    'remote'      => '4K HDR + AV1 decode with voice remote',
                    'ports'       => 'HDMI, USB 3.0, and wired Ethernet included',
                ],
            ],
            'remote' => [
                'title'    => 'Bluetooth Remote for 10P+',
                'lead'     => 'Official replacement or second remote for SVICLOUD 10P+, shipped from U.S. inventory.',
                'button'   => 'View Remote',
                'badge'    => 'Accessory',
                'best_for' => 'Replacement remotes and multi-user households',
                'features' => [
                    'bluetooth' => 'Bluetooth 5.0 pairing with range up to 10 meters',
                    'voice'     => 'Built-in microphone for voice search',
                    'controls'  => 'Universal TV power, volume, and input controls',
                ],
            ],
        ],
    ],
    'products' => [
        'svicloud-10p-plus' => [
            'short_description' => 'Android 12 flagship 4K streaming box with 4GB RAM / 64GB storage, karaoke apps, and bilingual concierge support.',
            'description' => '<p>SVICLOUD 10P+ runs Android 12 and is our flagship streaming box for families who want voice control, karaoke nights, and the fastest hardware we ship.</p><ul><li>4GB RAM and 64GB storage with AV1 decode keep 4K live sports and dramas smooth.</li><li>Kids Mode and Karaoke apps come preinstalled with English / 中文 concierge walkthroughs.</li><li>Wi-Fi 6, Gigabit Ethernet, Bluetooth voice remote, USB 3.0, and expandable storage cover every installation.</li><li>Dolby surround sound support adds a stronger audio option for compatible TVs, soundbars, and receivers.</li><li>Ships from Nevada with a 1-year U.S. warranty, free returns within 14 days, and live concierge setup help.</li></ul><p>The box includes HDMI cable, power adapter, voice remote, and supports dual wireless microphones for karaoke.</p>',
            'best_for' => [
                'badge' => 'Best for',
                'title' => 'Main family TVs, karaoke nights, and buyers who want the fastest box',
                'copy'  => 'Choose 10P+ when you want the strongest living-room setup, flagship performance, and family-friendly extras built in from day one.',
                'bullets' => [
                    'primary'   => '4GB RAM / 64GB storage for heavier app use, smoother multitasking, and more headroom',
                    'secondary' => 'Kids Mode, karaoke apps, and voice remote support already included',
                    'tertiary'  => 'Best match for sports-heavy homes, family rooms, and buyers who do not want to second-guess the upgrade',
                ],
            ],
            'crosslink' => [
                'badge'  => 'New model',
                'title'  => 'SVICLOUD 15P is in stock now',
                'lead'   => 'Buy the Android 14 SVICLOUD 15P for {15p_price} (regular {15p_regular}). In stock now.',
                'cta'    => 'Buy SVICLOUD 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-10s' => [
            'short_description' => 'Affordable Android 12 4K streaming box with 2GB RAM / 32GB storage and easy plug-and-play setup for bedrooms, guest rooms, and second TVs.',
            'description' => '<p>SVICLOUD 10S runs Android 12 and is our budget-friendly 4K streaming box for shoppers who want reliable SVICLOUD access without paying for flagship extras.</p><ul><li>2GB RAM and 32GB storage with AV1 decode handle live TV, dramas, and on-demand playback smoothly.</li><li>A compact design makes it a strong fit for bedrooms, guest rooms, dorms, and secondary TVs.</li><li>HDMI, Ethernet, and USB ports make setup quick whether you prefer Wi-Fi or a hardwired connection.</li><li>Ships from U.S. inventory with a 1-year warranty, bilingual English / 中文 support, and concierge onboarding.</li></ul><p>Choose the 10S when you want the best value in the lineup. Choose the 10P+ if you want higher-end performance, karaoke features, and voice control.</p>',
            'best_for' => [
                'badge' => 'Best for',
                'title' => 'Bedrooms, guest rooms, second TVs, and value-first buyers',
                'copy'  => 'Choose 10S when you want dependable 4K SVICLOUD playback, U.S. shipping, and bilingual support without paying for flagship-only extras.',
                'bullets' => [
                    'primary'   => 'Lower-cost entry into the SVICLOUD lineup while keeping core 4K streaming and AV1 decode',
                    'secondary' => 'Great fit for secondary rooms, guest setups, apartments, and lighter daily use',
                    'tertiary'  => 'Step up to 10P+ only if you want karaoke, Kids Mode, or the fastest hardware in the lineup',
                ],
            ],
            'traffic' => [
                'badge' => 'Why 10S for U.S.-based Chinese/Asian homes',
                'title' => 'Best-value SVICLOUD for bedrooms, guest rooms, and second TVs',
                'lead'  => 'The 10S is built for shoppers who want dependable SVICLOUD streaming, U.S. shipping, and bilingual support in a lower-cost package.',
                'bullets' => [
                    'shipping'  => '48-hour U.S. shipping with tracking and localized power/HDMI accessories',
                    'concierge' => 'Bilingual concierge for setup, Wi-Fi tuning, and app onboarding in English or 中文',
                    'warranty'  => '1-year U.S. warranty + 14-day returns with concierge support',
                ],
            ],
            'crosslink' => [
                'badge'  => 'New model',
                'title'  => 'Buy the SVICLOUD 15P',
                'lead'   => 'The Android 14, Wi-Fi 6, and Bluetooth 5.4 SVICLOUD 15P is available now for {15p_price} (regular {15p_regular}).',
                'cta'    => 'Buy SVICLOUD 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-9p' => [
            'short_description' => 'Legacy SVICLOUD 9P model page for existing owners comparing supported replacement options.',
            'description' => '<p>SVICLOUD 9P is a previous-generation model retained here for owners, support reference, and honest upgrade comparisons.</p><ul><li>This legacy page remains available instead of being removed or redirected.</li><li>Existing owners can continue using support resources and compare current models.</li><li>The 15P is in stock now for {15p_price} (regular {15p_regular}).</li></ul>',
            'best_for' => [
                'badge' => 'Legacy model',
                'title' => 'Existing 9P owners researching their next box',
                'copy'  => 'Keep your 9P if it still meets your needs. Compare its fit with the confirmed 15P hardware and current {15p_price} in-stock offer before deciding.',
                'bullets' => [
                    'primary'   => 'Legacy reference retained for search and customer support',
                    'secondary' => 'No pressure to replace a working box',
                    'tertiary'  => 'Compare confirmed launch specifications before upgrading',
                ],
            ],
            'crosslink' => [
                'badge'  => 'In stock now',
                'title'  => 'Considering an upgrade from 9P?',
                'lead'   => 'Compare the confirmed 15P processor, memory, wireless, ports, and video specifications, then buy in stock for {15p_price} (regular {15p_regular}).',
                'cta'    => 'Buy SVICLOUD 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-15p' => [
            'title' => 'SVICLOUD 15P TV Box',
            'meta' => [
                'title'       => 'SVICLOUD 15P (Latest 2026 Model) In Stock | {15p_price} 小雲盒子 TV Box',
                'description' => 'The latest SVICLOUD model — 15P / 小雲盒子 15P in stock now for {15p_price} (regular {15p_regular}): Android 14, Amlogic S905Y5, Wi-Fi 6, Bluetooth 5.4, and 4K HDR.',
                'image_alt'   => 'SVICLOUD 15P TV box front view with Bluetooth voice remote',
            ],
            'short_description' => 'The latest SVICLOUD model — everything in 10P+, plus support for downloading mobile apps.',
            'description' => '<p>The SVICLOUD 15P TV Box runs Android 14 on an Amlogic S905Y5 quad-core ARM Cortex-A55 processor.</p><h2>Core specifications</h2><ul><li>4 GB DDR3 memory and 64 GB eMMC storage.</li><li>Dual-band 2.4/5 GHz Wi-Fi 6 with 2T2R and Bluetooth 5.4.</li><li>HDR10+, HDR10, and HLG picture processing.</li><li>AV1, VP9, H.265/HEVC, and H.264 hardware decoding, with AV1, VP9, and H.265/HEVC support up to 4K × 2K at 60 fps.</li><li>HDMI 2.1, two USB 2.0 ports, RJ45 Ethernet, optical audio, and Type-C 5V/2A power.</li></ul><h2>In the box</h2><p>Gift box, AC adapter, HDMI cable, Bluetooth voice air-mouse remote, and user manual.</p><p><strong>In stock now for {15p_price} (regular {15p_regular}).</strong></p>',
            'footer' => [
                'tagline' => 'SVICLOUD 15P product information',
                'summary' => 'Source-confirmed 15P hardware with a {15p_price} sale price (regular {15p_regular}). In stock now.',
                'badges' => [
                    'coming_soon'   => 'In stock now',
                    'specifications'=> 'Hardware specifications available',
                    'commerce'      => '{15p_price} sale · {15p_regular} regular',
                ],
                'benefits' => [
                    'platform' => [
                        'label'       => 'Confirmed platform',
                        'description' => 'Android 14, Amlogic S905Y5, 4 GB DDR3, and 64 GB eMMC.',
                    ],
                    'connectivity' => [
                        'label'       => 'Confirmed connectivity',
                        'description' => 'Dual-band Wi-Fi 6, Bluetooth 5.4, RJ45, HDMI 2.1, optical audio, and Type-C power.',
                    ],
                    'availability' => [
                        'label'       => 'Stock status',
                        'description' => 'In stock now for {15p_price}; regular price {15p_regular}.',
                    ],
                ],
            ],
            'inbox' => [
                'items' => [
                    'box'    => 'SVICLOUD 15P TV box',
                    'power'  => 'AC adapter (plug variant not specified)',
                    'hdmi'   => 'HDMI cable',
                    'remote' => 'Bluetooth voice air-mouse remote',
                    'manual' => 'User manual',
                ],
            ],
            'prelaunch' => [
                'subtitle' => 'The latest SVICLOUD model — in stock now with Android 14, Amlogic S905Y5, Wi-Fi 6, Bluetooth 5.4, and 4K HDR.',
                'detail'   => '{15p_price} sale · {15p_regular} regular · In stock now',
                'image_placeholder' => 'SVICLOUD 15P TV box front view with Bluetooth voice remote',
                'badges' => [
                    'specs'        => 'Android 14',
                    'availability' => 'In stock now',
                    'policy'       => '4 GB + 64 GB',
                ],
                'highlights' => [
                    'specs'        => 'Amlogic S905Y5 quad-core ARM Cortex-A55 processor',
                    'availability' => 'Dual-band Wi-Fi 6 with 2T2R + Bluetooth 5.4',
                    'policy'       => 'HDR10+/HDR10/HLG + AV1 hardware decoding',
                ],
                'reassurance' => [
                    'badge' => 'Verified product details',
                    'title' => 'Confirmed 15P hardware at a glance',
                    'copy'  => 'Review the verified hardware and in-box accessories before buying the in-stock 15P for {15p_price}.',
                    'bullets' => [
                        'shipping'  => 'Android 14 with Amlogic S905Y5 processing',
                        'warranty'  => '4 GB DDR3 memory + 64 GB eMMC storage',
                        'concierge' => 'Wi-Fi 6, Bluetooth 5.4, 4K HDR, and AV1 decoding',
                    ],
                ],
                'faq_header' => [
                    'badge' => '15P product information',
                    'title' => 'Confirmed specifications and product details',
                    'lead'  => 'The supplied files confirm the listed hardware and package contents. The 15P is in stock now for {15p_price} (regular {15p_regular}).',
                ],
                'faq' => [
                    'specs' => [
                        'q' => 'What are the confirmed SVICLOUD 15P specifications?',
                        'a' => 'The 15P uses Android 14, an Amlogic S905Y5 quad-core ARM Cortex-A55 processor, 4 GB DDR3 memory, 64 GB eMMC storage, dual-band Wi-Fi 6, Bluetooth 5.4, and hardware decoding for AV1 and other major codecs.',
                    ],
                    'availability' => [
                        'q' => 'Can I order the SVICLOUD 15P now?',
                        'a' => 'Yes. The 15P is in stock now for {15p_price} (regular {15p_regular}).',
                    ],
                    'policy' => [
                        'q' => 'What comes with the SVICLOUD 15P?',
                        'a' => 'The source package list includes the TV box, AC adapter, HDMI cable, Bluetooth voice remote, user manual, and gift box. A particular plug variant is not promised.',
                    ],
                    'comparison' => [
                        'q' => 'How does the SVICLOUD 15P compare with the 10P+?',
                        'a' => 'The confirmed 15P specifications include Android 14, Amlogic S905Y5, Wi-Fi 6, and Bluetooth 5.4. Compare the published features of both models; we do not claim an untested performance ranking.',
                    ],
                    'support' => [
                        'q' => 'Is English and Chinese support available for the 15P?',
                        'a' => 'Yes. Our U.S. store offers bilingual help with initial setup, Wi-Fi, remote pairing, and basic use.',
                    ],
                    'display_limits' => [
                        'q' => 'Does the SVICLOUD 15P support 8K or Dolby Vision?',
                        'a' => 'The confirmed specification lists 4K, HDR10+, HDR10, HLG, and AV1 support. It does not list 8K or Dolby Vision, so we do not promise those features.',
                    ],
                    'marketplace' => [
                        'q' => 'How is buying from this U.S. store different from a third-party seller?',
                        'a' => 'Orders from SVICLOUDTVBOX.US include U.S.-based fulfillment and bilingual support under our posted warranty and return policies. Check a third-party seller’s own terms before purchasing.',
                    ],
                ],
            ],
            'best_for' => [
                'badge' => 'Confirmed platform',
                'title' => 'Android 14 with Wi-Fi 6 and Bluetooth 5.4',
                'copy'  => 'The supplied specification lists Android 14, Amlogic S905Y5, dual-band Wi-Fi 6, Bluetooth 5.4, and the stated 4K codec support.',
                'bullets' => [
                    'primary'   => '4 GB DDR3 memory and 64 GB eMMC storage',
                    'secondary' => 'Dual-band Wi-Fi 6, RJ45 Ethernet, and Bluetooth 5.4 connectivity',
                    'tertiary'  => '4K HDR playback with AV1, VP9, H.265/HEVC, and H.264 hardware decoding',
                ],
            ],
            'traffic' => [
                'badge' => 'Inside the SVICLOUD 15P',
                'title' => 'Android 14 with the listed wired and wireless connections',
                'lead'  => 'The 15P specification lists AV1, VP9, H.265/HEVC, H.264, dual-band Wi-Fi 6, Bluetooth 5.4, HDMI 2.1, RJ45, optical audio, USB, and Type-C power.',
                'bullets' => [
                    'shipping'  => 'HDMI 2.1, two USB 2.0 ports, RJ45 Ethernet, optical audio, and Type-C power',
                    'concierge' => 'Bluetooth voice air-mouse remote plus HDMI CEC TV control',
                    'warranty'  => 'HDR10+, HDR10, HLG, AV1, VP9, H.265/HEVC, and H.264 support',
                ],
            ],
            'comparison' => [
                'badge' => 'Compare models',
                'title' => 'SVICLOUD 15P vs 10P+ vs 9P',
                'lead'  => 'Compare the confirmed 15P specifications with existing models without assigning a performance ranking.',
                'cards' => [
                    'vs_10p' => [
                        'title'   => '15P vs 10P+',
                        'summary' => 'Both list 4 GB / 64 GB configurations; choose based on confirmed platform features and whether you need a model available now.',
                        'bullets' => [
                            'one'   => '15P: Amlogic S905Y5, Android 14, 4 GB DDR3, and 64 GB eMMC',
                            'two'   => '15P: dual-band Wi-Fi 6, Bluetooth 5.4, HDMI 2.1, and optical audio',
                            'three' => '15P: available now for {15p_price} (regular {15p_regular}); in stock now',
                        ],
                        'link_label' => 'See the SVICLOUD 10P+',
                    ],
                    'vs_9p' => [
                        'title'   => '15P vs 9P',
                        'summary' => 'The 15P source lists Android 14 and Wi-Fi 6; it does not provide a measured performance comparison with 9P.',
                        'bullets' => [
                            'one'   => '15P confirms Android 14, Amlogic S905Y5, 4 GB DDR3, and 64 GB eMMC',
                            'two'   => '15P confirms Wi-Fi 6, Bluetooth 5.4, 4K HDR, and AV1 decoding',
                            'three' => 'Compare the {15p_price} in-stock offer with your current 9P before deciding',
                        ],
                        'link_label' => 'See the legacy SVICLOUD 9P page',
                    ],
                ],
                'upgrade' => [
                    'title' => 'Comparison guidance',
                    'items' => [
                        'from_9p'   => 'The 15P source confirms Android 14, Wi-Fi 6, Bluetooth 5.4, and the listed codecs; it contains no measured comparison with 9P.',
                        'from_10p'  => 'The 15P source contains no measured performance comparison with 10P or 10P+.',
                        'new_buyer' => '15P is available now for {15p_price} (regular {15p_regular}); current models remain separately available.',
                    ],
                ],
                'assurance' => [
                    'title' => 'Product information and store policies',
                    'items' => [
                        'shipping' => 'Confirmed: hardware, ports, wireless specifications, supported codecs, and package contents',
                        'support'  => 'In-stock price: {15p_price} sale, {15p_regular} regular; in stock now',
                        'warranty' => 'See our store return policy for the 14-day request window and eligibility. Contact support for model-specific warranty questions.',
                    ],
                ],
            ],
        ],
    ],
    'compare' => [
        'meta' => [
            'title'       => 'SVICLOUD 15P vs 10P+ vs 10S | Compare 小雲盒子 Models',
            'description' => 'Compare the {15p_price} SVICLOUD 15P in-stock ({15p_regular} regular) with 10P+ and 10S hardware, storage, connectivity, video support, pricing, and availability.',
            'image_alt'   => 'SVICLOUD 15P, 10P+, and 10S streaming boxes',
        ],
        'hero' => [
            'badge'    => 'Compare Models',
            'title'    => 'SVICLOUD 15P vs 10P+ vs 10S',
            'subtitle' => 'Compare the {15p_price} 15P in-stock with current 10P+ and 10S pricing, specifications, and availability.',
        ],
        'traffic' => [
            'badge' => 'Buy with confidence in the U.S.',
            'title' => 'Compare the in-stock 15P with models available from U.S. inventory',
            'lead'  => '15P is in stock now for {15p_price} (regular {15p_regular}). Current 10P+ and 10S purchases retain their published fulfillment and support terms.',
            'bullets' => [
                'shipping'  => '48-hour U.S. shipping with tracking and localized power/HDMI',
                'concierge' => 'Bilingual concierge for setup, Wi-Fi tuning, karaoke mics, Kids Mode',
                'warranty'  => '1-year U.S. warranty + 14-day returns with concierge handling',
            ],
            'links' => [
                'p15p'    => 'Buy 15P',
                'p10p'    => 'Shop 10P+',
                'p10s'    => 'Shop 10S',
                'faq'     => 'Read FAQ',
                'contact' => 'Talk to concierge',
            ],
        ],
        'differences' => [
            'next_generation' => [
                'title'       => 'Android 14 + Bluetooth 5.4',
                'description' => '15P combines Android 14, Amlogic S905Y5, dual-band Wi-Fi 6, and Bluetooth 5.4 with a {15p_price} sale price.',
            ],
            'premium_performance' => [
                'title'       => 'Premium Performance',
                'description' => 'Double the RAM and storage for smoother multitasking and more apps.',
            ],
            'family_entertainment' => [
                'title'       => 'Family Entertainment',
                'description' => 'Exclusive Kids Mode and Karaoke features for the whole family.',
            ],
            'smart_value' => [
                'title'       => 'Smart Value',
                'description' => 'Same 4K picture quality at a more approachable price.',
            ],
        ],
        'products' => [
            '15p' => [
                'lead'     => 'In stock now with Android 14, Wi-Fi 6, Bluetooth 5.4, and the specified 4K codecs.',
                'fit_label'=> 'In stock now',
                'fit_copy' => 'Android 14, Amlogic S905Y5, dual-band Wi-Fi 6, Bluetooth 5.4, and listed 4K codec support for {15p_price} (regular {15p_regular}).',
                'bullets' => [
                    'processor_os'        => 'Amlogic S905Y5 quad-core Cortex-A55 + Android 14',
                    'memory_connectivity' => '4 GB DDR3 / 64 GB eMMC + Wi-Fi 6 / Bluetooth 5.4',
                    'video_remote'        => '4K HDR + AV1 decode + Bluetooth voice air-mouse remote',
                ],
                'cta' => 'Buy 15P',
            ],
            '10p' => [
                'lead'    => 'Premium hardware, exclusive family features, and the fastest performance available.',
                'fit_label'=> 'Best for',
                'fit_copy' => 'Main family TVs, karaoke nights, sports-heavy homes, and buyers who want the fastest hardware.',
                'bullets' => [
                    'ram_storage' => 'Android 12 + 4GB RAM / 64GB storage with AV1 decode',
                    'apps'        => 'Kids Mode and Karaoke apps included',
                    'remote'      => 'Bluetooth AI voice remote + Wi-Fi 6',
                ],
                'cta'     => 'Buy 10P+',
            ],
            '10s' => [
                'lead'    => 'Essential 4K streaming with streamlined hardware for value-conscious homes.',
                'fit_label'=> 'Best for',
                'fit_copy' => 'Bedrooms, guest rooms, secondary TVs, and buyers who want solid 4K playback at a lower price.',
                'bullets' => [
                    'ram_storage' => 'Android 12 + 2GB RAM / 32GB storage for everyday streaming',
                    'remote'      => '4K HDR + AV1 decode with voice remote',
                    'ports'       => 'HDMI, USB 3.0, and wired Ethernet included',
                ],
                'cta'     => 'Buy 10S',
            ],
        ],
        'aria' => [
            'hero_actions'   => 'Primary product actions',
            'hero_highlights'=> 'Why customers choose SVICLOUD',
            'traffic_actions'=> 'Primary compare actions',
            'differences'    => 'Key differences between models',
            'product_list'   => 'Product spotlight cards',
            'product_alt_15p'=> 'SVICLOUD 15P TV box with Bluetooth voice remote',
            'product_alt_10p'=> 'SVICLOUD 10P+',
            'product_alt_10s'=> 'SVICLOUD 10S',
            'comparison_15p' => 'Feature comparison for SVICLOUD 15P',
            'comparison_10p' => 'Feature comparison for SVICLOUD 10P+',
            'comparison_10s' => 'Feature comparison for SVICLOUD 10S',
            'final_cta'      => 'Final call to action',
        ],
        'schema' => [
            'item_list_name' => 'SVICLOUD comparison lineup',
        ],
        'confidence' => [
            'badge' => 'Order with clarity',
            'title' => 'Pick your model, then order with local support',
            'lead'  => 'Use confirmed specifications and prices to compare all three models. 15P is in stock now for {15p_price} (regular {15p_regular}).',
            'cards' => [
                'official' => [
                    'title' => 'Official U.S. storefront',
                    'copy'  => 'Buy genuine SVICLOUD hardware from the manufacturer-authorized U.S. dealer.',
                ],
                'shipping' => [
                    'title' => 'Tracked Nevada shipping',
                    'copy'  => 'Currently purchasable models leave from U.S. inventory with tracking and local setup accessories.',
                ],
                'concierge' => [
                    'title' => 'Bilingual setup help',
                    'copy'  => 'Get help in English or 中文 for onboarding, Wi-Fi tuning, and remote pairing.',
                ],
                'warranty' => [
                    'title' => 'Warranty-backed purchase',
                    'copy'  => 'Normal checkout and return policies apply; no 15P-specific shipping-speed, delivery-date, or warranty promise is made.',
                ],
            ],
            'timeline' => [
                'badge' => 'How the order flows',
                'title' => 'From model choice to living-room setup',
                'lead'  => 'The compare page should make the next step feel obvious—not risky.',
                'steps' => [
                    'choose' => [
                        'title' => 'Choose the room and budget fit',
                        'copy'  => 'Use the comparison table and “best for” guidance to pick the model that matches your home.',
                    ],
                    'order' => [
                        'title' => 'Order from U.S. inventory',
                        'copy'  => 'Checkout on the official U.S. storefront instead of gambling on grey-market listings.',
                    ],
                    'dispatch' => [
                        'title' => 'Receive tracking and dispatch updates',
                        'copy'  => 'Nevada fulfillment keeps shipping local, trackable, and easier to support if anything goes wrong.',
                    ],
                    'setup' => [
                        'title' => 'Get setup help if you want it',
                        'copy'  => 'Concierge support remains available for first-time setup, Wi-Fi tuning, and basic onboarding questions.',
                    ],
                ],
            ],
        ],
        'comparison' => [
            'title' => 'Feature Comparison',
            'rows'  => [
                'processor' => [
                    'label' => 'Processor',
                    'p15p'  => 'Amlogic S905Y5 quad-core Cortex-A55',
                    'p10p'  => 'Amlogic S928X octa-core',
                    'p10s'  => 'Quad-core processor',
                ],
                'ram_storage' => [
                    'label' => 'RAM / Storage',
                    'p15p'  => '4GB DDR3 / 64GB eMMC',
                    'p10p'  => '4GB / 64GB',
                    'p10s'  => '2GB / 32GB',
                ],
                'operating_system' => [
                    'label' => 'Operating System',
                    'p15p'  => 'Android 14',
                    'p10p'  => 'Android 12',
                    'p10s'  => 'Android 12',
                ],
                'connectivity' => [
                    'label' => 'Connectivity',
                    'p15p'  => 'Wi-Fi 6 2T2R, Bluetooth 5.4, RJ45',
                    'p10p'  => 'Wi-Fi 6, Bluetooth voice remote, Gigabit LAN',
                    'p10s'  => 'Dual-band Wi-Fi, Bluetooth, Ethernet',
                ],
                'video_quality' => [
                    'label' => 'Video Quality',
                    'p15p'  => '4K HDR10+/HDR10/HLG, AV1 decode',
                    'p10p'  => '4K HDR, AV1 decode',
                    'p10s'  => '4K HDR, AV1 decode',
                ],
                'voice_remote' => [
                    'label' => 'Voice Remote',
                    'p15p'  => 'Bluetooth voice air-mouse remote included',
                    'p10p'  => 'Included',
                    'p10s'  => 'Included',
                ],
                'kids_app' => [
                    'label' => 'Kids App',
                    'p15p'  => 'Included',
                    'p10p'  => 'Included',
                    'p10s'  => 'Not available',
                ],
                'karaoke_mode' => [
                    'label' => 'Karaoke Mode',
                    'p15p'  => 'Included',
                    'p10p'  => 'Included',
                    'p10s'  => 'Not available',
                ],
                'best_for' => [
                    'label' => 'Model Position',
                    'p15p'  => 'Android 14, Wi-Fi 6, Bluetooth 5.4; Buy now for {15p_price}',
                    'p10p'  => 'Families, sports, 4K home theaters',
                    'p10s'  => 'Value / secondary rooms',
                ],
            ],
        ],
        'final_cta' => [
            'badge'   => 'Make Your Choice',
            'title'   => 'Ready to upgrade your home viewing experience?',
            'copy'    => 'Pick the SVICLOUD model that fits your needs and budget.',
            'cta_10p' => 'Buy SVICLOUD 10P+',
            'cta_10s' => 'Buy SVICLOUD 10S',
            'cta_15p' => 'Buy SVICLOUD 15P',
        ],
        'sticky_buy' => [
            'aria_label' => 'Sticky compare actions',
            'label'      => 'Ready to choose? Buy direct from U.S. stock',
            'cta_10p'    => 'Buy 10P+',
            'cta_10s'    => 'Buy 10S',
            'cta_15p'    => 'Buy 15P',
        ],
    ],
    'about' => [
        'hero' => [
            'badge'         => 'Manufacturer Authorized Dealer',
            'title'         => 'The U.S. home for official SVI.STUDIO devices',
            'lead'          => 'We are 168 Media Group LLC, the Nevada-based team that helps SVICLOUD families stream in minutes—with installation support, local inventory, and bilingual experts.',
            'cta'           => 'Talk to concierge',
            'secondary_cta' => 'Compare devices',
        ],
        'story' => [
            'title' => 'Our story',
            'lead'  => 'From living-room demos to the manufacturer\'s official U.S. partner.',
            'body'  => '<p>We began in 2019 by helping friends and neighboring families replace unreliable streaming boxes with authentic SVICLOUD hardware. Word spread quickly—karaoke nights, sports meetups, and Lunar New Year watch parties all wanted the same thing: a trusted source with real warranty support.</p><p>Investing in local inventory, bilingual onboarding, and responsive concierge service turned us into the go-to SVICLOUD contact on the West Coast. That dedication earned SVI.STUDIO\'s formal authorization so every customer gets factory-backed devices delivered fast from Nevada.</p>',
            'warehouse_alt'     => 'SVICLOUD Nevada warehouse facility with inventory and fulfillment operations',
            'warehouse_caption' => 'Our Nevada warehouse: local inventory for faster U.S. delivery',
        ],
        'stats' => [
            'orders' => [
                'value' => '6,500+',
                'label' => 'Orders fulfilled since 2019',
            ],
            'concierge_hours' => [
                'value' => '9,800+',
                'label' => 'Concierge support minutes logged',
            ],
            'rating' => [
                'value' => '4.9/5',
                'label' => 'Customer satisfaction across surveys',
            ],
        ],
        'certification' => [
            'badge'  => 'Official documentation',
            'title'  => 'SVI.STUDIO’s dealer approval process',
            'lead'   => 'Our certification confirms we passed SVI.STUDIO’s vetting across operations, post-sale support, and logistics for the Americas region.',
            'points' => [
                'vetting'   => 'Factory audits verified our serial tracking, warranty handling, and customer education practices.',
                'inventory' => 'We maintain U.S. warehouse inventory that ships domestically within 48 hours.',
                'support'   => 'Dedicated English & 中文 specialists help customers with setup guidance, updates, and personalized channel tips.',
            ],
        ],
        'timeline' => [
            'badge' => 'Milestones',
            'title' => 'A quick journey from hobby to official partner',
            'lead'  => 'Highlights from our path to becoming SVI.STUDIO’s authorized distributor in America.',
            'items' => [
                '2019' => [
                    'year'  => '2019',
                    'title' => 'Community launch',
                    'copy'  => 'Hosted living-room SVICLOUD demos for Bay Area families seeking reliable Chinese programming.',
                ],
                '2020' => [
                    'year'  => '2020',
                    'title' => 'Concierge support begins',
                    'copy'  => 'Introduced bilingual remote activation, firmware updates, and curated channel tips.',
                ],
                '2022' => [
                    'year'  => '2022',
                    'title' => 'Streamlined U.S. logistics',
                    'copy'  => 'Opened Nevada fulfillment, slashing delivery times and improving warranty turnaround.',
                ],
                '2024' => [
                    'year'  => '2024',
                    'title' => 'Customer community scaling',
                    'copy'  => 'Expanded to nationwide shipments with recurring karaoke, sport, and festival streaming events.',
                ],
                '2025' => [
                    'year'  => '2025',
                    'title' => 'Manufacturer authorized',
                    'copy'  => 'SVI.STUDIO signed our regional certification, granting official dealer status through 2026.',
                ],
            ],
        ],
        'values' => [
            'badge' => 'What to expect from us',
            'title' => 'We lead with authenticity, concierge support, and community',
            'lead'  => 'Every SVICLOUD customer gets genuine hardware, fast help, and shared experiences that keep the box at the center of family time.',
            'authentic' => [
                'title' => 'Genuine hardware only',
                'copy'  => 'Direct-from-factory inventory, serialized and covered by SVI.STUDIO’s one-year U.S. warranty.',
            ],
            'concierge' => [
                'title' => 'Concierge for every box',
                'copy'  => 'English & 中文 onboarding, remote troubleshooting, and proactive tips tailored to each household.',
            ],
            'community' => [
                'title' => 'Built for families & friends',
                'copy'  => 'We host seasonal watch parties, karaoke playlists, and community updates so the fun never stops.',
            ],
        ],
        'location' => [
            'badge'    => 'US Location',
            'title'    => 'Nevada-based fulfillment & support',
            'lead'     => 'All SVICLOUD orders ship from our North Las Vegas facility. Returns, warranty claims, and concierge operations run from the same location — no overseas handoffs.',
            'po_box'   => 'PO Box 335064',
            'city'     => 'North Las Vegas, NV 89033',
            'country'  => 'United States',
            'note'     => 'Mailing address only — not a retail location.',
        ],
        'concierge' => [
            'badge'          => 'Concierge program',
            'title'          => 'Your streaming concierge is a message away',
            'lead'           => 'Whether you’re unboxing a new SVICLOUD, optimizing your apps, or prepping a karaoke night, our specialists respond quickly with bilingual support.',
            'points'         => [
                'setup'    => 'White-glove setup & personalization over video or chat',
                'renewals' => 'Hands-on firmware updates and app refreshes without the headache',
                'events'   => 'Seasonal watch party schedules, karaoke playlists, and channel guides',
            ],
            'cta_primary'   => 'Schedule a concierge call',
            'cta_secondary' => 'Browse SVICLOUD devices',
        ],
    ],

    'guides' => [
        'shop' => [
            'badge' => 'Shop',
            'title' => 'Need the hardware, not just the guide?',
            'copy'  => 'Every SVICLOUD model ships from our U.S. warehouse with a one-year warranty and bilingual setup help.',
            'cta'   => 'View product',
        ],
        'hero' => [
            'badge'            => 'Setup & support hub',
            'title'            => 'SVICLOUD TV Box Guides',
            'lead'             => 'Start here: connect power and HDMI, pick the right TV input, join Wi-Fi or Ethernet, then pair the remote. This hub collects every setup checklist and troubleshooting guide in English and 中文 — most problems clear within the first three checks.',
            'callouts_headline' => 'Inside this hub',
            'pill_headline'    => 'Step-by-step help for every SVICLOUD',
            'pill_copy'        => 'Follow the checklist, configure key settings, and troubleshoot in English & 中文 whenever you need it.',
            'callouts'         => [
                'remote'  => 'Pair the Bluetooth voice remote',
                'network' => 'Optimize Wi-Fi or Ethernet for streaming',
                'apps'    => 'Review content compliance guidelines',
            ],
            'primary_label'   => 'Start installation',
            'secondary_label' => 'Talk to concierge',
        ],
        'highlights' => [
            'badge' => 'Why this guide',
            'title' => 'Everything you need to get streaming fast',
            'items' => [
                'install' => [
                    'title' => '10-minute setup',
                    'copy'  => 'Follow the bilingual checklist to connect hardware, join Wi-Fi, and install apps without guesswork.',
                ],
                'models' => [
                    'title' => 'Works with 10P+ & 10S',
                    'copy'  => 'Covers voice remote pairing, karaoke support, and best practices for every current SVICLOUD model.',
                ],
                'concierge' => [
                    'title' => 'Concierge-ready',
                    'copy'  => 'Need a human? Our English & 中文 concierge team can jump in anytime during setup.',
                ],
            ],
        ],
        'meta' => [
            'anchor_nav_badge'        => 'Guide directory',
            'anchor_nav_title'        => 'Pick where you need help',
            'anchor_nav_description'  => 'Jump straight to setup steps, app installs, troubleshooting, and concierge support.',
        ],
        'nav' => [
            'overview'        => 'Highlights',
            'setup'           => 'Setup guide',
            'apps'            => 'App install guide',
            'yogurt_mo'       => 'Yogurt Mo guide',
            'post_setup'      => 'After setup',
            'troubleshooting' => 'Troubleshooting',
            'resources'       => 'Resources',
            'support'         => 'Need support',
            'faq'             => 'FAQ',
        ],
        'nav_summaries' => [
            'overview'        => 'See the concierge overview and why these guides matter.',
            'setup'           => 'Connect hardware, choose language, and pair the voice remote.',
            'apps'            => 'Install apps from trusted sources and open them for the first time.',
            'yogurt_mo'       => 'Install 15P Yogurt Mo on Android devices and configure the same-network two-device setup.',
            'post_setup'      => 'Personalize settings and keep your SVICLOUD running smoothly.',
            'troubleshooting' => 'Fix remote pairing, buffering, and network hiccups.',
            'resources'       => 'Bookmark channel guides, buying advice, and the latest 10-series highlights.',
            'support'         => 'Reach concierge support or review the FAQ options.',
        ],
        'setup' => [
            'badge' => 'Setup checklist',
            'title' => '7 steps to install your SviCloud TV Box',
            'lead'  => 'Most setups finish in about ten minutes: power, HDMI, Wi-Fi, then remote pairing. Work through the steps in order, and switch to troubleshooting if the box stays on the logo or shows no signal.',
            'steps' => [
                'connect' => [
                    'title' => 'Connect hardware',
                    'copy'  => 'Attach HDMI to your TV, plug in power, and confirm the front LED turns on.',
                ],
                'language' => [
                    'title' => 'Pick your language',
                    'copy'  => 'Use the arrow keys to highlight your preferred language, press OK, then Next.',
                ],
                'disclaimer' => [
                    'title' => 'Accept the disclaimer',
                    'copy'  => 'Select Continue to proceed. This confirms you understand the on-screen terms.',
                ],
                'remote' => [
                    'title' => 'Pair the voice remote',
                    'copy'  => 'Hold <kbd>VOL-</kbd> and <kbd>VOL+</kbd> together until the pairing success message appears (10P+ only).',
                ],
                'time' => [
                    'title' => 'Set time & region',
                    'copy'  => 'Choose the correct time zone so live program guides display accurate schedules.',
                ],
                'network' => [
                    'title' => 'Join Wi-Fi or Ethernet',
                    'copy'  => 'Pick "Set up WiFi", enter your password, or plug in Ethernet for the most stable stream.',
                ],
                'apps' => [
                    'title' => 'Review content guidelines',
                    'copy'  => 'Install only licensed services from their official stores or websites. Using unauthorized sources can violate local law and void support.',
                ],
            ],
            'note_title' => 'Photo walkthrough coming soon',
            'note_copy'  => 'We are capturing HDMI hookup, language selection, remote pairing, and Wi-Fi onboarding screenshots to embed here.',
        ],
        'apps' => [
            'badge' => 'App installation',
            'title' => 'How to install apps on your SVICLOUD TV Box',
            'lead'  => 'Use these exact steps to install or reinstall Yogurt TV on your SVICLOUD TV Box. If you install a similar-looking app from another source, it may ask for VIP membership and may not be the correct app.',
            'items' => [
                'internet' => [
                    'title' => '1. Confirm the box is online',
                    'copy'  => 'Open Settings → Network and confirm Wi-Fi or Ethernet says Connected. If the connection is unstable, restart your router or use Ethernet before installing Yogurt TV.',
                ],
                'installer' => [
                    'title' => '2. Open Orz Browser',
                    'copy'  => 'From the home screen, open Orz Browser. If you do not see it immediately, check the Apps page or all-apps list.',
                ],
                'search' => [
                    'title' => '3. Enter the install address',
                    'copy'  => 'In the Orz Browser address bar, type 8989c.cc and open the page. Type it exactly as shown.',
                ],
                'install' => [
                    'title' => '4. Find and install Yogurt TV',
                    'copy'  => 'On the app page, find Yogurt TV, then download and install it. Do not install random apps with similar names from other app stores.',
                ],
                'open' => [
                    'title' => '5. Allow permission if prompted',
                    'copy'  => 'If Android asks whether to allow installation from this source, allow it and continue. Wait until installation fully finishes before unplugging the box.',
                ],
                'support' => [
                    'title' => '6. Open Yogurt TV and test',
                    'copy'  => 'Open Yogurt TV after installation. If it still asks for VIP membership, will not open, or shows an error, send us a clear photo of the TV screen and your order number so we can confirm whether the correct app was installed.',
                ],
            ],
        ],
        'yogurt_mo' => [
            'badge' => '15P app setup',
            'title' => 'How to install 15P Yogurt Mo on Android devices',
            'lead'  => 'Yogurt Mo is a newer 15P app option for Android devices. Public 15P documentation is limited, so use this as a practical setup checklist and contact support if your activation screen looks different.',
            'items' => [
                'compatibility' => [
                    'title' => 'Use an Android device',
                    'copy'  => 'Install Yogurt Mo on an Android phone, Android tablet, Android TV, or Android TV box. iPhone, iPad, Roku, Fire TV, and non-Android smart TV systems may not use the same APK install flow.',
                ],
                'download' => [
                    'title' => 'Bind from Yogurt TV and scan the QR code',
                    'copy'  => 'Open Yogurt TV on the SVICLOUD 15P, find the Bind option, and scan the QR code with the Android phone or tablet you want to use. Follow the linked 15P source to download or activate Yogurt Mo. Avoid random APK mirrors with similar names because they may install the wrong app or ask for unrelated VIP membership.',
                ],
                'permission' => [
                    'title' => 'Allow APK installation',
                    'copy'  => 'If Android blocks the install, open Settings and allow “Install unknown apps” for the browser or file manager you are using. After Yogurt Mo is installed, you can turn that permission back off.',
                ],
                'install' => [
                    'title' => 'Open the APK and finish installation',
                    'copy'  => 'Open the downloaded APK, choose Install, and wait for the confirmation screen. Keep the device connected to Wi-Fi and do not force-close the installer while Android is finishing the setup.',
                ],
                'same_network' => [
                    'title' => 'Configure up to two devices on the same network',
                    'copy'  => 'For the 15P two-device use case, connect both Android devices to the same home router or Wi-Fi network. Turn VPN off during setup, then sign in or enter the same 15P authorization details if the app asks.',
                ],
                'verify' => [
                    'title' => 'Test playback on both devices',
                    'copy'  => 'Open Yogurt Mo on device one first, confirm playback, then open it on device two while both stay on the same network. If the second device fails, restart both devices and the router before requesting a device-binding reset.',
                ],
                'support' => [
                    'title' => 'Send support the exact error',
                    'copy'  => 'If activation, login, or playback fails, send support your order number, device model, Android version, network setup, and a clear photo of the Yogurt Mo error screen.',
                ],
            ],
            'note_title' => 'Important before publishing',
            'note_copy'  => '15P-specific public documentation is limited. If your screen shows a different activation or login flow, contact support with a photo before resetting the app.',
        ],
        'post_setup' => [
            'badge' => 'After setup',
            'title' => 'Keep exploring once you are online',
            'lead'  => 'Install your favorite apps, fine-tune video and audio, and make SVICLOUD feel like home.',
            'items' => [
                'explore' => [
                    'title' => 'Browse the home screen',
                    'copy'  => 'Find Live TV, VOD, and settings rows to personalize your launcher experience.',
                ],
                'install' => [
                    'title' => 'Add trusted Android apps',
                    'copy'  => 'Install streaming services such as Netflix, Disney+, or YouTube only from their authorized app stores or publishers.',
                ],
                'tune' => [
                    'title' => 'Adjust audio & display',
                    'copy'  => 'Open Settings to fine-tune subtitles, display modes, and network preferences.',
                ],
            ],
        ],
        'troubleshooting' => [
            'badge' => '',
            'title' => 'SVICLOUD 15P troubleshooting',
            'lead' => 'Start with your 15P symptom below. Try one check at a time and test again before continuing. Do not factory-reset the box as a first step.',
            'intro_title' => 'Start here: choose your symptom',
            'intro_copy' => 'These checks prioritize 15P. Menu names can vary by firmware and app version. For pairing, recovery or power-adapter instructions, use the guide supplied with your exact model or contact support.',
            'older_title' => 'Using 10P+, 10S or an older model?',
            'older_copy' => 'The basic network, HDMI and app checks above may also help. Pairing buttons, recovery steps, adapters and app availability differ by model—do not apply a 15P-specific procedure to an older box. Send us your model for the correct instructions.',
            'upgrade_note' => 'If troubleshooting does not resolve it or your needs have changed, compare the confirmed 15P features before deciding. A working older box does not need replacing.',
            'compare_15p' => 'Compare SVICLOUD 15P',
            'support_title' => 'Still not working?',
            'support_copy' => 'Email support@svicloudtvbox.us with your model, order number, a photo of the error, when it happens, and the checks you tried. For network issues, include whether Ethernet or a hotspot changed the result. Never send passwords or payment details.',
            'email_label' => 'Email support',
            'items' => [
                'remote' => [
                    'title' => 'Remote buttons or voice control do not respond',
                    'copy' => '<ol><li>Check battery orientation and try fresh batteries. Point the remote toward the box with a clear line of sight.</li><li>Power working by infrared does not prove Bluetooth is paired. If navigation or voice fails, check the remote connection using the instructions supplied with your 15P; do not guess a button combination.</li><li>If pairing repeatedly drops or a replacement remote behaves the same way, stop repeating resets and contact support with the model and a short video.</li></ol>',
                ],
                'streaming' => [
                    'title' => 'Playback buffers or the picture quality drops',
                    'copy' => '<ol><li>Compare another channel or video, then another app. A problem on only one source suggests a source-specific issue, not proof that the box or network is fault-free.</li><li>Try Ethernet if available, or move the box closer to the router. Pause other large downloads and test again.</li><li>Connection stability, the service and video quality all matter; no single speed guarantees smooth 4K. If it persists, send the app, affected titles/channels and time of the problem.</li></ol>',
                ],
                'no_signal' => [
                    'title' => 'The TV shows No Signal or a black screen',
                    'copy' => '<ol><li>Check that the box has power and the TV is on the matching HDMI input.</li><li>With the equipment powered off, reseat the HDMI cable. Try another known-working cable or TV HDMI port.</li><li>If you use a receiver or soundbar, test the box directly on the TV. If there is still no picture, contact support before attempting recovery or a reset.</li></ol>',
                ],
                'wifi_disconnect' => [
                    'title' => 'Wi-Fi disconnects or says connected without internet',
                    'copy' => '<ol><li>Check whether another device can access the internet on the same network. Restart the router if other devices also fail.</li><li>Confirm the Wi-Fi password before forgetting and reconnecting the network. Try closer to the router or use Ethernet.</li><li>If available, briefly compare a phone hotspot within your mobile data allowance. A different result points to a network-dependent issue; it does not prove ISP blocking or a DNS fault. Do not change static-IP settings blindly.</li></ol>',
                ],
                'audio_sync' => [
                    'title' => 'No sound or audio is out of sync',
                    'copy' => '<ol><li>Check mute, the TV/soundbar input and volume at a comfortable level. Compare another app or video.</li><li>Test HDMI directly to the TV to isolate the soundbar or receiver. If an audio-format option is available, try PCM as a compatibility test and note the original setting.</li><li>For delay, check the TV or soundbar audio-sync setting. If the issue persists, send your connection diagram and affected app to support.</li></ol>',
                ],
                'app_cache' => [
                    'title' => 'An app crashes: clear cache or clear data?',
                    'copy' => '<ol><li>Close and reopen the affected app. If the box is responsive, restart it normally.</li><li>In the app settings, clear cache if available, then retry. Cache is temporary files; clearing data/storage can remove logins and app settings.</li><li>Do not clear data, uninstall or factory-reset until you know how to restore the app and account. If crashes continue, send the app version and error to support.</li></ol>',
                ],
                'stuck_loading' => [
                    'title' => 'The box freezes, stays on the logo or opens Recovery',
                    'copy' => '<ol><li>If an update is in progress, do not interrupt power. Otherwise, power off, unplug for 2–3 minutes and remove external USB accessories before reconnecting the original adapter and HDMI.</li><li>Keep ventilation clear. A stationary logo and repeated restarting are different symptoms; record which you see.</li><li>If it returns to Recovery or remains stuck, send a screen photo to support. Do not insert objects into ports or use another model’s recovery sequence. Factory reset erases apps, accounts and settings; wait for model-specific guidance.</li></ol>',
                ],
                'firmware' => [
                    'title' => 'Firmware update is missing or fails',
                    'copy' => '<ol><li>Use the system update option available on your box with a working internet connection. Menu names vary by firmware.</li><li>Keep power connected while an update runs. Do not install firmware downloaded for another model.</li><li>No offered update does not prove you have the newest firmware. Send the 15P model, current build/version and error photo to support if unsure; do not keep retrying a failed update.</li></ol>',
                ],
                'download_ssl' => [
                    'title' => 'Yogurt TV download fails or shows an SSL error',
                    'copy' => '<ol><li>Check internet access and the box date/time. Use the app-installation guide or ask support to confirm the current installer address; avoid unknown APK links.</li><li>If the page loads but the download fails, try a phone hotspot once if your data plan allows it. This helped an older-model support case, but is not a guaranteed 15P fix.</li><li>If hotspot succeeds while home Wi-Fi fails, check router/provider security alerts with their support. This does not isolate the cause. Do not repeatedly factory-reset for a download error; send the exact error and network test result.</li></ol>',
                ],
                'optical_fit' => [
                    'title' => 'Optical cable will not stay seated',
                    'copy' => '<ol><li>TOSLINK is an optical audio connection. Check the connector orientation and remove any protective cap before gently inserting it; never force the plug.</li><li>If you already have another standard TOSLINK cable, gently try it only on an intact port. There is no need to buy a cable just to troubleshoot.</li><li>If the flap is loose, the connector will not stay seated or the port looks damaged, stop. Send photos of the port and cable connector. Do not reinstall the flap yourself or assume a replacement box will solve the fit issue.</li></ol>',
                ],
                'yogurt_mo' => [
                    'title' => 'Yogurt Mo on an Android phone or tablet',
                    'copy' => '<ol><li>Yogurt Mo mobile viewing is a 15P feature, not an 8P/10-series setup. It is for compatible Android phones/tablets, not iPhone or iPad.</li><li>On the 15P, open Yogurt TV and select Bind, then scan the QR code with the Android phone/tablet you will use. Keep the devices on the same home network.</li><li>If binding fails, send the Android version and error to support. Do not share authorization details or QR codes publicly.</li></ol>',
                ],
            ],
        ],
        'resources' => [
            'badge' => 'More resources',
            'title' => 'Guides worth bookmarking',
            'lead'  => 'Explore channel coverage, model recommendations, and 10-series feature breakdowns after you finish setup.',
            'items' => [
                'why' => [
                    'title' => 'Why buy from SVICLOUDTVBOX.US',
                    'copy'  => 'See why the U.S. concierge store is the fastest, safest way to get SVICLOUD 10-series hardware.',
                ],
                'channels' => [
                    'title' => 'Licensed content checklist',
                    'copy'  => 'Review how to evaluate streaming services for proper licensing and regional availability before you install them.',
                ],
                'features' => [
                    'title' => 'Top SVICLOUD 10-series features',
                    'copy'  => 'Look under the hood of the 10P+ and 10S hardware, codecs, and family entertainment extras.',
                ],
                'which' => [
                    'title' => 'Which SVICLOUD model fits me?',
                    'copy'  => 'Compare 10P+ and 10S use cases so you can pick the right box the first time.',
                ],
            ],
            'articles' => [
                'shared' => [
                    'badge'             => 'Resource guide',
                    'back_label'        => 'Back to resources',
                    'more_guides_title' => 'More resource guides',
                ],
                'why' => [
                    'title'   => 'Why buy from SVICLOUDTVBOX.US',
                    'lead'    => 'Order direct from our Nevada warehouse to guarantee genuine SVICLOUD 10-series hardware, concierge setup, and a 1-year U.S. warranty.',
                    'updated' => 'Updated January 15, 2025',
                    'sections' => [
                        'fulfillment' => [
                            'heading' => 'Certified U.S. inventory with 48-hour shipping',
                            'body'    => '<p>All SVICLOUD 10P+ and 10S boxes leave our Nevada warehouse with tamper-evident packaging, verified serial numbers, and the latest firmware. Orders placed before 12pm PT ship within two business days.</p>
<ul>
  <li>Signature-required UPS and USPS options keep deliveries secure.</li>
  <li>Domestic inventory eliminates customs delays and grey-market surprises.</li>
  <li>Every unit includes fresh accessories, the Bluetooth voice remote, and a U.S.-ready power adapter.</li>
</ul>',
                        ],
                        'warranty' => [
                            'heading' => '1-year U.S. warranty and straightforward returns',
                            'body'    => '<p>Your purchase includes a 1-year U.S. warranty handled by our concierge team. If anything fails under normal use, we coordinate diagnostics, replacements, or parts from Nevada—no overseas shipping required.</p>
<ul>
  <li>14-day satisfaction window for returns or exchanges on unopened units.</li>
  <li>Hardware repairs or replacements processed domestically for faster turnaround.</li>
  <li>Firmware updates and troubleshooting support provided throughout the warranty period.</li>
</ul>',
                        ],
                        'concierge' => [
                            'heading' => 'Bilingual concierge for setup and lifetime support',
                            'body'    => '<p>Need help pairing the voice remote or optimizing your network? Our bilingual concierge team responds in English or 中文 within one business day. Share your order number and questions via <a href="{{contact_url}}">the concierge form</a>.</p>
<ul>
  <li>Live guidance for unboxing, network setup, and remote pairing.</li>
  <li>Screen recordings and step-by-step instructions tailored to your home.</li>
  <li>Compliance reminders for installing only licensed streaming services.</li>
</ul>',
                        ],
                        'billing' => [
                            'heading' => 'Secure checkout with transparent pricing',
                            'body'    => '<p>Checkout is protected by SSL and supports Visa, Mastercard, American Express, and PayPal. Sales tax is calculated at checkout for states where we are required to collect it.</p>
<ul>
  <li>Free U.S. shipping on every SVICLOUD box—no surprise handling fees.</li>
  <li>No monthly subscription or hidden renewal charges—hardware is a one-time purchase.</li>
  <li>Receipts and tracking numbers are emailed the moment your order leaves the warehouse.</li>
</ul>',
                        ],
                        'next_steps' => [
                            'heading' => 'What happens after you order',
                            'body'    => '<p>After checkout you will receive a confirmation email, a shipping notification with tracking, and concierge tips for first-time setup. Start with our <a href="{{setup_url}}">10-minute setup guide</a>, then reach out via <a href="{{contact_url}}">the concierge form</a> anytime you need a hand.</p>',
                        ],
                    ],
                ],
                'channels' => [
                    'title'   => 'Licensed content checklist',
                    'lead'    => 'Use this checklist to vet any streaming service before you add it to your SVICLOUD box.',
                    'updated' => 'Updated January 15, 2025',
                    'sections' => [
                        'rights' => [
                            'heading' => 'Confirm distribution rights',
                            'body'    => '<p>Only install services that clearly disclose their licensing agreements. If a provider cannot demonstrate permission to stream specific channels or titles, do not install it.</p>
<ul>
  <li>Look for published terms of service, privacy policies, and intellectual property notices.</li>
  <li>Check that the provider operates with verifiable business contact details.</li>
  <li>Retain screenshots or receipts documenting your subscription or purchase.</li>
</ul>',
                        ],
                        'regional' => [
                            'heading' => 'Check regional availability',
                            'body'    => '<p>Many services limit viewing to certain countries. Confirm that your subscription covers your location and complies with import/export rules.</p>
<ul>
  <li>Review geoblocking policies and any required VPN restrictions.</li>
  <li>Ensure you meet age or residency requirements before signing up.</li>
  <li>Keep documentation handy if customs or ISPs request proof of legitimacy.</li>
</ul>',
                        ],
                        'security' => [
                            'heading' => 'Protect your network and data',
                            'body'    => '<p>Install software only from providers that use secure download methods and regular security audits. Avoid sideloading unknown APK files or clicking unsolicited download links.</p>
<ul>
  <li>Scan installers with reputable antivirus tools before launching them.</li>
  <li>Use strong passwords and two-factor authentication where available.</li>
  <li>Update apps promptly to patch vulnerabilities released by the publisher.</li>
</ul>',
                        ],
                        'documentation' => [
                            'heading' => 'Document your due diligence',
                            'body'    => '<p>Store invoices, confirmation emails, and licensing statements so you can demonstrate compliance if questions arise.</p>
<ul>
  <li>Archive subscription renewal receipts and screenshots of license terms.</li>
  <li>Keep copies of support correspondence in case you need to escalate issues.</li>
  <li>Share relevant records with our concierge team when requesting assistance.</li>
</ul>',
                        ],
                        'network' => [
                            'heading' => 'Optimize playback responsibly',
                            'body'    => '<p>For the smoothest streams, connect via Ethernet or Wi-Fi 6. If you encounter buffering, review the tips in our <a href="{{troubleshooting_url}}">troubleshooting guide</a>, reboot your router, or switch to wired networking.</p>',
                        ],
                    ],
                ],
                'features' => [
                    'title'   => 'Top SVICLOUD 10-series features',
                    'lead'    => 'See what makes the SVICLOUD 10P+ and 10S stand out—from flagship chipsets to bilingual entertainment experiences.',
                    'updated' => 'Updated January 15, 2025',
                    'sections' => [
                        'hardware' => [
                            'heading' => 'Flagship hardware ready for 4K HDR',
                            'body'    => '<p>SVICLOUD 10P+ uses the Amlogic S928X octa-core processor with 4GB RAM and 64GB storage, while the 10S pairs a smooth quad-core CPU with 4GB RAM and 32GB storage. Both deliver 4K HDR output, HDMI 2.1, dual-band Wi-Fi 6, and Gigabit Ethernet.</p>
<ul>
  <li>USB 3.0 and USB 2.0 ports support external drives, cameras, and accessories.</li>
  <li>Optical/SPDIF and HDMI eARC provide flexible audio for home theaters.</li>
  <li>Quiet chassis and smart cooling keep playback stable during long marathons.</li>
</ul>',
                        ],
                        'streaming' => [
                            'heading' => 'AV1 decoding and adaptive streaming',
                            'body'    => '<p>Both models decode AV1, HEVC, and VP9 for sharper streams at lower bitrates. Adaptive buffering keeps live sports and drama replays fluid, even on busy household networks.</p>
<ul>
  <li>Automatic frame-rate matching reduces judder on 24p dramas and 60fps sports.</li>
  <li>Cloud CDN acceleration prioritizes North American routes for overseas content.</li>
  <li>Frequent firmware updates add new codecs, UI polish, and performance tuning.</li>
</ul>',
                        ],
                        'remote' => [
                            'heading' => 'Voice remote built for quick navigation',
                            'body'    => '<p>The Bluetooth voice remote features far-field microphones, number pad shortcuts, and dedicated media keys. Pair it in seconds using the volume buttons, then launch apps or search channels with voice commands.</p>
<ul>
  <li>Programmable power and volume keys integrate with most TVs and soundbars.</li>
  <li>Backlit buttons and an ergonomic grip make nighttime navigation easy.</li>
  <li>OTA remote firmware updates keep responsiveness snappy.</li>
</ul>',
                        ],
                        'family' => [
                            'heading' => 'Entertainment for every generation',
                            'body'    => '<p>SVICLOUD bundles more than live TV. Dedicated kid zones keep content age-appropriate, built-in karaoke features support lyrics-on-screen singalongs, and optional adult areas remain PIN-protected.</p>
<ul>
  <li>Create kid profiles so the launcher only shows curated education and animation.</li>
  <li>Queue songs, duet modes, and weekly new releases for karaoke gatherings.</li>
  <li>Regional add-on apps expand Cantonese, Mandarin, Malay, and English programming.</li>
</ul>',
                        ],
                        'service' => [
                            'heading' => 'Lifetime concierge service included',
                            'body'    => '<p>Every SVICLOUD device includes lifetime concierge help from our U.S.-based team. Contact us via <a href="{{contact_url}}">the concierge form</a> for setup help, firmware announcements, and personalized recommendations.</p>',
                        ],
                    ],
                ],
                'models' => [
                    'title'   => 'Which SVICLOUD model fits me?',
                    'lead'    => 'Use this guide to decide between SVICLOUD 10P+ and 10S based on performance, ports, and the way your family watches.',
                    'updated' => 'Updated January 15, 2025',
                    'sections' => [
                        'summary' => [
                            'heading' => 'Quick comparison at a glance',
                            'body'    => '<table class="guides-article__table">
  <thead>
    <tr>
      <th>Feature</th>
      <th>SVICLOUD 10P+</th>
      <th>SVICLOUD 10S</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Processor &amp; memory</td>
      <td>Amlogic S928X · 4GB RAM · 64GB storage</td>
      <td>Quad-core CPU · 4GB RAM · 32GB storage</td>
    </tr>
    <tr>
      <td>Connectivity</td>
      <td>Wi-Fi 6 dual-band · Gigabit LAN · USB 3.0 + USB 2.0</td>
      <td>Wi-Fi 6 dual-band · Gigabit LAN · dual USB 2.0</td>
    </tr>
    <tr>
      <td>Audio outputs</td>
      <td>HDMI 2.1 · Optical SPDIF</td>
      <td>HDMI 2.1 · 3.5mm AUX</td>
    </tr>
    <tr>
      <td>Best for</td>
      <td>Home theaters, heavy app installs, karaoke setups</td>
      <td>Everyday streaming, compact spaces, secondary TVs</td>
    </tr>
  </tbody>
</table>
<p>Both models support the same firmware features. Choose based on storage, ports, and how many accessories you plug in.</p>',
                        ],
                        'ten_p' => [
                            'heading' => 'Choose SVICLOUD 10P+ if you need…',
                            'body'    => '<p>Pick the flagship 10P+ when you want maximum performance and expandability.</p>
<ul>
  <li>You run a home theater with receivers, soundbars, or optical audio gear.</li>
  <li>You need extra storage for local media libraries or enterprise applications.</li>
  <li>You host karaoke nights and prefer the fastest processor for lyric rendering.</li>
</ul>',
                        ],
                        'ten_s' => [
                            'heading' => 'Choose SVICLOUD 10S if you prefer…',
                            'body'    => '<p>The 10S keeps the same channel lineup in a smaller, lower-priced package.</p>
<ul>
  <li>Secondary TVs, bedrooms, dorms, or apartments where space is limited.</li>
  <li>Families who primarily watch live TV and VOD with a few extra apps.</li>
  <li>Anyone who wants concierge setup help without paying for extra ports.</li>
</ul>',
                        ],
                        'next_steps' => [
                            'heading' => 'Next steps once you pick a model',
                            'body'    => '<p>Whichever box you choose, follow the <a href="{{setup_url}}">setup guide</a>, review the <a href="{{legal_url}}">legal disclaimer</a>, and save <a href="{{contact_url}}">the concierge link</a> for future questions.</p>',
                        ],
                    ],
                ],
            ],
        ],
        'detail' => [
            'back_to_hub'  => 'Back to Guides Hub',
            'more_guides'  => 'Explore other guides',
            'open_section' => 'Open guide',
        ],
        'support' => [
            'badge' => 'Need help?',
            'title' => 'Bilingual concierge is ready',
            'copy'  => 'Share your order number or installation question and we will reply in English or 中文 within one business day.',
            'primary_label'   => 'Contact concierge',
            'secondary_label' => 'Read the FAQ',
        ],
    ],

'product' => [

        'hero' => [
            'subtitle' => 'Shipped from the U.S. with concierge onboarding in English & Chinese.',
            'detail'   => 'Secure checkout • Free U.S. shipping • English/中文 support',
            'reassurance' => [
                'badge' => 'Order with confidence',
                'title' => 'Clear next steps after checkout',
                'copy'  => 'Place your order today and we will handle the practical details: secure payment, tracked shipping, and bilingual setup help if you want it.',
                'bullets' => [
                    'shipping'  => 'Free U.S. shipping from Nevada inventory with tracking emailed after dispatch',
                    'warranty'  => '1-year U.S. warranty plus a 14-day return window handled by our concierge team',
                    'concierge' => 'English & 中文 setup help available for first-time install, Wi-Fi tuning, and remote pairing',
                ],
            ],
        ],
        'highlights' => [
            'inventory' => 'Certified U.S. inventory & warranty',
            'concierge' => 'Bilingual concierge setup support',
            'no_fees'   => 'No monthly fees or hidden renewals',
        ],
        'traffic' => [
            'badge' => 'Built for U.S.-based Chinese/Asian homes',
            'title' => 'U.S. stock, bilingual concierge, and warranty-backed support',
            'lead'  => 'Serve U.S. Chinese/Asian families with Nevada fulfillment, 中文/English setup help, and authentic SVICLOUD hardware ready for 4K sports, dramas, and everyday streaming.',
            'bullets' => [
                'shipping'  => '48-hour U.S. shipping with localized power/HDMI and tracking',
                'concierge' => 'Bilingual concierge: remote setup, Wi-Fi tuning, and device guidance',
                'warranty'  => '1-year U.S. warranty + 14-day returns handled by concierge',
            ],
            'links' => [
                'compare' => 'Compare 10P+ vs 10S',
                'faq'     => 'Read FAQ',
                'contact' => 'Talk to concierge',
            ],
        ],
        'aria' => [
            'traffic_actions' => 'Key SVICLOUD product actions',
        ],
        'reviews' => [
            'badge'           => 'Google store feedback',
            'title'           => 'Store reviews from Google',
            'lead'            => 'This rating reflects store-level feedback collected through Google Customer Reviews and Merchant Center.',
            'badge_title'     => 'Official Google rating',
            'average_label'   => 'Google average rating',
            'average_score'   => '5.0',
            'average_scale'   => 'out of 5',
            'average_note'    => 'Store-level average from Google Customer Reviews and Merchant Center feedback.',
            'average_aria'    => 'Google average store rating 5.0 out of 5',
            'quotes_label'    => 'Google store review highlights',
            'five_star_label' => '5 out of 5 stars',
            'items' => [
                [
                    'quote'  => 'High quality videos and fast shipping.',
                    'name'   => 'Google reviewer',
                    'source' => 'Google store review',
                ],
                [
                    'quote'  => 'Fast shipping, good product quality and seller is very responsive.',
                    'name'   => 'Alan Wang',
                    'source' => 'Google store review',
                ],
                [
                    'quote'  => 'Great product. High quality videos and fast shipping. Would recommend to anyone.',
                    'name'   => 'Alan Wang',
                    'source' => 'Google store review',
                ],
            ],
        ],
        'faq' => [
            'badge' => 'FAQ',
            'title' => 'Top questions before you buy',
            'lead'  => 'Shipping speed, warranty, and setup help for U.S./Canada buyers.',
            'items' => [
                'shipping' => [
                    'q' => 'How fast do you ship to the U.S. and Canada?',
                    'a' => 'Orders placed before 2 p.m. Pacific leave our Nevada warehouse within 48 hours via USPS/UPS/FedEx. Canada deliveries typically arrive in 5–7 business days including customs.',
                ],
                'warranty' => [
                    'q' => 'What warranty and returns are included?',
                    'a' => 'Every device on SVICLOUDTVBOX.US includes a 1-year U.S. hardware warranty and 14-day returns. Contact the concierge team with your order number for troubleshooting, exchanges, or returns.',
                ],
                'concierge' => [
                    'q' => 'Can you help me set it up in Chinese?',
                    'a' => 'Yes. Our bilingual concierge can schedule a remote session in 中文 or English and guide Kids Mode, karaoke mics, and app updates.',
                ],
            ],
            'sections' => [
                'device_models' => [
                    'title' => 'Device & models',
                    'items' => [
                        'model_choice' => [
                            'question' => 'Which SviCloud model should I buy?',
                            'answer'   => 'Choose 10P+ if you want flagship performance, Kids Mode, karaoke, and the fastest Wi-Fi 6 hardware. Choose 10S for value or a secondary room. See the <a href="{{compare_url}}">compare table</a> for details.',
                        ],
                        'international_use' => [
                            'question' => 'Does the TV box work outside of Asia?',
                            'answer'   => 'Yes. It runs on your local internet in the U.S./Canada and abroad. Region-locked apps still follow their own policies; use official sources and legal services.',
                        ],
                        'box_contents' => [
                            'question' => 'What comes in the box?',
                            'answer'   => 'SVICLOUD box, U.S. power adapter, HDMI cable, Bluetooth voice remote, and quick-start guide.',
                        ],
                    ],
                ],
                'setup_activation' => [
                    'title' => 'Setup & activation',
                    'items' => [
                        'power_on' => [
                            'question' => 'How do I turn on my SviCloud TV box?',
                            'answer'   => 'Connect HDMI and power, select the HDMI input on your TV, then follow the on-screen setup. See the <a href="{{setup_guide_url}}">setup guide</a> for screenshots.',
                        ],
                        'change_language' => [
                            'question' => 'How do I change the system language?',
                            'answer'   => 'Go to Settings → Language and input, then choose English or 中文. You can switch anytime; no factory reset needed.',
                        ],
                        'remote_pairing' => [
                            'question' => 'My remote is not responding. What should I do?',
                            'answer'   => 'Replace the batteries, then hold VOL- and VOL+ together near the box to re-pair. Reboot the box and re-pair if needed.',
                        ],
                    ],
                ],
                'apps_content' => [
                    'title' => 'Apps & content',
                    'items' => [
                        'preinstalled' => [
                            'question' => 'Are SviCloud apps pre-installed?',
                            'answer'   => 'The box ships with the stock Android launcher. We do not preload third-party streaming apps. Concierge can guide safe installs.',
                        ],
                        'third_party' => [
                            'question' => 'Can I install Netflix or other third-party apps?',
                            'answer'   => 'You can install from Google Play or official sources. App availability/quality depends on each provider; use legal, licensed services only.',
                        ],
                        'family_content' => [
                            'question' => 'What content is available for families?',
                            'answer'   => 'Kids Mode, bilingual content, and parental controls are supported. You can add family-friendly apps from official stores.',
                        ],
                        'adult_content' => [
                            'question' => 'Is there adult content?',
                            'answer'   => 'No. We do not preload adult content and do not support illegal or age-restricted services. Follow local laws and platform policies.',
                        ],
                    ],
                ],
                'features_limitations' => [
                    'title' => 'Features & limitations',
                    'items' => [
                        'karaoke_support' => [
                            'question' => 'Does every SviCloud unit support karaoke?',
                            'answer'   => 'Karaoke features are on 10P+ (dual mic-friendly). 10S focuses on core streaming and does not include karaoke extras.',
                        ],
                        'voice_control' => [
                            'question' => 'How does voice control work?',
                            'answer'   => 'Use the Bluetooth voice remote to search, open apps, and control playback. Pairing is automatic; re-pair via VOL- + VOL+ if needed.',
                        ],
                        'subtitle_speed' => [
                            'question' => 'Can I adjust subtitle speed?',
                            'answer'   => 'Subtitle timing is controlled by each app or player. Use in-app subtitle settings; system-wide subtitle speed is not available.',
                        ],
                    ],
                ],
                'troubleshooting_support' => [
                    'title' => 'Troubleshooting & support',
                    'items' => [
                        'buffering' => [
                            'question' => 'Streaming looks fuzzy or keeps buffering. What should I try?',
                            'answer'   => 'Test internet speed, prefer Ethernet or Wi-Fi 6, move closer to the router, and reboot the box/router. See the <a href="{{setup_guide_url}}">setup guide</a> for network tips.',
                        ],
                        'orz_installer' => [
                            'question' => 'A streaming app or installer will not load. What now?',
                            'answer'   => 'Reinstall from the official source, clear app cache, and reboot. Avoid unofficial APKs. If it persists, share the exact app name and error with concierge.',
                        ],
                        'contact_support' => [
                            'question' => 'How do I reach support?',
                            'answer'   => 'Use the contact form and include your order number, device model, and screenshots: <a href="{{support_url}}">contact concierge</a>.',
                        ],
                    ],
                ],
            ],
        ],
    ],

    // FAQ page translations
    'faq' => [
        'hero' => [
            'badge'      => 'Support center',
            'title'      => 'SviCloud TV Box FAQ',
            'subtitle'   => 'Quick answers for choosing, installing, and enjoying your SviCloud TV box.',
            'cta_primary'=> 'Read setup guide',
            'cta_secondary' => 'Compare models',
        ],
        'sections' => [
            'device_models' => [
                'title' => 'Device & models',
                'items' => [
                    'model_choice' => [
                        'question' => 'Which SviCloud model should I buy?',
                        'answer'   => 'Choose 10P+ for flagship performance, Kids Mode, and karaoke; choose 10S for value/secondary rooms. See the <a href="{{compare_url}}">compare table</a> for details.',
                    ],
                    'international_use' => [
                        'question' => 'Does the TV box work outside of Asia?',
                        'answer'   => 'Yes. It runs on your local internet in the U.S./Canada and abroad. Region-locked apps still follow their own policies; use official, legal services.',
                    ],
                    'box_contents' => [
                        'question' => 'What comes in the box?',
                        'answer'   => 'SVICLOUD box, U.S. power adapter, HDMI cable, Bluetooth voice remote, and a quick-start guide.',
                    ],
                ],
            ],
            'setup_activation' => [
                'title' => 'Setup & activation',
                'items' => [
                    'power_on' => [
                        'question' => 'How do I turn on my SviCloud TV box?',
                        'answer'   => 'Connect HDMI and power, select the HDMI input on your TV, then follow on-screen setup. See the <a href="{{setup_guide_url}}">setup guide</a> for screenshots.',
                    ],
                    'change_language' => [
                        'question' => 'How do I change the system language?',
                        'answer'   => 'Settings → Language and input, then choose English or 中文. Switch anytime—no factory reset needed.',
                    ],
                    'remote_pairing' => [
                        'question' => 'My remote is not responding. What should I do?',
                        'answer'   => 'Replace the batteries, then hold VOL- and VOL+ near the box to re-pair. Reboot the box and re-pair if needed.',
                    ],
                ],
            ],
            'apps_content' => [
                'title' => 'Apps & content',
                'items' => [
                    'preinstalled' => [
                        'question' => 'Are SviCloud apps pre-installed?',
                        'answer'   => 'The box ships with the stock Android launcher. We do not preload third-party streaming apps. Concierge can guide safe installs.',
                    ],
                    'third_party' => [
                        'question' => 'Can I install Netflix or other third-party apps?',
                        'answer'   => 'You can install from Google Play or official sources. Availability/quality depends on each provider; use legal, licensed services.',
                    ],
                    'family_content' => [
                        'question' => 'What content is available for families?',
                        'answer'   => 'Kids Mode, bilingual content, and parental controls are supported. Add family-friendly apps from official stores.',
                    ],
                    'adult_content' => [
                        'question' => 'Is there adult content?',
                        'answer'   => 'No. We do not preload adult content and do not support illegal or age-restricted services. Follow local laws and platform policies.',
                    ],
                ],
            ],
            'features_limitations' => [
                'title' => 'Features & limitations',
                'items' => [
                    'karaoke_support' => [
                        'question' => 'Does every SviCloud unit support karaoke?',
                        'answer'   => 'Karaoke features are on 10P+ (dual mic-friendly). 10S focuses on core streaming and does not include karaoke extras.',
                    ],
                    'voice_control' => [
                        'question' => 'How does voice control work?',
                        'answer'   => 'Use the Bluetooth voice remote to search, open apps, and control playback. Re-pair via VOL- + VOL+ if needed.',
                    ],
                    'subtitle_speed' => [
                        'question' => 'Can I adjust subtitle speed?',
                        'answer'   => 'Subtitle timing is controlled by each app/player. Use in-app subtitle settings; there is no system-wide subtitle speed.',
                    ],
                ],
            ],
            'troubleshooting_support' => [
                'title' => 'Troubleshooting & support',
                'items' => [
                    'buffering' => [
                        'question' => 'Streaming looks fuzzy or keeps buffering. What should I try?',
                        'answer'   => 'Test internet speed, prefer Ethernet or Wi-Fi 6, move closer to the router, and reboot the box/router. See the <a href="{{setup_guide_url}}">setup guide</a> for network tips.',
                    ],
                    'orz_installer' => [
                        'question' => 'A streaming app or installer will not load. What now?',
                        'answer'   => 'Reinstall from the official source, clear app cache, and reboot. Avoid unofficial APKs. If it persists, share the exact app name and error with concierge.',
                    ],
                    'stuck_loading' => [
                        'question' => 'What should I do if my SviCloud box is stuck on the loading screen or logo?',
                        'answer'   => 'Unplug power for 2-3 minutes, remove USB drives/accessories, then reconnect only power and HDMI. When the box powers on, point the remote at it and press the red power button repeatedly about 5-20 times until recovery appears. Choose <strong>Reboot system now</strong> first. If it still gets stuck, repeat the steps and choose <strong>Factory reset</strong> or <strong>Wipe data/factory data reset</strong>. Factory reset erases settings and installed apps.',
                    ],
                    'contact_support' => [
                        'question' => 'How do I reach support?',
                        'answer'   => 'Use the contact form and include your order number, device model, and screenshots: <a href="{{support_url}}">contact concierge</a>.',
                    ],
                ],
            ],
        ],
    ],

    // =========================================================================
    // SHIPPING POLICY
    // =========================================================================
    'shipping_policy' => [
        'hero' => [
            'badge'    => 'Shipping information',
            'title'    => 'Shipping Policy',
            'subtitle' => 'Fast, reliable shipping from our Nevada warehouse to your door. Free U.S. shipping on all orders.',
        ],
        'sections' => [
            'processing' => [
                'title' => 'Order processing',
                'items' => [
                    'cutoff'   => 'Orders placed before 2:00 PM Pacific time (Monday–Friday) are processed the same business day.',
                    'dispatch' => 'Most orders ship within 0–2 business days of payment confirmation.',
                    'tracking' => 'You will receive a shipping confirmation email with tracking information once your order ships.',
                ],
            ],
            'domestic' => [
                'title' => 'U.S. shipping',
                'items' => [
                    'standard' => 'Standard shipping typically arrives within 2–5 business days depending on your location.',
                    'carriers' => 'We ship via USPS, UPS, or FedEx based on package size and destination.',
                    'free'     => 'Free shipping is included on all U.S. orders. No minimum purchase required.',
                ],
            ],
            'canada' => [
                'title' => 'International shipping',
                'items' => [
                    'timeframe' => 'We currently publish shipping rates and delivery promises for U.S. orders only.',
                    'customs'   => 'If international checkout becomes available, any customs duties, taxes, or import fees are the responsibility of the recipient.',
                    'duties'    => 'Contact our concierge team before placing a non-U.S. order so we can confirm availability and timing.',
                ],
            ],
            'issues' => [
                'title' => 'Shipping issues',
                'items' => [
                    'delays'  => 'Occasional carrier delays may occur during peak seasons or severe weather. Track your package for the most current status.',
                    'damaged' => 'If your package arrives damaged, contact our concierge team within 48 hours with photos of the damage.',
                    'lost'    => 'For packages showing "delivered" but not received, contact us within 7 days. We will work with the carrier to resolve the issue.',
                ],
            ],
        ],
        'support' => [
            'title' => 'Questions about your shipment?',
            'copy'  => 'Our bilingual concierge team is here to help track your order or resolve any shipping concerns.',
            'cta'   => 'Contact concierge',
        ],
    ],

    // =========================================================================
    // PRIVACY POLICY
    // =========================================================================
    'privacy_policy' => [
        'hero' => [
            'badge'     => 'Your privacy matters',
            'title'     => 'Privacy Policy',
            'subtitle'  => 'We respect your privacy and are committed to protecting your personal information.',
            'effective' => 'Effective Date: January 1, 2025',
        ],
        'sections' => [
            'collect' => [
                'title' => 'Information we collect',
                'items' => [
                    'personal' => '<strong>Personal information:</strong> Name, email address, phone number, and shipping address when you place an order or contact us.',
                    'payment'  => '<strong>Payment information:</strong> Credit card details are processed securely through our payment processor and are not stored on our servers.',
                    'device'   => '<strong>Device information:</strong> Browser type, IP address, and device identifiers when you visit our website.',
                    'usage'    => '<strong>Usage data:</strong> Pages visited, time spent on site, and interaction with our content to improve your experience.',
                ],
            ],
            'use' => [
                'title' => 'How we use your information',
                'items' => [
                    'orders'      => 'Process and fulfill your orders, including shipping and delivery notifications.',
                    'support'     => 'Provide customer support and respond to your inquiries.',
                    'improve'     => 'Improve our website, products, and services based on your feedback and usage patterns.',
                    'communicate' => 'Send order confirmations, shipping updates, and occasional promotional offers (you may opt out at any time).',
                ],
            ],
            'sharing' => [
                'title' => 'Information sharing',
                'items' => [
                    'processors' => '<strong>Payment processors:</strong> We share payment information with secure, PCI-compliant payment processors to complete transactions.',
                    'shipping'   => '<strong>Shipping carriers:</strong> We share your name and address with carriers (USPS, UPS, FedEx) to deliver your order.',
                    'legal'      => '<strong>Legal requirements:</strong> We may disclose information when required by law or to protect our rights and safety.',
                    'nosell'     => '<strong>We do not sell your personal information</strong> to third parties for marketing purposes.',
                ],
            ],
            'cookies' => [
                'title' => 'Cookies and tracking',
                'items' => [
                    'essential' => '<strong>Essential cookies:</strong> Required for website functionality, shopping cart, and checkout process.',
                    'analytics' => '<strong>Analytics cookies:</strong> Help us understand how visitors use our site to improve performance.',
                    'control'   => 'You can control cookies through your browser settings. Disabling cookies may affect site functionality.',
                ],
            ],
            'security' => [
                'title' => 'Data security',
                'items' => [
                    'ssl'    => 'All data transmitted to and from our website is encrypted using SSL/TLS technology.',
                    'pci'    => 'Payment processing is handled by PCI-DSS compliant providers.',
                    'access' => 'Access to personal information is restricted to authorized personnel only.',
                ],
            ],
            'rights' => [
                'title' => 'Your rights',
                'items' => [
                    'access'  => '<strong>Access:</strong> Request a copy of the personal information we hold about you.',
                    'correct' => '<strong>Correction:</strong> Request correction of inaccurate or incomplete information.',
                    'delete'  => '<strong>Deletion:</strong> Request deletion of your personal information, subject to legal retention requirements.',
                    'optout'  => '<strong>Opt-out:</strong> Unsubscribe from marketing emails at any time using the link in our emails.',
                ],
            ],
        ],
        'support' => [
            'title' => 'Privacy questions?',
            'copy'  => 'If you have questions about this policy or wish to exercise your privacy rights, contact our team.',
            'cta'   => 'Contact us',
        ],
    ],

    // =========================================================================
    // TERMS AND CONDITIONS
    // =========================================================================
    'terms' => [
        'hero' => [
            'badge'     => 'Legal agreement',
            'title'     => 'Terms and Conditions',
            'subtitle'  => 'Please read these terms carefully before using our website or making a purchase.',
            'effective' => 'Effective Date: January 1, 2025',
        ],
        'sections' => [
            'agreement' => [
                'title' => 'Agreement to terms',
                'items' => [
                    'acceptance' => 'By accessing or using SVICLOUDTVBOX.US, you agree to be bound by these Terms and Conditions.',
                    'age'        => 'You must be at least 18 years old or have parental consent to make purchases on this website.',
                    'changes'    => 'We reserve the right to modify these terms at any time. Continued use of the site constitutes acceptance of updated terms.',
                ],
            ],
            'products' => [
                'title' => 'Products and services',
                'items' => [
                    'description'  => 'We strive to display product descriptions and images accurately. Minor variations may occur.',
                    'pricing'      => 'All prices are listed in U.S. dollars. We reserve the right to change prices without notice.',
                    'availability' => 'Product availability is subject to change. We may limit quantities or discontinue items at any time.',
                    'warranty'     => 'All devices include a 1-year U.S. hardware warranty. See our Return Policy for warranty claims.',
                ],
            ],
            'orders' => [
                'title' => 'Orders and payment',
                'items' => [
                    'acceptance'   => 'Your order is an offer to purchase. We reserve the right to accept or decline any order.',
                    'payment'      => 'Payment is required at the time of purchase. We accept major credit cards and PayPal.',
                    'cancellation' => 'Orders may be cancelled before shipment. Contact our concierge team promptly if you need to cancel.',
                ],
            ],
            'use' => [
                'title' => 'Acceptable use',
                'items' => [
                    'personal' => 'Products are sold for personal, non-commercial use unless otherwise agreed in writing.',
                    'lawful'   => 'You agree to use our products and services only for lawful purposes.',
                    'compliance' => 'You are responsible for compliance with all applicable laws regarding the use of streaming devices and content.',
                ],
            ],
            'ip' => [
                'title' => 'Intellectual property',
                'items' => [
                    'ownership'    => 'All content on this website, including text, images, and logos, is owned by 168 Media Group LLC or its licensors.',
                    'license'      => 'You may view and download content for personal, non-commercial use only.',
                    'restrictions' => 'You may not reproduce, distribute, or create derivative works without our written permission.',
                ],
            ],
            'liability' => [
                'title' => 'Limitation of liability',
                'items' => [
                    'limitation'      => 'Our liability is limited to the purchase price of the product. We are not liable for indirect or consequential damages.',
                    'disclaimer'      => 'Products are provided "as is" without warranties beyond the express hardware warranty.',
                    'indemnification' => 'You agree to indemnify us against claims arising from your use of our products or violation of these terms.',
                ],
            ],
            'governing' => [
                'title' => 'Governing law',
                'items' => [
                    'law'          => 'These terms are governed by the laws of the State of Nevada, United States.',
                    'disputes'     => 'Any disputes shall be resolved in the state or federal courts located in Clark County, Nevada.',
                    'severability' => 'If any provision of these terms is found invalid, the remaining provisions shall continue in effect.',
                ],
            ],
        ],
        'support' => [
            'title' => 'Questions about these terms?',
            'copy'  => 'If you have questions about our Terms and Conditions, please contact our team.',
            'cta'   => 'Contact us',
        ],
    ],
];
