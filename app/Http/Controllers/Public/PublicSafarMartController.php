<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicSafarMartController extends Controller
{

    public function index()
    {
        $wa_link = "https://api.whatsapp.com/send?phone=6285283213828&text=Assalamu%E2%80%99alaikum%2C%0ASaya%20tertarik%20untuk%20memasang%20iklan%20di%20Safar%20Friendly%20melalui%20SafarAds";

        $safar = [
            "list" => [
                [
                    "id" => 1,
                    "key" => "sosmed",
                    "title" => "Safar Ads Social Media"
                ],
                [
                    "id" => 2,
                    "key" => "website",
                    "title" => "Safar Ads Website"
                ],
                [
                    "id" => 3,
                    "key" => "paket",
                    "title" => "Bundling Package"
                ]
            ],
            "sosmed" => [
                [
                    "id" => 1,
                    "title" => "Basic",
                    "detail" => ['1x Instagram Story/hari', '1x Feed Post/hari', 'Mention'],
                    "link" => $wa_link,
                    "long_time" => [
                        "price" => '1.000.000',
                        "price_promo" => null,
                        "duration" => '14 Days',
                    ],
                    "short_time" => [
                        "price" => '75.000',
                        "price_promo" => null,
                        "duration" => 'Day',
                    ],
                ],
                [
                    "id" => 2,
                    "title" => "Standard",
                    "detail" => ['1x Instagram Story/hari', '1x Reel Video/lifetime', '1x Feed Post/lifetime', '1x Video Tiktok/lifetime'],
                    "link" => $wa_link,
                    "long_time" => [
                        "price" => '3.000.000',
                        "price_promo" => '2.500.000',
                        "duration" => '14 Days',
                    ],
                    "short_time" => [
                        "price" => '185.000',
                        "price_promo" => null,
                        "duration" => 'Day',
                    ]
                ],
                [
                    "id" => 3,
                    "title" => "Premium",
                    "detail" => ['3x Instagram Story/hari', '1x Reel Video/lifetime', '2x Feed Post/lifetime', '1x Video Tiktok/lifetime'],
                    "link" => $wa_link,
                    "long_time" => [
                        "price" => '4.500.000',
                        "price_promo" => null,
                        "duration" => '30 Days',
                    ],
                    "short_time" => [
                        "price" => '200.000',
                        "price_promo" => null,
                        "duration" => 'Day',
                    ]
                ],
                [
                    "id" => 4,
                    "title" => "Add-Ons",
                    "detail" => ['Penempatan Konten di Highlight Instagram'],
                    "link" => $wa_link,
                    "long_time" => [
                        "price" => '300.000',
                        "price_promo" => null,
                        "duration" => '30 Days + 7 Days',
                    ]
                ],
            ],
            "website" => [
                [
                    "id" => 1,
                    "title" => "Article Placement",
                    "detail" => ['5 Artikel (SEO Friendly, 500-700 kata)', 'Backlink'],
                    "duration" => '30 Day Promotions',
                    "price" => 500000,
                    "link" => $wa_link,
                ],
                [
                    "id" => 2,
                    "title" => "Bundling Package",
                    "detail" => ['5 artikel + 1 Banner Promosi di Homepage Website'],
                    "duration" => '30 Day Promotions',
                    "price" => 1500000,
                    "link" => $wa_link,
                ],
                [
                    "id" => 3,
                    "title" => "Product Endorse",
                    "detail" => ['Kombinasi Artikel', 'Banner Promosi di Homepage', 'Product Endorse'],
                    "duration" => 'Lifetime',
                    "price" => 2000000,
                    "link" => $wa_link,
                ],
                [
                    "id" => 4,
                    "title" => "Additional Article Creation",
                    "detail" => ['Pembuatan Artikel Tambahan: Rp 250.000 / artikel'],
                    "duration" => null,
                    "price" => 250000,
                    "link" => $wa_link,
                ],
            ],
            "paket" => [
                [
                    "id" => 1,
                    "title" => "Bundling Basic",
                    "detail" => ['Paket Social Media Basic', '1 Artikel Advertorial di Website'],
                    "duration" => '14 Day Promotions',
                    "price" => 2500000,
                    "link" => $wa_link,
                ],
                [
                    "id" => 2,
                    "title" => "Bundling Standard",
                    "detail" => ['Paket Social Media Standard', '1 Artikel', '1 Homepage Banner'],
                    "duration" => '14 Day Promotions',
                    "price" => 5500000,
                    "link" => $wa_link,
                ],
                [
                    "id" => 3,
                    "title" => "Bundling Premium",
                    "detail" => ['Paket Social Media Premium', '1 Artikel', 'Homepage Banner Promosi'],
                    "duration" => '30 Day Promotions',
                    "price" => 8500000,
                    "link" => $wa_link,
                ]
            ],
        ];

        return $safar;
    }
}
