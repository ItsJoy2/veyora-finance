@extends('emails.layout')

@section('title', 'Verify Your Email - Veyora Finance')

@section('content')

    <h2 style="
        margin: 0 0 15px;
        font-size: 24px;
        color: #14213d;
        font-weight: 700;
    ">
        Welcome to Veyora Finance!
    </h2>

    <p style="
        margin: 0 0 15px;
        font-size: 15px;
        line-height: 1.7;
        color: #475569;
    ">
        Hello <strong>{{ $user->name }}</strong>,
    </p>

    <p style="
        margin: 0 0 25px;
        font-size: 15px;
        line-height: 1.7;
        color: #475569;
    ">
        Thank you for registering with Veyora Finance.
        To complete your registration, please verify your email
        address using the verification code below.
    </p>

    {{-- OTP Box --}}
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center"
                style="
                    background-color: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                    padding: 25px 15px;
                ">

                <p style="
                    margin: 0 0 12px;
                    font-size: 12px;
                    font-weight: 700;
                    letter-spacing: 2px;
                    color: #64748b;
                    text-transform: uppercase;
                ">
                    Your Verification Code
                </p>

                <div style="
                    font-size: 34px;
                    font-weight: 800;
                    letter-spacing: 9px;
                    color: #14213d;
                ">
                    {{ $otp }}
                </div>

            </td>
        </tr>
    </table>

    <p style="
        margin: 25px 0 10px;
        font-size: 14px;
        line-height: 1.7;
        color: #475569;
    ">
        This verification code will expire in
        <strong style="color: #14213d;">10 minutes</strong>.
    </p>

    <p style="
        margin: 0 0 20px;
        font-size: 14px;
        line-height: 1.7;
        color: #475569;
    ">
        For your security, never share this code with anyone.
        Our team will never ask you for your verification code.
    </p>

    <p style="
        margin: 25px 0 0;
        font-size: 14px;
        line-height: 1.7;
        color: #475569;
    ">
        Best regards,<br>
        <strong style="color: #14213d;">Veyora Finance Team</strong>
    </p>

@endsection