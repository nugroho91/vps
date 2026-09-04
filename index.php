<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Nodeku — VPS Indonesia, Aktif dalam 60 Detik</title>

<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap"
      rel="stylesheet">

<style>

/* =========================================================
   ROOT
========================================================= */

:root{

    --bg:#0c1224;

    --bg-raised:#121a33;

    --bg-raised-2:#17203f;

    --line:#263258;

    --text:#e9edf7;

    --text-dim:#9aa5c7;

    --text-faint:#5f6c93;

    --amber:#ff9d4d;

    --cyan:#5fd4e0;

    --green:#6ee7a8;

    --red:#ff6b6b;

    --radius-s:3px;

    --radius-m:6px;
}


/* =========================================================
   RESET
========================================================= */

*{

    box-sizing:border-box;

    margin:0;

    padding:0;

}


html{

    scroll-behavior:smooth;

}


body{

    background:var(--bg);

    color:var(--text);

    font-family:'Space Grotesk',sans-serif;

    line-height:1.5;

    -webkit-font-smoothing:antialiased;

    background-image:

        linear-gradient(
            var(--bg) 0%,
            var(--bg) 100%
        ),

        linear-gradient(
            to right,
            rgba(255,255,255,.025) 1px,
            transparent 1px
        ),

        linear-gradient(
            to bottom,
            rgba(255,255,255,.025) 1px,
            transparent 1px
        );

    background-size:

        auto,

        48px 48px,

        48px 48px;
}


a{

    color:inherit;

}


.wrap{

    max-width:1180px;

    margin:0 auto;

    padding:0 28px;
}


.mono{

    font-family:'IBM Plex Mono',monospace;
}


/* =========================================================
   HEADER
========================================================= */

header{

    position:sticky;

    top:0;

    z-index:100;

    background:
        rgba(12,18,36,.88);

    backdrop-filter:blur(12px);

    border-bottom:
        1px solid var(--line);
}


.nav{

    height:68px;

    display:flex;

    align-items:center;

    justify-content:space-between;
}


.logo{

    display:flex;

    align-items:center;

    gap:10px;

    font-weight:700;

    font-size:1.08rem;
}


.logo .dot{

    width:9px;

    height:9px;

    border-radius:50%;

    background:var(--amber);

    box-shadow:
        0 0 10px 2px
        rgba(255,157,77,.55);
}


nav.links{

    display:flex;

    align-items:center;

    gap:30px;
}


nav.links a{

    color:var(--text-dim);

    text-decoration:none;

    font-size:.92rem;

    transition:.2s;
}


nav.links a:hover{

    color:var(--text);
}


/* =========================================================
   BUTTON
========================================================= */

.btn{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    padding:11px 18px;

    border-radius:var(--radius-s);

    font-size:.88rem;

    font-weight:600;

    text-decoration:none;

    cursor:pointer;

    border:1px solid transparent;

    transition:
        transform .12s,
        background .15s,
        border-color .15s;
}


.btn:hover{

    transform:translateY(-1px);
}


.btn:active{

    transform:translateY(1px);
}


.btn-amber{

    background:var(--amber);

    color:#1a1000;
}


.btn-amber:hover{

    background:#ffb06b;
}


.btn-ghost{

    border-color:var(--line);

    color:var(--text);
}


.btn-ghost:hover{

    border-color:#3b4a80;

    background:rgba(255,255,255,.025);
}


/* =========================================================
   HERO
========================================================= */

.hero{

    padding:84px 0 96px;

    display:grid;

    grid-template-columns:
        1.05fr .95fr;

    gap:56px;

    align-items:center;
}


.kicker{

    font-family:'IBM Plex Mono',monospace;

    font-size:.78rem;

    color:var(--cyan);

    display:flex;

    align-items:center;

    gap:8px;
}


.kicker::before{

    content:"";

    width:6px;

    height:6px;

    border-radius:50%;

    background:var(--cyan);

    box-shadow:
        0 0 8px 1px
        rgba(95,212,224,.7);
}


h1{

    font-size:
        clamp(
            2.3rem,
            4vw,
            3.4rem
        );

    line-height:1.08;

    letter-spacing:-.02em;

    margin:18px 0 22px;

    font-weight:700;
}


h1 span{

    color:var(--text-dim);
}


.lead{

    color:var(--text-dim);

    font-size:1.08rem;

    max-width:46ch;

    margin-bottom:32px;
}


.hero-ctas{

    display:flex;

    gap:14px;

    flex-wrap:wrap;
}


.hero-meta{

    margin-top:40px;

    display:flex;

    gap:36px;

    flex-wrap:wrap;
}


.hero-meta div{

    font-family:'IBM Plex Mono',monospace;
}


.hero-meta .n{

    font-size:1.3rem;

    color:var(--text);

    font-weight:600;
}


.hero-meta .l{

    font-size:.76rem;

    color:var(--text-faint);

    margin-top:2px;
}


/* =========================================================
   TERMINAL
========================================================= */

.term{

    background:var(--bg-raised);

    border:1px solid var(--line);

    border-radius:var(--radius-m);

    overflow:hidden;

    box-shadow:
        0 30px 60px -20px
        rgba(0,0,0,.6);
}


.term-bar{

    display:flex;

    align-items:center;

    gap:8px;

    padding:12px 16px;

    border-bottom:
        1px solid var(--line);

    background:var(--bg-raised-2);
}


.term-bar .d{

    width:10px;

    height:10px;

    border-radius:50%;
}


.d1{

    background:#ff6259;
}


.d2{

    background:#ffbd2e;
}


.d3{

    background:#27c93f;
}


.term-bar .title{

    font-family:'IBM Plex Mono',monospace;

    font-size:.74rem;

    color:var(--text-faint);

    margin-left:6px;
}


.term-body{

    padding:22px 20px 26px;

    font-family:'IBM Plex Mono',monospace;

    font-size:.84rem;

    color:#b9c3e0;

    min-height:300px;
}


.ln{

    margin-bottom:9px;

    white-space:pre-wrap;

    animation:
        appear .25s ease forwards;

    opacity:0;
}


.prompt{

    color:var(--cyan);
}


.ok{

    color:var(--green);
}


.val{

    color:var(--amber);
}


.cursor{

    display:inline-block;

    width:7px;

    height:14px;

    background:var(--cyan);

    animation:
        blink 1s step-end infinite;

    vertical-align:-2px;
}


@keyframes appear{

    to{

        opacity:1;

    }

}


@keyframes blink{

    50%{

        opacity:0;

    }

}


/* =========================================================
   SECTIONS
========================================================= */

section{

    padding:88px 0;

    border-top:
        1px solid var(--line);
}


.section-head{

    display:flex;

    justify-content:space-between;

    align-items:flex-end;

    gap:24px;

    margin-bottom:46px;

    flex-wrap:wrap;
}


.section-head h2{

    font-size:
        clamp(
            1.7rem,
            2.6vw,
            2.2rem
        );

    letter-spacing:-.015em;
}


.section-head p{

    color:var(--text-dim);

    max-width:46ch;
}


.tag{

    font-family:'IBM Plex Mono',monospace;

    font-size:.76rem;

    color:var(--text-faint);

    text-transform:lowercase;

    margin-bottom:5px;
}


/* =========================================================
   REGIONS
========================================================= */

.regions{

    display:flex;

    border:1px solid var(--line);

    border-radius:var(--radius-m);

    overflow:hidden;
}


.region{

    flex:1;

    padding:22px 20px;

    border-right:
        1px solid var(--line);
}


.region:last-child{

    border-right:none;
}


.region .city{

    font-weight:600;

    margin-bottom:6px;
}


.region .ping{

    font-family:'IBM Plex Mono',monospace;

    font-size:.8rem;

    color:var(--green);
}


.region .ping::before{

    content:"● ";

    font-size:.6rem;
}


/* =========================================================
   PLANS
========================================================= */

.plans{

    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    border:1px solid var(--line);

    border-radius:var(--radius-m);

    overflow:hidden;
}


.plan{

    padding:30px 24px;

    border-right:
        1px solid var(--line);

    display:flex;

    flex-direction:column;
}


.plan:last-child{

    border-right:none;
}


.plan.featured{

    background:var(--bg-raised);

    position:relative;
}


.plan.featured::before{

    content:"PALING BANYAK DIPAKAI";

    font-family:'IBM Plex Mono',monospace;

    font-size:.62rem;

    color:var(--amber);

    position:absolute;

    top:14px;

    right:20px;
}


.plan .name{

    font-size:1.05rem;

    font-weight:600;

    margin-bottom:4px;
}


.plan .desc{

    color:var(--text-faint);

    font-size:.82rem;

    margin-bottom:22px;

    min-height:42px;
}


.plan .price{

    font-family:'IBM Plex Mono',monospace;

    font-size:2rem;

    font-weight:600;
}


.plan .price sup{

    font-size:.9rem;

    color:var(--text-dim);

    font-weight:500;
}


.plan .per{

    color:var(--text-faint);

    font-size:.8rem;

    margin-bottom:22px;
}


.specs{

    list-style:none;

    flex:1;

    margin-bottom:24px;
}


.specs li{

    display:flex;

    justify-content:space-between;

    gap:10px;

    padding:9px 0;

    border-bottom:
        1px dashed var(--line);

    font-size:.86rem;
}


.specs li:last-child{

    border-bottom:none;
}


.specs .k{

    color:var(--text-faint);
}


.specs .v{

    font-family:'IBM Plex Mono',monospace;

    text-align:right;
}


.plan .btn{

    width:100%;
}


/* =========================================================
   FEATURES
========================================================= */

.features{

    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:1px;

    background:var(--line);

    border:1px solid var(--line);

    border-radius:var(--radius-m);

    overflow:hidden;
}


.feature{

    background:var(--bg);

    padding:28px 26px;
}


.feature .idx{

    font-family:'IBM Plex Mono',monospace;

    color:var(--text-faint);

    font-size:.78rem;

    margin-bottom:14px;
}


.feature h3{

    font-size:1.02rem;

    margin-bottom:8px;
}


.feature p{

    color:var(--text-dim);

    font-size:.88rem;
}


/* =========================================================
   PAYMENT
========================================================= */

.pay-strip{

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:24px;

    padding:26px 28px;

    border:1px solid var(--line);

    border-radius:var(--radius-m);

    background:var(--bg-raised);

    flex-wrap:wrap;
}


.pay-strip .left{

    display:flex;

    align-items:center;

    gap:16px;
}


.pay-badge{

    font-family:'IBM Plex Mono',monospace;

    font-size:.72rem;

    color:var(--bg);

    background:var(--cyan);

    padding:4px 9px;

    border-radius:3px;

    font-weight:600;
}


.pay-methods{

    display:flex;

    gap:10px;

    flex-wrap:wrap;

    color:var(--text-faint);

    font-size:.82rem;
}


.pay-methods span{

    border:1px solid var(--line);

    padding:5px 10px;

    border-radius:3px;

    font-family:'IBM Plex Mono',monospace;

    font-size:.74rem;
}


/* =========================================================
   CTA
========================================================= */

.cta-box{

    margin-top:40px;

    padding:35px;

    border:1px solid var(--line);

    background:
        linear-gradient(
            135deg,
            rgba(255,157,77,.08),
            rgba(95,212,224,.04)
        );

    border-radius:var(--radius-m);

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:20px;

    flex-wrap:wrap;
}


.cta-box h3{

    margin-bottom:5px;
}


.cta-box p{

    color:var(--text-dim);

    font-size:.9rem;
}


/* =========================================================
   FOOTER
========================================================= */

footer{

    border-top:
        1px solid var(--line);

    padding:44px 0;
}


.footer-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    gap:16px;
}


footer .fine{

    color:var(--text-faint);

    font-size:.82rem;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:980px){

    .hero{

        grid-template-columns:1fr;

    }

    .plans{

        grid-template-columns:
            1fr 1fr;

    }

    .plan{

        border-bottom:
            1px solid var(--line);

    }

    .regions{

        flex-wrap:wrap;

    }

    .region{

        flex:1 1 50%;

        border-bottom:
            1px solid var(--line);

    }

}


@media(max-width:780px){

    .features{

        grid-template-columns:1fr;

    }

}


@media(max-width:620px){

    .wrap{

        padding:0 18px;

    }

    nav.links{

        display:none;

    }

    .hero{

        padding-top:55px;

    }

    .plans{

        grid-template-columns:1fr;

    }

    .plan{

        border-right:none;

    }

    .regions{

        display:grid;

        grid-template-columns:1fr 1fr;

    }

    .region{

        flex:none;

        border-right:
            1px solid var(--line);

    }

    .cta-box{

        padding:25px;

    }

}


/* =========================================================
   LOADING
========================================================= */

.loading{

    position:fixed;

    inset:0;

    background:#0c1224;

    display:flex;

    align-items:center;

    justify-content:center;

    z-index:9999;

    transition:
        opacity .4s,
        visibility .4s;
}


.loading.hide{

    opacity:0;

    visibility:hidden;
}


.loader{

    width:35px;

    height:35px;

    border:3px solid var(--line);

    border-top-color:var(--amber);

    border-radius:50%;

    animation:
        spin .7s linear infinite;
}


@keyframes spin{

    to{

        transform:rotate(360deg);

    }

}

</style>

</head>


<body>


<!-- =====================================================
     LOADING
====================================================== -->

<div class="loading" id="loading">

    <div class="loader"></div>

</div>


<!-- =====================================================
     HEADER
====================================================== -->

<header>

<div class="wrap nav">

    <div class="logo">

        <span class="dot"></span>

        nodeku

    </div>


    <nav class="links">

        <a href="#plans">
            Paket
        </a>

        <a href="#regions">
            Lokasi Server
        </a>

        <a href="#features">
            Fitur
        </a>

        <a href="#pay">
            Pembayaran
        </a>

    </nav>


    <a
        href="#plans"
        class="btn btn-amber"
    >
        Pesan VPS
    </a>

</div>

</header>


<!-- =====================================================
     HERO
====================================================== -->

<section
    class="hero"
    style="border-top:none;"
>

<div class="wrap"
     style="display:contents;">

    <div>

        <div class="kicker">

            status.nodeku.id —
            semua region normal

        </div>


        <h1>

            VPS yang
            <span>hidup</span>

            <br>

            60 detik
            setelah bayar.

        </h1>


        <p class="lead">

            KVM murni, NVMe, dan root access penuh.
            Tanpa antre tiket, tanpa menunggu
            verifikasi manual.

            Server langsung diproses setelah
            pembayaran DOKU dikonfirmasi.

        </p>


        <div class="hero-ctas">

            <a
                href="#plans"
                class="btn btn-amber"
            >
                Lihat Paket VPS
            </a>


            <a
                href="#pay"
                class="btn btn-ghost"
            >
                Cara Pembayaran →
            </a>

        </div>


        <div class="hero-meta">

            <div>

                <div class="n">

                    60
                    <span
                        style="
                        color:var(--text-faint);
                        font-size:.9rem;
                        "
                    >
                        dtk
                    </span>

                </div>

                <div class="l">
                    waktu provisioning
                </div>

            </div>


            <div>

                <div class="n">

                    99.9
                    <span
                        style="
                        color:var(--text-faint);
                        font-size:.9rem;
                        "
                    >
                        %
                    </span>

                </div>

                <div class="l">
                    SLA uptime
                </div>

            </div>


            <div>

                <div class="n">
                    4
                </div>

                <div class="l">
                    lokasi data center
                </div>

            </div>

        </div>

    </div>


    <!-- TERMINAL -->

    <div class="term">

        <div class="term-bar">

            <span class="d d1"></span>

            <span class="d d2"></span>

            <span class="d d3"></span>

            <span class="title">
                provisioning — vps-jkt-04
            </span>

        </div>


        <div
            class="term-body"
            id="termBody"
        ></div>

    </div>

</div>

</section>


<!-- =====================================================
     SERVER REGION
====================================================== -->

<section id="regions">

<div class="wrap">

    <div class="section-head">

        <div>

            <div class="tag">
                latensi dari jakarta
            </div>

            <h2>
                Server dekat dengan pengguna kamu
            </h2>

        </div>


        <p>

            Pilih lokasi data center
            saat proses pemesanan.

            Semua region menggunakan
            NVMe dan jaringan cepat.

        </p>

    </div>


    <div class="regions">

        <div class="region">

            <div class="city">
                Jakarta, ID
            </div>

            <div class="ping">
                2 ms
            </div>

        </div>


        <div class="region">

            <div class="city">
                Singapura, SG
            </div>

            <div class="ping">
                18 ms
            </div>

        </div>


        <div class="region">

            <div class="city">
                Tokyo, JP
            </div>

            <div class="ping">
                64 ms
            </div>

        </div>


        <div class="region">

            <div class="city">
                Frankfurt, DE
            </div>

            <div class="ping">
                211 ms
            </div>

        </div>

    </div>

</div>

</section>


<!-- =====================================================
     VPS PLANS
====================================================== -->

<section id="plans">

<div class="wrap">

    <div class="section-head">

        <div>

            <div class="tag">
                harga per bulan, idr
            </div>

            <h2>
                Paket VPS
            </h2>

        </div>


        <p>

            Semua paket termasuk
            1 IP publik dan
            snapshot mingguan gratis.

        </p>

    </div>


    <div class="plans">


        <!-- NANO -->

        <div class="plan">

            <div class="name">
                Nano
            </div>

            <div class="desc">

                Untuk bot, cron job,
                dan proyek uji coba.

            </div>


            <div class="price">

                <sup>Rp</sup>
                35rb

            </div>


            <div class="per">
                / bulan
            </div>


            <ul class="specs">

                <li>

                    <span class="k">
                        vCPU
                    </span>

                    <span class="v">
                        1 core
                    </span>

                </li>


                <li>

                    <span class="k">
                        RAM
                    </span>

                    <span class="v">
                        1 GB
                    </span>

                </li>


                <li>

                    <span class="k">
                        Storage
                    </span>

                    <span class="v">
                        20 GB NVMe
                    </span>

                </li>


                <li>

                    <span class="k">
                        Transfer
                    </span>

                    <span class="v">
                        1 TB
                    </span>

                </li>

            </ul>


            <a
                href="checkout.php?plan=Nano"
                class="btn btn-ghost"
            >
                Pilih Nano
            </a>

        </div>


        <!-- STANDARD -->

        <div
            class="plan featured"
        >

            <div class="name">
                Standard
            </div>

            <div class="desc">

                Website, API,
                dan aplikasi
                skala kecil-menengah.

            </div>


            <div class="price">

                <sup>Rp</sup>
                89rb

            </div>


            <div class="per">
                / bulan
            </div>


            <ul class="specs">

                <li>

                    <span class="k">
                        vCPU
                    </span>

                    <span class="v">
                        2 core
                    </span>

                </li>


                <li>

                    <span class="k">
                        RAM
                    </span>

                    <span class="v">
                        4 GB
                    </span>

                </li>


                <li>

                    <span class="k">
                        Storage
                    </span>

                    <span class="v">
                        80 GB NVMe
                    </span>

                </li>


                <li>

                    <span class="k">
                        Transfer
                    </span>

                    <span class="v">
                        4 TB
                    </span>

                </li>

            </ul>


            <a
                href="checkout.php?plan=Standard"
                class="btn btn-amber"
            >
                Pilih Standard
            </a>

        </div>


        <!-- PERFORMA -->

        <div class="plan">

            <div class="name">
                Performa
            </div>

            <div class="desc">

                Traffic tinggi,
                database,
                atau multi-service.

            </div>


            <div class="price">

                <sup>Rp</sup>
                219rb

            </div>


            <div class="per">
                / bulan
            </div>


            <ul class="specs">

                <li>

                    <span class="k">
                        vCPU
                    </span>

                    <span class="v">
                        4 core
                    </span>

                </li>


                <li>

                    <span class="k">
                        RAM
                    </span>

                    <span class="v">
                        8 GB
                    </span>

                </li>


                <li>

                    <span class="k">
                        Storage
                    </span>

                    <span class="v">
                        160 GB NVMe
                    </span>

                </li>


                <li>

                    <span class="k">
                        Transfer
                    </span>

                    <span class="v">
                        8 TB
                    </span>

                </li>

            </ul>


            <a
                href="checkout.php?plan=Performa"
                class="btn btn-ghost"
            >
                Pilih Performa
            </a>

        </div>


        <!-- SKALA -->

        <div class="plan">

            <div class="name">
                Skala
            </div>

            <div class="desc">

                Beban produksi berat
                dan game server.

            </div>


            <div class="price">

                <sup>Rp</sup>
                459rb

            </div>


            <div class="per">
                / bulan
            </div>


            <ul class="specs">

                <li>

                    <span class="k">
                        vCPU
                    </span>

                    <span class="v">
                        8 core
                    </span>

                </li>


                <li>

                    <span class="k">
                        RAM
                    </span>

                    <span class="v">
                        16 GB
                    </span>

                </li>


                <li>

                    <span class="k">
                        Storage
                    </span>

                    <span class="v">
                        320 GB NVMe
                    </span>

                </li>


                <li>

                    <span class="k">
                        Transfer
                    </span>

                    <span class="v">
                        16 TB
                    </span>

                </li>

            </ul>


            <a
                href="checkout.php?plan=Skala"
                class="btn btn-ghost"
            >
                Pilih Skala
            </a>

        </div>


    </div>


    <!-- CTA -->

    <div class="cta-box">

        <div>

            <h3>
                Siap deploy server?
            </h3>

            <p>
                Pilih paket VPS dan lanjutkan
                pembayaran melalui DOKU.
            </p>

        </div>


        <a
            href="#plans"
            class="btn btn-amber"
        >
            Pilih VPS →
        </a>

    </div>

</div>

</section>


<!-- =====================================================
     FEATURES
====================================================== -->

<section id="features">

<div class="wrap">

    <div class="section-head">

        <div>

            <div class="tag">
                di bawah tenda
            </div>

            <h2>
                Dibangun untuk yang suka
                pegang kendali
            </h2>

        </div>

    </div>


    <div class="features">


        <div class="feature">

            <div class="idx">
                root@
            </div>

            <h3>
                Akses root penuh
            </h3>

            <p>
                Instal apa saja,
                konfigurasi apa saja.
                Server sepenuhnya berada
                dalam kendali kamu.
            </p>

        </div>


        <div class="feature">

            <div class="idx">
                kvm//
            </div>

            <h3>
                Virtualisasi KVM
            </h3>

            <p>
                Resource VPS terisolasi
                dan dirancang untuk
                performa yang stabil.
            </p>

        </div>


        <div class="feature">

            <div class="idx">
                img:*
            </div>

            <h3>
                OS & template
            </h3>

            <p>
                Ubuntu, Debian,
                AlmaLinux hingga
                template Docker.
            </p>

        </div>


        <div class="feature">

            <div class="idx">
                snap#
            </div>

            <h3>
                Snapshot mingguan
            </h3>

            <p>
                Backup snapshot membantu
                melakukan rollback ketika
                deployment bermasalah.
            </p>

        </div>


        <div class="feature">

            <div class="idx">
                net.io
            </div>

            <h3>
                DDoS Protection
            </h3>

            <p>
                Perlindungan jaringan
                untuk membantu menjaga
                layanan tetap tersedia.
            </p>

        </div>


        <div class="feature">

            <div class="idx">
                cli$
            </div>

            <h3>
                API & CLI
            </h3>

            <p>
                Siapkan automasi provisioning,
                resize, dan pengelolaan
                VPS melalui API.
            </p>

        </div>


    </div>

</div>

</section>


<!-- =====================================================
     PAYMENT
====================================================== -->

<section id="pay">

<div class="wrap">

    <div class="section-head">

        <div>

            <div class="tag">
                checkout
            </div>

            <h2>
                Bayar sekali,
                server diproses otomatis
            </h2>

        </div>


        <p>

            Pembayaran diproses melalui
            DOKU. Setelah pembayaran
            dikonfirmasi oleh sistem,
            order dapat diproses untuk
            provisioning VPS.

        </p>

    </div>


    <div class="pay-strip">

        <div class="left">

            <span class="pay-badge">
                DOKU
            </span>

            <span
                style="
                color:var(--text-dim);
                font-size:.9rem;
                "
            >
                Payment Gateway
            </span>

        </div>


        <div class="pay-methods">

            <span>
                Virtual Account
            </span>

            <span>
                QRIS
            </span>

            <span>
                Kartu Kredit
            </span>

            <span>
                DOKU Wallet
            </span>

            <span>
                Gerai Retail
            </span>

        </div>

    </div>

</div>

</section>


<!-- =====================================================
     FOOTER
====================================================== -->

<footer>

<div class="wrap footer-row">

    <div class="logo">

        <span class="dot"></span>

        nodeku

    </div>


    <div class="fine">

        © 2026 Nodeku.
        VPS Indonesia.

    </div>

</div>

</footer>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>


/*
|--------------------------------------------------------------------------
| PAGE LOADING
|--------------------------------------------------------------------------
*/

window.addEventListener(
    'load',
    function(){

        setTimeout(
            function(){

                document
                    .getElementById('loading')
                    .classList
                    .add('hide');

            },
            300
        );

    }
);


/*
|--------------------------------------------------------------------------
| TERMINAL ANIMATION
|--------------------------------------------------------------------------
*/

const lines = [

    {
        text:
        '$ nodeku provision --plan standard --region jkt',

        type:
        'prompt'
    },

    {
        text:
        'membuat instance ................ ',

        tail:
        'ok'
    },

    {
        text:
        'mengalokasikan IP publik ......... ',

        tail:
        'ok'
    },

    {
        text:
        'memasang OS: ubuntu-24.04-lts .... ',

        tail:
        'ok'
    },

    {
        text:
        'konfigurasi jaringan ............. ',

        tail:
        'ok'
    },

    {
        text:
        'menyalakan firewall dasar ........ ',

        tail:
        'ok'
    },

    {
        text:
        '✓ vps-jkt-04 aktif',

        type:
        'ok'
    },

    {
        text:
        '  ip    ',

        value:
        '103.187.x.x'
    },

    {
        text:
        '  spec  ',

        value:
        '2 vCPU · 4GB RAM · 80GB NVMe'
    },

    {
        text:
        '  waktu ',

        value:
        '52 detik'
    }

];


const body =
    document.getElementById(
        'termBody'
    );


let delay = 200;


lines.forEach(
    function(line){

        const div =
            document.createElement(
                'div'
            );


        div.className = 'ln';


        div.style.animationDelay =
            delay + 'ms';


        if(line.tail){

            div.innerHTML =

                `<span>
                    ${line.text}
                </span>
                <span class="ok">
                    ${line.tail}
                </span>`;

        }

        else if(line.value){

            div.innerHTML =

                `<span>
                    ${line.text}
                </span>
                <span class="val">
                    ${line.value}
                </span>`;

        }

        else{

            div.innerHTML =

                `<span class="${line.type || ''}">
                    ${line.text}
                </span>`;

        }


        body.appendChild(div);


        delay += 260;

    }
);


setTimeout(
    function(){

        const cur =
            document.createElement(
                'div'
            );


        cur.className =
            'ln';


        cur.style.opacity =
            1;


        cur.innerHTML =

            `<span class="prompt">
                $ 
            </span>
            <span class="cursor"></span>`;


        body.appendChild(cur);

    },

    delay + 150
);


</script>

</body>

</html>
```
