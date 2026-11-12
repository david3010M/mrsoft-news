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
            .t3 { color: #A1A1A6 !important; }
            .dv { background-color: #3A3A3C !important; }
        }
    </style>
</head>
<body class="bg" style="margin:0;padding:0;background-color:#ffffff;-webkit-font-smoothing:antialiased;">

@php
    $font = "-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif";
    $fields = [
        [$razon_social, 'Empresa', '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>'],
        [$ruc, 'RUC', '<line x1="4" x2="20" y1="9" y2="9"/><line x1="4" x2="20" y1="15" y2="15"/><line x1="10" x2="8" y1="3" y2="21"/><line x1="16" x2="14" y1="3" y2="21"/>'],
        [$persona_contacto, 'Persona de contacto', '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
        [$telefono, 'Teléfono', '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.36 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.13 2H6.15a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>'],
        [$correo, 'Correo electrónico', '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>'],
        [$direccion, 'Dirección', '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>'],
        [$ciudad_pais, 'Ciudad / País', '<circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>'],
    ];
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
                            {{ $producto }}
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
                            @foreach($fields as [$value, $label, $icon])
                                @if($value)
                                <tr>
                                    <td style="width:28px;padding:9px 10px 9px 0;vertical-align:top;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="{{ $primaryColor }}" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                                    </td>
                                    <td style="padding:9px 0;vertical-align:top;">
                                        <p class="t1" style="margin:0 0 1px 0;font-size:15px;line-height:1.35;font-weight:500;color:#1D1D1F;font-family:{!! $font !!};">{{ $value }}</p>
                                        <p class="t2" style="margin:0;font-size:12px;line-height:1.3;color:#AEAEB2;font-family:{!! $font !!};">{{ $label }}</p>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                </tr>

                @if($mensaje)
                <!-- Message divider -->
                <tr>
                    <td class="wrap" style="padding:0 40px;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr><td class="dv" style="height:1px;background-color:#E8E8ED;font-size:0;line-height:0;">&nbsp;</td></tr>
                        </table>
                    </td>
                </tr>

                <!-- Message section -->
                <tr>
                    <td class="wrap" style="padding:16px 40px 8px;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding-right:8px;vertical-align:middle;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="{{ $primaryColor }}" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    </svg>
                                </td>
                                <td class="t3" style="font-size:13px;font-weight:600;color:#86868B;vertical-align:middle;font-family:{!! $font !!};">Mensaje</td>
                            </tr>
                        </table>
                        <p class="t1" style="margin:10px 0 0 0;font-size:15px;line-height:1.6;color:#1D1D1F;font-family:{!! $font !!};white-space:pre-wrap;word-wrap:break-word;overflow-wrap:anywhere;word-break:break-word;">{{ $mensaje }}</p>
                    </td>
                </tr>
                @endif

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
