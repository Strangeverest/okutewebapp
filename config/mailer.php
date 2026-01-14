<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Include PHPMailer autoload file

class Mailer
{
    public function sendConfirmationEmail($email, $user_id, $course, $day , $date, $time, $full_name, $mat_no)
    {
        $mail = new PHPMailer(true);
        try {
            // Server settings
            // $mail->SMTPDebug = 2; // or 3 for more details
            // $mail->Debugoutput = 'html';

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'princekayode002@gmail.com'; // Replace with your email
            $mail->Password = 'dmlfnmddbdrdmxrh'; // Replace with your email password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            // Recipients
            $mail->setFrom('princekayode002@gmail.com', 'Admin');
            $mail->addAddress($email, $full_name . ' ' . $mat_no);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'New questionnaires uploaded to portal';

            // Styled Body Content
            $mailBody = '
            <div style="font-family: Arial, sans-serif; padding: 20px; background-color: #f8f9fa;">
                <div style="max-width: 600px; margin: 0 auto; background-color: white; border-radius: 8px; border: 1px solid #ddd;">
                    <div style="background-color: #007bff; padding: 15px; color: white; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                        <h1 style="margin: 0;">New questionnaires has been uploaded!</h1>
                    </div>
                    <div style="padding: 20px;">
                        <p style="font-size: 16px;">Dear <strong>' . $full_name . '</strong>,</p>
                        <p style="font-size: 16px;">We are pleased to inform you that new timetables has been uploaded to portal.</p>
                       
                        <ul style="list-style-type: none; padding: 0;">
                          
                        </ul>
                        <p style="font-size: 16px;">You can now log in to your portal to check for courses. If you have any questions, feel free to contact us at any time.</p>
                        <p style="font-size: 16px;">Thank you for choosing our service!</p>
                    </div>
                    <div style="background-color: #f8f9fa; padding: 10px; text-align: center; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                        <p style="margin: 0; font-size: 14px; color: #6c757d;">&copy; ' . date('Y') . ' beckywebapp. All rights reserved.</p>
                    </div>
                </div>
            </div>
            ';

            $mail->Body = $mailBody;

            $mail->send();
            return true;
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            return false;
        }
    }
}
