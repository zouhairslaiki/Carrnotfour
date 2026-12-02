<?php
// Email configuration for sending verification codes using Gmail SMTP

// IMPORTANT: Configure these settings with your email account
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'Zouhair.Slaiki@emsi-edu.ma'); // Your institutional email
define('SMTP_PASSWORD', 'your_app_password');          // Replace with your email password
define('FROM_EMAIL', 'Zouhair.Slaiki@emsi-edu.ma');
define('FROM_NAME', 'CarrNotFour');

function sendVerificationCode($email, $username, $code) {
    $subject = "CarrNotFour - Votre code de vérification / Your verification code";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: white; padding: 30px; border-radius: 0 0 10px 10px; text-align: center; }
            .code-box { background: #f0f9ff; border: 3px dashed #667eea; padding: 30px; margin: 30px 0; border-radius: 10px; }
            .code { font-size: 48px; font-weight: bold; letter-spacing: 10px; color: #667eea; font-family: 'Courier New', monospace; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
            .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; text-align: left; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🛍️ CarrNotFour</h1>
                <p>Bienvenue! / Welcome!</p>
            </div>
            <div class='content'>
                <h2>Bonjour / Hello, " . htmlspecialchars($username) . "!</h2>
                
                <p><strong>Français:</strong><br>
                Votre code de vérification est :</p>
                
                <p><strong>English:</strong><br>
                Your verification code is:</p>
                
                <div class='code-box'>
                    <div class='code'>" . $code . "</div>
                </div>
                
                <p><strong>Entrez ce code sur le site pour vérifier votre email.<br>
                Enter this code on the website to verify your email.</strong></p>
                
                <div class='warning'>
                    <p><strong>⏱️ Important:</strong></p>
                    <p>• Ce code expire dans 15 minutes / This code expires in 15 minutes<br>
                    • Ne partagez ce code avec personne / Don't share this code with anyone<br>
                    • Si vous n'avez pas créé de compte, ignorez cet email / If you didn't create an account, ignore this email</p>
                </div>
            </div>
            <div class='footer'>
                <p>© 2026 CarrNotFour - Votre boutique en ligne / Your online store</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // PHPMailer, otherwise try native mail SMTP configuration
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        return sendWithPHPMailer($email, $username, $subject, $message);
    } else {
        return sendWithNativeMail($email, $subject, $message);
    }
}

function sendWithNativeMail($email, $subject, $message) {
    // Configure SMTP settings for native mail()
    ini_set('SMTP', SMTP_HOST);
    ini_set('smtp_port', SMTP_PORT);
    ini_set('sendmail_from', FROM_EMAIL);
    
    // Headers for HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . FROM_NAME . " <" . FROM_EMAIL . ">" . "\r\n";
    $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
    
    // Send email
    return @mail($email, $subject, $message, $headers);
}

function generateVerificationCode() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}
?>
