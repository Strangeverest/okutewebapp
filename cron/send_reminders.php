<?php
session_start();
if (!isset($_SESSION['user'])) {
    exit("User not logged in.");
}

require '../config/crondb.php';
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class LectureReminder
{
    private $conn;
    private $mailer;
    private $userId;

    public function __construct()
    {
        $this->userId = $_SESSION['user']['id'];
        $db = new Database(); // Use the Database class for connection
        $this->conn = $db->getConnection();

        $this->mailer = new PHPMailer(true);
        $this->configureMailer();
    }

    private function configureMailer()
    {
        $this->mailer->isSMTP();
        $this->mailer->Host       = 'smtp.gmail.com'; // Replace
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = 'princekayode002@gmail.com'; // Replace
        $this->mailer->Password   = 'dmlfnmddbdrdmxrh';    // Replace
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mailer->Port       = 465;
        $this->mailer->setFrom('princekayode002@gmail.com', 'Student Reminder App'); // Replace
        $this->mailer->isHTML(true);
    }

    public function run()
    {
        $lectures = $this->getUpcomingLecturesForUser();

        foreach ($lectures as $lecture) {
            $this->sendReminder(
                $lecture['email'],
                $lecture['course'],
                $lecture['date'],
                $lecture['time']
            );
        }
    }

    private function getUpcomingLecturesForUser()
    {
        $now = new DateTime();
        $now->modify('+2 minutes'); // Set to 30 minutes
        $targetDate = $now->format('Y-m-d');
        $targetTime = $now->format('H:i');

        $sql = "
            SELECT l.course, l.date, l.time, u.email 
            FROM lectures l
            INNER JOIN users u ON l.user_id = u.id
            WHERE l.user_id = :userId AND l.date = ? AND TIME_FORMAT(l.time, '%H:%i') = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':userId', $this->userId, PDO::PARAM_STR);
        $stmt->execute([$this->userId, $targetDate, $targetTime]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function sendReminder($to, $course, $date, $time)
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to);
            $this->mailer->Subject = "⏰ Reminder: Upcoming Lecture ($course)";
            $this->mailer->Body = "
                <h2>📚 Lecture Reminder</h2>
                <p><strong>Course:</strong> $course</p>
                <p><strong>Date:</strong> $date</p>
                <p><strong>Time:</strong> $time</p>
                <p>This is a reminder that your lecture starts in 30 minutes. Please prepare accordingly.</p>
            ";

            $this->mailer->send();
            echo "✅ Reminder sent to $to for $course at $time<br>";
        } catch (Exception $e) {
            echo "❌ Could not send to $to. Error: {$this->mailer->ErrorInfo}<br>";
        }
    }
}

// Get user ID from session and run reminder

$reminder = new LectureReminder();
$reminder->run();
