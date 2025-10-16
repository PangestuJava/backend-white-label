<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notification Withdraw Request</title>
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

        .text-blue-500 {
            color: #3b82f6;
        }

        .text-gray-400 {
            color: #a3a3a3;
        }

        .font-medium {
            font-weight: 600;
        }

        .italic {
            font-style: italic;
        }

        .ttd {
            margin: 0;
        }

        .mb-5 {
            margin-bottom: 30px !important;
        }

        .my-2 {
            margin: 10px 0 !important;
        }

        .td-key {
            width: 40%;
            max-width: 50px;
        }

        .content {
            padding: 5px 20px 20px;
        }

        .content h1 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .content p {
            margin: 5px 0;
        }

        .content table {
            margin: 20px 0;
        }

        .content table tr td {
            vertical-align: top;
        }
    </style>
</head>

<body>
    <section class="container">
        <img src="https://safarfriendly.com/wp-content/uploads/2024/01/Logo-Safar-Friendly-New-01.png"
            alt="Logo Safar Friendly" class="logo" />
        <div class="box">
            <div class="border-top"></div>
            <div class="content">
                <h1>
                    Dear <span class="text-blue-500 font-medium">Accounting</span>
                </h1>
                <p>
                    Saya ingin mengajukan permintaan penarikan dana dengan detail
                    sebagai berikut:
                </p>
                <table>
                    <tr>
                        <td class="font-medium td-key">Company Name</td>
                        <td>:</td>
                        <td>{{ $company }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Withdraw Amount</td>
                        <td>:</td>
                        <td>Rp. {{ number_format($amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Withdraw Method</td>
                        <td>:</td>
                        <td>{{ $method }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Request Date</td>
                        <td>:</td>
                        <td>{{ $date }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Bank Account</td>
                        <td>:</td>
                        <td>{{ $bank_name }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Account Name</td>
                        <td>:</td>
                        <td>{{ $bank_account_name }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Account Number</td>
                        <td>:</td>
                        <td>{{ $bank_account_number }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium td-key">Note</td>
                        <td>:</td>
                        <td>
                            {{ $notes }}
                        </td>
                    </tr>
                </table>
                <p>
                    Permintaan penarikan diperkirakan akan diproses dalam 3 hari kerja,
                    dan kami harap dana segera dikirimkan.
                </p>
                <p class="my-2">
                    Mohon konfirmasi jika ada informasi tambahan yang diperlukan. Saya
                    berharap permohonan ini dapat segera diproses.
                </p>
                <p class="mb-5">Terima kasih atas perhatiannya.</p>
                <p class="ttd">Hormat saya,</p>
                <p class="ttd text-gray-400">{{ $company }}</p>
                <p class="ttd text-gray-400">{{ $pic_contact }}</p>
            </div>
        </div>
    </section>
</body>

</html>
