<?php
/**
 * SVICLOUD Lumen Theme translations (Traditional Chinese)
 * Support phone updated 2026-06-13.
 */

return [
    'app_downloads' => [
        'hero' => [
            'eyebrow' => 'SVICLOUD 應用程式下載',
            'title' => '選擇電視盒應用程式',
            'intro' => '使用下方按鈕下載適用於電視盒的 Android 應用程式。',
            'remote_hint' => '使用電視遙控器的方向鍵選擇下載按鈕，再按 OK 或選擇。',
        ],
        'list_title' => '可下載的應用程式',
        'button' => '下載 APK',
        'button_accessible' => '下載 {{app}} APK',
        'apps' => [
            'yogurt_tv' => ['description' => '適用於 Android 電視盒的 Yogurt TV。'],
            'cherry_tv' => ['description' => '適用於 Android 電視盒的 Cherry TV。'],
            'yogurt_kids' => ['description' => '適用於 Android 電視盒的 Yogurt Kids。'],
        ],
        'install' => [
            'title' => '在電視盒上安裝',
            'steps' => [
                'download' => '選擇應用程式的「下載 APK」按鈕。Orz 瀏覽器可能會開始下載，或顯示儲存或開啟提示。',
                'open' => '下載完成後，從 Orz 瀏覽器的下載清單開啟 APK。如果 Android 詢問，請允許 Orz 瀏覽器安裝應用程式，然後返回安裝畫面。',
                'confirm' => '查看 Android 安裝提示並選擇「安裝」。Android 會在安裝前要求您確認。',
                'cleanup' => '安裝完成後，開啟 Orz 瀏覽器的下載清單或「檔案 > 下載」，即可刪除 APK 安裝檔並釋放空間。',
            ],
        ],
    ],

    'announcement' => [
        'message' => '目前商品暫時缺貨，新庫存即將到來！',
        'cta'     => '',
        'cta_url' => '',
    ],

    'promotion' => [
        'home_sale' => [
            'label' => 'SVICLOUD 10P+ 限時優惠',
            'offer' => 'SVICLOUD 10P+ 限時 {{price}}',
            'detail' => '無需優惠碼',
            'cta' => '選購 10P+',
        ],
        'flash_15p' => [
            'aria_label' => 'SVICLOUD 15P 限時優惠碼',
            'eyebrow' => '15P 限時優惠 · 10 月 18 日截止',
            'offer_15p' => 'SVICLOUD 15P 現價再享 95 折',
            'code_label' => '結帳時輸入優惠碼 {{code}}',
            'cta' => '選購 15P',
            'coupon_not_active' => '此 15P 優惠適用於 2026 年 10 月 11 日至 18 日（美西時間）。',
            'coupon_not_eligible' => '此優惠碼僅適用於 SVICLOUD 15P。',
        ],
        'new_year' => [
            'aria_label' => '新年優惠',
            'eyebrow' => '新年優惠 · 1 月 4 日截止',
            'offer_all' => 'SVICLOUD 電視盒與遙控器 95 折',
            'code_label' => '結帳時輸入優惠碼 {{code}}',
            'cta' => '前往選購',
            'coupon_not_active' => 'NEWYEAR5 優惠適用於 2026 年 12 月 31 日至 2027 年 1 月 4 日（美西時間）。',
            'coupon_not_eligible' => '此優惠碼僅適用於 SVICLOUD 15P、10S 與 10P+ 遙控器。',
        ],
        'black_november' => [
            'aria_label' => 'Black November 優惠碼',
            'eyebrow' => 'Black November · 11 月 30 日截止',
            'offer_all' => 'SVICLOUD 電視盒現價再享 95 折',
            'code_label' => '結帳時輸入優惠碼 {{code}}',
            'cta' => '前往選購',
            'coupon_not_active' => 'BLACKNOV 優惠適用於 2026 年 11 月 1 日至 30 日（美西時間）。',
            'coupon_not_eligible' => '此優惠碼僅適用於 SVICLOUD 電視盒與 10P+ 遙控器。',
        ],
        'july_4' => [
            'aria_label'          => '美國國慶優惠',
            'eyebrow'             => '7 月 4 日假期優惠',
            'message'             => '慶祝假期，SVICLOUD 商品省 5%。',
            'offers_label'        => '7 月 4 日適用優惠',
            'offer_10p'           => 'SVICLOUD 全線商品省 5%',
            'offer_10s'           => 'SVICLOUD 全線商品省 5%',
            'code_label'          => '代碼 {{code}}',
            'cta'                 => '選購優惠',
            'coupon_not_active'   => 'JULY4 適用日期為 2026 年 7 月 4 日。',
            'coupon_not_eligible' => 'JULY4 適用於 SVICLOUD 商品。',
        ],
        'google_10p' => [
            'aria_label'          => 'Google 10P 優惠',
            'eyebrow'             => 'Google 專屬優惠',
            'message'             => 'SVICLOUD 10P+ 省 5%。',
            'offers_label'        => 'Google 10P 適用優惠',
            'offer_10p'           => 'SVICLOUD 10P+ 省 5%',
            'offer_10s'           => 'SVICLOUD 10P+ 省 5%',
            'code_label'          => '僅限 10P+ 代碼 {{code}}',
            'cta'                 => '選購 10P+',
            'coupon_not_active'   => 'GOOGLE5 適用至 2026 年 9 月 19 日。',
            'coupon_not_eligible' => 'GOOGLE5 僅適用於 SVICLOUD 10P+。',
        ],
    ],

    'recent_shipments' => [
        'badge'                  => '近期出貨',
        'aria_label'             => '近期出貨與預估送達時程',
        'disclaimer'             => '依近期出貨標籤與承運商預估時程整理。時效仍會因目的地、週末與假期而不同。',
        'item'                   => '{{location}} · 約 {{time}}',
        'item_title'             => '承運服務：{{service}}',
        'location_city_state'    => '{{city}}，{{state}}',
        'estimated_day_singular' => '1 天',
        'estimated_day_plural'   => '{{count}} 天',
    ],

    'core' => [
        'locale' => '繁體中文',
        'cart'   => [
            'adding'             => '加入中…',
            'added'              => '已加入購物車！',
            'added_notice'       => '已加入您的購物車',
            'view_cart'          => '查看購物車',
            'count_label_single' => '購物車內有 {{count}} 件商品',
            'count_label_plural' => '購物車內有 {{count}} 件商品',
            'count_label_empty'  => '購物車目前為空',
            'error'              => '加入購物車失敗，請再試一次。',
        ],
        'badges' => [
            'authorized_dealer' => '官方授權經銷商',
            'ships_from_usa'    => '美國本地配送',
            'one_year_warranty' => '一年美國保固',
        ],
    ],

    'blog' => [
        'cta' => [
            'title'           => '比較你的選擇',
            'copy'            => '想選對小雲機型嗎？前往官方比一比或與禮賓客服聊聊，獲得專屬建議。',
            'primary_label'   => '查看 10P+ vs 10S 比較',
            'guide_compare_label' => '比較目前機型',
            'secondary_label' => '聯絡禮賓客服',
        ],
        'index' => [
            'hero' => [
                'eyebrow'         => 'SVICLOUD 洞察',
                'title'           => '安裝教學、機型比較與客服最新消息',
                'lead'            => '每週更新中英雙語內容，分享硬體重點、串流秘訣以及美國保固提醒。',
                'primary_label'   => '查看比較表',
                'secondary_label' => '聯絡禮賓客服',
            ],
            'highlights' => [
                'cadence' => [
                    'label' => '固定更新節奏',
                    'copy'  => '每週 2 篇新文章，加上雙週產業快訊整理。',
                ],
                'categories' => [
                    'label' => '重點主題',
                    'copy'  => '安裝教學、合法收看指南、產品發表與疑難排解。',
                ],
                'support' => [
                    'label' => '中英雙語覆蓋',
                    'copy'  => '每篇文章同步提供 English 與 中文版本，並附上在地化截圖。',
                ],
            ],
            'list_label'   => '最新文章',
            'empty_title'  => '部落格建置中',
            'empty_copy'   => '核心文章正在準備上線，敬請期待最新的安裝教學與比較懶人包。',
            'empty_cta'    => '返回首頁',
            'pagination'   => [
                'label'    => 'Blog 分頁',
                'previous' => '較新的文章',
                'next'     => '較舊的文章',
            ],
        ],
        'card' => [
            'updated' => '更新於 {{date}}',
            'fallback_alt' => 'SVICLOUD 部落格示意圖：{{title}}',
        ],
        'categories' => [
            'guides' => '指南',
            'comparisons' => '比較文章',
            'buying-checklist' => '選購清單',
        ],
        'posts' => [
            'svicloud-10p-plus-usa-launch-playbook' => [
                'title' => '小雲電視盒 10P+ 美國上市攻略',
            ],
            'svicloud-10p-plus-usa-launch-playbook-zh' => [
                'title' => '小雲電視盒 10P+ 美國上市攻略',
            ],
            'svicloud-10p-plus-vs-unblocktech-ubox-12' => [
                'title' => '小雲電視盒 10P+ vs 安博 UBOX 12 功能對比',
            ],
            'svicloud-10p-plus-vs-evpad-10-pro' => [
                'title' => '小雲電視盒 10P+ vs EVPAD 10 Pro 功能對比',
            ],
            'svicloud-tv-box-us-guide' => [
                'title' => '小雲電視盒 15P 美國購買指南',
            ],
            'svicloud-tv-box-us-guide-zh' => [
                'title' => '小雲電視盒 15P 美國購買指南',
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
        'truck'     => '小雲電視盒 美國代理 配送時程依承運商為準圖示',
        'tool'      => '小雲盒子10P+ 禮賓安裝工具圖示',
        'lock'      => '原廠保固鎖定圖示',
        'star'      => '授權經銷星徽圖示',
        'box'       => '小雲盒子10P+ 產品圖示',
        'bolt'      => 'Wi-Fi 6 高速性能閃電圖示',
        'handshake' => '中英雙語禮賓握手圖示',
        'satellite' => '衛星啟用支援圖示',
        'wifi'      => 'Wi-Fi 網路優化圖示',
        'mic'       => '卡拉 OK 麥克風圖示',
        'family'    => '家庭禮賓服務圖示',
    ],

    'support' => [
        'guard' => [
            'policy' => '售後技術與保固服務僅適用於在 SVICLOUDTVBOX.US 購買的商品。請選擇下方適合的類別；購買前諮詢不需要訂單。',
            'kind' => '您需要哪一類協助？ *',
            'aftersales' => '我在本店購買商品，需要售後協助',
            'presales' => '購買本店商品前的諮詢',
            'order-help' => '找不到訂單或無法驗證訂單',
            'other-seller' => '我向其他賣家購買',
            'order_note' => '售後服務：請輸入訂單編號，並在上方填寫結帳時使用的電子郵件。訪客訂單也適用，不必登入。',
            'order_help' => '請搜尋 SVICLOUDTVBOX.US 的訂單確認信，或登入「我的帳戶 → 訂單」。若找不到訂單、使用了不同信箱，或需要處理尚未付款的訂單，請將收據或訂單資料寄至 support@svicloudtvbox.us，由我們人工核實。請勿提供信用卡號或密碼。',
            'other_seller' => '若商品購自其他賣家，請聯絡原購買商家取得技術或保固服務。若您認為是在本店購買，請選擇上方的訂單協助。',
            'presales_note' => '此類別僅供購買前的產品、相容性、配送及付款諮詢，不提供其他賣家所售裝置的故障排除。',
            'order_label' => '訂單編號（售後服務必填）',
            'trap' => '此欄請留空',
            'verification' => '無法驗證此訂單與結帳信箱。請檢查兩項資料，或參考下方訂單協助。尚未寄出售後申請。',
            'limited' => '嘗試次數過多或申請正在處理中，請稍候再試。如問題持續，請寄信至 support@svicloudtvbox.us。',
            'duplicate' => '近期已收到相同內容，未重複寄信，請等候我們回覆。',
            'presales_issues' => [
                'purchase' => '購買前的產品或付款諮詢',
                'shipping' => '購買前的配送諮詢',
                'compatibility' => '購買前的相容性諮詢',
            ],
        ],
        'hero' => [
            'badge'    => '支援表單',
            'title'    => '提交禮賓客服支援請求',
            'subtitle' => '留下裝置資訊與遇到的狀況，中英雙語客服最快一個工作天內回覆。',
        ],
        'review' => [
            'title' => '對訂購體驗滿意嗎？',
            'copy'  => 'Google 顧客評論已整合至結賬流程。商品送達後，Google 可能會邀請符合資格的買家填寫簡短問卷，為我們留下商店評價。',
            'note'  => '我們只希望收集真實的顧客回饋，因此本頁說明評論流程，不顯示虛假星等或佔位文字。',
            'cta'   => '留下 Google 評價',
        ],
        'form' => [
            'title'        => '告訴我們目前的情況',
            'description'  => '請填寫以下欄位，我們會為您安排最合適的客服專員協助。',
            'required_note'=> '＊ 必填欄位',
            'fields' => [
                'name' => [
                    'label'       => '聯絡人姓名＊',
                    'placeholder' => '範例：林小雲',
                ],
                'email' => [
                    'label'       => 'Email＊',
                    'placeholder' => 'you@example.com',
                ],
                'phone' => [
                    'label'       => '電話',
                    'placeholder' => '+1 (520) 641-7021',
                ],
                'order' => [
                    'label'       => '訂單編號 *',
                    'placeholder' => '例如 1532，請見訂購確認信',
                ],
                'device' => [
                    'label'       => '使用的機型',
                    'placeholder' => '選擇裝置',
                ],
                'issue' => [
                    'label'       => '問題類型＊',
                    'placeholder' => '選擇目前的狀況',
                ],
                'message' => [
                    'label'       => '需要協助的內容＊',
                    'placeholder' => '請描述遇到的問題、顯示的訊息或希望我們協助的步驟…',
                ],
            ],
            'device_options' => [
                '15p'   => 'SVICLOUD 15P',
                '10p'   => '小雲電視盒 10P+',
                '10s'   => '小雲電視盒 10S',
                'other' => '其他／不確定',
            ],
            'issue_options' => [
                'setup'     => '安裝與啟用',
                'streaming' => '播放或緩衝問題',
                'billing'   => '訂單或付款',
                'apps'      => 'App／帳號／遙控器',
                'other'     => '其他問題',
            ],
            'submit' => '送出訊息',
        ],
        'success' => [
            'title' => '訊息已送出',
            'body'  => '感謝您！禮賓客服將於一個工作天內，從 support@svicloudtvbox.us 寄出回覆。如果沒有收到，請檢查垃圾郵件或促銷匣。',
        ],
        'error'   => '訊息寄送失敗，請稍後再試或直接來信 support@svicloudtvbox.us。',
        'order_error' => '查不到此訂單編號。我們的訂單編號為四位數字（例如 1532），請確認訂購確認信。若您是在其他商店購買，請聯絡該賣家：我們只能查詢在我們商店成立的訂單。',
        'help' => [
            'contact' => [
                'title' => '想立即與真人聯絡？',
                'copy'  => '透過電話、簡訊或 Email 與我們的雙語客服即時聯繫。',
                'cta'   => '前往聯絡客服頁面',
            ],
            'install' => [
                'title' => 'App 安裝教學',
                'copy'  => '退貨前，可先依步驟完成 App 安裝或更新。',
                'cta'   => '開啟 App 教學',
            ],
            'faq' => [
                'title' => '先查看常見問題',
                'copy'  => 'FAQ 蒐集安裝重點、遙控器配對與常見排解技巧，可先自行檢查。',
                'cta'   => '開啟 FAQ',
            ],
        ],
    ],

    'contact' => [
        'hero' => [
            'badge'        => '禮賓客服',
            'title'        => '聯繫小雲禮賓客服團隊',
            'subtitle'     => '中英文專員協助訂單、安裝、Wi-Fi 優化與 App 更新。真人客服最快一個工作天內回覆。',
            'primary_cta'  => '立即聯絡客服',
            'secondary_cta'=> '填寫支援表單',
        ],
        'hours' => [
            'title' => '禮賓客服時間',
            'copy'  => '真人客服：週一至週六 · 太平洋時間 09:00–18:00',
            'note'  => '非客服時段來信，將於下一個工作日上午回覆。',
        ],
        'channels' => [
            'title' => '聯絡方式',
            'items' => [
                'phone' => [
                    'label' => '電話',
                    'value' => '+1 (520) 641-7021',
                    'cta'   => '',
                ],
                'email' => [
                    'label' => 'Email',
                    'value' => 'support@svicloudtvbox.us',
                    'cta'   => '寄送 Email',
                ],
            ],
        ],
        'form' => [
            'title' => '需要更深入的協助？',
            'copy'  => '請提供訂單編號、使用的機型與遇到的問題，禮賓客服將於一個工作天內回覆。',
            'cta'   => '開啟客服表單',
        ],
        'faq' => [
            'title' => '快速自助',
            'copy'  => '想先自行查詢？常見問題整理了選購、安裝與疑難排解重點。',
            'cta'   => '前往 FAQ',
        ],
    ],
    'return_policy' => [
        'hero' => [
            'badge'    => '退換貨服務',
            'title'    => '退換貨與退款政策',
            'subtitle' => '我們希望您喜愛小雲電視盒。如需退換貨，請在交貨後 14 天內依照以下步驟申請。',
        ],
        'timeline' => [
            'title' => '退貨流程時間表',
            'items' => [
                'request'  => '請在交貨日起 14 天內提出退貨申請。',
                'approval' => '我們會確認申請資格並提供配送時程與承運商資訊。',
                'ship'     => '核准後請在 7 天內寄回商品。',
                'refund'   => '完成檢查後的 3-5 個工作天內退回款項。',
            ],
        ],
        'sections' => [
            'damage' => [
                'title' => '硬體保固與人為損壞',
                'items' => [
                    'coverage' => '我們的一年美國硬體保固涵蓋正常使用下的製造瑕疵。',
                    'eligibility' => '人為造成的損壞不在保固範圍內，恕不退款，亦不提供免費維修或更換，法律另有規定者除外。',
                    'assessment' => '我們會評估損壞申請後判定保固範圍，並說明判定結果及可提供的處理方式。',
                ],
            ],
            'eligibility' => [
                'title' => '申請前請先確認資格',
                'items' => [
                    'window'    => '退貨申請需在交貨日起 14 天內提出。',
                    'condition' => '商品需保持近乎全新並附上原包裝、遙控器與線材。',
                    'activation'=> '串流服務的啟用或續費一經啟動恕不退款。',
                    'proof'     => '若為瑕疵或損壞，請提供照片或影片以加速處理。',
                ],
            ],
            'start' => [
                'title' => '如何提出退貨申請',
                'steps' => [
                    'contact' => '請以訂單號碼聯絡客服並說明情況。',
                    'label'   => '我們會以電子郵件提供商品寄回指示。',
                    'pack'    => '請妥善包裝商品並附上我們提供的 RMA 表單。',
                ],
            ],
            'shipping' => [
                'title' => '運費與整新費用',
                'items' => [
                    'responsibility' => '退貨運費一律由客戶自行負擔。以 USPS Ground Advantage 寄回，依地區與季節不同，通常約 US$7–10。',
                    'restock'        => '已開封或已使用且非瑕疵商品的退貨，以及缺少配件的退貨，可能需支付最高商品價格 10% 的整新費。',
                    'tracking'       => '請保留運送追蹤編號，直到收到退款確認。',
                ],
            ],
            'refunds' => [
                'title' => '退款與換貨',
                'items' => [
                    'inspection' => '商品送達後我們會在兩個工作天內完成檢查。',
                    'method'     => '核准退款後將退回原支付方式；運費不予退還。',
                    'exchange'   => '若需要更換商品，請告知我們；退貨包裹被承運人掃描後即可安排寄出替換品。',
                ],
            ],
        ],
        'support' => [
            'title' => '需要退貨協助嗎？',
            'copy'  => '雙語客服團隊可在您寄回商品前協助排除故障、安排換貨或解答保固問題。',
            'hours' => '服務時間：週一至週六 · 太平洋時間 09:00-18:00',
            'cta'   => '聯絡客服',
        ],
    ],

    'shipping_policy' => [
        'hero' => [
            'badge'    => '運送資訊',
            'title'    => '運送政策',
            'subtitle' => '從內華達州倉庫快速可靠地送達您家門口。美國境內全面免運費。',
        ],
        'sections' => [
            'processing' => [
                'title' => '訂單處理',
                'items' => [
                    'cutoff'   => '週一至週五太平洋時間下午 2:00 前下單，當日即可處理出貨。',
                    'dispatch' => '大多數訂單在付款確認後 24-48 小時內出貨。',
                    'tracking' => '出貨後您將收到包含追蹤號碼的確認郵件。',
                ],
            ],
            'domestic' => [
                'title' => '美國境內運送',
                'items' => [
                    'standard' => '標準運送依地區不同，通常 2-5 個工作天送達。',
                    'carriers' => '依包裹大小與目的地，我們使用 USPS、UPS 或 FedEx 配送。',
                    'free'     => '美國境內所有訂單皆享免運費，無最低消費限制。',
                ],
            ],
            'canada' => [
                'title' => '加拿大運送',
                'items' => [
                    'timeframe' => '加拿大訂單通常 5-7 個工作天送達，含海關處理時間。',
                    'customs'   => '包裹會附上正確的海關申報以順利通關。',
                    'duties'    => '進口關稅、稅金與海關費用由收件人負擔，不含在商品價格內。',
                ],
            ],
            'issues' => [
                'title' => '運送問題',
                'items' => [
                    'delays'  => '旺季或惡劣天氣可能造成運送延遲。請追蹤包裹以取得最新狀態。',
                    'damaged' => '若包裹送達時有損壞，請在 48 小時內聯繫客服並附上損壞照片。',
                    'lost'    => '若包裹顯示「已送達」但未收到，請在 7 天內聯繫我們。我們會與承運商協調處理。',
                ],
            ],
        ],
        'support' => [
            'title' => '對運送有疑問？',
            'copy'  => '雙語客服團隊隨時為您追蹤訂單或解決任何運送問題。',
            'cta'   => '聯絡客服',
        ],
    ],

    'privacy_policy' => [
        'hero' => [
            'badge'     => '重視您的隱私',
            'title'     => '隱私權政策',
            'subtitle'  => '我們尊重您的隱私，致力保護您的個人資訊。',
            'effective' => '生效日期：2025 年 1 月 1 日',
        ],
        'sections' => [
            'collect' => [
                'title' => '我們收集的資訊',
                'items' => [
                    'personal' => '<strong>個人資訊：</strong>您下單或聯繫我們時提供的姓名、電子郵件、電話號碼與送貨地址。',
                    'payment'  => '<strong>付款資訊：</strong>信用卡資料透過我們的支付服務商安全處理，不會儲存在我們的伺服器上。',
                    'device'   => '<strong>裝置資訊：</strong>您瀏覽本網站時的瀏覽器類型、IP 位址與裝置識別碼。',
                    'usage'    => '<strong>使用資料：</strong>瀏覽頁面、停留時間與互動資訊，用以改善您的體驗。',
                ],
            ],
            'use' => [
                'title' => '我們如何使用您的資訊',
                'items' => [
                    'orders'      => '處理並完成您的訂單，包括運送與到貨通知。',
                    'support'     => '提供客戶支援並回覆您的詢問。',
                    'improve'     => '根據您的回饋與使用模式改善我們的網站、產品與服務。',
                    'communicate' => '發送訂單確認、運送更新，以及偶爾的促銷優惠（您可隨時取消訂閱）。',
                ],
            ],
            'sharing' => [
                'title' => '資訊分享',
                'items' => [
                    'processors' => '<strong>支付處理商：</strong>我們與符合 PCI 規範的安全支付處理商分享付款資訊以完成交易。',
                    'shipping'   => '<strong>物流承運商：</strong>我們與承運商（USPS、UPS、FedEx）分享您的姓名與地址以配送訂單。',
                    'legal'      => '<strong>法律要求：</strong>當法律要求或為保護我們的權益與安全時，我們可能揭露資訊。',
                    'nosell'     => '<strong>我們不會出售您的個人資訊</strong>給第三方作為行銷用途。',
                ],
            ],
            'cookies' => [
                'title' => 'Cookie 與追蹤',
                'items' => [
                    'essential' => '<strong>必要 Cookie：</strong>網站功能、購物車與結帳流程所必需。',
                    'analytics' => '<strong>分析 Cookie：</strong>幫助我們了解訪客如何使用網站以改善效能。',
                    'control'   => '您可透過瀏覽器設定控制 Cookie。停用 Cookie 可能影響網站功能。',
                ],
            ],
            'security' => [
                'title' => '資料安全',
                'items' => [
                    'ssl'    => '所有傳輸至本網站的資料均使用 SSL/TLS 技術加密。',
                    'pci'    => '付款處理由符合 PCI-DSS 規範的服務商處理。',
                    'access' => '個人資訊的存取僅限於授權人員。',
                ],
            ],
            'rights' => [
                'title' => '您的權利',
                'items' => [
                    'access'  => '<strong>存取：</strong>要求取得我們持有的您的個人資訊副本。',
                    'correct' => '<strong>更正：</strong>要求更正不正確或不完整的資訊。',
                    'delete'  => '<strong>刪除：</strong>要求刪除您的個人資訊，但須遵守法定保留要求。',
                    'optout'  => '<strong>退出：</strong>隨時使用郵件中的連結取消訂閱行銷郵件。',
                ],
            ],
        ],
        'support' => [
            'title' => '有隱私相關問題？',
            'copy'  => '如對本政策有疑問或希望行使您的隱私權，請聯繫我們的團隊。',
            'cta'   => '聯絡我們',
        ],
    ],

    'legal_disclaimer' => [
        'hero' => [
            'badge'    => '法律聲明',
            'title'    => '合規與法律聲明',
            'subtitle' => 'SVICLOUDTVBOX.US 僅販售原廠硬體。安裝任何軟體或內容前，請先閱讀以下聲明並確保遵守所在地法律。',
        ],
        'sections' => [
            'hardware' => [
                'title' => '僅販售原廠硬體',
                'copy'  => '我們提供封膜的 SVICLOUD 主機、原裝配件與禮賓服務，不會預載、側載或宣傳任何串流軟體與媒體來源。',
                'items' => [
                    'line1' => '配送前僅保留原廠啟用精靈與系統韌體。',
                    'line2' => '不會預先安裝第三方串流 App、播放清單或多媒體檔案。',
                    'line3' => '完成安裝後，客戶自行決定要新增哪些軟體與服務。',
                ],
            ],
            'responsibilities' => [
                'title' => '使用者責任',
                'copy'  => '請僅安裝您擁有合法授權的應用程式或串流服務。',
                'items' => [
                    'line1' => '確認每項服務均授權您在所在國家／地區收看。',
                    'line2' => '遵守所有著作權、通訊與進出口等相關法規。',
                    'line3' => '保存訂閱收據、授權聲明與客服往來，以備未來查驗。',
                ],
            ],
            'prohibited' => [
                'title' => '禁止的使用方式',
                'copy'  => '請勿透過小雲電視盒進行未授權的串流、重播或任何違法行為。',
                'items' => [
                    'line1' => '不要從來路不明的連結、破解平台或盜版論壇下載軟體。',
                    'line2' => '未經授權不得轉播、重製或販售任何受保護的內容。',
                    'line3' => '不得竄改序號、韌體安全機制或 DRM 系統。',
                ],
            ],
            'support' => [
                'title' => '支援範圍限制',
                'copy'  => '禮賓客服僅提供硬體安裝、網路設定與一般排解建議，無法協助安裝、設定或恢復任何未授權的服務。',
                'items' => [
                    'line1' => '涉及非官方安裝程式、代碼或播放清單的需求將婉拒處理。',
                    'line2' => '合法服務的帳號與播放問題，請直接聯繫該服務的客服。',
                    'line3' => '若判定有違規風險，我們得拒絕後續支援或訂單。',
                ],
            ],
            'updates' => [
                'title' => '政策可能調整',
                'copy'  => '關於串流設備的監管規範不斷更新，我們可能隨時修訂本聲明以符合法律要求，恕不另行通知。',
                'items' => [
                    'line1' => '建議定期回訪本頁面，掌握最新合規說明。',
                    'line2' => '若發出更新通知，繼續使用我們的產品即代表您同意最新條款。',
                ],
            ],
        ],
        'contact' => [
            'title' => '需要合規協助嗎？',
            'copy'  => '禮賓客服可提供硬體安裝建議與合法來源參考，但無法提供法律意見。歡迎與我們聯繫取得更多資訊。',
            'cta'   => '聯絡禮賓客服',
        ],
    ],
    'cart_page' => [
        'save_failed' => '尚未確認數量更新成功。請更新購物車後再試一次。',
        'save_before_checkout' => '數量已變更。快速付款前請先更新購物車；前往結帳時會先儲存您的變更。',
        'title'             => '購物車',
        'continue_shopping' => '繼續選購',
        'empty'             => '您的購物車目前是空的。',
        'empty_cta'         => '前往選購商品',
        'table'             => [
            'thumbnail' => '圖片',
            'product'   => '商品',
            'price'     => '單價',
            'quantity'  => '數量',
            'total'     => '小計',
        ],
        'meta'              => [
            'authorized' => '美國授權經銷商',
            'shipping'   => '配送時程依承運商為準',
            'warranty'   => '一年美國保固',
        ],
        'remove'            => '移除商品',
        'remove_aria'       => '從購物車移除 %s',
        'quantity'          => [
            'decrease' => '減少數量',
            'increase' => '增加數量',
        ],
        'update'            => '更新購物車',
        'coupon'            => [
            'label'       => '優惠代碼',
            'placeholder' => '輸入優惠代碼',
            'apply'       => '套用',
            'hint'        => '優惠代碼需區分大小寫，留白也能繼續結帳。',
        ],
        'summary'           => [
            'title' => '訂單摘要',
            'intro'        => '美國內華達州倉庫標準配送，提供雙語禮賓服務。',
            'empty'        => '加入商品後，這裡會顯示配送方式、保固與結帳金額。',
            'reassurance'  => '支援 PayPal、Visa、Mastercard 與 American Express 安全結帳。',
        ],
        'benefits'          => [
            'shipping' => [
                'title' => '標準配送',
                'copy'  => '每個工作天由內華達州倉庫寄出，配送時程依承運商為準。',
            ],
            'warranty' => [
                'title' => '美國保固',
                'copy'  => '所有小雲電視盒皆享有一年美國保固。',
            ],
            'concierge' => [
                'title' => '雙語禮賓',
                'copy'  => '中英文專員協助安裝、更新與排解問題。',
            ],
        ],
    ],
    'checkout_page' => [
        'badge'    => '安全結帳',
        'title'    => '完成您的小雲電視盒訂單',
        'subtitle' => '內華達州倉庫 配送時程依承運商為準，附英文與中文禮賓服務。',
        'summary'  => [
            'title'         => '訂單摘要',
            'intro'         => '下單前請確認商品、金額與付款方式。',
            'reassurance'   => 'PayPal、Visa、Mastercard、American Express SSL 加密安全付款。',
            'order_heading' => '檢視訂單',
        ],
        'benefits' => [
            'shipping'  => '配送時程依承運商為準美國配送',
            'warranty'  => '一年美國保固',
            'concierge' => '英文與中文禮賓支援',
        ],
        'assurance' => [
            'title' => '需要協助嗎？',
            'copy'  => '客服會寄送物流資訊、安裝指南與中英雙語即時支援。',
        ],
        'payment' => [
            'title' => '付款與確認',
            'intro' => '選擇已儲存的信用卡或新增付款方式，然後提交訂單完成安全結帳。',
            'cards_label' => '支援的信用卡：Visa、Mastercard、American Express、Discover。',
            'unavailable_action' => '目前無可用付款方式',
        ],
        'coupon' => [
            'toggle_lead' => '有折扣碼嗎？',
            'toggle_cta'  => '點此輸入',
            'toggle_aria' => '輸入折扣碼',
            'intro'       => '輸入折扣碼即可於結帳前套用優惠。',
            'label'       => '折扣碼',
            'placeholder' => '輸入折扣碼',
            'apply'       => '套用',
            'hint'        => '折扣碼需區分大小寫，沒有折扣碼也能完成結帳。',
            'applied_label' => '已套用折扣碼',
            'remove'        => '移除',
        ],
    ],

    'order_tracking' => [
        'badge'              => '訂單查詢',
        'title'              => '追蹤您的訂單',
        'subtitle'           => '請輸入購物車上的訂單編號與結帳時使用的電子信箱。',
        'order_id_label'     => '訂單編號',
        'order_id_placeholder' => '例如 1234 或 WC-1234',
        'email_label'        => '結帳電子信箱',
        'email_placeholder'  => '結帳時填寫的信箱',
        'submit'             => '查詢訂單',
        'submit_value'       => '查詢訂單',
        'help_text'          => '需要即時協助或更新貨運資訊嗎？',
        'help_link'          => '聯繫禮賓客服',
        'support_hours'      => '服務時間：太平洋時間 09:00-18:00（週一至週六）',
        'summary' => [
            'order_label'    => '訂單資訊',
            'shipping_label' => '物流狀態',
            'shipping_note'  => '追蹤更新後我們會立即以 email 通知您。',
            'details_heading' => '訂單明細',
            'details_note'    => '以下列出配送商品、金額與帳單資訊供您確認。',
            'placed'         => '建立日期：{{order_date}}',
            'total'          => '金額 {{order_total}} · {{payment_method}}',
        ],
        'status_heading'     => '訂單狀態',
        'status'             => '訂單 {{order_number}} 建立於 {{order_date}}，目前狀態為 {{order_status}}。',
        'customer_label'     => '顧客：',
        'updates_heading'    => '最新進度',
        'no_updates'         => '目前沒有最新進度，一有更新將以 email 通知您。',
      ],

    'order_thankyou' => [
        'title'       => '感謝您的訂購 — 已完成確認',
        'email_intro' => '我們已將收據與訂單更新寄送至 {{name}}{{dot}}{{email}}',
        'summary' => [
            'order_label'     => '訂單資訊',
            'next_label'      => '後續步驟',
            'placed_on'       => '建立日期：{{order_date}}',
            'total'           => '金額 {{order_total}}{{dot}}{{payment_method}}',
            'tracking_note'   => '商品配送後，我們會立即寄送物流追蹤資訊。',
            'details_heading' => '訂單明細',
            'details_note'    => '以下列出配送商品、金額與帳單資訊供您確認。',
        ],
        'cta' => [
            'track'    => '查詢訂單',
            'continue' => '繼續選購',
        ],
        'review' => [
            'badge' => 'Google 評價邀請',
            'copy'  => '若您的訂單符合 Google Customer Reviews 條件，商品送達後 Google 可能會寄出一份簡短問卷。這些真實評價有助於強化我們在 Google 上的商家信任度。',
        ],
        'next' => [
            'badge' => '下單後建議',
            'title' => '先收藏安裝指南，也把支援與比較頁留好',
            'copy'  => '多數客人在下單後會先做三件事：收藏安裝指南、把比較頁分享給家人，以及保留禮賓客服連結。',
            'cards' => [
                'setup' => [
                    'title' => '先打開安裝指南',
                    'copy'  => '現在先收藏中英雙語快速安裝教學，收到機器後會更容易上手。',
                    'cta'   => '查看安裝指南',
                ],
                'share' => [
                    'title' => '之後可能還需要第二台？',
                    'copy'  => '把比較頁分享給家人，之後要在 10P+ 與 10S 間做選擇會更輕鬆。',
                    'cta'   => '打開比較頁',
                ],
                'support' => [
                    'title' => '保留禮賓客服連結',
                    'copy'  => '若對出貨、安裝或配件有問題，英文與中文客服都能協助你。',
                    'cta'   => '聯絡禮賓客服',
                ],
                'product_review' => [
                    'title' => '收到後為產品留下評價',
                    'copy'  => '收到並實際使用後，歡迎留下已購買產品評價，幫助之後的買家參考。',
                    'cta'   => '評價產品',
                ],
                'review' => [
                    'title' => '分享您的 Google 評價',
                    'copy'  => '若整體體驗順利，您的公開 Google 評價能幫助其他美國家庭安心選購。',
                    'cta'   => '留下 Google 評價',
                ],
            ],
        ],
        'failed' => [
            'title'      => '訂單失敗',
            'copy'       => '銀行或金流拒絕了此次交易，請重新嘗試付款。',
            'pay_now'    => '立即付款',
            'my_account' => '我的帳號',
        ],
    ],

    'faq' => [
        'hero' => [
            'badge'        => '客服中心',
            'title'        => '小雲（SviCloud）電視盒常見問題',
            'subtitle'     => '快速了解選購、安裝與使用小雲電視盒的常見問題與解答。',
            'cta_primary'  => '查看安裝指南',
            'cta_secondary'=> '比較 10P+ 與 10S',
        ],
        'sections' => [
            'device_models' => [
                'title' => '裝置與型號',
                'items' => [
                    'model_choice' => [
                        'question' => '要買哪一款小雲電視盒？',
                        'answer'   => '若需要語音搜尋或卡拉 OK，建議選擇 SviCloud 10P+。SviCloud 10S 擁有相同串流內容，但沒有 Karaoke KTV 與麥克風遙控。決定後可先閱讀 <a href="{{setup_guide_url}}">安裝教學</a>，並在 <a href="{{compare_url}}">10P+ 與 10S 比較頁</a>確認規格差異。',
                    ],
                    'international_use' => [
                        'question' => '小雲電視盒在海外可以用嗎？',
                        'answer'   => '可以。只要有穩定的寬頻或 Wi-Fi 網路，就能在世界各地使用。',
                    ],
                    'box_contents' => [
                        'question' => '盒內附帶哪些配件？',
                        'answer'   => '標準配件包含主機、語音遙控器、HDMI 線、電源變壓器與快速入門說明。',
                    ],
                ],
            ],
            'setup_activation' => [
                'title' => '安裝與啟動',
                'items' => [
                    'power_on' => [
                        'question' => '如何啟動小雲電視盒？',
                        'answer'   => '接上 HDMI 與電源後，裝置會自動開機，前方指示燈亮起即可確認。想看操作畫面可參考 <a href="{{setup_guide_url}}">安裝圖解教學</a>。',
                    ],
                    'change_language' => [
                        'question' => '如何切換系統語言？',
                        'answer'   => '首次開機時，用遙控器選擇語言並按 <code>OK</code>、<code>Next</code>。日後可在系統設定中隨時調整。',
                    ],
                    'remote_pairing' => [
                        'question' => '遙控器沒有反應怎麼辦？',
                        'answer'   => '換上新電池後，同時按住 <code>VOL-</code> 與 <code>VOL+</code> 重新配對，配對時請靠近機身。多數遙控問題都能透過此動作解決。',
                    ],
                ],
            ],
            'apps_content' => [
                'title' => 'App 與內容',
                'items' => [
                    'preinstalled' => [
                        'question' => '小雲專屬 App 會預先安裝嗎？',
                        'answer'   => '不會。系統僅提供基礎介面，請透過官方商店或服務網站安裝您已取得授權的串流平台。',
                    ],
                    'third_party' => [
                        'question' => '可以安裝 Netflix 或其他第三方 App 嗎？',
                        'answer'   => '可以。小雲採用 Android 系統，可安裝相容的串流服務。請務必確認來源可信且使用方式符合內容提供者的授權條款。',
                    ],
                    'family_content' => [
                        'question' => '有適合小朋友的內容嗎？',
                        'answer'   => '請選擇擁有家長監護與合法授權聲明的兒童服務，確保內容適齡且來源安全。',
                    ],
                    'adult_content' => [
                        'question' => '有成人內容嗎？',
                        'answer'   => '裝置本身不包含成人內容。您新增的服務需符合法規並完成年齡驗證，請務必遵守所在地法律。',
                    ],
                ],
            ],
            'features_limitations' => [
                'title' => '功能與限制',
                'items' => [
                    'karaoke_support' => [
                        'question' => '所有小雲機種都支援卡拉 OK 嗎？',
                        'answer'   => '僅 SviCloud 10P+ 支援 Karaoke KTV。若卡拉 OK 是必備功能，請選擇 10P+。',
                    ],
                    'voice_control' => [
                        'question' => '語音操作怎麼用？',
                        'answer'   => '先按 <code>VOL-</code> + <code>VOL+</code> 配對遙控器，再按麥克風鍵說出影片名稱。SviCloud 10S 不支援語音功能。',
                    ],
                    'subtitle_speed' => [
                        'question' => '字幕速度可以調整嗎？',
                        'answer'   => '可以，在播放設定中可調整字幕速度與語言。',
                    ],
                ],
            ],
            'troubleshooting_support' => [
                'title' => '疑難排解與客服',
                'items' => [
                    'buffering' => [
                        'question' => '畫面模糊或不斷緩衝怎麼辦？',
                        'answer'   => '請重啟路由器、將盒子靠近 Wi-Fi，或改用網路線。如果家中裝置很多，可以升級網速。<a href="{{setup_guide_url}}">安裝指南</a>也整理了更多疑難排解步驟。',
                    ],
                    'orz_installer' => [
                        'question' => '串流 App 或安裝程式打不開怎麼辦？',
                        'answer'   => '請先確認該服務為合法來源，再檢查網路是否連線，必要時直接聯絡該服務的客服。我們無法協助非官方下載連結。',
                    ],
                    'contact_support' => [
                        'question' => '如何聯繫客服？',
                        'answer'   => '可透過 <a href="{{support_url}}">svicloudtvbox.us 客服聯絡頁</a>，或使用訂單確認信中的 email 與我們聯繫。我們提供英文與繁體中文客服支援。',
                    ],
                ],
            ],
        ],
    ],

    'header' => [
        'nav' => [
            'home'     => '首頁',
            'compare'  => '比較機型',
            'compare_evpad'  => '小雲電視盒 10P+ vs EVPAD 10 Pro',
            'compare_ubox12' => '小雲電視盒 10P+ vs 安博電視盒 12 代',
            'blog'     => '部落格',
            'shop'     => '選購',
            'faq'      => '常見問題',
            'fifteen_p' => '小雲 15P 電視盒',
            'ten_p'    => '小雲電視盒 10P+ 旗艦款',
            'ten_s'    => '小雲電視盒 10S 輕巧款',
            'concierge'=> '禮賓客服',
            'legal'    => '法律聲明',
            'guides'   => '使用指南',
            'about'    => '關於我們',
            'return_policy' => '退換貨政策',
            'order_tracking' => '訂單查詢',
            'account'  => '會員中心',
            'my-account' => '會員中心',
            'submenu_expand'   => '展開次選單',
            'submenu_collapse' => '收合次選單',
            'skip_content'      => '跳至主要內容',
            'mobile_navigation' => '行動版導覽',
            'open_navigation'   => '開啟導覽',
            'close_navigation'  => '關閉導覽',
        ],
    ],


    'footer' => [
        'tagline'   => '美國授權經銷 · 雙語客服與本地保固',
        'summary'   => '提供中英雙語客服與一年原廠保固，暢看中美熱門節目。',
        'badges'    => [
            'ships'     => '美國本地支援',
            'warranty'  => '一年美國保固',
            'concierge' => '英文與中文客服支援',
        ],
        'benefits'  => [
            'shipping'  => [
                'label'       => '標準配送與追蹤',
                'description' => '提供標準配送並附追蹤碼，實際時程依承運商為準。',
            ],
            'dealer'    => [
                'label'       => '官方授權經銷商',
                'description' => '提供原廠保固與在地服務，安心選購。',
            ],
            'concierge' => [
                'label'       => '中英雙語客服',
                'description' => '提供英文與中文真人客服，協助安裝、觀影與疑難排解。',
            ],
        ],
        'copyright' => '© {{year}} SVICLOUDTVBOX.US · 保留一切權利',
    ],
    'frontpage' => [
        'hero' => [
            'badge'   => '美國授權經銷 · 內華達',
            'title'   => '小雲盒子美國授權經銷商。',
            'title_lead' => '小雲盒子美國授權經銷商',
            'title_separator' => '。',
            'title_tail' => '',
            'copy'    => 'SVICLOUDTVBOX.US 由 168 Media Group LLC 經營，提供原廠授權證明、內華達出貨與中英雙語協助。小雲 15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}），搭載 Android 14、Amlogic S905Y5、4 GB DDR3、64 GB eMMC、Wi-Fi 6、藍牙 5.4 與 4K HDR。',
            'launch'  => [
                'badge' => '新品',
                'text'  => '小雲 15P 現貨供應中',
            ],
            'showcase' => [
                'kicker'  => '小雲 15P 電視盒',
                'release' => '現貨供應',
                'title'   => 'Android 14、Wi-Fi 6、4K HDR。',
                'copy'    => '全新小雲 15P 搭載 Amlogic S905Y5、4 GB DDR3、64 GB eMMC、藍牙 5.4 與 AV1 解碼。',
                'image_alt' => '小雲 15P 電視盒正面',
                'points'  => [
                    'usa'     => 'Android 14',
                    'fees'    => 'Wi-Fi 6 + 藍牙 5.4',
                    'support' => '4K HDR + AV1 解碼',
                ],
                'cta'     => '購買 15P',
                'compare' => '比較全系列',
            ],
            'bullets' => [
                'shipping' => 'Amlogic S905Y5 四核心處理器',
                'warranty' => '4 GB DDR3 + 64 GB eMMC',
                'fees'     => '雙頻 Wi-Fi 6 + 藍牙 5.4',
            ],
            'cta' => [
                'primary'   => '購買 15P',
                'tenp'      => '選購 10P+',
                'bundles'   => '查看優惠組合',
                'compare'   => '查看定價',
                'secondary' => '查看定價',
            ],
            'store_rating' => [
                'label' => 'Google 商店評分',
                'note'  => 'Google 驗證商店回饋',
                'aria'  => 'SVICLOUDTVBOX.US 的 Google 商店評分 5.0 滿分 5 分',
            ],
            'card' => [
                'badge'     => '直播',
                'headline'  => '小雲電視盒 10P+ 硬體一覽',
                'timestamp' => '美國最新批次 · 2026',
                'stat'      => '4GB 記憶體 · 64GB 儲存',
                'specs'     => [
                    'processor'    => [
                        'benefit' => '4K 直播體育不卡頓',
                        'label'   => '處理器',
                        'value'   => 'Amlogic S928X · 八核心',
                    ],
                    'connectivity' => [
                        'benefit' => '家中網路再多裝置也穩定串流',
                        'label'   => '連線能力',
                        'value'   => 'Wi-Fi 6 雙頻 + Gigabit 有線網路',
                    ],
                    'video'        => [
                        'benefit' => '任何 4K 電視都有電影院級畫質',
                        'label'   => '高畫質解碼',
                        'value'   => 'AV1 解碼 · 4K HDR',
                    ],
                    'extras'       => [
                        'benefit' => '支援中英雙語語音遙控',
                        'label'   => '遙控與配件',
                        'value'   => '藍牙語音遙控 · USB 3.0 擴充',
                    ],
                ],
                'footer' => [
                    'shipping' => '美國配送 · 配送時程依承運商為準寄送',
                    'support'  => '一年美國保固 · 專人安裝服務',
                ],
            ],
        ],
        'sticky_buy' => [
            'label' => '小雲電視盒 15P',
            'cta'   => '選購 15P',
        ],
        'inbox' => [
            'title' => '包裝盒內容物',
            'items' => [
                'box'      => '小雲電視盒主機',
                'power'    => '美規電源變壓器',
                'hdmi'     => 'HDMI 線',
                'remote'   => '藍牙 AI 語音遙控器',
                'guide'    => '快速入門指南（中文／English）',
            ],
        ],
        'traffic' => [
            'badge' => '2026 美國華人/亞洲家庭的 10P+',
            'title' => '免去水貨煩惱。中文或英文禮賓代客設定，內華達 48 小時出貨。',
            'lead'  => '專為 2026 在美華人/亞洲家庭：內華達倉 48 小時出貨，中文/English 禮賓代客設定，硬體能跑 4K 體育、追劇、卡拉 OK 與兒童模式。',
            'bullets' => [
                'shipping'  => '48 小時美國出貨，附在地電源/HDMI 與追蹤編號',
                'concierge' => '雙語禮賓：遠端設定、Wi-Fi 調校、卡拉 OK 麥克風配對、Kids Mode 指南',
                'warranty'  => '1 年美國保固 + 14 天退換貨，禮賓全程協助',
            ],
            'links' => [
                'pdp'     => '選購 15P',
                'compare' => '比較 10P+ 與 10S',
                'faq'     => '查看常見問題',
                'contact' => '聯絡禮賓客服',
                'guide_2026' => '閱讀 2026 購買指南',
            ],
        ],
        'certification' => [
            'badge' => '原廠授權',
            'title' => 'SVI.STUDIO 官方授權證書',
            'lead' => 'SVI.STUDIO 正式授權 168 Media Group LLC（SVICLOUDTVBOX.US）作為 SVI.STUDIO 系列產品的區域批發及銷售經銷商。',
            'meta' => [
                'number' => [
                    'label' => '授權編號',
                    'value' => 'US20260924101610',
                ],
                'territory' => [
                    'label' => '授權區域',
                    'value' => 'America（美洲）',
                ],
                'term' => [
                    'label' => '有效期間',
                    'value' => '2026 年 9 月 24 日 - 2027 年 9 月 24 日',
                ],
            ],
            'footnote' => '此證書由 SVI.STUDIO 核發，內容與原件完全一致。',
            'cta' => '查看完整證書',
            'alt' => 'SVI.STUDIO 授權 168 Media Group LLC 的官方證書',
        ],
        'metrics' => [
            'shipping' => [
                'title' => '配送時程依承運商為準',
                'copy'  => '美國庫存快速配貨',
            ],
            'concierge' => [
                'title' => '專人安裝服務',
                'copy'  => '中英雙語開通協助',
            ],
            'security' => [
                'title' => '安全結帳',
                'copy'  => 'SSL 加密付款與保固保障',
            ],
            'dealer' => [
                'title' => '頂級評價經銷商',
                'copy'  => '自 2019 年起深受美國小雲電視盒用戶信賴',
            ],
        ],
        'feature_grid' => [
            'title'    => '為什麼小雲電視盒勝過一般串流盒',
            'subtitle' => '專為 2026 家庭串流需求打造：超高清 4K 體育、追劇馬拉松與卡拉 OK 夜晚都穩定順暢。',
            'cards'    => [
                'entertainment' => [
                    'title' => '全方位娛樂',
                    'copy'  => '涵蓋亞洲與北美的 4K 直播頻道，還有雙語隨選影片、卡拉 OK 與親子專區。',
                ],
                'hardware' => [
                    'title' => '新世代硬體',
                    'copy'  => '最新 Amlogic 晶片、AV1 解碼與 Wi-Fi 6，讓直播與點播在繁忙網路下仍穩定。',
                ],
                'support' => [
                    'title' => '在地專家支援',
                    'copy'  => '美國在地小雲電視盒專家協助安裝、更新與挑選喜愛頻道。',
                ],
            ],
        ],
        'experience' => [
            'badge'      => '真人客服，立即支援。',
            'title'      => '從安裝到觀影夜晚的全程禮賓服務',
            'lead'       => '我們替您設定、排除故障並更新設備，讓您專心享受內容。所有方案皆包含小雲電視盒中英雙語專屬客服。',
            'card_title' => '我們替您處理',
            'services'   => [
                'activation' => '設備設定與韌體檢查',
                'wifi'       => 'Wi-Fi 最佳化建議',
                'karaoke'    => '卡拉 OK 歌單與麥克風配對',
                'kids'       => '兒童安全帳號與觀看時間設定',
            ],
            'cta' => '聯絡專家',
        ],
        'blog' => [
            'badge'     => '最新部落格文章',
            'title'     => '最新教學、機型比較與禮賓提醒',
            'lead'      => '每週推出英文與中文內容，分享安裝步驟、硬體解析與合法收看資訊，掌握小雲最新消息。',
            'read_more' => '閱讀文章',
            'cta_label' => '瀏覽部落格',
        ],
        'faq' => [
            'badge' => '常見問題',
            'title' => '美加客戶最常詢問的重點',
            'lead'  => '結帳前先了解配送時程、美國保固與繁體禮賓服務，安心挑選最適合的機型。',
            'cta'   => '查看完整客服 FAQ',
            'groups' => [
                'orders' => [
                    'title' => '訂單與配送',
                    'items' => [
                        'fulfillment' => [
                            'question' => '美國／加拿大多久可以收到貨？',
                            'answer'   => '美西時間下午 2 點前成立的訂單，配送時程依承運商為準由內華達州倉庫以 USPS、UPS 或 FedEx 配送，寄出後會自動寄送追蹤碼。寄往加拿大通常 5–7 個工作天（含清關時間）。',
                        ],
                        'warranty' => [
                            'question' => '有美國保固與退換貨服務嗎？',
                            'answer'   => '在 SVICLOUDTVBOX.US 購買的裝置皆享一年美國原廠保固與 14 天內退換貨。提供訂單編號給禮賓客服，我們會先協助檢測並安排換貨或退款流程。',
                        ],
                        'payment' => [
                            'question' => '支援哪些付款方式？',
                            'answer'   => '接受所有主流信用卡與金融卡（Visa、Mastercard、Amex、Discover）、PayPal 及 Apple Pay，透過安全結帳頁面完成付款。不接受電匯或加密貨幣。',
                        ],
                        'invoice' => [
                            'question' => '可以索取發票或收據供商業使用嗎？',
                            'answer'   => '付款完成後系統會自動寄送 PDF 收據。若需要附有公司名稱與地址的正式發票，請提供訂單編號及公司資訊聯繫禮賓客服。',
                        ],
                    ],
                ],
                'setup' => [
                    'title' => '裝置與安裝',
                    'items' => [
                        'compatibility' => [
                            'question' => '我的電視與家中網路是否相容？',
                            'answer'   => '只要具備 HDMI 介面的電視即可使用，可透過 2.4G / 5G Wi-Fi 或盒子附的 Gigabit 有線網路連線。包裝內含語音遙控器、HDMI 線與美規變壓器。',
                        ],
                        'concierge' => [
                            'question' => '可以用繁體中文協助我完成安裝嗎？',
                            'answer'   => '可以，禮賓客服提供英文／繁體中文遠端指導，陪你完成介面設定、Kids Mode、安全權限、卡拉 OK 與 App 更新等問題。',
                        ],
                        'preloaded' => [
                            'question' => '盒子出廠預裝了哪些應用程式與頻道？',
                            'answer'   => '裝置搭載標準 Android TV 啟動器，並預裝兒童模式與卡拉 OK 等雙語工具。禮賓客服可協助引導你安全安裝所需的串流服務。',
                        ],
                        'vpn' => [
                            'question' => '使用小雲電視盒需要 VPN 嗎？',
                            'answer'   => '裝置本身無需 VPN 即可正常運作。是否需要 VPN 取決於你選擇使用的應用程式或服務，而非盒子本身。請遵守當地法規，使用合法授權的服務。',
                        ],
                    ],
                ],
                'models' => [
                    'title' => '機型與比較',
                    'items' => [
                        'vs_competitors' => [
                            'question' => '小雲電視盒與 EVPAD、UnblockTech 或 UBOX 有何不同？',
                            'answer'   => '小雲電視盒 10P+ 與 10S 是在美國倉儲、附一年美國硬體保固，並提供中英雙語禮賓客服的正版設備。相較之下，平行進口灰市產品通常不提供本地保固或安裝協助。',
                        ],
                        'after_warranty' => [
                            'question' => '一年保固到期後怎麼辦？',
                            'answer'   => '硬體本身不會過期，保固到期後仍可正常使用。往後若需要技術支援或設定協助，仍可透過禮賓客服預約付費服務。',
                        ],
                    ],
                ],
            ],
        ],
        'pricing' => [
            'title'    => '選擇適合您的小雲電視盒設備',
            'subtitle' => '挑選最適合家庭的硬體。無需綁約或額外訂閱，純正小雲電視盒設備由美國直送。',
            'stock_note'           => '現貨 — 48 小時內由內華達州出貨',
            'sr_sale_announcement' => '特價 %2$s，原價 %1$s',
            'savings_label'        => '省下 %1$s（%2$s%% OFF）',
            'cards'    => [
                '15p' => [
                    'badge'     => '現貨供應',
                    'title'     => '小雲 15P 電視盒',
                    'image_alt' => '小雲 15P Android 14 訂購圖',
                    'interval'  => '台',
                    'copy'      => '搭載 Android 14、Amlogic S905Y5、4 GB DDR3、64 GB eMMC、Wi-Fi 6、藍牙 5.4 與 4K HDR。',
                    'stock_note' => '現貨供應',
                    'features'  => [
                        'processor' => 'Amlogic S905Y5 + Android 14',
                        'no_fees' => '4 GB DDR3 + 64 GB eMMC',
                        'support' => 'Wi-Fi 6 + 藍牙 5.4 + AV1',
                    ],
                    'cta'      => '購買 15P',
                    'buy_cta'  => '購買 15P',
                ],
                '10p' => [
                    'badge'    => '最受歡迎',
                    'title'    => '小雲電視盒 10P+',
                    'image_alt'=> '小雲電視盒 10P+ 產品圖',
                    'interval' => '台',
                    'copy'     => 'Android 12、4GB 記憶體 / 64GB 儲存，內建兒童與卡拉 OK 應用。',
                    'features' => [
                        'hdr'    => 'Android 12 + 4K HDR + AV1 解碼',
                        'apps'   => '內含兒童與卡拉 OK 應用',
                        'wifi'   => 'AI 語音遙控 + 雙頻 Wi-Fi',
                    ],
                    'cta'       => '查看 10P+',
                    'buy_cta'   => '購買 10P+',
                    'cta_style' => 'primary',
                    'meta' => [
                        'shipping'  => '✔ 美國配送',
                        'warranty'  => '✔ 一年美國保固',
                        'concierge' => '✔ 中英雙語客服',
                    ],
                ],
                '10s' => [
                    'title'    => '小雲電視盒 10S',
                    'image_alt'=> '小雲電視盒 10S 產品圖',
                    'interval' => '台',
                    'copy'     => 'Android 12、2GB 記憶體 / 32GB 儲存，適合臥室或第二台電視。',
                    'features' => [
                        'hdr'    => 'Android 12 + 4K HDR + AV1 解碼',
                        'remote' => 'AI 語音遙控',
                        'bundle' => '附 HDMI 與電源配件',
                    ],
                    'cta'       => '查看 10S',
                    'buy_cta'   => '購買 10S',
                    'cta_style' => 'primary',
                    'meta' => [
                        'shipping' => '✔ 美國配送',
                        'warranty' => '✔ 一年美國保固',
                        'fees'     => '✔ 無設備月費',
                    ],
                ],
            ],
        ],
        'aria' => [
            'hero_visual'    => '小雲電視盒語音助理介面，含 Google Play、電影與 YouTube 應用',
            'traffic_actions'=> '小雲電視盒主要操作',
            'shop_now'       => '立即選購',
            'metrics'        => '小雲電視盒重點優勢',
        ],
        'schema' => [
            'item_list_name' => '北美可購買的小雲電視盒設備',
        ],
        'confidence' => [
            'badge' => '安心下單',
            'title' => '為什麼直接在 SVICLOUDTVBOX.US 下單',
            'subtitle' => '不靠假星等與模糊評價，只提供官方美國現貨、雙語協助，以及清楚的售後流程。',
            'cards' => [
                'official' => [
                    'title' => '美國官方授權通路',
                    'copy'  => '原廠授權的美國銷售網站，販售正版 SVICLOUD 硬體並提供保固支援。',
                ],
                'shipping' => [
                    'title' => '內華達在地出貨',
                    'copy'  => '美國現貨出貨附追蹤碼，盒內也備妥本地使用的電源與 HDMI 配件。',
                ],
                'concierge' => [
                    'title' => '中英雙語禮賓',
                    'copy'  => '可協助首次安裝、Wi-Fi 調校，以及開箱後的基本設定問題。',
                ],
                'warranty' => [
                    'title' => '保固與退換貨清楚',
                    'copy'  => '每台裝置皆含 1 年美國硬體保固與 14 天退換貨期間。',
                ],
            ],
            'timeline' => [
                'badge' => '下單之後',
                'aria_label' => '下單之後會發生什麼',
                'title' => '接下來會發生什麼',
                'lead'  => '流程很單純：安全結帳、內華達出貨、Email 追蹤，以及需要時可聯絡禮賓。',
                'steps' => [
                    'order' => [
                        'title' => '安全完成訂單',
                        'copy'  => '透過安全結帳頁使用主流信用卡、PayPal 與可用的快速付款方式完成付款。',
                    ],
                    'dispatch' => [
                        'title' => '由內華達州出貨',
                        'copy'  => '美國現貨在地包裝，通常 48 小時內寄出，並透過 Email 提供追蹤資訊。',
                    ],
                    'setup' => [
                        'title' => '開箱後可取得安裝協助',
                        'copy'  => '您可以先依照快速入門指南安裝，也可請禮賓用中文或英文協助設定。',
                    ],
                    'support' => [
                        'title' => '後續支援仍找得到人',
                        'copy'  => '若後續遇到硬體問題，保固與退換貨流程都維持清楚且在美國處理。',
                    ],
                ],
            ],
        ],
        'testimonials' => [
            'badge'    => '真實用戶',
            'title'    => '美國家庭怎麼說小雲電視盒',
            'subtitle' => '來自全美用戶的真實心得，因為熟悉的中文頻道而選擇小雲電視盒。',
            // TODO: 在啟用 SVIC_TESTIMONIALS_ENABLED 之前，請以真實顧客留言取代
            // 以下佔位文字（FTC 規定不可造假，可使用 email、FB 或 Google
            // 評論的真實留言）。
            'quotes' => [
                [
                    'quote'  => '[佔位文字] 這裡放真實顧客留言，1-3 句描述設定經驗、客服或頻道內容。',
                    'name'   => '名 L.',
                    'city'   => '城市, ST',
                    'source' => '已驗證買家',
                ],
                [
                    'quote'  => '[佔位文字] 第二則留言，建議聚焦雙語禮賓或快速出貨。',
                    'name'   => '名 L.',
                    'city'   => '城市, ST',
                    'source' => '已驗證買家',
                ],
                [
                    'quote'  => '[佔位文字] 第三則留言，建議來自華人家庭談中文客服或頻道體驗。',
                    'name'   => '名 L.',
                    'city'   => '城市, ST',
                    'source' => '已驗證買家',
                ],
            ],
        ],
        'concierge' => [
            'personalized_walkthrough' => '專屬頻道導覽與最愛設定',
            'remote_updates'           => '遠端推送韌體與應用程式更新',
            'community_access'         => '社群活動、卡拉 OK 歌單與體育賽事包',
        ],
        'inline_cta' => [
            'button'  => '選購 10P+',
            'trust'   => [
                'shipping' => '美國免運',
                'speed'    => '48 小時內出貨',
                'returns'  => '14 天退貨',
            ],
        ],
    ],
    'shop' => [
        'hero' => [
            'badge'     => '選購',
            'title'     => '小雲電視盒',
            'subtitle'  => '查看小雲 15P 已確認規格，或選購現有機型，享標準配送、一年保固與英文/中文客服。',
            'highlights' => [
                'shipping' => '美國倉庫 標準配送並提供追蹤碼，時程依承運商為準',
                'warranty' => '含一年美國保固',
                'support'  => '中英雙語專人客服',
                'fees'     => '無月費、無隱藏續費',
            ],
        ],
        'cards' => [
            'price_label'    => '一次購買',
            'price_note'     => '價格以美元計價 · 無月費',
            'best_for_label' => '適合族群',
            'rating_label'   => 'Google 平均評分',
            'rating_aria'    => 'SVICLOUDTVBOX.US 的 Google 商店平均評分',
            'rating_note'    => 'Google 驗證商店回饋',
            'product_rating_label' => '產品評分',
            'product_rating_count' => '%d 則產品評價',
            'product_rating_aria'  => '產品評分 {{rating}} 滿分 5 分，來自 {{count}} 則評價',
            'assurance'      => [
                'shipping' => '美國內華達州倉庫配送',
                'warranty' => '提供一年美國保固',
                'support'  => '附中英雙語遠端設定',
            ],
            '15p' => [
                'title'   => '小雲 15P 電視盒',
                'lead'    => '搭載 Android 14、Amlogic S905Y5、4 GB DDR3、64 GB eMMC、雙頻 Wi-Fi 6、藍牙 5.4 與 4K HDR。',
                'button'  => '購買 15P',
                'badge'   => '現貨供應',
                'best_for' => '家庭客廳、體育迷與手機 App 使用者',
                'price_label' => '特價',
                'price_tbc'   => '現貨供應',
                'price_note'  => '現貨供應',
                'delivery_banner_label' => '訂購配送',
                'delivery_banner_copy'  => '現貨供應。',
                'image_alt'   => '小雲 15P Android 14 訂購圖',
                'image_tbc'   => '小雲 15P 產品圖片',
                'features' => [
                    'hardware'     => 'Amlogic S905Y5 + Android 14',
                    'apps'         => '4 GB DDR3 + 64 GB eMMC',
                    'remote'       => 'Wi-Fi 6 + 藍牙 5.4 + AV1 解碼',
                    'mobile_apps'  => '支援下載手機 App',
                ],
                'assurance' => [
                    'shipping' => '現貨供應',
                    'warranty' => '特價 US{15p_price} · 原價 US{15p_regular}',
                    'support'  => '現貨供應',
                ],
            ],
            '10p' => [
                'title'   => '小雲電視盒 10P+',
                'lead'    => '旗艦硬體配上專屬家庭功能與最快速的運算效能。',
                'button'  => '查看 10P+',
                'badge'   => '熱銷旗艦',
                'best_for' => '家庭客廳・體育迷・K 歌派對',
                'features' => [
                    'ram_storage' => 'Android 12 + 4GB 記憶體 / 64GB 儲存與 AV1 解碼',
                    'apps'        => '內建兒童模式與卡拉 OK 應用',
                    'remote'      => '藍牙 AI 語音遙控 + Wi-Fi 6',
                ],
            ],
            '10s' => [
                'title'   => '小雲電視盒 10S',
                'lead'    => '提供 4K 影音播放的精省配置，適合重視性價比的家庭。',
                'button'  => '查看 10S',
                'badge'   => '超值推薦',
                'best_for' => '臥室・客房・入門影音',
                'features' => [
                    'ram_storage' => 'Android 12 + 2GB 記憶體 / 32GB 儲存，滿足日常播放',
                    'remote'      => '4K HDR + AV1 解碼，搭配語音遙控',
                    'ports'       => '含 HDMI、USB 3.0 與有線網路端口',
                ],
            ],
            'remote' => [
                'title'    => '10P+ 藍牙遙控器',
                'lead'     => '小雲 10P+ 官方替換或備用遙控器，由美國現貨寄送。',
                'button'   => '查看遙控器',
                'badge'    => '配件',
                'best_for' => '需要替換遙控器或多人共用的家庭',
                'features' => [
                    'bluetooth' => '藍牙 5.0 配對，最遠約 10 公尺',
                    'voice'     => '內建麥克風，支援語音搜尋',
                    'controls'  => '通用電視電源、音量與輸入控制',
                ],
            ],
        ],
    ],
    'products' => [
        'svicloud-10p-plus' => [
            'short_description' => 'Android 12 旗艦 4K 盒子，4GB 記憶體 / 64GB 儲存，內建兒童模式、卡拉 OK 與雙語禮賓支援。',
            'description' => '<p>小雲電視盒 10P+ 搭載 Android 12，是家庭客廳的旗艦機，結合語音操控、卡拉 OK 與最快的硬體效能。</p><ul><li>4GB 記憶體與 64GB 儲存、AV1 解碼，直播體育賽事與戲劇都能流暢 4K 播放。</li><li>內建兒童模式與卡拉 OK 應用，附英文 / 中文禮賓帶領完成設定。</li><li>標配 Wi-Fi 6、Gigabit 有線網路、藍牙語音遙控、USB 3.0 與擴充埠，滿足多種安裝情境。</li><li>支援 Dolby 環繞音效，可搭配相容的電視、Soundbar 與擴大機使用。</li><li>美國內華達州倉庫配送，14 天安心退換、一年美國保固與真人禮賓客服。</li></ul><p>盒內附 HDMI 線、電源供應器、語音遙控，支援雙無線麥克風卡拉 OK。</p>',
            'best_for' => [
                'badge' => '最適合',
                'title' => '客廳主機、卡拉 OK 聚會，以及想一次買到位的買家',
                'copy'  => '如果你想要最完整的客廳配置、旗艦效能，以及從第一天就能用上的家庭娛樂功能，10P+ 會是更穩妥的選擇。',
                'bullets' => [
                    'primary'   => '4GB 記憶體 / 64GB 儲存，較適合多 App、多工與更高效能需求',
                    'secondary' => '內建兒童模式、卡拉 OK 應用與語音遙控支援',
                    'tertiary'  => '特別適合愛看體育賽事、家庭共用客廳，以及不想之後再升級的家庭',
                ],
            ],
            'crosslink' => [
                'badge'  => '新機登場',
                'title'  => '小雲 15P 現貨供應中',
                'lead'   => '小雲 15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}）；現貨供應。',
                'cta'    => '購買小雲 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-10s' => [
            'short_description' => 'Android 12 高性價比 4K 串流盒，2GB 記憶體 / 32GB 儲存，適合臥室、客房、第二台電視與小坪數空間。',
            'description' => '<p>小雲電視盒 10S 搭載 Android 12，是主打高性價比的 4K 串流機型，適合想要 SVICLOUD 正版內容、但不需要旗艦級附加功能的家庭。</p><ul><li>2GB 記憶體與 32GB 儲存搭配 AV1 解碼，可順暢播放直播、戲劇與隨選內容。</li><li>體積輕巧，特別適合臥室、客房、宿舍、出租屋或第二台電視使用。</li><li>具備 HDMI、乙太網路與 USB 連接埠，可快速完成 Wi‑Fi 或有線安裝。</li><li>美國現貨配送，附一年保固、中英雙語客服與禮賓式開箱協助。</li></ul><p>如果你重視價格與基本影音需求，10S 是最划算的選擇。若你需要更強效能、卡拉 OK 與語音控制，則更適合 10P+。</p>',
            'best_for' => [
                'badge' => '最適合',
                'title' => '臥室、客房、第二台電視與重視預算的買家',
                'copy'  => '如果你想用更合理的預算獲得穩定的 4K SVICLOUD 體驗、美國現貨，以及雙語支援，10S 就很值得直接入手。',
                'bullets' => [
                    'primary'   => '以較低門檻進入 SVICLOUD 系列，同時保留核心 4K 播放與 AV1 解碼',
                    'secondary' => '很適合次要房間、客房、租屋處與較簡單的日常使用情境',
                    'tertiary'  => '只有在你需要卡拉 OK、兒童模式或系列中最高效能時，才需要升級到 10P+',
                ],
            ],
            'traffic' => [
                'badge' => '為在美華人/亞洲家庭打造的 10S',
                'title' => '適合臥室、客房與第二台電視的高性價比 SVICLOUD',
                'lead'  => '10S 適合想用較低預算取得穩定 SVICLOUD 影音體驗、同時享有美國現貨與雙語客服的買家。',
                'bullets' => [
                    'shipping'  => '48 小時美國出貨，附在地電源/HDMI 配件與追蹤編號',
                    'concierge' => '雙語禮賓協助安裝、Wi‑Fi 調校與應用程式開箱教學',
                    'warranty'  => '1 年美國保固 + 14 天退換貨，禮賓客服協助處理',
                ],
            ],
            'crosslink' => [
                'badge'  => '新機登場',
                'title'  => '購買小雲 15P',
                'lead'   => 'Android 14、Wi-Fi 6 與藍牙 5.4 小雲 15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}）。',
                'cta'    => '購買小雲 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-9p' => [
            'short_description' => '保留給現有使用者的舊款小雲 9P 頁面，方便查找支援資訊與比較後續機型。',
            'description' => '<p>小雲 9P 是上一代機型。本頁持續保留，不刪除也不隱藏，供現有使用者查找與比較。</p><ul><li>9P 若仍符合需求，無需急著更換。</li><li>15P 硬體規格已公布，可依實際差異比較。</li><li>15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}）；現貨供應。</li></ul>',
            'best_for' => [
                'badge' => '舊款機型',
                'title' => '正在評估下一台盒子的 9P 使用者',
                'copy'  => '如果 9P 仍正常使用，請繼續保留。可比較 15P 已確認的硬體與目前 US{15p_price} 特價後再決定。',
                'bullets' => [
                    'primary'   => '保留舊款頁面與搜尋排名',
                    'secondary' => '不催促更換正常運作的盒子',
                    'tertiary'  => '只依正式規格做升級比較',
                ],
            ],
            'crosslink' => [
                'badge'  => '現貨供應',
                'title'  => '考慮從 9P 升級？',
                'lead'   => '比較小雲 15P 已確認的規格，並以 US{15p_price} 訂購（原價 US{15p_regular}）。',
                'cta'    => '購買小雲 15P',
                'target' => 'svicloud-15p',
            ],
        ],
        'svicloud-15p' => [
            'title' => '小雲電視盒 15P',
            'meta' => [
                'title'       => '小雲電視盒 15P（2026 最新機型）美國現貨｜SVICLOUD 15P US{15p_price}',
                'description' => '2026 最新機型。小雲電視盒 15P / 小雲盒子 15P 美國現貨供應，SVICLOUD 15P 現售 US{15p_price}（原價 US{15p_regular}）。Android 14、Wi-Fi 6、藍牙 5.4，內華達出貨，中英客服。',
                'image_alt'   => '小雲盒子 15P 電視盒正面',
            ],
            'short_description' => '2026 最新機型，美國現貨供應，搭載 Android 14、Wi-Fi 6、藍牙 5.4，並支援下載手機 App。',
            'description' => '<p>全新小雲電視盒 15P（小雲盒子 15P / SVICLOUD 15P）現由美國供應，搭載 Android 14 與 Amlogic S905Y5 四核心 ARM Cortex-A55 處理器。</p><h2>小雲電視盒 15P 美國現貨：價格、出貨與保固</h2><ul><li>現售 US{15p_price}（原價 US{15p_regular}），商品頁顯示現貨供應。</li><li>由內華達州出貨，結帳後提供可追蹤物流資訊。</li><li>提供中英雙語客服，首次安裝、Wi-Fi 與遙控器設定皆可協助。</li><li>依全站政策享 1 年美國硬體保固與 14 天退換貨。</li></ul><h2>核心規格</h2><ul><li>4 GB DDR3 記憶體與 64 GB eMMC 儲存空間。</li><li>2.4/5 GHz 雙頻 Wi-Fi 6（2T2R）與藍牙 5.4。</li><li>HDR10+、HDR10 與 HLG 畫面處理。</li><li>支援 AV1、VP9、H.265/HEVC 與 H.264 硬體解碼；AV1、VP9、H.265/HEVC 最高支援 4K × 2K 60 fps。</li><li>HDMI 2.1、兩個 USB 2.0、RJ45 有線網路、光纖音訊與 Type-C 5V/2A 電源。</li></ul><h2>盒內配件</h2><p>禮盒、AC 變壓器、HDMI 線、藍牙語音飛鼠遙控器與使用手冊。</p>',
            'footer' => [
                'tagline' => '小雲盒子 15P 產品資訊',
                'summary' => '依供應商來源整理的小雲盒子 15P 硬體資料；特價 US{15p_price}（原價 US{15p_regular}），現貨供應。',
                'badges' => [
                    'coming_soon'   => '現貨供應',
                    'specifications'=> '硬體規格已公布',
                    'commerce'      => '特價 US{15p_price} · 原價 US{15p_regular}',
                ],
                'benefits' => [
                    'platform' => [
                        'label'       => '已確認平台',
                        'description' => 'Android 14、Amlogic S905Y5、4 GB DDR3 與 64 GB eMMC。',
                    ],
                    'connectivity' => [
                        'label'       => '已確認連線',
                        'description' => '雙頻 Wi-Fi 6、藍牙 5.4、RJ45、HDMI 2.1、光纖音訊與 Type-C 電源。',
                    ],
                    'availability' => [
                        'label'       => '訂購狀態',
                        'description' => '現以 US{15p_price} 現貨供應，原價 US{15p_regular}。'
                    ],
                ],
            ],
            'inbox' => [
                'items' => [
                    'box'    => '小雲 15P 電視盒',
                    'power'  => 'AC 變壓器（插頭版本未指定）',
                    'hdmi'   => 'HDMI 線',
                    'remote' => '藍牙語音飛鼠遙控器',
                    'manual' => '使用手冊',
                ],
            ],
            'prelaunch' => [
                'subtitle' => '2026 最新機型小雲電視盒 15P 美國現貨供應，搭載 Android 14、Amlogic S905Y5、Wi-Fi 6、藍牙 5.4 與 4K HDR。',
                'detail'   => '特價 US{15p_price} · 原價 US{15p_regular} · 內華達州出貨 · 中英客服',
                'image_placeholder' => '小雲 15P 電視盒正面',
                'badges' => [
                    'specs'        => 'Android 14',
                    'availability' => '美國現貨',
                    'policy'       => '4 GB + 64 GB',
                ],
                'highlights' => [
                    'specs'        => 'Amlogic S905Y5 四核心 ARM Cortex-A55 處理器',
                    'availability' => '雙頻 Wi-Fi 6（2T2R）+ 藍牙 5.4',
                    'policy'       => 'HDR10+/HDR10/HLG + AV1 硬體解碼',
                ],
                'reassurance' => [
                    'badge' => '美國現貨與正版支援',
                    'title' => '小雲電視盒 15P 美國購買更安心',
                    'copy'  => '下單前可查看已確認硬體、盒內配件與美國出貨支援；特價 US{15p_price}，現貨供應。',
                    'bullets' => [
                        'shipping'  => '內華達州現貨出貨，提供可追蹤物流資訊',
                        'warranty'  => '1 年美國硬體保固 + 14 天退換貨',
                        'concierge' => '中英雙語客服協助安裝、Wi-Fi 與遙控器設定',
                    ],
                ],
                'faq_header' => [
                    'badge' => '15P 產品資訊',
                    'title' => '小雲電視盒 15P 美國購買常見問題',
                    'lead'  => '美國現貨、出貨、規格、中文客服與官方通路差異。',
                ],
                'faq' => [
                    'specs' => [
                        'q' => '小雲 15P 有哪些已確認規格？',
                        'a' => '15P 搭載 Android 14、Amlogic S905Y5 四核心 ARM Cortex-A55、4 GB DDR3、64 GB eMMC、雙頻 Wi-Fi 6、藍牙 5.4，並支援 AV1 等主要格式硬體解碼。',
                    ],
                    'availability' => [
                        'q' => '小雲電視盒 15P 在美國有現貨嗎？',
                        'a' => '有。小雲電視盒 15P 目前在 SVICLOUDTVBOX.US 以 US{15p_price} 現貨供應（原價 US{15p_regular}），下單後由美國庫存安排出貨。',
                    ],
                    'policy' => [
                        'q' => '小雲 15P 從美國哪裡出貨？',
                        'a' => '訂單由內華達州庫存安排，出貨後提供可追蹤物流資訊。實際送達時間會依目的地、週末與節假日而變動。',
                    ],
                    'comparison' => [
                        'q' => '小雲 15P 和 10P+ 差在哪裡？',
                        'a' => '15P 已確認採用 Android 14、Amlogic S905Y5、Wi-Fi 6 與藍牙 5.4；10P+ 仍是現有成熟機型。頁面只依已確認規格比較，不宣稱未實測的速度排名。',
                    ],
                    'support' => [
                        'q' => '購買小雲盒子 15P 有中文客服嗎？',
                        'a' => '有。SVICLOUDTVBOX.US 提供中英雙語客服，可協助首次安裝、Wi-Fi 調校、遙控器配對與基本使用問題。',
                    ],
                    'display_limits' => [
                        'q' => '小雲 15P 支援 8K 或 Dolby Vision 嗎？',
                        'a' => '目前已確認規格列出 4K、HDR10+、HDR10、HLG 與 AV1 等解碼支援，未列出 8K 或 Dolby Vision；購買頁不承諾未列入規格表的功能。',
                    ],
                    'marketplace' => [
                        'q' => '和 eBay 或非官方賣家購買有什麼不同？',
                        'a' => '在 SVICLOUDTVBOX.US 購買可取得美國庫存、可追蹤出貨、中英雙語客服、1 年美國硬體保固與 14 天退換貨流程；非官方賣家的保固、配件與售後條款需自行向賣家確認。',
                    ],
                ],
            ],
            'best_for' => [
                'badge' => '已確認平台',
                'title' => 'Android 14、Wi-Fi 6 與藍牙 5.4',
                'copy'  => '供應商規格列出 Android 14、Amlogic S905Y5、雙頻 Wi-Fi 6、藍牙 5.4 與所列 4K 解碼支援。',
                'bullets' => [
                    'primary'   => '4 GB DDR3 與 64 GB eMMC',
                    'secondary' => '雙頻 Wi-Fi 6、RJ45 有線網路與藍牙 5.4',
                    'tertiary'  => '4K HDR 與 AV1、VP9、H.265/HEVC、H.264 硬體解碼',
                ],
            ],
            'traffic' => [
                'badge' => '小雲 15P 核心規格',
                'title' => 'Android 14 與規格表列出的有線、無線連線',
                'lead'  => '15P 規格列出 AV1、VP9、H.265/HEVC、H.264、雙頻 Wi-Fi 6、藍牙 5.4、HDMI 2.1、RJ45、光纖音訊、USB 與 Type-C 電源。',
                'bullets' => [
                    'shipping'  => 'HDMI 2.1、兩個 USB 2.0、RJ45、光纖音訊與 Type-C 電源',
                    'concierge' => '藍牙語音飛鼠遙控器與 HDMI CEC 電視控制',
                    'warranty'  => '支援 HDR10+、HDR10、HLG、AV1、VP9、H.265/HEVC 與 H.264',
                ],
            ],
            'comparison' => [
                'badge' => '機型比較',
                'title' => '小雲 15P vs 10P+ vs 9P',
                'lead'  => '以已確認的 15P 規格比較現有機型，不設定效能排名。',
                'cards' => [
                    'vs_10p' => [
                        'title'   => '15P vs 10P+',
                        'summary' => '兩款皆提供 4 GB / 64 GB 配置；請依已確認的平台功能，以及是否需要立即購買來選擇。',
                        'bullets' => [
                            'one'   => '15P：Amlogic S905Y5、Android 14、4 GB DDR3 與 64 GB eMMC',
                            'two'   => '15P：雙頻 Wi-Fi 6、藍牙 5.4、HDMI 2.1 與光纖音訊',
                            'three' => '15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}）；現貨供應'
                        ],
                        'link_label' => '查看小雲 10P+',
                    ],
                    'vs_9p' => [
                        'title'   => '15P vs 9P',
                        'summary' => '15P 已確認採用 Android 14 與 Wi-Fi 6，但來源沒有提供與 9P 的實測效能比較。',
                        'bullets' => [
                            'one'   => '15P：Android 14、Amlogic S905Y5、4 GB DDR3 與 64 GB eMMC',
                            'two'   => '15P：Wi-Fi 6、藍牙 5.4、4K HDR 與 AV1 解碼',
                            'three' => '升級前請比較目前 US{15p_price} 訂購方案與您的 9P',
                        ],
                        'link_label' => '查看舊款小雲 9P 頁面',
                    ],
                ],
                'upgrade' => [
                    'title' => '比較說明',
                    'items' => [
                        'from_9p'   => '15P 來源確認 Android 14、Wi-Fi 6、藍牙 5.4 與所列解碼格式；未提供與 9P 的實測比較。',
                        'from_10p'  => '15P 來源未提供與 10P 或 10P+ 的實測效能比較。',
                        'new_buyer' => '15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}）；現有機型維持個別銷售狀態。',
                    ],
                ],
                'assurance' => [
                    'title' => '商品資訊與本店政策',
                    'items' => [
                        'shipping' => '已確認：硬體、接口、無線規格、解碼格式與盒內配件',
                        'support'  => '特價：特價 US{15p_price}、原價 US{15p_regular}；現貨供應',
                        'warranty' => '退貨申請期限為送達後 14 天，資格與條件請見本店退貨政策；特定機型保固問題請聯絡客服。',
                    ],
                ],
            ],
        ],
    ],
    'compare' => [
        'meta' => [
            'title'       => '小雲盒子 15P vs 10P+ vs 10S｜機型規格比較',
            'description' => '比較 US{15p_price} 現貨小雲盒子 15P／小雲電視盒 15P（原價 US{15p_regular}）與 10P+、10S，包括硬體、儲存、連線、影音支援、價格與銷售狀態。',
            'image_alt'   => '小雲盒子 15P、10P+ 與 10S 電視盒',
        ],
        'hero' => [
            'badge'    => '機型比較',
            'title'    => '小雲 15P vs 10P+ vs 10S',
            'subtitle' => '比較 US{15p_price} 訂購的 15P 與現售 10P+、10S 的價格、規格及銷售狀態。',
        ],
        'traffic' => [
            'badge' => '美國購買更安心',
            'title' => '比較 15P 訂購與美國現貨機型',
            'lead'  => '15P 現以 US{15p_price} 現貨供應（原價 US{15p_regular}），現貨供應；10P+ 與 10S 維持各自現售條款。',
            'bullets' => [
                'shipping'  => '48 小時美國出貨，附在地電源/HDMI 與追蹤編號',
                'concierge' => '雙語禮賓協助安裝、Wi-Fi 調校、卡拉 OK 麥克風、Kids Mode',
                'warranty'  => '1 年美國保固 + 14 天退換貨，禮賓協助處理',
            ],
            'links' => [
                'p15p'    => '購買 15P',
                'p10p'    => '選購 10P+',
                'p10s'    => '選購 10S',
                'faq'     => '查看 FAQ',
                'contact' => '聯絡禮賓客服',
            ],
        ],
        'differences' => [
            'next_generation' => [
                'title'       => 'Android 14 + 藍牙 5.4',
                'description' => '15P 結合 Android 14、Amlogic S905Y5、雙頻 Wi-Fi 6 與藍牙 5.4，特價 US{15p_price}。',
            ],
            'premium_performance' => [
                'title'       => '頂級效能',
                'description' => '雙倍記憶體與儲存空間，多工處理更順暢，可安裝更多應用程式。',
            ],
            'family_entertainment' => [
                'title'       => '家庭娛樂',
                'description' => '獨家兒童模式與卡拉 OK 功能，全家同樂。',
            ],
            'smart_value' => [
                'title'       => '聰明首選',
                'description' => '維持 4K 畫質，同時擁有更親民的價格。',
            ],
        ],
        'products' => [
            '15p' => [
                'lead'     => '現貨供應的 Android 14 硬體，規格列有 Wi-Fi 6、藍牙 5.4 與 4K 解碼。',
                'fit_label'=> '現貨供應',
                'fit_copy' => 'Android 14、Amlogic S905Y5、雙頻 Wi-Fi 6、藍牙 5.4 與所列 4K 解碼支援；特價 US{15p_price}（原價 US{15p_regular}）。',
                'bullets' => [
                    'processor_os'        => 'Amlogic S905Y5 四核心 Cortex-A55 + Android 14',
                    'memory_connectivity' => '4 GB DDR3 / 64 GB eMMC + Wi-Fi 6 / 藍牙 5.4',
                    'video_remote'        => '4K HDR + AV1 解碼 + 藍牙語音飛鼠遙控器',
                ],
                'cta' => '購買 15P',
            ],
            '10p' => [
                'lead'    => '旗艦硬體、專屬家庭功能與最快速的運算效能。',
                'fit_label'=> '最適合',
                'fit_copy' => '客廳主機、K 歌聚會、愛看體育賽事，以及想要最快硬體體驗的家庭。',
                'bullets' => [
                    'ram_storage' => 'Android 12、4GB 記憶體、64GB 儲存與 AV1 解碼',
                    'apps'        => '內建兒童模式與卡拉 OK 應用',
                    'remote'      => '藍牙 AI 語音遙控 + Wi-Fi 6',
                ],
                'cta'     => '選購 10P+',
            ],
            '10s' => [
                'lead'    => '提供 4K 影音播放的精省配置，適合重視性價比的家庭。',
                'fit_label'=> '最適合',
                'fit_copy' => '臥室、客房、第二台電視，以及希望用更低預算穩定收看的買家。',
                'bullets' => [
                    'ram_storage' => 'Android 12、2GB 記憶體、32GB 儲存，滿足日常播放',
                    'remote'      => '4K HDR + AV1 解碼，搭配語音遙控',
                    'ports'       => '內建 HDMI、USB 3.0 與有線網路接口',
                ],
                'cta'     => '選購 10S',
            ],
        ],
        'aria' => [
            'hero_actions'   => '主要產品操作',
            'hero_highlights'=> '為什麼大家會選小雲電視盒',
            'traffic_actions'=> '比較頁主要操作',
            'differences'    => '機型重點差異',
            'product_list'   => '產品重點卡片',
            'product_alt_15p'=> '小雲 15P 電視盒',
            'product_alt_10p'=> '小雲電視盒 10P+',
            'product_alt_10s'=> '小雲電視盒 10S',
            'comparison_15p' => '小雲 15P 功能比較',
            'comparison_10p' => '小雲電視盒 10P+ 功能比較',
            'comparison_10s' => '小雲電視盒 10S 功能比較',
            'final_cta'      => '最終行動呼籲',
        ],
        'schema' => [
            'item_list_name' => '小雲電視盒比較機型列表',
        ],
        'confidence' => [
            'badge' => '下單更清楚',
            'title' => '挑好機型後，後續流程也有在地支援',
            'lead'  => '以已確認規格與價格比較三款機型；15P 現以 US{15p_price} 現貨供應。',
            'cards' => [
                'official' => [
                    'title' => '美國官方銷售通路',
                    'copy'  => '向原廠授權的美國經銷商購買正版 SVICLOUD 裝置。',
                ],
                'shipping' => [
                    'title' => '內華達州追蹤出貨',
                    'copy'  => '從美國現貨寄出，附追蹤資訊與適合本地使用的完整配件。',
                ],
                'concierge' => [
                    'title' => '雙語安裝協助',
                    'copy'  => '提供 English / 中文 開箱協助、Wi-Fi 調校與遙控器配對說明。',
                ],
                'warranty' => [
                    'title' => '購買後仍有保固',
                    'copy'  => '退貨資格請見本店公開政策；特定機型的保固範圍請向客服確認。',
                ],
            ],
            'timeline' => [
                'badge' => '訂單流程',
                'title' => '從選機到家中安裝',
                'lead'  => '比較頁的目的，是讓下一步更明確，而不是讓你承擔更多風險。',
                'steps' => [
                    'choose' => [
                        'title' => '先選適合房間與預算的機型',
                        'copy'  => '用比較表與「最適合」說明，先判斷哪一台最符合你的使用情境。',
                    ],
                    'order' => [
                        'title' => '從美國官方網站下單',
                        'copy'  => '直接在官方美國站結帳，比起灰市賣場更容易取得保固與售後協助。',
                    ],
                    'dispatch' => [
                        'title' => '收到追蹤與出貨通知',
                        'copy'  => '內華達州在地配貨讓物流更清楚，若有問題也更容易追蹤與處理。',
                    ],
                    'setup' => [
                        'title' => '需要時可找禮賓協助安裝',
                        'copy'  => '第一次安裝、Wi-Fi 設定或基本功能上手，都可以聯絡禮賓客服協助。',
                    ],
                ],
            ],
        ],
        'comparison' => [
            'title' => '功能比較',
            'rows'  => [
                'processor' => [
                    'label' => '處理器',
                    'p15p'  => 'Amlogic S905Y5 四核心 Cortex-A55',
                    'p10p'  => 'Amlogic S928X 八核心',
                    'p10s'  => '四核心處理器',
                ],
                'ram_storage' => [
                    'label' => '記憶體 / 儲存',
                    'p15p'  => '4GB DDR3 / 64GB eMMC',
                    'p10p'  => '4GB / 64GB',
                    'p10s'  => '2GB / 32GB',
                ],
                'operating_system' => [
                    'label' => '作業系統',
                    'p15p'  => 'Android 14',
                    'p10p'  => 'Android 12',
                    'p10s'  => 'Android 12',
                ],
                'connectivity' => [
                    'label' => '連線能力',
                    'p15p'  => 'Wi-Fi 6 2T2R、藍牙 5.4、RJ45',
                    'p10p'  => 'Wi-Fi 6、藍牙語音遙控、Gigabit LAN',
                    'p10s'  => '雙頻 Wi-Fi、藍牙、有線網路',
                ],
                'video_quality' => [
                    'label' => '影像品質',
                    'p15p'  => '4K HDR10+/HDR10/HLG、AV1 解碼',
                    'p10p'  => '4K HDR、AV1 解碼',
                    'p10s'  => '4K HDR、AV1 解碼',
                ],
                'voice_remote' => [
                    'label' => '語音遙控器',
                    'p15p'  => '附藍牙語音飛鼠遙控器',
                    'p10p'  => '支援',
                    'p10s'  => '支援',
                ],
                'kids_app' => [
                    'label' => '兒童應用',
                    'p15p'  => '內含',
                    'p10p'  => '內含',
                    'p10s'  => '無',
                ],
                'karaoke_mode' => [
                    'label' => '卡拉 OK 模式',
                    'p15p'  => '內含',
                    'p10p'  => '內含',
                    'p10s'  => '無',
                ],
                'best_for' => [
                    'label' => '機型定位',
                    'p15p'  => 'Android 14、Wi-Fi 6、藍牙 5.4；訂購 US{15p_price}',
                    'p10p'  => '家庭、運動迷、4K 家庭劇院',
                    'p10s'  => '精省用戶 / 次要房間',
                ],
            ],
        ],
        'final_cta' => [
            'badge'   => '選擇您的機型',
            'title'   => '準備好升級家的觀影體驗了嗎？',
            'copy'    => '選擇最符合您家庭需求與預算的小雲電視盒機型。',
            'cta_10p' => '選購小雲電視盒 10P+',
            'cta_10s' => '選購小雲電視盒 10S',
            'cta_15p' => '購買小雲 15P',
        ],
        'sticky_buy' => [
            'aria_label' => '固定比較操作',
            'label'      => '準備好選機了？直接下單美國現貨',
            'cta_10p'    => '購買 10P+',
            'cta_10s'    => '購買 10S',
            'cta_15p'    => '購買 15P',
        ],
    ],
    'about' => [
        'hero' => [
            'badge'         => '原廠授權經銷',
            'title'         => 'SVI.STUDIO 官方授權的美國團隊',
            'lead'          => '我們是 168 Media Group LLC，駐點內華達州的中文電視盒顧問團隊，提供美國本地庫存、中英雙語安裝服務與快速售後支援。',
            'cta'           => '預約禮賓客服',
            'secondary_cta' => '比較各款設備',
        ],
        'story' => [
            'title' => '品牌起源',
            'lead'  => '從客廳小聚，到成為原廠認證的美洲夥伴。',
            'body'  => '<p>2019 年，我們從幫親友汰換不穩定的山寨串流盒開始，介紹真正原廠的小雲電視盒。口碑很快擴散：卡拉 OK 派對、體育迷聚會、農曆新年直播都需要同一件事——可信賴、附保固的正版來源。</p><p>我們投入美國在地庫存、中英雙語遠端協助與快速售後，逐步成為西岸小雲電視盒使用者最熟悉的聯絡窗口。也因為這份投入，通過 SVI.STUDIO 原廠審核，取得美洲地區官方授權資格。</p>',
            'warehouse_alt'     => '小雲電視盒內華達州倉庫，展示庫存與出貨作業',
            'warehouse_caption' => '我們的內華達州倉庫：本地庫存，美國配送更迅速',
        ],
        'stats' => [
            'orders' => [
                'value' => '6,500+',
                'label' => '2019 年起累積配送台數',
            ],
            'concierge_hours' => [
                'value' => '9,800+',
                'label' => '禮賓客服支援分鐘數',
            ],
            'rating' => [
                'value' => '4.9/5',
                'label' => '顧客滿意度回饋分數',
            ],
        ],
        'certification' => [
            'badge'  => '官方證明',
            'title'  => 'SVI.STUDIO 授權流程',
            'lead'   => '原廠審核我們的營運、售後服務與物流能力後，正式授權我們負責美洲地區銷售與保固。',
            'points' => [
                'vetting'   => '工廠查核序號管理、保固處理與客戶教育流程，確認符合原廠標準。',
                'inventory' => '維持美國倉庫現貨，配送時程依承運商為準完成配送與換貨。',
                'support'   => '配置中英雙語專員，協助開通、續約與更新。',
            ],
        ],
        'timeline' => [
            'badge' => '重要里程碑',
            'title' => '從興趣到官方夥伴的旅程',
            'lead'  => '一路走來的重點節點，見證我們成為 SVI.STUDIO 美國授權經銷商。',
            'items' => [
                '2019' => [
                    'year'  => '2019',
                    'title' => '社群試用起步',
                    'copy'  => '在灣區客廳舉辦小雲電視盒體驗，服務對中文節目有需求的家庭。',
                ],
                '2020' => [
                    'year'  => '2020',
                    'title' => '啟動雙語禮賓支援',
                    'copy'  => '提供中英遠端開通、韌體更新與頻道建議。',
                ],
                '2022' => [
                    'year'  => '2022',
                    'title' => '建立美國物流中心',
                    'copy'  => '內華達州倉庫正式運作，大幅縮短配送與保固處理時間。',
                ],
                '2024' => [
                    'year'  => '2024',
                    'title' => '擴大全美社群',
                    'copy'  => '全美範圍配送，並舉辦卡拉 OK、體育賽事與節慶直播活動。',
                ],
                '2025' => [
                    'year'  => '2025',
                    'title' => '取得原廠授權',
                    'copy'  => '通過 SVI.STUDIO 審核，取得 2025-2026 年官方授權證書。',
                ],
            ],
        ],
        'values' => [
            'badge' => '我們的承諾',
            'title' => '真品、禮賓、社群三大核心',
            'lead'  => '每位小雲電視盒用戶都能獲得原廠硬體、即時協助，以及讓全家共享的娛樂體驗。',
            'authentic' => [
                'title' => '保證真品',
                'copy'  => '庫存直接來自原廠，序號可追蹤，享有一年美國保固。',
            ],
            'concierge' => [
                'title' => '全程禮賓服務',
                'copy'  => '中英雙語安裝指導、遠端故障排除與專屬使用建議。',
            ],
            'community' => [
                'title' => '連結社群',
                'copy'  => '定期分享節目推薦、卡拉 OK 歌單與節慶活動，讓盒子成為家庭聚焦點。',
            ],
        ],
        'location' => [
            'badge'    => '美國地址',
            'title'    => '內華達州倉儲與客服中心',
            'lead'     => '所有小雲電視盒訂單均由北拉斯維加斯倉庫出貨。退貨、保固處理與客服作業皆在同一地點完成，無需跨國轉送。',
            'po_box'   => 'PO Box 335064',
            'city'     => 'North Las Vegas, NV 89033',
            'country'  => 'United States',
            'note'     => '此為郵寄地址，非門市地點。',
        ],
        'concierge' => [
            'badge'          => '禮賓支援',
            'title'          => '隨時待命的串流顧問',
            'lead'           => '不論開箱、調整設定還是籌備卡拉 OK 派對，我們的專員都能快速以中英雙語提供協助。',
            'points'         => [
                'setup'    => '視訊/通訊協助開機設定與個人化頻道',
                'renewals' => '主動協助韌體更新與定期保養提醒',
                'events'   => '提供節慶直播、卡拉 OK 歌單與頻道攻略',
            ],
            'cta_primary'   => '聯絡禮賓客服',
        'cta_secondary' => '瀏覽小雲電視盒設備',
        ],
    ],

    'guides' => [
        'shop' => [
            'badge' => '選購',
            'title' => '需要實機，而不只是教學嗎？',
            'copy'  => '所有 SVICLOUD 機型皆由美國倉庫出貨，享一年保固與中英雙語安裝協助。',
            'cta'   => '查看商品',
        ],
        'hero' => [
            'badge'            => '安裝與支援中心',
            'title'            => '小雲電視盒指南中心',
            'lead'             => '從這裡開始：接上電源與 HDMI、選對電視輸入、連上 Wi-Fi 或網路線，再配對遙控器。本中心整理所有中英文安裝清單與疑難排解，多數問題在前三步就能排除。',
            'callouts_headline' => '指南重點',
            'pill_headline'    => '分步教學，10P+ / 10S 全涵蓋',
            'pill_copy'        => '依照清單完成設定、調整主要選項，遇到問題也有中英雙語支援。',
            'callouts'         => [
                'remote'  => '配對藍牙語音遙控',
                'network' => '最佳化 Wi-Fi 或網路線連線',
                'apps'    => '了解內容合規守則',
            ],
            'primary_label'   => '開始安裝',
            'secondary_label' => '聯繫禮賓客服',
        ],
        'highlights' => [
            'badge' => '為什麼選這份指南',
            'title' => '10 分鐘完成設定，一次搞定',
            'items' => [
                'install' => [
                    'title' => '10 分鐘搞定',
                    'copy'  => '依照雙語清單完成接線與連網設定，不用猜測。',
                ],
                'models' => [
                    'title' => '支援 10P+ 與 10S',
                    'copy'  => '涵蓋語音遙控配對、KTV 功能與目前所有小雲型號的最佳做法。',
                ],
                'concierge' => [
                    'title' => '隨時有人協助',
                    'copy'  => '需要真人支援嗎？英文與中文禮賓客服可在安裝過程中即時接手。',
                ],
            ],
        ],
        'meta' => [
            'anchor_nav_badge'       => '指南索引',
            'anchor_nav_title'       => '選擇你需要的協助',
            'anchor_nav_description' => '直接跳到安裝步驟、內容合規提示、疑難排解或客服支援。',
        ],
        'nav' => [
            'overview'        => '指南亮點',
            'setup'           => '安裝流程',
            'apps'            => 'App 安裝教學',
            'yogurt_mo'       => 'Yogurt Mo 教學',
            'post_setup'      => '安裝後設定',
            'troubleshooting' => '疑難排解',
            'resources'       => '延伸資源',
            'support'         => '尋求支援',
            'faq'             => '常見問題',
        ],
        'nav_summaries' => [
            'overview'        => '快速了解重點與禮賓支援。',
            'setup'           => '完成接線、語言選擇與語音遙控配對。',
            'apps'            => '學會從可信來源安裝 App，並完成首次開啟。',
            'yogurt_mo'       => '在 Android 設備安裝 15P Yogurt Mo，並設定同一網路最多兩台設備使用。',
            'post_setup'      => '個人化設定，讓小雲長期穩定運作。',
            'troubleshooting' => '修復遙控、緩衝與網路等常見問題。',
            'resources'       => '收藏頻道指南、選購建議與最新 10 系列亮點。',
            'support'         => '聯絡禮賓客服或查看常見問題。',
        ],
        'setup' => [
            'badge' => '安裝清單',
            'title' => '7 個步驟完成小雲電視盒設定',
            'lead'  => '多數設定約十分鐘完成：接電、HDMI、Wi-Fi、配對遙控器。請依序操作；若卡在開機畫面或沒有訊號，請改看疑難排解。',
            'steps' => [
                'connect' => [
                    'title' => '連接硬體',
                    'copy'  => '接上 HDMI 與電源，確認機身前方指示燈亮起。',
                ],
                'language' => [
                    'title' => '選擇系統語言',
                    'copy'  => '使用方向鍵選擇語言，按下 OK 後再按 Next 進入下一步。',
                ],
                'disclaimer' => [
                    'title' => '同意免責聲明',
                    'copy'  => '選擇 Continue 確認並繼續。',
                ],
                'remote' => [
                    'title' => '配對語音遙控器',
                    'copy'  => '同時按住 <kbd>VOL-</kbd> 與 <kbd>VOL+</kbd> 直到螢幕顯示配對成功（僅 10P+ 需要）。',
                ],
                'time' => [
                    'title' => '設定時區與時間',
                    'copy'  => '選擇正確時區，電子節目表才會顯示準確播放時間。',
                ],
                'network' => [
                    'title' => '連上 Wi-Fi 或網路線',
                    'copy'  => '選擇 Set up WiFi 輸入密碼，或插上 Ethernet 取得更穩定的串流品質。',
                ],
                'apps' => [
                    'title' => '檢視內容合規提醒',
                    'copy'  => '安裝任何服務前，請先確認來源合法並僅透過官方管道下載，確保遵守所在地的版權與使用條款。',
                ],
            ],
            'note_title' => '即將加入完整截圖教學',
            'note_copy'  => '我們正在拍攝 HDMI 接線、語言選擇、遙控器配對與 Wi-Fi 設定畫面，完成後會於此更新。',
        ],
        'apps' => [
            'badge' => 'App 安裝',
            'title' => '如何在小雲電視盒安裝 App',
            'lead'  => '請依照以下步驟在小雲電視盒安裝或重新安裝 Yogurt TV。若從其他來源安裝名稱相似的 App，可能會要求 VIP 會員，也可能不是正確版本。',
            'items' => [
                'internet' => [
                    'title' => '1. 確認電視盒已連上網路',
                    'copy'  => '打開「設定 → 網路」，確認 Wi-Fi 或 Ethernet 顯示已連線。若網路不穩，請先重啟路由器或改用網路線，再安裝 Yogurt TV。',
                ],
                'installer' => [
                    'title' => '2. 開啟 Orz Browser',
                    'copy'  => '從主畫面開啟 Orz Browser。如果沒有馬上看到，請到 Apps 或所有應用程式清單中尋找。',
                ],
                'search' => [
                    'title' => '3. 輸入安裝網址',
                    'copy'  => '在 Orz Browser 的網址列輸入 8989c.cc 並開啟頁面。請完全照著輸入。',
                ],
                'install' => [
                    'title' => '4. 找到並安裝 Yogurt TV',
                    'copy'  => '在 App 頁面找到 Yogurt TV，然後下載並安裝。請不要從其他 App Store 隨便安裝名稱相似的 App。',
                ],
                'open' => [
                    'title' => '5. 如有權限提示請允許',
                    'copy'  => '如果 Android 詢問是否允許從此來源安裝，請選擇允許並繼續。請等待安裝完整完成後再拔電源。',
                ],
                'support' => [
                    'title' => '6. 開啟 Yogurt TV 並測試',
                    'copy'  => '安裝完成後開啟 Yogurt TV。如果仍要求 VIP 會員、無法開啟或出現錯誤，請傳清楚的電視畫面照片與訂單編號給我們，以便確認是否安裝到正確 App。',
                ],
            ],
        ],
        'yogurt_mo' => [
            'badge' => '15P App 設定',
            'title' => '如何在 Android 設備安裝 15P Yogurt Mo',
            'lead'  => 'Yogurt Mo 是 15P 較新的 Android App 選項。公開的 15P 官方文件有限，因此本頁以實用安裝流程為主；若你的啟動畫面不同，請聯絡客服確認。',
            'items' => [
                'compatibility' => [
                    'title' => '使用 Android 設備',
                    'copy'  => 'Yogurt Mo 可安裝在 Android 手機、Android 平板、Android TV 或安卓電視盒。iPhone、iPad、Roku、Fire TV 與非 Android 智慧電視系統不一定適用同一套 APK 安裝方式。',
                ],
                'download' => [
                    'title' => '從 Yogurt TV 選擇 Bind 並掃描 QR code',
                    'copy'  => '在 SVICLOUD 15P 上打開 Yogurt TV，找到 Bind 綁定選項，使用要安裝 Yogurt Mo 的 Android 手機或平板掃描畫面上的 QR code。依照 15P 來源頁面下載或啟用 Yogurt Mo。避免從隨機 APK 網站下載名稱相似的 App，以免裝到錯誤版本或被要求不相關的 VIP 會員。',
                ],
                'permission' => [
                    'title' => '允許 APK 安裝',
                    'copy'  => '如果 Android 阻擋安裝，請到設定中允許目前使用的瀏覽器或檔案管理器「安裝未知 App」。Yogurt Mo 安裝完成後，可再把該權限關閉。',
                ],
                'install' => [
                    'title' => '開啟 APK 並完成安裝',
                    'copy'  => '打開下載好的 APK，選擇 Install / 安裝，等待確認畫面出現。安裝期間請保持 Wi-Fi 連線，不要強制關閉安裝程式。',
                ],
                'same_network' => [
                    'title' => '同一網路最多設定兩台設備',
                    'copy'  => '若使用 15P 的兩台設備方案，請讓兩台 Android 設備連到同一台家用路由器或同一個 Wi-Fi。設定時先關閉 VPN，App 如要求登入或授權，請使用同一組 15P 授權資訊。',
                ],
                'verify' => [
                    'title' => '分別測試兩台設備播放',
                    'copy'  => '先在第一台設備開啟 Yogurt Mo 並確認可播放，再保持同一網路，在第二台設備開啟測試。若第二台失敗，請先重啟兩台設備與路由器，再請客服協助重置設備綁定。',
                ],
                'support' => [
                    'title' => '將錯誤畫面傳給客服',
                    'copy'  => '若啟用、登入或播放失敗，請提供訂單編號、設備型號、Android 版本、網路設定，以及清楚的 Yogurt Mo 錯誤畫面照片。',
                ],
            ],
            'note_title' => '發布前的重要提醒',
            'note_copy'  => '目前公開的 15P 專屬文件有限。若你的畫面出現不同的啟用或登入流程，請先把畫面拍照傳給客服，不要急著重置 App。',
        ],
        'post_setup' => [
            'badge' => '安裝完成後',
            'title' => '上線後別錯過這些設定',
            'lead'  => '設定喜愛的應用程式、調整畫面與音訊，讓小雲成為全家的娛樂中心。',
            'items' => [
                'explore' => [
                    'title' => '熟悉主畫面',
                    'copy'  => '找到直播、隨選影音與設定列，打造自己的首頁。',
                ],
                'install' => [
                    'title' => '加裝可信賴的 Android App',
                    'copy'  => '如 Netflix、Disney+、YouTube 等常用服務，記得選擇可信來源。',
                ],
                'tune' => [
                    'title' => '調整音訊與顯示',
                    'copy'  => '打開設定調整字幕、顯示模式與網路偏好。',
                ],
            ],
        ],
        'troubleshooting' => [
            'badge' => '',
            'title' => 'SVICLOUD 15P 疑難排解',
            'lead' => '先選擇您的 15P 症狀。每次只做一項檢查，再測試是否恢復。請勿一開始就恢復出廠設定。',
            'intro_title' => '從這裡開始：選擇症狀',
            'intro_copy' => '本頁優先協助 15P 用戶。選單名稱可能因韌體或 App 版本不同而改變。配對、復原與電源供應器操作，請依您的確切型號說明或聯絡客服。',
            'older_title' => '使用 10P+、10S 或其他舊型號？',
            'older_copy' => '上方基本網路、HDMI 與 App 檢查也可能適用。配對按鍵、復原步驟、電源供應器與 App 支援因型號而異，請勿將 15P 專用程序套用到舊機。請提供型號，讓客服確認正確步驟。',
            'upgrade_note' => '若正確排解步驟仍未解決問題，或需求已改變，可先比較 15P 的已確認規格再決定；運作正常的舊機不必更換。',
            'compare_15p' => '比較小雲 15P',
            'support_title' => '仍然無法解決？',
            'support_copy' => '請寄信至 support@svicloudtvbox.us，附上型號、訂單編號、錯誤照片、發生時間及已嘗試的步驟。網路問題請註明有線網路或手機熱點的測試結果。請勿提供密碼或付款資料。',
            'email_label' => '寄信給客服',
            'items' => [
                'remote' => [
                    'title' => '遙控器按鍵或語音無反應',
                    'copy' => '<ol><li>檢查電池方向並嘗試新電池。將遙控器朝向盒子，移開遮擋物。</li><li>紅外線電源鍵可用，不代表藍牙已配對。若方向鍵或語音失效，請依 15P 隨附說明檢查連線，不要猜測配對按鍵組合。</li><li>若反覆斷開配對，或換過遙控器仍有相同問題，請停止反覆重設，提供型號及短片給客服。</li></ol>',
                ],
                'streaming' => [
                    'title' => '播放緩衝或畫質下降',
                    'copy' => '<ol><li>比較其他頻道或影片，再試另一個 App。只有一個來源出問題，可能與該來源有關，但不能證明盒子或網路完全正常。</li><li>可用時改用有線網路，或把盒子移近路由器。暫停其他大量下載後再測試。</li><li>連線穩定度、服務與影片畫質都會影響播放；單一網速不能保證流暢 4K。仍有問題時，請提供 App、頻道或片名及發生時間。</li></ol>',
                ],
                'no_signal' => [
                    'title' => '電視顯示無訊號或黑畫面',
                    'copy' => '<ol><li>確認盒子已供電，且電視切到對應的 HDMI 輸入。</li><li>關閉設備電源後重新接好 HDMI 線。嘗試另一條已知正常的線或電視 HDMI 插孔。</li><li>若經過擴大機或聲霸，先將盒子直接接電視測試。仍無畫面時，請先聯絡客服，不要自行進入復原或重設。</li></ol>',
                ],
                'wifi_disconnect' => [
                    'title' => 'Wi-Fi 斷線或已連線但無網際網路',
                    'copy' => '<ol><li>檢查同一網路的其他設備能否上網。若也失敗，可重新啟動路由器。</li><li>先確認 Wi-Fi 密碼，再忘記網路並重新連線。靠近路由器測試，或改用有線網路。</li><li>若行動數據額度允許，可短暫比較手機熱點。結果不同表示與網路環境有關，不能直接認定是業者封鎖或 DNS 故障。請勿盲目修改固定 IP。</li></ol>',
                ],
                'audio_sync' => [
                    'title' => '沒有聲音或聲畫不同步',
                    'copy' => '<ol><li>檢查靜音、電視或聲霸輸入，並以舒適音量測試其他 App 或影片。</li><li>先以 HDMI 直接連電視，排除聲霸或擴大機影響。若有音訊格式選項，可記下原設定，再試 PCM 相容性測試。</li><li>若有延遲，檢查電視或聲霸的聲畫同步設定。仍有問題時，提供連接方式及 App 名稱給客服。</li></ol>',
                ],
                'app_cache' => [
                    'title' => 'App 閃退：清除快取還是資料？',
                    'copy' => '<ol><li>關閉並重新開啟該 App。盒子仍可操作時，可正常重新啟動。</li><li>在 App 設定中，若有清除快取選項，可先清除再測試。快取是暫存檔；清除資料或儲存空間可能移除登入與 App 設定。</li><li>尚未確認如何恢復 App 與帳號前，不要清除資料、解除安裝或恢復出廠設定。持續閃退時，請提供 App 版本與錯誤訊息。</li></ol>',
                ],
                'stuck_loading' => [
                    'title' => '當機、停在標誌或進入 Recovery',
                    'copy' => '<ol><li>若正在更新，請勿中斷電源。否則先關機，拔電 2–3 分鐘並移除外接 USB 配件，再接回原廠電源供應器及 HDMI。</li><li>保持通風。停在標誌與反覆重新啟動是不同症狀，請記錄您看到的情況。</li><li>若再次進入 Recovery 或仍卡住，請拍照給客服。不要把物品插入插孔，或使用其他型號的復原程序。恢復出廠設定會刪除 App、帳號與設定，請先取得型號對應指引。</li></ol>',
                ],
                'firmware' => [
                    'title' => '找不到韌體更新或更新失敗',
                    'copy' => '<ol><li>在網路正常時，使用盒子提供的系統更新功能。選單名稱可能因韌體版本不同而異。</li><li>更新中保持供電。請勿安裝其他型號的韌體。</li><li>沒有顯示更新，不代表一定是最新版本。不確定時，請提供 15P 型號、目前版本與錯誤照片給客服，不要反覆重試失敗的更新。</li></ol>',
                ],
                'download_ssl' => [
                    'title' => 'Yogurt TV 下載失敗或顯示 SSL 錯誤',
                    'copy' => '<ol><li>檢查網路及盒子的日期時間。使用 App 安裝指南，或請客服確認目前安裝網址；不要使用來路不明的 APK。</li><li>若網頁能開但下載失敗，可在行動數據額度允許時試一次手機熱點。此方式曾解決舊型號客服案例，但不能保證解決 15P 問題。</li><li>若熱點成功但家中 Wi-Fi 失敗，可向路由器或網路業者客服查詢安全警示，仍不能據此確定原因。不要因下載錯誤反覆恢復出廠設定；請提供完整錯誤及測試結果。</li></ol>',
                ],
                'optical_fit' => [
                    'title' => '光纖音訊線插不穩',
                    'copy' => '<ol><li>TOSLINK 是光纖音訊連接。確認接頭方向並取下保護帽，再輕輕插入；請勿用力硬推。</li><li>若手邊已有另一條標準 TOSLINK 線，只在完好的插孔輕試。不必為排查特地買線。</li><li>若擋片鬆脫、接頭無法固定或插孔看似損壞，請停止並提供插孔與接頭照片。不要自行裝回擋片，也不要假設換機一定能解決插合問題。</li></ol>',
                ],
                'yogurt_mo' => [
                    'title' => 'Android 手機或平板使用 Yogurt Mo',
                    'copy' => '<ol><li>Yogurt Mo 行動觀看是 15P 功能，不適用 8P 或 10 系列的安裝流程。支援相容的 Android 手機及平板，不支援 iPhone 或 iPad。</li><li>在 15P 開啟 Yogurt TV，選擇 Bind（綁定），再用要使用的 Android 手機或平板掃描 QR 碼。設備請連接同一家庭網路。</li><li>若綁定失敗，請提供 Android 版本與錯誤給客服。不要公開授權資訊或 QR 碼。</li></ol>',
                ],
            ],
        ],
        'resources' => [
            'badge' => '延伸閱讀',
            'title' => '推薦收藏的指南',
            'lead'  => '安裝完成後，這些資源提供頻道覆蓋、選購建議與 10 系列特色的完整說明。',
            'items' => [
                'why' => [
                    'title' => '為什麼要在 SVICLOUDTVBOX.US 購買',
                    'copy'  => '了解正版來源、禮賓服務與美國保固如何讓你安心選購 10 系列機種。',
                ],
                'channels' => [
                    'title' => '授權內容檢查清單',
                    'copy'  => '在安裝前先檢視串流服務的授權與地區限制，確保合法使用。',
                ],
                'features' => [
                    'title' => '小雲電視盒 10 系列核心特色',
                    'copy'  => '深入了解 10P+ 與 10S 的硬體規格、編碼能力與家庭娛樂體驗。',
                ],
                'which' => [
                    'title' => '我適合哪款小雲電視盒？',
                    'copy'  => '比較 10P+ 與 10S 的使用情境，第一次就選對機種。',
                ],
            ],
            'articles' => [
                'shared' => [
                    'badge'             => '延伸指南',
                    'back_label'        => '返回延伸資源',
                    'more_guides_title' => '更多延伸指南',
                ],
                'why' => [
                    'title'   => '為什麼要在 SVICLOUDTVBOX.US 購買',
                    'lead'    => '保證正版小雲電視盒 10 系列機種、禮賓安裝與一年美國保固，全程提供中英雙語客服。',
                    'updated' => '更新：2025 年 1 月 15 日',
                    'sections' => [
                        'fulfillment' => [
                            'heading' => '內華達州現貨，配送前完成驗證',
                            'body'    => '<p>所有小雲電視盒 10P+ 與 10S 皆由內華達州庫存備貨，檢查序號、封條與最新韌體後才寄出，並提供物流追蹤碼。</p>
<ul>
  <li>提供 UPS／USPS 需簽收的配送選項，包裹更安全。</li>
  <li>美國現貨免去海關延誤與水貨或翻新機的風險。</li>
  <li>包裝內含原廠語音遙控器、美規電源供應器與完整配件。</li>
</ul>',
                        ],
                        'warranty' => [
                            'heading' => '一年美國保固與簡單退換貨',
                            'body'    => '<p>每台機器皆附一年美國保固，由禮賓團隊協助檢測與維修；正常使用下若發生問題，會在美國本地安排零件或換機。</p>
<ul>
  <li>購買後 14 天內保留未拆封，可申請退換貨。</li>
  <li>維修或更換全程在美國處理，不需跨國寄件等待。</li>
  <li>韌體更新、功能諮詢與故障排除都由禮賓客服跟進。</li>
</ul>',
                        ],
                        'concierge' => [
                            'heading' => '中英文禮賓客服全程陪伴',
                            'body'    => '<p>需要設定語音遙控器或調整網路環境嗎？透過 <a href="{{contact_url}}">禮賓客服表單</a> 留言，我們會在一個工作天內以中英文回覆。</p>
<ul>
  <li>提供視訊截圖與逐步指引，協助完成開箱與連線。</li>
  <li>提醒僅安裝具授權的串流服務，確保合法使用。</li>
  <li>安裝完成後持續協助韌體更新與問題排解。</li>
</ul>',
                        ],
                        'billing' => [
                            'heading' => '安全結帳，價格透明',
                            'body'    => '<p>網站採用 SSL 安全結帳，支援信用卡與 PayPal，依法開立銷售稅。價格透明，結帳畫面即會顯示運費與稅額，並附上物流追蹤碼。</p>
<ul>
  <li>無額外的處理費或盒裝加價。</li>
  <li>一次購買終身使用，沒有月費或自動續約。</li>
  <li>配送後立即寄送收據與追蹤碼，方便掌握物流。</li>
</ul>',
                        ],
                        'next_steps' => [
                            'heading' => '下單後的下一步',
                            'body'    => '<p>下單後會先收到訂單確認，再寄出物流追蹤與開箱技巧。建議先閱讀 <a href="{{setup_url}}">10 分鐘安裝指南</a>，若需要協助隨時透過 <a href="{{contact_url}}">禮賓客服表單</a> 聯繫我們。</p>',
                        ],
                    ],
                ],
                'channels' => [
                    'title'   => '授權內容檢查清單',
                    'lead'    => '安裝任何串流服務前，請先確認授權、地區限制與安全性，確保合法安心地使用。',
                    'updated' => '更新：2025 年 1 月 15 日',
                    'sections' => [
                        'rights' => [
                            'heading' => '確認授權來源',
                            'body'    => '<p>僅安裝清楚揭示授權資訊的服務，若無法提供合法權利證明或聯絡方式，請勿使用。</p>
<ul>
  <li>閱讀服務條款、隱私政策與智慧財產權聲明。</li>
  <li>確認業者提供有效客服信箱或公司資料。</li>
  <li>保存訂閱或購買憑證，必要時可提供給執法單位或 ISP。</li>
</ul>',
                        ],
                        'regional' => [
                            'heading' => '檢查地區限制',
                            'body'    => '<p>許多平台僅授權特定國家播放。安裝前請確認是否允許在您所在地使用，並遵守地方法規。</p>
<ul>
  <li>瞭解是否禁止使用 VPN 或代理跨區觀看。</li>
  <li>確認自己符合年齡、居住或身份條件。</li>
  <li>若涉及進口或報關，也應先行了解相關規範。</li>
</ul>',
                        ],
                        'security' => [
                            'heading' => '維護裝置安全',
                            'body'    => '<p>避免從未知來源下載 APK。請透過官方商店或可信平台取得安裝檔，降低惡意軟體風險。</p>
<ul>
  <li>下載前使用防毒軟體掃描安裝檔案。</li>
  <li>啟用強密碼與雙重驗證保護帳號。</li>
  <li>留意平台是否提供定期安全更新與公告。</li>
</ul>',
                        ],
                        'documentation' => [
                            'heading' => '保留合規紀錄',
                            'body'    => '<p>建議將交易記錄、客服往來與授權證明整理存檔，必要時可快速提供證明。</p>
<ul>
  <li>截圖訂閱頁面、收據與授權條款。</li>
  <li>整理客服往來紀錄，方便後續追蹤。</li>
  <li>如有多人共用，請同步相關規範與文件。</li>
</ul>',
                        ],
                        'network' => [
                            'heading' => '確保播放品質',
                            'body'    => '<p>建議使用 Wi-Fi 6 或有線網路提升穩定度。若遇到緩衝，可依 <a href="{{troubleshooting_url}}">疑難排解指南</a> 調整設備或重新啟動路由器。</p>',
                        ],
                    ],
                ],
                'features' => [
                    'title'   => '小雲電視盒 10 系列核心特色',
                    'lead'    => '一次掌握小雲電視盒 10P+ 與 10S 的硬體規格、串流技術與家庭娛樂優勢。',
                    'updated' => '更新：2025 年 1 月 15 日',
                    'sections' => [
                        'hardware' => [
                            'heading' => '旗艦硬體，4K HDR 無痛播放',
                            'body'    => '<p>10P+ 採用 Amlogic S928X 八核心處理器，搭配 4GB RAM 與 64GB 儲存；10S 則配置四核心處理器、4GB RAM 與 32GB 儲存。兩款皆支援 4K HDR、HDMI 2.1、雙頻 Wi-Fi 6 與 Gigabit 有線網路。</p>
<ul>
  <li>USB 3.0／USB 2.0 可外接硬碟、麥克風或周邊配件。</li>
  <li>HDMI eARC 與光纖輸出提供家庭劇院等級的音訊選擇。</li>
  <li>低噪音散熱設計，長時間追劇也能維持穩定。</li>
</ul>',
                        ],
                        'streaming' => [
                            'heading' => 'AV1 編碼與智慧緩衝',
                            'body'    => '<p>兩款機型皆支援 AV1、HEVC、VP9 等高效率編碼，讓畫質更清晰、網路用量更低；自動緩衝與幀率匹配，確保體育與戲劇播放流暢。</p>
<ul>
  <li>根據節目自動切換 24p／30p／60p，減少抖動。</li>
  <li>全球 CDN 加速路徑優化北美連線，海外內容一樣順暢。</li>
  <li>定期韌體更新加入新功能與效能調校。</li>
</ul>',
                        ],
                        'remote' => [
                            'heading' => '語音遙控，一鍵找到節目',
                            'body'    => '<p>藍牙語音遙控支援語音搜尋、數字快捷鍵與媒體控制，只要長按音量鍵即可重新配對，搜尋頻道或 App 更快速。</p>
<ul>
  <li>可學習電視與音響的電源、音量，一支遙控搞定。</li>
  <li>按鍵具背光設計，晚上追劇也看得清楚。</li>
  <li>遙控器韌體可 OTA 更新，維持靈敏度。</li>
</ul>',
                        ],
                        'family' => [
                            'heading' => '全家娛樂一次滿足',
                            'body'    => '<p>小雲電視盒不只有直播，也支援兒童分齡模式、居家卡拉 OK 與密碼鎖定的成人專區，可依需求調整內容權限。</p>
<ul>
  <li>建立兒童模式，僅顯示教育與卡通內容。</li>
  <li>卡拉 OK 功能支援排歌、合唱與歌詞顯示。</li>
  <li>可依需求擴充各地語系的合法串流服務。</li>
</ul>',
                        ],
                        'service' => [
                            'heading' => '終身禮賓服務',
                            'body'    => '<p>每台機器都享有終身禮賓服務。需要安裝教學、韌體公告或節目推薦，可隨時透過 <a href="{{contact_url}}">禮賓客服表單</a> 聯絡我們。</p>',
                        ],
                    ],
                ],
                'models' => [
                    'title'   => '我適合哪款小雲電視盒？',
                    'lead'    => '依照收視習慣、周邊需求與預算，挑選最適合的小雲電視盒 10P+ 或 10S。',
                    'updated' => '更新：2025 年 1 月 15 日',
                    'sections' => [
                        'summary' => [
                            'heading' => '差異一目了然',
                            'body'    => '<table class="guides-article__table">
  <thead>
    <tr>
      <th>項目</th>
      <th>小雲電視盒 10P+</th>
      <th>小雲電視盒 10S</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>處理器與記憶體</td>
      <td>Amlogic S928X · 4GB RAM · 64GB 儲存</td>
      <td>四核心 CPU · 4GB RAM · 32GB 儲存</td>
    </tr>
    <tr>
      <td>連線能力</td>
      <td>Wi-Fi 6 雙頻 · Gigabit LAN · USB 3.0 + USB 2.0</td>
      <td>Wi-Fi 6 雙頻 · Gigabit LAN · 雙 USB 2.0</td>
    </tr>
    <tr>
      <td>音訊輸出</td>
      <td>HDMI 2.1 · 光纖 SPDIF</td>
      <td>HDMI 2.1 · 3.5mm AUX</td>
    </tr>
    <tr>
      <td>最佳使用情境</td>
      <td>家庭劇院、多 App 安裝、KTV 加強</td>
      <td>日常串流、小空間、副電視</td>
    </tr>
  </tbody>
</table>
<p>兩款機型皆支援相同韌體功能，差別在於儲存空間、連接介面與周邊擴充性。</p>',
                        ],
                        'ten_p' => [
                            'heading' => '適合選擇 10P+ 的情境',
                            'body'    => '<p>以下情境建議選擇 10P+：</p>
<ul>
  <li>需要連接擴大機、Soundbar 或光纖音響的家庭劇院。</li>
  <li>需要外接大容量儲存裝置或管理大型媒體資料庫。</li>
  <li>常使用 Karaoke、Party 模式，想要最強的處理效能。</li>
</ul>',
                        ],
                        'ten_s' => [
                            'heading' => '適合選擇 10S 的情境',
                            'body'    => '<p>以下情境適合 10S：</p>
<ul>
  <li>臥室、租屋或小坪數空間，需要精巧機身。</li>
  <li>以直播與隨選內容為主，只需安裝少量額外 App。</li>
  <li>想要禮賓服務與最新韌體，但預算更精簡。</li>
</ul>',
                        ],
                        'next_steps' => [
                            'heading' => '選好機型後別忘了',
                            'body'    => '<p>確定機型後，記得先完成 <a href="{{setup_url}}">安裝指南</a>、閱讀 <a href="{{legal_url}}">法律聲明</a>，並收藏 <a href="{{contact_url}}">禮賓客服表單</a> 以便日後提問。</p>',
                        ],
                    ],
                ],
            ],
        ],
        'detail' => [
            'back_to_hub'  => '返回指南首頁',
            'more_guides'  => '瀏覽其他指南',
            'open_section' => '開啟指南',
        ],
        'support' => [
            'badge' => '需要協助嗎？',
            'title' => '中英文禮賓客服隨時待命',
            'copy'  => '提供訂單編號或安裝問題，我們會在一個工作天內以英文或中文回覆您。',
            'primary_label'   => '聯繫禮賓客服',
            'secondary_label' => '查看常見問題',
        ],
    ],

    'product' => [
        'hero' => [
            'subtitle' => '美國倉庫配送，提供中英文專人安裝服務。',
            'detail'   => '安全結帳 • 美國免運 • 英/中文客服',
            'reassurance' => [
                'badge' => '安心下單',
                'title' => '結帳後的流程一樣清楚',
                'copy'  => '今天下單後，後續細節我們會接手處理：安全付款、可追蹤出貨，以及需要時提供中英雙語安裝協助。',
                'bullets' => [
                    'shipping'  => '內華達州現貨美國免運，出貨後會以 email 提供追蹤編號',
                    'warranty'  => '附 1 年美國保固與 14 天退換貨，由禮賓客服協助處理',
                    'concierge' => '首次安裝、Wi‑Fi 調校與遙控器配對皆可提供英/中文支援',
                ],
            ],
        ],
        'highlights' => [
            'inventory' => '美國現貨與一年保固',
            'concierge' => '英/中文專屬開箱服務',
            'no_fees'   => '無月費與隱藏續費',
        ],
        'traffic' => [
            'badge' => '為在美華人／亞洲家庭打造',
            'title' => '美國現貨、雙語禮賓與完整保固支援',
            'lead'  => '服務在美華人／亞洲家庭：內華達倉 48 小時出貨，中文/English 禮賓代客設定，提供適合 4K 體育、追劇與日常串流的正版 SVICLOUD 硬體。',
            'bullets' => [
                'shipping'  => '48 小時美國出貨，附在地電源/HDMI 與追蹤編號',
                'concierge' => '雙語禮賓：遠端設定、Wi-Fi 調校與裝置使用指引',
                'warranty'  => '1 年美國保固 + 14 天退換貨，禮賓全程協助',
            ],
            'links' => [
                'compare' => '比較 10P+ 與 10S',
                'faq'     => '查看常見問題',
                'contact' => '聯絡禮賓客服',
            ],
        ],
        'aria' => [
            'traffic_actions' => '小雲電視盒產品主要操作',
        ],
        'reviews' => [
            'badge'           => 'Google 商店回饋',
            'title'           => 'Google 商店評價',
            'lead'            => '此評分來自 Google Customer Reviews 與 Merchant Center 收集的商店層級回饋。',
            'badge_title'     => 'Google 官方評分',
            'average_label'   => 'Google 平均評分',
            'average_score'   => '5.0',
            'average_scale'   => '滿分 5 分',
            'average_note'    => '來自 Google Customer Reviews 與 Merchant Center 的商店層級回饋平均。',
            'average_aria'    => 'Google 商店平均評分 5.0 滿分 5 分',
            'quotes_label'    => 'Google 商店評價摘錄',
            'five_star_label' => '5 顆星評價',
            'items' => [
                [
                    'quote'  => '影片品質很高，出貨也很快。',
                    'name'   => 'Google 評論者',
                    'source' => 'Google 商店評價',
                ],
                [
                    'quote'  => '出貨快速，產品品質好，賣家回覆也很積極。',
                    'name'   => 'Alan Wang',
                    'source' => 'Google 商店評價',
                ],
                [
                    'quote'  => '產品很棒。影片品質高且出貨快速，會推薦給其他人。',
                    'name'   => 'Alan Wang',
                    'source' => 'Google 商店評價',
                ],
            ],
        ],
        'faq' => [
            'badge' => '常見問題',
            'title' => '購買前最常問的 3 個問題',
            'lead'  => '配送時程、保固退換與中文安裝協助。',
            'items' => [
                'shipping' => [
                    'q' => '美國/加拿大出貨速度多久？',
                    'a' => '太平洋時間下午 2 點前下單，48 小時內由內華達倉用 USPS/UPS/FedEx 寄出。加拿大通常 5–7 個工作天（含報關）。',
                ],
                'warranty' => [
                    'q' => '包含什麼保固與退換貨？',
                    'a' => 'SVICLOUDTVBOX.US 全站皆含 1 年美國硬體保固與 14 天退換貨。提供訂單編號即可由禮賓協助排除故障、換貨或退貨。',
                ],
                'concierge' => [
                    'q' => '可以用中文協助我安裝嗎？',
                    'a' => '可以。禮賓可用中文或英文遠端帶你設定，包含 Kids Mode、卡拉 OK 麥克風配對與應用更新。',
                ],
            ],
            'sections' => [
                'device_models' => [
                    'title' => '機型與選購',
                    'items' => [
                        'model_choice' => [
                            'question' => '該買哪一款 SviCloud？',
                            'answer'   => '想要旗艦效能、兒童模式與 K 歌請選 10P+；次要房間或精省預算選 10S。詳細請看<a href="{{compare_url}}">比較表</a>。',
                        ],
                        'international_use' => [
                            'question' => '離開亞洲也能用嗎？',
                            'answer'   => '可以。裝置使用您所在地的網路（美加與海外皆可）。各串流服務仍受自身地區政策限制，請使用合法官方來源。',
                        ],
                        'box_contents' => [
                            'question' => '盒裝有哪些配件？',
                            'answer'   => '主機、美規電源供應器、HDMI 線、藍牙語音遙控器、快速入門指南。',
                        ],
                    ],
                ],
                'setup_activation' => [
                    'title' => '安裝與啟用',
                    'items' => [
                        'power_on' => [
                            'question' => '如何開機？',
                            'answer'   => '接上 HDMI 與電源，切換到對應的 HDMI 輸入，依照畫面指示完成設定。參考<a href="{{setup_guide_url}}">安裝指南</a>有圖解。',
                        ],
                        'change_language' => [
                            'question' => '怎麼切換系統語言？',
                            'answer'   => '設定 → 語言與輸入法，選 English 或 中文，隨時可切換，不需回復原廠設定。',
                        ],
                        'remote_pairing' => [
                            'question' => '遙控器沒反應怎麼辦？',
                            'answer'   => '先換電池，再按住 VOL- + VOL+ 靠近主機配對；如有需要重開主機後再配對。',
                        ],
                    ],
                ],
                'apps_content' => [
                    'title' => 'App 與內容',
                    'items' => [
                        'preinstalled' => [
                            'question' => '有預載 SviCloud App 嗎？',
                            'answer'   => '出廠是原生 Android 桌面，未預載第三方串流 App。禮賓客服可指引安全安裝。',
                        ],
                        'third_party' => [
                            'question' => '可以裝 Netflix 或其他 App 嗎？',
                            'answer'   => '可從 Google Play 或官方來源安裝。相容性與畫質依各服務而定，請使用合法授權的來源。',
                        ],
                        'family_content' => [
                            'question' => '有適合家庭的內容嗎？',
                            'answer'   => '支援兒童模式、雙語內容與家長監護，並可安裝適合全家的官方 App。',
                        ],
                        'adult_content' => [
                            'question' => '有成人內容嗎？',
                            'answer'   => '沒有。我們不預載成人內容，也不支援非法或未成年不宜的服務。請遵守當地法律與平台政策。',
                        ],
                    ],
                ],
                'features_limitations' => [
                    'title' => '功能與限制',
                    'items' => [
                        'karaoke_support' => [
                            'question' => '每台都支援 K 歌嗎？',
                            'answer'   => '10P+ 支援 K 歌與雙麥克風；10S 專注於核心串流功能，沒有額外 K 歌特色。',
                        ],
                        'voice_control' => [
                            'question' => '語音控制怎麼用？',
                            'answer'   => '藍牙語音遙控可搜尋、開 App、控制播放；如需重配對，按 VOL- + VOL+。',
                        ],
                        'subtitle_speed' => [
                            'question' => '字幕速度可以調嗎？',
                            'answer'   => '字幕時間由各 App/播放器控制，請在 App 內調整；系統沒有全域字幕速度設定。',
                        ],
                    ],
                ],
                'troubleshooting_support' => [
                    'title' => '疑難排解與客服',
                    'items' => [
                        'buffering' => [
                            'question' => '畫面模糊或常緩衝，怎麼辦？',
                            'answer'   => '測速、優先使用有線或 Wi-Fi 6，將主機靠近路由器並重開主機/路由器。更多建議見<a href="{{setup_guide_url}}">安裝指南</a>。',
                        ],
                        'orz_installer' => [
                            'question' => '某串流 App 或安裝程式無法開啟怎麼辦？',
                            'answer'   => '請從官方來源重新安裝、清除 App 快取並重啟。避免非官方 APK。如仍有問題，提供 App 名稱與錯誤訊息給客服。',
                        ],
                        'stuck_loading' => [
                            'question' => '小雲盒子停在載入畫面或 Logo 怎麼辦？',
                            'answer'   => '請先拔掉電源 2-3 分鐘，移除 USB 或其他配件，只保留電源與 HDMI。重新插電後，馬上對著盒子連續按遙控器紅色電源鍵約 5-20 次，直到 Recovery 出現。請先選 <strong>Reboot system now</strong>；若仍卡住，再次進入 Recovery 後選 <strong>Factory reset</strong> 或 <strong>Wipe data/factory data reset</strong>。恢復出廠設定會清除設定與已安裝 App。',
                        ],
                        'contact_support' => [
                            'question' => '怎麼聯絡客服？',
                            'answer'   => '透過聯絡表單並附上訂單編號、裝置型號與截圖：<a href="{{support_url}}">聯絡禮賓客服</a>。',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
