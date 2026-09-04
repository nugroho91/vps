<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

/*
|--------------------------------------------------------------------------
| DAFTAR PAKET VPS
|--------------------------------------------------------------------------
|
| monthly_price = harga per bulan
| yearly_price  = harga 12 bulan
|
*/

$plans = [

    'Nano' => [
        'monthly_price' => 35000,
        'yearly_price'  => 420000,

        'cpu'           => '1 Core',
        'ram'           => '1 GB',
        'storage'       => '20 GB NVMe',
        'transfer'      => '1 TB'
    ],

    'Standard' => [
        'monthly_price' => 137500,
        'yearly_price'  => 1650000,

        'cpu'           => '2 Core',
        'ram'           => '4 GB',
        'storage'       => '80 GB NVMe',
        'transfer'      => '4 TB'
    ],

    'Performa' => [
        'monthly_price' => 219000,
        'yearly_price'  => 2628000,

        'cpu'           => '4 Core',
        'ram'           => '8 GB',
        'storage'       => '160 GB NVMe',
        'transfer'      => '8 TB'
    ],

    'Skala' => [
        'monthly_price' => 459000,
        'yearly_price'  => 5508000,

        'cpu'           => '8 Core',
        'ram'           => '16 GB',
        'storage'       => '320 GB NVMe',
        'transfer'      => '16 TB'
    ]

];


/*
|--------------------------------------------------------------------------
| AMBIL PAKET
|--------------------------------------------------------------------------
*/

$planName = $_GET['plan'] ?? '';

if (!isset($plans[$planName])) {

    http_response_code(404);

    die('Paket VPS tidak ditemukan.');

}

$plan = $plans[$planName];


/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


function rupiah(int $value): string
{
    return 'Rp ' . number_format(
        $value,
        0,
        ',',
        '.'
    );
}

?>
<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Checkout <?= e($planName) ?> — Nodeku
</title>


<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    background: #0c1224;

    color: #e9edf7;

    font-family:
        Arial,
        sans-serif;
}

.container {

    width: 100%;

    max-width: 1050px;

    margin: auto;

    padding: 40px 20px;
}

.logo {

    font-size: 22px;

    font-weight: bold;

    margin-bottom: 40px;
}

.logo span {

    color: #ff9d4d;
}

.grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 25px;
}

.card {

    background: #121a33;

    border: 1px solid #263258;

    border-radius: 10px;

    padding: 30px;
}

h1 {

    margin-top: 0;

    font-size: 28px;
}

h2 {

    margin-top: 0;

    font-size: 22px;
}

.price {

    font-size: 32px;

    font-weight: bold;

    color: #ff9d4d;

    margin: 20px 0 5px;
}

.price-period {

    color: #9aa5c7;

    font-size: 14px;

    margin-bottom: 25px;
}


/*
|--------------------------------------------------------------------------
| SPEC
|--------------------------------------------------------------------------
*/

.spec {

    display: flex;

    justify-content: space-between;

    padding: 12px 0;

    border-bottom:
        1px dashed #263258;
}

.spec span {

    color: #9aa5c7;
}


/*
|--------------------------------------------------------------------------
| BILLING
|--------------------------------------------------------------------------
*/

.billing-title {

    font-size: 14px;

    color: #9aa5c7;

    margin-bottom: 10px;
}

.billing-options {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 10px;

    margin-bottom: 25px;
}

.billing-option {

    position: relative;
}

.billing-option input {

    position: absolute;

    opacity: 0;

    pointer-events: none;
}

.billing-option label {

    display: block;

    cursor: pointer;

    border: 1px solid #263258;

    background: #0c1224;

    border-radius: 8px;

    padding: 15px;

    transition: .2s;
}

.billing-option label:hover {

    border-color: #5fd4e0;
}

.billing-option input:checked + label {

    border-color: #ff9d4d;

    background: #211b24;

    box-shadow:
        0 0 0 1px #ff9d4d;
}

.billing-name {

    font-weight: bold;

    display: block;

    margin-bottom: 5px;
}

.billing-price {

    color: #ff9d4d;

    font-weight: bold;

    display: block;
}

.billing-desc {

    display: block;

    color: #9aa5c7;

    font-size: 12px;

    margin-top: 5px;
}


/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

label.form-label {

    display: block;

    margin-bottom: 7px;

    color: #9aa5c7;

    font-size: 14px;
}

input[type="text"],
input[type="email"] {

    width: 100%;

    padding: 13px;

    margin-bottom: 18px;

    border-radius: 6px;

    border: 1px solid #263258;

    background: #0c1224;

    color: white;

    outline: none;

    font-size: 14px;
}

input[type="text"]:focus,
input[type="email"]:focus {

    border-color: #5fd4e0;
}


/*
|--------------------------------------------------------------------------
| TOTAL
|--------------------------------------------------------------------------
*/

.total-box {

    margin: 10px 0 20px;

    padding: 15px;

    border-radius: 8px;

    background: #0c1224;

    border: 1px solid #263258;
}

.total-row {

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.total-label {

    color: #9aa5c7;

    font-size: 14px;
}

.total-price {

    color: #ff9d4d;

    font-size: 22px;

    font-weight: bold;
}


/*
|--------------------------------------------------------------------------
| BUTTON
|--------------------------------------------------------------------------
*/

button {

    width: 100%;

    padding: 15px;

    border: 0;

    border-radius: 6px;

    background: #ff9d4d;

    color: #1a1000;

    font-weight: bold;

    font-size: 16px;

    cursor: pointer;

    transition: .2s;
}

button:hover {

    background: #ffb06b;

    transform: translateY(-1px);
}

button:disabled {

    opacity: .6;

    cursor: not-allowed;

    transform: none;
}


/*
|--------------------------------------------------------------------------
| NOTE
|--------------------------------------------------------------------------
*/

.note {

    color: #9aa5c7;

    font-size: 13px;

    margin-top: 15px;

    line-height: 1.6;
}


/*
|--------------------------------------------------------------------------
| MOBILE
|--------------------------------------------------------------------------
*/

@media(max-width: 700px) {

    .grid {

        grid-template-columns: 1fr;
    }

    .container {

        padding: 25px 15px;
    }

    .card {

        padding: 22px;
    }

    .price {

        font-size: 28px;
    }

}

</style>

</head>


<body>


<div class="container">


    <!-- LOGO -->

    <div class="logo">

        ● <span>nodeku</span>

    </div>


    <div class="grid">


        <!-- ======================================================
             DETAIL PAKET
        ======================================================= -->

        <div class="card">

            <h1>

                <?= e($planName) ?>

            </h1>


            <div class="price"
                 id="displayPrice">

                <?= rupiah($plan['monthly_price']) ?>

            </div>


            <div class="price-period"
                 id="displayPeriod">

                per bulan

            </div>


            <div class="spec">

                <span>
                    vCPU
                </span>

                <strong>
                    <?= e($plan['cpu']) ?>
                </strong>

            </div>


            <div class="spec">

                <span>
                    RAM
                </span>

                <strong>
                    <?= e($plan['ram']) ?>
                </strong>

            </div>


            <div class="spec">

                <span>
                    Storage
                </span>

                <strong>
                    <?= e($plan['storage']) ?>
                </strong>

            </div>


            <div class="spec">

                <span>
                    Transfer
                </span>

                <strong>
                    <?= e($plan['transfer']) ?>
                </strong>

            </div>

        </div>



        <!-- ======================================================
             FORM PEMESAN
        ======================================================= -->

        <div class="card">

            <h2>
                Data Pemesan
            </h2>


            <form
                method="POST"
                action="api/create_payment.php"
                id="checkoutForm"
            >


                <!-- PAKET -->

                <input
                    type="hidden"
                    name="plan"
                    value="<?= e($planName) ?>"
                >


                <!-- PERIODE -->

                <input
                    type="hidden"
                    name="billing_period"
                    id="billingPeriod"
                    value="monthly"
                >


                <!-- ==================================================
                     PILIH BULANAN / TAHUNAN
                =================================================== -->

                <div class="billing-title">

                    Pilih Periode Pembayaran

                </div>


                <div class="billing-options">


                    <!-- BULANAN -->

                    <div class="billing-option">

                        <input
                            type="radio"
                            id="monthly"
                            name="billing_choice"
                            value="monthly"
                            checked
                        >

                        <label for="monthly">

                            <span class="billing-name">
                                Bulanan
                            </span>

                            <span class="billing-price">

                                <?= rupiah($plan['monthly_price']) ?>

                            </span>

                            <span class="billing-desc">

                                Pembayaran setiap bulan

                            </span>

                        </label>

                    </div>


                    <!-- TAHUNAN -->

                    <div class="billing-option">

                        <input
                            type="radio"
                            id="yearly"
                            name="billing_choice"
                            value="yearly"
                        >

                        <label for="yearly">

                            <span class="billing-name">
                                Tahunan
                            </span>

                            <span class="billing-price">

                                <?= rupiah($plan['yearly_price']) ?>

                            </span>

                            <span class="billing-desc">

                                12 bulan sekaligus

                            </span>

                        </label>

                    </div>


                </div>



                <!-- ==================================================
                     NAMA
                =================================================== -->

                <label
                    class="form-label"
                    for="customer_name"
                >

                    Nama Lengkap

                </label>


                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    required
                    maxlength="150"
                    autocomplete="name"
                    placeholder="Nama lengkap"
                >



                <!-- ==================================================
                     EMAIL
                =================================================== -->

                <label
                    class="form-label"
                    for="customer_email"
                >

                    Email

                </label>


                <input
                    type="email"
                    id="customer_email"
                    name="customer_email"
                    required
                    maxlength="150"
                    autocomplete="email"
                    placeholder="email@gmail.com"
                >



                <!-- ==================================================
                     WHATSAPP
                =================================================== -->

                <label
                    class="form-label"
                    for="customer_phone"
                >

                    Nomor WhatsApp

                </label>


                <input
                    type="text"
                    id="customer_phone"
                    name="customer_phone"
                    maxlength="30"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                >



                <!-- ==================================================
                     TOTAL
                =================================================== -->

                <div class="total-box">

                    <div class="total-row">

                        <span class="total-label">

                            Total Pembayaran

                        </span>

                        <span
                            class="total-price"
                            id="totalPrice"
                        >

                            <?= rupiah($plan['monthly_price']) ?>

                        </span>

                    </div>

                </div>



                <!-- ==================================================
                     BUTTON
                =================================================== -->

                <button
                    type="submit"
                    id="payButton"
                >

                    Bayar Sekarang →

                </button>


                <div class="note">

                    Pembayaran akan diproses melalui
                    <strong>DOKU Checkout</strong>.

                    <br><br>

                    Setelah transaksi dibuat,
                    Anda akan diarahkan ke halaman
                    pembayaran DOKU.

                </div>


            </form>

        </div>


    </div>

</div>



<script>

const monthlyPrice =
    <?= (int)$plan['monthly_price'] ?>;

const yearlyPrice =
    <?= (int)$plan['yearly_price'] ?>;


const monthlyRadio =
    document.getElementById('monthly');

const yearlyRadio =
    document.getElementById('yearly');


const billingPeriod =
    document.getElementById('billingPeriod');

const displayPrice =
    document.getElementById('displayPrice');

const displayPeriod =
    document.getElementById('displayPeriod');

const totalPrice =
    document.getElementById('totalPrice');


function formatRupiah(number)
{

    return new Intl.NumberFormat(
        'id-ID'
    ).format(number);

}


function updatePrice()
{

    if (yearlyRadio.checked) {

        billingPeriod.value = 'yearly';

        displayPrice.innerText =
            'Rp ' + formatRupiah(yearlyPrice);

        displayPeriod.innerText =
            'per tahun';

        totalPrice.innerText =
            'Rp ' + formatRupiah(yearlyPrice);

    } else {

        billingPeriod.value = 'monthly';

        displayPrice.innerText =
            'Rp ' + formatRupiah(monthlyPrice);

        displayPeriod.innerText =
            'per bulan';

        totalPrice.innerText =
            'Rp ' + formatRupiah(monthlyPrice);

    }

}


monthlyRadio.addEventListener(
    'change',
    updatePrice
);


yearlyRadio.addEventListener(
    'change',
    updatePrice
);


document
    .getElementById('checkoutForm')
    .addEventListener(
        'submit',
        function()
        {

            const button =
                document.getElementById('payButton');

            button.disabled = true;

            button.innerText =
                'Memproses pembayaran...';

        }
    );


updatePrice();

</script>


</body>

</html>