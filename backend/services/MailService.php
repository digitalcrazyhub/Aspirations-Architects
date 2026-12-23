<?php
/**
 * ==============================================================================
 * ARTECH DESIGN WEBSITE (Aspirations Architects Engineers)
 * EMAIL DISPATCH SERVICE VIA PHPMAILER (backend/services/MailService.php)
 * ==============================================================================
 */

namespace Arkitect\Services;

use Arkitect\Config\Env;
use Arkitect\Utils\Security;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use Throwable;

if (!defined('ARKITECT_BACKEND_LOADED')) {
    exit('Direct access not permitted.');
}

class MailService
{
    /**
     * Resolves the configured admin recipient email, honoring test mode when enabled.
     */
    public static function getAdminRecipientEmail(): string
    {
        $testMode = Env::getBool('MAIL_TEST_MODE', false);
        $testRecipient = trim((string)Env::get('MAIL_TEST_RECIPIENT', ''));
        if ($testMode && $testRecipient !== '') {
            return $testRecipient;
        }

        return Env::get(
            'MAIL_ADMIN_ADDRESS',
            Env::get('LEAD_NOTIFICATION_EMAIL', Env::get('CONTACT_RECEIVER_EMAIL', 'aspirations@arkitect.in'))
        );
    }

    /**
     * Tests SMTP connectivity and authentication without dispatching an email.
     *
     * @return array{success:bool, host:string, port:int, encryption:string, error:string}
     */
    public static function testSmtpConnection(): array
    {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return ['success' => false, 'host' => '', 'port' => 0, 'encryption' => '', 'error' => 'PHPMailer not installed.'];
        }

        $host     = Env::get('MAIL_HOST', Env::get('SMTP_HOST', ''));
        $port     = Env::getInt('MAIL_PORT', Env::getInt('SMTP_PORT', 587));
        $secure   = strtolower((string)Env::get('MAIL_ENCRYPTION', Env::get('SMTP_SECURE', 'tls')));
        $username = Env::get('MAIL_USERNAME', Env::get('SMTP_USER', ''));
        $password = Env::get('MAIL_PASSWORD', Env::get('SMTP_PASS', ''));

        if (empty($host) || empty($username)) {
            return ['success' => false, 'host' => $host, 'port' => $port, 'encryption' => $secure, 'error' => 'SMTP host or username missing.'];
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host     = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;
            $mail->Port     = $port;
            $mail->Timeout  = 10;

            if ($secure === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($secure === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }

            $connected = $mail->smtpConnect();
            if ($connected) {
                $mail->smtpClose();
                return ['success' => true, 'host' => $host, 'port' => $port, 'encryption' => $secure, 'error' => ''];
            }
            return ['success' => false, 'host' => $host, 'port' => $port, 'encryption' => $secure, 'error' => 'SMTP connect returned false.'];
        } catch (Throwable $e) {
            return ['success' => false, 'host' => $host, 'port' => $port, 'encryption' => $secure, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sends the internal business lead notification to the studio inbox.
     *
     * @param array $lead Validated lead data
     * @return bool True if accepted by mail transport, false otherwise
     */
    public static function sendLeadNotification(array $lead): bool
    {
        $recipientEmail = self::getAdminRecipientEmail();
        $cleanName      = Security::preventEmailHeaderInjection((string)($lead['full_name'] ?? 'Website Visitor'));
        $subject        = 'New Website Enquiry – ' . $cleanName;
        $submissionTime = date('d M Y, h:i A T');

        // Render HTML Email Template
        $htmlBody = self::renderTemplate(
            dirname(__DIR__) . '/templates/lead-notification.html.php',
            ['lead' => $lead, 'submissionTime' => $submissionTime]
        );

        // Generate Plain-Text Alternative
        $plainText = self::generateLeadNotificationPlainText($lead, $submissionTime);

        return self::dispatchMail(
            $recipientEmail,
            'Aspirations Architects Engineers',
            $subject,
            $htmlBody,
            $plainText,
            $lead['email'],
            $lead['full_name']
        );
    }

    /**
     * Sends the customer acknowledgement email confirming enquiry receipt.
     *
     * @param array $lead Validated lead data
     * @return bool True if accepted by mail transport, false otherwise
     */
    public static function sendCustomerAcknowledgement(array $lead): bool
    {
        $subject        = 'Thank You for Contacting Aspirations Architects Engineers';
        $submissionTime = date('d M Y, h:i A T');

        // Render HTML Email Template
        $htmlBody = self::renderTemplate(
            dirname(__DIR__) . '/templates/customer-acknowledgement.html.php',
            ['lead' => $lead, 'submissionTime' => $submissionTime]
        );

        // Generate Plain-Text Alternative
        $plainText = self::generateCustomerAcknowledgementPlainText($lead, $submissionTime);

        $replyToEmail = Env::get('MAIL_REPLY_TO_ADDRESS', self::getAdminRecipientEmail());

        return self::dispatchMail(
            $lead['email'],
            $lead['full_name'],
            $subject,
            $htmlBody,
            $plainText,
            $replyToEmail,
            'Aspirations Architects Engineers'
        );
    }

    /**
     * Creates and dispatches an email via PHPMailer with SMTP authentication.
     */
    private static function dispatchMail(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainText,
        string $replyToEmail = '',
        string $replyToName = ''
    ): bool {
        // Check if PHPMailer is available
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            arkitect_app_log('MAIL', 'PHPMailer class not found. Please run composer install.');
            return false;
        }

        $host     = Env::get('MAIL_HOST', Env::get('SMTP_HOST', ''));
        $port     = Env::getInt('MAIL_PORT', Env::getInt('SMTP_PORT', 587));
        $secure   = strtolower((string)Env::get('MAIL_ENCRYPTION', Env::get('SMTP_SECURE', 'tls')));
        $username = Env::get('MAIL_USERNAME', Env::get('SMTP_USER', ''));
        $password = Env::get('MAIL_PASSWORD', Env::get('SMTP_PASS', ''));

        $fromAddress = Env::get('MAIL_FROM_ADDRESS', Env::get('SMTP_FROM_EMAIL', $username));
        $fromName    = Env::get('MAIL_FROM_NAME', Env::get('SMTP_FROM_NAME', 'Aspirations Architects Engineers'));

        // If no SMTP host is configured, log notice and skip live transmission
        if (empty($host) || empty($username)) {
            arkitect_app_log('MAIL', 'SMTP credentials unconfigured. Skipping live email dispatch.', [
                'recipient' => $toEmail,
                'subject'   => $subject
            ]);
            return false;
        }

        $mail = new PHPMailer(true);

        try {
            // Server configuration
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = !empty($username);
            $mail->Username   = $username;
            $mail->Password   = $password;
            $mail->Port       = $port;
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 10;

            if ($secure === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($secure === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }

            // Sender and Recipient
            $cleanFromAddress = Security::preventEmailHeaderInjection($fromAddress);
            $cleanFromName    = Security::preventEmailHeaderInjection($fromName);
            $cleanToEmail     = Security::preventEmailHeaderInjection($toEmail);
            $cleanToName      = Security::preventEmailHeaderInjection($toName);

            $mail->setFrom($cleanFromAddress, $cleanFromName);
            $mail->addAddress($cleanToEmail, $cleanToName);

            if (!empty($replyToEmail)) {
                $cleanReplyToEmail = Security::preventEmailHeaderInjection($replyToEmail);
                $cleanReplyToName  = Security::preventEmailHeaderInjection($replyToName);
                $mail->addReplyTo($cleanReplyToEmail, $cleanReplyToName);
            }

            // Content
            $mail->isHTML(true);
            $mail->Subject = Security::preventEmailHeaderInjection($subject);
            $mail->Body    = $htmlBody;
            $mail->AltBody = $plainText;

            $mail->send();
            arkitect_app_log('MAIL', 'Email successfully dispatched.', [
                'recipient' => $cleanToEmail,
                'subject'   => $subject
            ]);
            return true;
        } catch (PHPMailerException $e) {
            arkitect_app_log('MAIL', 'PHPMailer error: ' . $e->getMessage(), [
                'recipient' => $toEmail,
                'subject'   => $subject
            ]);
            return false;
        } catch (Throwable $e) {
            arkitect_app_log('MAIL', 'Unexpected mail error: ' . $e->getMessage(), [
                'recipient' => $toEmail,
                'subject'   => $subject
            ]);
            return false;
        }
    }

    /**
     * Renders a PHP view template into an output string.
     */
    private static function renderTemplate(string $filePath, array $vars = []): string
    {
        if (!file_exists($filePath)) {
            return '';
        }

        extract($vars, EXTR_SKIP);
        ob_start();
        include $filePath;
        return ob_get_clean() ?: '';
    }

    /**
     * Generates a plain-text version for the internal lead notification.
     */
    private static function generateLeadNotificationPlainText(array $lead, string $timeStr): string
    {
        $lines = [
            "ARTECH DESIGN (Aspirations Architects Engineers)",
            "NEW PROJECT ENQUIRY RECEIVED",
            str_repeat('=', 50),
            "Customer Name: " . $lead['full_name'],
            "Email: " . $lead['email'],
            "Phone: " . $lead['phone'],
        ];
        if (!empty($lead['company'])) {
            $lines[] = "Company: " . $lead['company'];
        }
        $lines = array_merge($lines, [
            "Service Category: " . $lead['service_interested'] . " Architecture",
            "Project Location: " . $lead['project_location'],
            "Submitted On: " . $timeStr,
            str_repeat('-', 50),
            "PROJECT REQUIREMENTS / MESSAGE:",
            trim((string)($lead['message'] ?? '')) !== '' ? $lead['message'] : 'No project requirements provided.',
            str_repeat('=', 50),
            "Studio Office: New No. 17, Old No. 5, 1st Floor, Aryagowder Road, West Mambalam, Chennai - 600 033, Tamil Nadu, India.",
            "Phone: 044 2481 8999 | Email: aspirations@arkitect.in"
        ]);
        return implode("\n", $lines);
    }

    /**
     * Generates a plain-text version for the customer acknowledgement.
     */
    private static function generateCustomerAcknowledgementPlainText(array $lead, string $timeStr = ''): string
    {
        $lines = [
            "ARTECH DESIGN (Aspirations Architects Engineers)",
            "THANK YOU FOR YOUR ENQUIRY",
            str_repeat('=', 50),
            "Dear " . $lead['full_name'] . ",",
            "",
            "Thank you for contacting Aspirations Architects Engineers. We confirm that your architectural enquiry has been received. Our team will review your project requirements and get in touch with you.",
            "",
            "SUBMITTED ENQUIRY SUMMARY:",
            "- Service Category: " . $lead['service_interested'] . " Architecture",
            "- Project Location: " . $lead['project_location'],
            "- Received On: " . ($timeStr ?: date('d M Y, h:i A T')),
            "",
            "If you have additional site details, drawings, or reference documents to share, please reply to this email or contact our studio office directly.",
            "",
            "Studio Contact Information:",
            "Aspirations Architects Engineers (Established 1990)",
            "New No. 17, Old No. 5, 1st Floor, Aryagowder Road, West Mambalam, Chennai - 600 033, Tamil Nadu, India.",
            "Phone: 044 2481 8999 | Email: aspirations@arkitect.in"
        ];
        return implode("\n", $lines);
    }
}
