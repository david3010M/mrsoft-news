<!doctype html>
<html lang="es" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>Nuevo contacto</title>
    <style>
        :root { color-scheme: light dark; supported-color-schemes: light dark; }
        body { margin: 0; padding: 0; background-color: #ffffff; }
        table { border-spacing: 0; border-collapse: collapse; table-layout: fixed; }
        td { padding: 0; }
        @media only screen and (max-width: 640px) {
            .wrap { padding-left: 24px !important; padding-right: 24px !important; }
        }
        @media (prefers-color-scheme: dark) {
            body, .bg { background-color: #1C1C1E !important; }
            .t1 { color: #F5F5F7 !important; }
            .t2 { color: #8E8E93 !important; }
            .dv { background-color: #3A3A3C !important; }
        }
    </style>
</head>
<body class="bg" style="margin:0;padding:0;background-color:#ffffff;-webkit-font-smoothing:antialiased;">

@php
    $font = "-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif";
@endphp

<table class="bg" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
       style="background-color:#ffffff;">
    <tr>
        <td align="center">

            <table class="bg" role="presentation" border="0" cellpadding="0" cellspacing="0"
                   width="100%" style="width:100%;max-width:600px;background-color:#ffffff;">

                <!-- Header -->
                <tr>
                    <td class="wrap" style="padding:32px 40px 18px;">
                        <p class="t2" style="margin:0 0 6px 0;font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:#AEAEB2;font-weight:500;font-family:{!! $font !!};">
                            Nuevo contacto &middot; desde la web
                        </p>
                        <h1 class="t1" style="margin:0;font-size:26px;font-weight:700;color:#1D1D1F;letter-spacing:-0.4px;line-height:1.2;font-family:{!! $font !!};">
                            Información de contacto
                        </h1>
                    </td>
                </tr>

                <!-- Divider -->
                <tr>
                    <td class="wrap" style="padding:0 40px;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr><td class="dv" style="height:1px;background-color:#E8E8ED;font-size:0;line-height:0;">&nbsp;</td></tr>
                        </table>
                    </td>
                </tr>

                <!-- Fields -->
                <tr>
                    <td class="wrap" style="padding:6px 40px;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">

                            @foreach ($values as $item)
                            <tr>
                                <td style="width:28px;padding:9px 10px 9px 0;vertical-align:top;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="{{ $primaryColor }}" stroke="none" style="margin-top:6px;">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </td>
                                <td style="padding:9px 0;vertical-align:top;">
                                    <p class="t1" style="margin:0 0 1px 0;font-size:15px;line-height:1.35;font-weight:500;color:#1D1D1F;font-family:{!! $font !!};">{{ $item['value'] }}</p>
                                    <p class="t2" style="margin:0;font-size:12px;line-height:1.3;color:#AEAEB2;font-family:{!! $font !!};">{{ ucfirst(str_replace('_', ' ', $item['key'])) }}</p>
                                </td>
                            </tr>
                            @endforeach

                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td class="wrap" style="padding:18px 40px 32px;">
                        <p class="t2" style="margin:0;font-size:11px;color:#AEAEB2;font-family:{!! $font !!};">
                            Enviado desde el formulario de contacto web
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
