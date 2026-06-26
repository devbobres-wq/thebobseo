<?php

return [
    'meta' => [
        'title'               => 'FAQ — :company | Cloaking Iklan & Perlindungan Trafik',
        'description'         => 'Jawaban tentang :company: cloaking, pemfilteran bot/VPN, aturan routing, integrasi, penagihan, pembayaran kripto, waktu aktivasi, dan lainnya.',
        'keywords'            => 'faq cloaking iklan, bantuan cloaker, pemfilteran bot, deteksi vpn/proxy, routing berbasis aturan, perlindungan trafik, dukungan :company_lc',
        'og_locale'           => 'id_ID',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Semua yang perlu Anda ketahui tentang cloaking, filtering, integrasi, penagihan, dan setup.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Jawaban cepat tentang cloaking & filtering trafik dari :company.',
    ],

    'breadcrumb' => [
        'title_html' => 'Cloaking <span>FAQ</span>',
        'kicker'     => 'Segala hal tentang cloaking, filtering & setup',
        'home'       => 'Beranda',
        'current'    => 'FAQ',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Pertanyaan</span> yang sering diajukan',
        'subtitle'   => 'Jawaban cepat tentang :company — cloaking iklan, pemfilteran bot/VPN, aturan routing, integrasi, penagihan, uji coba gratis, dan lainnya.',
    ],

    'items' => [
        [
            'q' => 'Apa itu :company dan bagaimana cloaking bekerja?',
            'a' => ':company adalah platform routing sadar-kebijakan dan pemfilteran trafik. Kami mengevaluasi sinyal seperti IP/ASN, penggunaan VPN/proxy, geo, perangkat/OS, bahasa, user-agent, dan perilaku untuk mengelompokkan pengunjung dan mengarahkan ke pengalaman yang tepat—mengurangi penipuan dan melindungi ROAS.',
        ],
        [
            'q' => 'Apakah cloaking sesuai kebijakan platform iklan?',
            'a' => 'Alat kami membantu menyaring trafik tidak valid dan merutekan pengunjung. Kepatuhan terhadap kebijakan Meta, Google, TikTok, serta hukum setempat adalah tanggung jawab Anda. :company tidak boleh digunakan untuk menyesatkan reviewer atau melanggar aturan iklan.',
        ],
        [
            'q' => 'Platform dan sumber trafik apa yang didukung?',
            'a' => 'Agnostik sumber: Facebook/Instagram, Google Ads, TikTok, YouTube, jaringan native, programmatic/DSP, afiliasi, dan pembelian langsung. Selama trafiknya web, Anda dapat memfilter & merutekannya dengan :company.',
        ],
        [
            'q' => 'Bagaimana cara mengintegrasikan :company?',
            'a' => 'Tambahkan snippet JS/PHP ringan atau gunakan redirect server-to-server dan REST API kami. Tersedia snippet WordPress dan contoh middleware. Tim kami siap membantu setup.',
        ],
        [
            'q' => 'Sinyal apa yang difilter?',
            'a' => 'Reputasi IP & ASN/ISP, penggunaan VPN/proxy/TOR, perangkat/OS, browser/user-agent, bahasa/locale, pemeriksaan geo & velocity, waktu di halaman, pola perilaku dasar. Campurkan preset dengan aturan Anda.',
        ],
        [
            'q' => 'Apakah filtering memperlambat halaman saya?',
            'a' => 'Keputusan di-cache dan dibuat di edge dengan latensi rendah. Umumnya kurang dari 50 ms end-to-end. Pemeriksaan asinkron yang lebih ketat opsional.',
        ],
        [
            'q' => 'Seberapa cepat aktivasi setelah mendaftar?',
            'a' => 'Instan. Setelah workspace dibuat, tempel snippet dan mulai merutekan trafik. Add-on enterprise atau aturan kustom dapat diaktifkan di hari yang sama.',
        ],
        [
            'q' => 'Apakah Anda menerima pembayaran kripto?',
            'a' => 'Ya. Kami menerima kripto utama untuk paket bulanan dan tahunan. Setelah membuat akun, hubungi support untuk alamat pembayaran atau invoice.',
        ],
        [
            'q' => 'Apakah ada uji coba gratis? Bagaimana penagihan?',
            'a' => 'Ya—mulai gratis untuk memvalidasi akurasi filtering dan dashboard. Paket bulanan atau tahunan (diskon tahunan). Bisa dibatalkan kapan saja.',
        ],
        [
            'q' => 'Bagaimana :company dibandingkan cloaker lain?',
            'a' => ':company berfokus pada routing sadar kebijakan, fingerprinting andal, dan analitik transparan. Kami memadukan intel IP/ASN dengan sinyal perangkat & perilaku, menyediakan log keputusan yang dapat diekspor, serta dukungan cepat. Banyak alat bersifat “black box”—kami menjelaskan alasan di balik setiap keputusan.',
        ],
        [
            'q' => 'Bisakah saya menggunakan domain & landing page sendiri?',
            'a' => 'Tentu. Arahkan domain/subdomain Anda, dan rute ke URL tujuan apa pun, varian split-test, atau halaman khusus geo/perangkat.',
        ],
        [
            'q' => 'Apakah Anda menyimpan data pengguna? Apakah ada DPA?',
            'a' => 'Kami menyimpan log minimal untuk keamanan & analitik (mis., IP, user-agent, hasil keputusan). Retensi dapat dikonfigurasi per paket. DPA tersedia atas permintaan.',
        ],
        [
            'q' => 'Apa yang terjadi jika reviewer iklan mengunjungi tautan saya?',
            'a' => 'Aturan Anda yang menentukan. Misalnya, tampilkan halaman patuh atau soft-404 untuk reviewer yang ditandai, sementara pengguna asli menuju penawaran utama.',
        ],
        [
            'q' => 'Bisakah saya mengekspor log dan integrasi dengan BI?',
            'a' => 'Ya. Ekspor log keputusan via CSV, webhook, atau API ke data warehouse/dasbor BI Anda.',
        ],
        [
            'q' => 'Apakah Anda menyediakan dukungan 24/7?',
            'a' => 'Ya. Dukungan chat/email 24/7 untuk semua paket berbayar, dengan opsi SLA untuk enterprise.',
        ],
    ],
];
