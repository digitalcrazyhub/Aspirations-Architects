<?php
/**
 * ==============================================================================
 * ARTECH DESIGN WEBSITE (Aspirations Architects Engineers)
 * CUSTOMER ACKNOWLEDGEMENT EMAIL TEMPLATE (Template B)
 * File: backend/templates/customer-acknowledgement.html.php
 * ==============================================================================
 */

use Arkitect\Utils\Security;

if (!defined('ARKITECT_BACKEND_LOADED')) {
    exit('Direct access not permitted.');
}

$fullname = Security::escapeHtml($lead['full_name']);
$service  = Security::escapeHtml($lead['service_interested']);
$location = Security::escapeHtml($lead['project_location']);
$timeStr  = Security::escapeHtml($submissionTime ?? date('d M Y, h:i A T'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You for Contacting Aspirations Architects Engineers</title>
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
              <h1 style="margin:0 0 16px 0; font-size:20px; line-height:1.3; font-weight:700; color:#2C2C2A; border-bottom:1px solid #DCD7D2; padding-bottom:12px;">
                Thank You for Your Enquiry
              </h1>

              <p style="margin:0 0 14px 0; font-size:15px; line-height:1.65; color:#2C2C2A;">
                Dear <?= $fullname ?>,
              </p>

              <p style="margin:0 0 16px 0; font-size:14px; line-height:1.7; color:#77736F;">
                Thank you for contacting <strong style="color:#2C2C2A;">Aspirations Architects Engineers</strong>. We confirm that your architectural enquiry has been received. Our team will review your project requirements and get in touch with you.
              </p>

              <!-- Enquiry Summary Card -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#F6F4F5; border:1px solid #DCD7D2; border-left:4px solid #6C4E36; border-collapse:collapse; margin:20px 0 24px 0;">
                <tr>
                  <td style="padding:16px 18px;">
                    <div style="font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#6C4E36; margin:0 0 10px 0;">
                      Submitted Enquiry Summary
                    </div>
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse;">
                      <tr>
                        <td width="40%" style="width:40%; padding:4px 0; font-size:13px; font-weight:600; color:#77736F; vertical-align:top;">Service Category:</td>
                        <td width="60%" style="width:60%; padding:4px 0; font-size:13px; font-weight:600; color:#2C2C2A; vertical-align:top;"><?= $service ?> Architecture</td>
                      </tr>
                      <tr>
                        <td style="padding:4px 0; font-size:13px; font-weight:600; color:#77736F; vertical-align:top;">Project Location:</td>
                        <td style="padding:4px 0; font-size:13px; color:#2C2C2A; vertical-align:top;"><?= $location ?></td>
                      </tr>
                      <tr>
                        <td style="padding:4px 0; font-size:13px; font-weight:600; color:#77736F; vertical-align:top;">Received On:</td>
                        <td style="padding:4px 0; font-size:13px; color:#2C2C2A; vertical-align:top;"><?= $timeStr ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 24px 0; font-size:14px; line-height:1.7; color:#77736F;">
                If you have additional site details, drawings, or reference documents to share, please reply to this email or contact our studio office directly.
              </p>

              <!-- Portfolio CTA -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; margin-bottom:28px;">
                <tr>
                  <td align="center" style="background-color:#6C4E36; border-radius:6px;">
                    <a href="https://arkitect.in/projects.html" style="display:inline-block; padding:12px 24px; font-size:14px; font-weight:600; color:#FFFFFF; text-decoration:none; letter-spacing:0.02em;">
                      Explore Our Portfolio
                    </a>
                  </td>
                </tr>
              </table>

              <!-- Company Contact Box -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#FFFFFF; border:1px solid #DCD7D2; border-collapse:collapse; margin-bottom:24px;">
                <tr>
                  <td style="padding:16px 18px; font-size:13px; line-height:1.65; color:#77736F;">
                    <strong style="color:#2C2C2A; display:block; margin-bottom:4px;">Studio Contact Information</strong>
                    <strong style="color:#2C2C2A;">Aspirations Architects Engineers</strong> (Established 1990)<br>
                    New No. 17, Old No. 5, 1st Floor, Aryagowder Road, West Mambalam, Chennai &ndash; 600 033, Tamil Nadu, India.<br>
                    Phone: <a href="tel:04424818999" style="color:#6C4E36; text-decoration:none;">044 2481 8999</a> &bull; Email: <a href="mailto:aspirations@arkitect.in" style="color:#6C4E36; text-decoration:underline;">aspirations@arkitect.in</a>
                  </td>
                </tr>
              </table>

              <p style="margin:0; font-size:14px; line-height:1.6; color:#2C2C2A;">
                Warm regards,<br>
                <strong>Aspirations Architects Engineers</strong>
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#F6F4F5; padding:20px 32px; border-top:1px solid #DCD7D2; text-align:center; font-size:12px; line-height:1.65; color:#77736F;">
              &copy; <?= date('Y') ?> Aspirations Architects Engineers. All rights reserved.<br>
              Practicing Architecture &amp; Engineering Since 1990 &bull; Chennai, Tamil Nadu, India.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
