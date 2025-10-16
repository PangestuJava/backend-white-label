<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notification Reset Password Admin</title>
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

        .font-semibold {
            font-weight: 700;
        }

        .font-bold {
            font-weight: 800;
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
            font-weight: 400;
            font-size: 24px;
        }

        .content h2 {
            text-align: center;
            margin: 25px auto 35px;
            font-size: 28px;
            width: fit-content;
            border-bottom: 3px solid #3b82f6;
        }

        .content p {
            margin: 5px 0;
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
                <p class="my-2"></p>
                <p class="font-semibold">
                    Pemberitahuan Perubahan Password Akun Admin
                </p>
                <h1>Halo <span class="font-bold">{{ $name }},</span></h1>
                <p>
                    Kami ingin memberitahukan bahwa permintaan perubahan password untuk
                    akun Anda telah berhasil diproses. Demi keamanan, mohon gunakan
                    password baru berikut untuk login ke akun Anda:
                </p>
                <h2 class="text-blue-500 font-bold underline">{{ $password }}</h2>
                <p>
                    Mohon jaga kerahasiaan password Anda dan jangan disebarluaskan
                    kepada siapa pun, dan kami menyarankan Anda untuk segera
                    <span class="font-medium">mengganti password setelah login</span>.
                </p>
                <p class="italic text-red-500 my-2">
                    Harap jangan membalas email ini. Email ini dikirim secara otomatis
                    untuk tujuan informasi.
                </p>
                <p class="mb-5"></p>
                <p class="ttd">Terima Kasih,</p>
                <p class="ttd text-gray-400">Team IT Corporation</p>
            </div>
        </div>
    </section>
</body>

</html>
