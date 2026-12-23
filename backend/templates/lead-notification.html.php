<?php
/**
 * ==============================================================================
 * ARTECH DESIGN WEBSITE (Aspirations Architects Engineers)
 * ADMIN ENQUIRY NOTIFICATION EMAIL TEMPLATE (Template A)
 * File: backend/templates/lead-notification.html.php
 * ==============================================================================
 */

use Arkitect\Utils\Security;

if (!defined('ARKITECT_BACKEND_LOADED')) {
    exit('Direct access not permitted.');
}

$fullname  = Security::escapeHtml($lead['full_name']);
$email     = Security::escapeHtml($lead['email']);
$phone     = Security::escapeHtml($lead['phone']);
$phoneHref = preg_replace('/[^0-9+]/', '', (string)$lead['phone']);
$company   = !empty($lead['company']) ? Security::escapeHtml($lead['company']) : '';
$service   = Security::escapeHtml($lead['service_interested']);
$location  = Security::escapeHtml($lead['project_location']);
$rawMsg    = trim((string)($lead['message'] ?? ''));
$message   = $rawMsg !== '' ? nl2br(Security::escapeHtml($rawMsg)) : '<em style="color:#77736F;">No project requirements provided.</em>';
$timeStr   = Security::escapeHtml($submissionTime ?? date('d M Y, h:i A T'));
$replySubj = rawurlencode('Re: Your Architectural Enquiry – Aspirations Architects Engineers');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Website Enquiry – <?= $fullname ?></title>
</head>
<body style="margin:0; padding:0; background-color:#F6F4F5; font-family:'Segoe UI','Helvetica Neue',Arial,sans-serif; color:#2C2C2A; -webkit-font-smoothing:antialiased;">
  <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#F6F4F5; border-collapse:collapse;">
    <tr>
      <td align="center" style="padding:32px 16px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width:100%; max-width:600px; background-color:#FFFFFF; border:1px solid #DCD7D2; border-radius:8px; overflow:hidden; border-collapse:collapse;">
          <!-- Brand Header -->
          <tr>
            <td style="background-color:#2C2C2A; padding:28px 32px; border-bottom:4px solid #6C4E36; text-align:left;">
              <div style="color:#FFFFFF; font-size:20px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; margin:0;">Artech Design</div>
              <div style="color:#DCD7D2; font-size:12px; letter-spacing:0.03em; margin:6px 0 0 0;">Aspirations Architects Engineers &bull; Est. 1990</div>
            </td>
          </tr>

          <!-- Main Content -->
          <tr>
            <td style="padding:32px;">
              <h1 style="margin:0 0 12px 0; font-size:20px; line-height:1.3; font-weight:700; color:#2C2C2A; border-bottom:1px solid #DCD7D2; padding-bottom:12px;">
                New Project Enquiry Received
              </h1>
              <p style="margin:0 0 24px 0; font-size:14px; line-height:1.65; color:#77736F;">
                A prospective client submitted an architectural enquiry via the website contact form. Review the customer and project details below.
              </p>

              <!-- Customer & Project Details Table -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; border:1px solid #DCD7D2; margin-bottom:24px;">
                <tr>
                  <td width="38%" style="width:38%; padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Customer Name</td>
                  <td width="62%" style="width:62%; padding:11px 14px; font-size:14px; font-weight:600; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><?= $fullname ?></td>
                </tr>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Email Address</td>
                  <td style="padding:11px 14px; font-size:14px; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><a href="mailto:<?= $email ?>" style="color:#6C4E36; text-decoration:underline;"><?= $email ?></a></td>
                </tr>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Phone Number</td>
                  <td style="padding:11px 14px; font-size:14px; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><a href="tel:<?= $phoneHref ?>" style="color:#2C2C2A; text-decoration:none;"><?= $phone ?></a></td>
                </tr>
                <?php if ($company !== ''): ?>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Company / Organisation</td>
                  <td style="padding:11px 14px; font-size:14px; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><?= $company ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Service Category</td>
                  <td style="padding:11px 14px; font-size:14px; font-weight:600; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><?= $service ?> Architecture</td>
                </tr>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; border-bottom:1px solid #DCD7D2; vertical-align:top;">Project Location</td>
                  <td style="padding:11px 14px; font-size:14px; color:#2C2C2A; background-color:#FFFFFF; border-bottom:1px solid #DCD7D2; vertical-align:top;"><?= $location ?></td>
                </tr>
                <tr>
                  <td style="padding:11px 14px; font-size:13px; font-weight:600; color:#6C4E36; background-color:#F6F4F5; vertical-align:top;">Submitted On</td>
                  <td style="padding:11px 14px; font-size:14px; color:#2C2C2A; background-color:#FFFFFF; vertical-align:top;"><?= $timeStr ?></td>
                </tr>
              </table>

              <!-- Project Requirements -->
              <div style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#6C4E36; margin:0 0 8px 0;">
                Project Requirements / Message
              </div>
              <div style="background-color:#F6F4F5; border:1px solid #DCD7D2; border-left:4px solid #6C4E36; padding:16px 18px; margin:0 0 28px 0; font-size:14px; line-height:1.65; color:#2C2C2A;">
                <?= $message ?>
              </div>

              <!-- Reply CTA -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                <tr>
                  <td align="center" style="background-color:#6C4E36; border-radius:6px;">
                    <a href="mailto:<?= $email ?>?subject=<?= $replySubj ?>" style="display:inline-block; padding:12px 24px; font-size:14px; font-weight:600; color:#FFFFFF; text-decoration:none; letter-spacing:0.02em;">
                      Reply to <?= $fullname ?>
                    </a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#F6F4F5; padding:22px 32px; border-top:1px solid #DCD7D2; text-align:center; font-size:12px; line-height:1.65; color:#77736F;">
              <strong style="color:#2C2C2A;">Aspirations Architects Engineers</strong> (Artech Design) &bull; Est. 1990<br>
              New No. 17, Old No. 5, 1st Floor, Aryagowder Road, West Mambalam, Chennai &ndash; 600 033, Tamil Nadu, India.<br>
              Phone: 044 2481 8999 &bull; Email: <a href="mailto:aspirations@arkitect.in" style="color:#6C4E36; text-decoration:underline;">aspirations@arkitect.in</a> &bull; <a href="https://arkitect.in" style="color:#6C4E36; text-decoration:underline;">arkitect.in</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
