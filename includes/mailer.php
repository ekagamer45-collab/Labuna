<?php
/**
 * Mail helper for contact form - PT Labuna Jaring Nusantara
 */

require_once __DIR__ . '/mail_config.php';

// SMTP via PHPMailer
function send_mail_smtp(string $toEmail, string $toName, string $subject, string $htmlBody, string $replyTo = '', array $smtp_config = []): array
{
    if (file_exists(__DIR__ . '/PHPMailerAutoload.php')) {
        require_once __DIR__ . '/PHPMailerAutoload.php';
    }

    if (class_exists('PHPMailer')) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $smtp_config['host'] ?? '';
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtp_config['username'] ?? '';
            $mail->Password   = $smtp_config['password'] ?? '';
            $mail->SMTPSecure = $smtp_config['secure'] ?? 'ssl';
            $mail->Port       = $smtp_config['port'] ?? 465;
            $mail->CharSet    = 'UTF-8';

            $fromEmail = $mail->Username ?: (defined('MAIL_FROM') ? MAIL_FROM : 'noreply@localhost');
            $fromName  = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'PT Labuna Jaring Nusantara';

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail, $toName);
            if ($replyTo) {
                $mail->addReplyTo($replyTo);
            }
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;

            $mail->send();
            return ['success' => true, 'error' => ''];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $mail->ErrorInfo];
        }
    }

    return send_mail_native($toEmail, $toName, $subject, $htmlBody, $replyTo);
}

function send_mail_native(string $toEmail, string $toName, string $subject, string $htmlBody, string $replyTo = ''): array
{
    if (!function_exists('mail')) {
        return ['success' => false, 'error' => 'Fungsi mail() tidak tersedia di server.'];
    }

    $fromEmail = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@localhost';
    $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'PT Labuna Jaring Nusantara';

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $toHeader = $toName !== ''
        ? '=?UTF-8?B?' . base64_encode($toName) . '?= <' . $toEmail . '>'
        : $toEmail;
    $fromHeader = '=?UTF-8?B?' . base64_encode($fromName) . '?= <' . $fromEmail . '>';

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . $fromHeader;
    $headers[] = 'To: ' . $toHeader;
    if ($replyTo !== '') {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $headers[] = 'X-Mailer: PHP/' . phpversion();

    $body = $htmlBody;

    $sent = @mail($toEmail, $encodedSubject, $body, implode("\r\n", $headers));
    if (!$sent) {
        return ['success' => false, 'error' => 'Email gagal dikirim melalui mail() server. Pastikan server mengizinkan outgoing mail.'];
    }

    return ['success' => true, 'error' => ''];
}

/**
 * Buat template HTML email dari pesan kontak
 */
function build_contact_email(string $nama, string $emailPengirim, string $subjek, string $pesan): string
{
    $safeNama    = htmlspecialchars($nama);
    $safeEmail   = htmlspecialchars($emailPengirim);
    $safeSubjek  = htmlspecialchars($subjek);
    $safePesan   = nl2br(htmlspecialchars($pesan));
    $tanggal     = date('d M Y, H:i') . ' WIB';

    return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:'Segoe UI',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:30px 0;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <tr>
          <td style="background:#d63031;padding:28px 36px;text-align:center;">
            <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:0.5px;">PT Labuna Jaring Nusantara</h1>
            <p style="margin:6px 0 0;color:rgba(255,255,255,0.85);font-size:13px;">Pesan Masuk dari Formulir Kontak</p>
          </td>
        </tr>
        <tr>
          <td style="padding:32px 36px;">
            <p style="margin:0 0 20px;font-size:15px;color:#333;">Halo, Anda menerima pesan baru dari website:</p>
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e8e8e8;border-radius:8px;overflow:hidden;">
              <tr>
                <td width="140" style="background:#f9f9f9;padding:14px 18px;font-size:13px;font-weight:600;color:#666;border-bottom:1px solid #e8e8e8;">Nama</td>
                <td style="padding:14px 18px;font-size:14px;color:#222;border-bottom:1px solid #e8e8e8;">$safeNama</td>
              </tr>
              <tr>
                <td style="background:#f9f9f9;padding:14px 18px;font-size:13px;font-weight:600;color:#666;border-bottom:1px solid #e8e8e8;">Email</td>
                <td style="padding:14px 18px;font-size:14px;color:#222;border-bottom:1px solid #e8e8e8;"><a href="mailto:$safeEmail" style="color:#d63031;text-decoration:none;">$safeEmail</a></td>
              </tr>
              <tr>
                <td style="background:#f9f9f9;padding:14px 18px;font-size:13px;font-weight:600;color:#666;border-bottom:1px solid #e8e8e8;">Subjek</td>
                <td style="padding:14px 18px;font-size:14px;color:#222;border-bottom:1px solid #e8e8e8;">$safeSubjek</td>
              </tr>
              <tr>
                <td style="background:#f9f9f9;padding:14px 18px;font-size:13px;font-weight:600;color:#666;vertical-align:top;">Pesan</td>
                <td style="padding:14px 18px;font-size:14px;color:#222;line-height:1.7;">$safePesan</td>
              </tr>
            </table>
            <p style="margin:24px 0 0;font-size:12px;color:#999;">Dikirim pada: $tanggal</p>
            <p style="margin:4px 0 0;font-size:12px;color:#bbb;">Pesan ini dikirim otomatis dari formulir kontak website PT Labuna Jaring Nusantara.</p>
          </td>
        </tr>
        <tr>
          <td style="background:#1a1c2e;padding:18px 36px;text-align:center;">
            <p style="margin:0;font-size:12px;color:rgba(255,255,255,0.5);">PT Labuna Jaring Nusantara &mdash; RT.13/RW.01, Dusun Mejoyo, Mojokerto, Jawa Timur 61381</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;
}
