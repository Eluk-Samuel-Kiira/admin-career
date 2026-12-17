<!DOCTYPE html>
<html>
<body style="font-family:'Segoe UI',Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px;background:#f8f9fa;">
  <table cellpadding="0" cellspacing="0" width="100%" style="background:#fff;border-radius:16px;padding:40px;">
    <tr><td style="text-align:center;">
      <div style="font-size:48px;margin-bottom:10px;">{{ $countryFlag }}</div>
      <h1 style="color:#0B1C2E;font-size:24px;font-weight:800;margin-bottom:8px;">
        Hello {{ $user->first_name ?? 'there' }}!
      </h1>
      <p style="color:#64748B;font-size:15px;line-height:1.6;margin-bottom:24px;">
        Enter this code on the page where you requested it. It expires in <strong>10 minutes</strong>.
      </p>
      <div style="display:inline-block;background:#0B1C2E;color:#fff;font-family:monospace;
                  font-size:40px;font-weight:800;letter-spacing:12px;padding:20px 32px;
                  border-radius:12px;margin-bottom:24px;">
        {{ $code }}
      </div>
      <p style="color:#94A3B8;font-size:13px;line-height:1.6;">
        If you didn't request this, you can safely ignore this email.
      </p>
    </td></tr>
  </table>
</body>
</html>