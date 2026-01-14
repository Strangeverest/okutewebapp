<?php
require_once __DIR__ . '/../config/db.php'; // adjust path if needed

class Lecture
{
    // Save lecture
    public static function findById($id)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM lectures WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $course, $day, $date, $time)
    {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE lectures SET course = ?, day = ?, date = ?, time = ? WHERE id = ?");
        return $stmt->execute([$course, $day, $date, $time, $id]);
    }
    public static function findByUserId($user_id)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM lectures WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function delete($id)
    {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM lectures WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public static function save($user_id, $course, $day, $date, $time)
    {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO lectures (user_id, course, day, date, time) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$user_id, $course, $day, $date, $time]);
    }
}
