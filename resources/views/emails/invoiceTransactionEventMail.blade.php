<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Event Invoice</title>
    <style>
        .container {
            max-width: 550px;
            margin: auto;
        }

        .logo {
            max-width: 175px;
            margin-top: 10px;
        }

        .box {
            margin: 20px auto;
            box-shadow: 1px 1px 20px rgba(0, 0, 0, 0.25);
            border-radius: 3px;
            overflow: hidden;
        }

        .border-top {
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg,
                    rgba(35, 76, 144, 1) 0%,
                    rgba(59, 130, 246, 1) 100%);
        }

        .header {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 5px 10px;
            padding: 15px 0;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .header .status {
            height: fit-content;
            width: fit-content;
            padding: 5px 10px;
            margin-left: auto;
            border-width: 2px;
            border-style: solid;
            font-weight: 700;
        }

        .header .status.unpaid {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .header .status.paid {
            border-color: #22c55e;
            color: #22c55e;
        }

        .header .status.expired {
            border-color: #ef4444;
            color: #ef4444;
        }

        .border-t {
            border-top: 1px solid rgba(128, 128, 128, 0.5);
        }

        .text-center {
            text-align: center;
        }

        .bg-blue-500 {
            background-color: #3b82f6;
        }

        .text-white {
            color: white;
        }

        .text-green-500 {
            color: #22c55e;
        }

        .text-red-500 {
            color: #ef4444;
        }

        .text-blue-500 {
            color: #3b82f6;
        }

        .text-gray-400 {
            color: #a3a3a3;
        }

        .text-base {
            font-size: 16px;
        }

        .mt-5 {
            margin-top: 30px;
        }

        .mt-10 {
            margin-top: 50px;
        }

        .font-medium {
            font-weight: 600;
        }

        .font-semibold {
            font-weight: 700;
        }

        .ttd {
            margin: 0;
        }

        .content {
            padding: 5px 20px 20px;
        }

        .content p {
            margin: 5px 0;
            font-size: 14px;
        }

        .info {
            padding-top: 5px;
            margin: 10px 0 20px;
            border: 1px solid #a3a3a3;
            border-radius: 5px;
            overflow: hidden;
        }

        .info-container {
            padding: 0 10px;
        }

        .info .ticket-item {
            margin-bottom: 5px;
        }

        .info .summary {
            margin: 0;
        }

        .info .summary.total {
            background-color: #3b82f6;
            color: white;
            padding: 5px 10px;
            margin-top: 3px;
            font-weight: 700;
        }

        .info .summary.total p {
            margin: 0;
        }

        .button-payment {
            display: inline-block;
            padding: 10px 15px;
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 0 30px;
        }
    </style>
</head>

<body>
    <section class="container">
        <img src="https://mailsend-email-assets.mailtrap.io/j9p3tf79eui2v2cerfqi7imq979s.png" alt="Logo Safar Friendly"
            class="logo" />
        <div class="box">
            <div class="border-top"></div>
            <div class="content">
                <div class="header">
                    <div>
                        <h1>
                            Dear <span class="text-blue-500 font-medium">{{ $name }}</span>
                        </h1>
                        <p>Booking Code: {{ $code_booking }}</p>
                    </div>
                    @if ($status == 'unpaid')
                        <div class="status unpaid">
                            <p>UNPAID</p>
                        </div>
                    @elseif ($status == 'paid')
                        <div class="status paid">
                            <p>PAID</p>
                        </div>
                    @else
                        <div class="status expired">
                            <p>EXPIRED</p>
                        </div>
                    @endif
                </div>

                @if ($status == 'unpaid')
                    <p>
                        Terima kasih atas pesanan Anda di Safar Friendly. Berikut adalah rincian tagihan yang perlu Anda
                        selesaikan:
                    </p>
                @elseif ($status == 'paid')
                    <p>
                        Terima kasih atas pembelian Anda di Safar Friendly. Pembayaran Anda
                        telah berhasil.
                    </p>
                @else
                    <p>
                        Maaf, pesanan Anda di Safar Friendly telah kedaluwarsa karena melewati batas waktu pembayaran.
                        Silakan lakukan pemesanan ulang jika masih ingin melanjutkan pembelian.
                    </p>
                @endif

                <!-- MOBILE VIEW -->
                <div class="info">
                    <div class="info-container">
                        <!-- list -->
                        @foreach ($tickets as $ticket)
                            <div class="ticket-item">
                                <table width="100%">
                                    <tr>
                                        <td colspan="2" class="font-semibold">{{ $ticket['session'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ $ticket['quantity'] }} x
                                            Rp{{ number_format($ticket['price'], 0, ',', '.') }}</td>
                                        <td align="right">
                                            Rp{{ number_format($ticket['quantity'] * $ticket['price'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @if ($ticket['promo'] != null)
                                        <!-- promo -->
                                        <tr>
                                            <td>Promo</td>
                                            <td align="right" class="text-red-500">
                                                -Rp{{ number_format($ticket['promo'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                    @if ($ticket['voucher'] != null)
                                        <!-- voucher -->
                                        <tr>
                                            <td>Voucher <strong>"{{ $ticket['voucher']['name'] }}"</strong></td>
                                            <td align="right" class="text-red-500">
                                                -Rp{{ number_format($ticket['voucher']['nominal'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endif
                                    <!-- total per tiket -->
                                    <tr>
                                        <td colspan="2" align="right" class="border-t" style="padding-top: 5px">
                                            <strong>Rp{{ number_format($ticket['total'], 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endforeach

                        <div class="mt-10">
                            <div class="summary">
                                <table width="100%">
                                    <tr>
                                        <td class="font-semibold">Total All Tickets</td>
                                        <td align="right">Rp{{ number_format($totalAllTickets, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>
                            @if ($tax != null)
                                <div class="summary">
                                    <table width="100%">
                                        <tr>
                                            <td class="font-semibold">Tax {{ $tax['value'] }}%</td>
                                            <td align="right" class="text-green-500">
                                                +Rp{{ number_format($tax['total'], 0, ',', '.') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            @endif
                            <div class="summary">
                                <table width="100%">
                                    <tr>
                                        <td class="font-semibold">Platform Fee</td>
                                        <td align="right" class="text-green-500">
                                            +Rp{{ number_format($service_fee, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="summary total">
                        <table width="100%">
                            <tr>
                                <td class="font-semibold">Total Payment</td>
                                <td align="right">Rp{{ number_format($total_price, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if ($status == 'unpaid')
                    <p>
                        Terima kasih atas pembelian Anda. Silakan klik tombol di bawah ini
                        untuk menyelesaikan pembayaran.
                    </p>
                    <a href="{{ $url }}" target="_blank" class="button-payment">
                        Pay Now
                    </a>
                @endif

                <p class="ttd">Salam,</p>
                <p class="ttd text-gray-400">Safar Friendly</p>
                <p class="ttd text-gray-400">+62 852-8321-3828</p>
            </div>
        </div>
    </section>
</body>

</html>
