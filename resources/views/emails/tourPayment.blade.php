<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Email</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 20px 0 30px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600"
                    style="border: 1px solid #e5e5e5; border-radius: 2px; box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.25);">
                    <tr>
                        <td align="center" bgcolor="#3b82f6"
                            style="background-image: linear-gradient(to right, #3b82f6, #234c90); padding: 20px; color: white;">
                            <img src="https://safarfriendly.com/wp-content/uploads/2024/01/Logo-Safar-Friendly-New-01.png"
                                alt="Logo Safar Friendly" width="195" style="display: block;" />
                            <h1 style="padding-top: 10px; font-size: 28px; font-weight: 700; margin: 0;">Thank you for
                                booking event with us</h1>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#ffffff" style="padding: 30px 20px 30px 20px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <h2
                                            style="text-transform: uppercase; font-weight: bold; font-size: 1.5rem; text-align: center; margin: 0;">
                                            {{ $event }}</h2>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <h5 style="font-weight: bold; font-size: 0.875rem; margin: 0;">
                                            {{ $name }}</h5>
                                        <span style="font-weight: 500; font-size: 0.875rem;">{{ $email }}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" bgcolor="#ffffff" style="padding: 0px 20px 20px 20px;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                            <tr>
                                                <td align="center">
                                                    <a href="{{ $url }}"
                                                        style="display: inline-block; padding: 10px 20px; font-size: 16px; color: #ffffff; background-color: #234c90; text-decoration: none; border-radius: 5px;">
                                                        View Ticket
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="padding: 1.5rem 0; border-top: 1px dashed #d1d5db; border-bottom: 1px dashed #d1d5db;">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td width="33%" align="center">
                                                    <p style="font-size: 0.75rem; color: #4b5563; margin: 0;">Date</p>
                                                    <time
                                                        style="font-size: 0.875rem; font-weight: bold;">{{ $date }}</time>
                                                </td>
                                                <td width="33%" align="center">
                                                    <p style="font-size: 0.75rem; color: #4b5563; margin: 0;">Session
                                                    </p>
                                                    <span
                                                        style="font-size: 0.875rem; font-weight: bold;">{{ $session }}</span>
                                                </td>
                                                <td width="33%" align="center">
                                                    <p style="font-size: 0.75rem; color: #4b5563; margin: 0;">Time</p>
                                                    <time
                                                        style="font-size: 0.875rem; font-weight: bold;">{{ $time }}-{{ $due_time }}</time>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding: 1.25rem 0 0;">
                                        <p style="font-size: 0.875rem; color: #4b5563; margin: 0;">No. Ticket</p>
                                        <span style="font-weight: bold;">{{ $code }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" bgcolor="#3b82f6"
                            style="background-image: linear-gradient(to right, #3b82f6, #234c90); padding: 30px; color: white;">
                            <h6 style="font-size: 20px; padding-bottom: 20px; margin: 0;">Follow Us</h6>
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <li style="display: inline-block; margin: 0 10px;">
                                    <a href="https://www.facebook.com/amicalemuslimfriendly/"
                                        style="color: white; text-decoration: none;">
                                        <img width="25" height="25"
                                            src="https://img.icons8.com/ios-glyphs/25/ffffff/facebook-f.png"
                                            alt="Facebook" />
                                    </a>
                                </li>
                                <li style="display: inline-block; margin: 0 10px;">
                                    <a href="https://www.instagram.com/safarfriendly/"
                                        style="color: white; text-decoration: none;">
                                        <img width="25" height="25"
                                            src="https://img.icons8.com/ios-filled/25/ffffff/instagram-new--v1.png"
                                            alt="Instagram" />
                                    </a>
                                </li>
                                <li style="display: inline-block; margin: 0 10px;">
                                    <a href="https://www.linkedin.com/company/amicale-muslim-friendly/"
                                        style="color: white; text-decoration: none;">
                                        <img width="30" height="30"
                                            src="https://img.icons8.com/ios-glyphs/30/ffffff/linkedin-2--v1.png"
                                            alt="LinkedIn" />
                                    </a>
                                </li>
                            </ul>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
