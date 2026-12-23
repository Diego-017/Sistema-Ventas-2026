<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $titulo }}</title>
</head>
<body style="margin:0; padding:0; background:#f1f5f9; font-family:Arial, Helvetica, sans-serif; color:#0f172a;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9; padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="580" cellpadding="0" cellspacing="0" style="width:100%; max-width:580px; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
          <tr>
            <td style="background:#0f172a; color:#ffffff; padding:20px 26px; font-size:18px; font-weight:800; letter-spacing:.2px;">
              {{ $negocio }}
            </td>
          </tr>
          <tr>
            <td style="padding:26px 26px 8px;">
              <h1 style="margin:0 0 14px; font-size:18px; line-height:1.3; color:#0f172a;">{{ $titulo }}</h1>
              <p style="margin:0 0 16px; font-size:14px; line-height:1.65; color:#334155;">{{ $mensaje }}</p>
              <p style="margin:0 0 6px; font-size:13px; line-height:1.6; color:#475569;">
                <strong>Archivo adjunto:</strong> {{ $archivo }}
              </p>
              <p style="margin:18px 0 0; font-size:13px; line-height:1.6; color:#475569;">
                Si tiene alguna consulta, puede responder directamente a este correo.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 26px 20px;">
              <div style="border-top:1px solid #e2e8f0; padding-top:14px; font-size:12px; line-height:1.5; color:#64748b;">
                Correo enviado automáticamente por {{ $negocio }}.
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
