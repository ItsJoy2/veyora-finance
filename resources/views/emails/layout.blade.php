<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">

    <title>@yield('title', 'Veyora Finance')</title>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #f3f5f9;
    font-family: Arial, Helvetica, sans-serif;
    color: #263247;
">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color: #f3f5f9; padding: 35px 15px;">

    <tr>
        <td align="center">

            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                   style="
                       max-width: 580px;
                       background-color: #ffffff;
                       border-radius: 12px;
                       overflow: hidden;
                       border: 1px solid #e8ebf0;
                   ">

                {{-- Brand Header --}}
                <tr>
                    <td align="center"
                        style="
                            background-color: #14213d;
                            padding: 30px 20px;
                        ">

                        <div style="
                            font-size: 25px;
                            font-weight: 800;
                            letter-spacing: 2px;
                            color: #ffffff;
                        ">
                            VEYORA <span style="color: #d9a441;">Finance</span>
                        </div>

                        <p style="
                            margin: 9px 0 0;
                            font-size: 12px;
                            letter-spacing: 1px;
                            color: #cbd5e1;
                        ">
                            YOUR JOURNEY, OUR COMMITMENT
                        </p>

                    </td>
                </tr>

                {{-- Email Content --}}
                <tr>
                    <td style="padding: 35px 30px;">

                        @yield('content')

                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="
                        background-color: #f8fafc;
                        padding: 25px 20px;
                        text-align: center;
                        border-top: 1px solid #edf0f4;
                    ">

                        <p style="
                            margin: 0 0 8px;
                            font-size: 13px;
                            color: #64748b;
                        ">
                            Thank you for choosing Veyora Finance.
                        </p>

                        <p style="
                            margin: 0;
                            font-size: 12px;
                            color: #94a3b8;
                        ">
                            &copy; {{ date('Y') }} Veyora Finance. All rights reserved.
                        </p>

                        <p style="
                            margin: 12px 0 0;
                            font-size: 11px;
                            color: #94a3b8;
                        ">
                            This is an automated email. Please do not reply.
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>