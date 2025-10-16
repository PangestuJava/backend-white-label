<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>New Company Account</title>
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

        .text-red-500 {
            color: #ef4444;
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
                    Dear <span class="text-blue-500 font-medium">Safar Friendly</span>
                </h1>
                <p>
                    Terima kasih telah mendaftarkan perusahaan anda di safar friendly.
                </p>
                <p>Berikut adalah informasi akun anda :</p>
                <table>
                    <tr>
                        <td class="font-medium">Email</td>
                        <td>: {{ $email }}</td>
                    </tr>
                    <tr>
                        <td class="font-medium">Password</td>
                        <td>: {{ $password }}</td>
                    </tr>
                </table>
                <p>
                    Demi keamanan, kami menyarankan Anda untuk segera mengganti password
                    setelah login pertama kali.
                </p>
                <p class="my-2">
                    <span class="font-medium">Login di sini</span> :
                    <a href="https://web.safarfriendly.com/login" class="text-blue-500">
                        https://web.safarfriendly.com/login
                    </a>
                </p>
                <p class="text-red-500 italic mb-5">
                    Jika Anda tidak merasa membuat akun ini, segera hubungi tim dukungan
                    kami.
                </p>
                <p class="ttd">Salam,</p>
                <p class="ttd text-gray-400">Safar Friendly</p>
                <p class="ttd text-gray-400">+62 852-8321-3828</p>
            </div>
        </div>
    </section>
</body>

</html>
