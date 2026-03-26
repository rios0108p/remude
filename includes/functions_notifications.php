<?php
/**
 * Helper functions for the Notification System
 */

/**
 * Sends a notification to a specific user
 * 
 * @param PDO $pdo DataBase connection
 * @param int $user_id Target user ID
 * @param string $title Notification title
 * @param string $message Detailed message
 * @param string $type info, success, warning, error
 * @return bool
 */
function send_notification($pdo, $user_id, $title, $message, $type = 'info') {
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $title, $message, $type]);
    } catch (PDOException $e) {
        error_log("Error sending notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Gets unread notifications for a user
 * 
 * @param PDO $pdo
 * @param int $user_id
 * @return array
 */
function get_unread_notifications($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Gets the most recent notifications for a user
 * 
 * @param PDO $pdo
 * @param int $user_id
 * @param int $limit
 * @return array
 */
function get_recent_notifications($pdo, $user_id, $limit = 5) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Logs an administrative action
 * 
 * @param PDO $pdo
 * @param int $admin_id
 * @param string $action
 * @param string|null $target_type
 * @param int|null $target_id
 * @param string|null $details
 * @return bool
 */
function log_audit($pdo, $admin_id, $action, $target_type = null, $target_id = null, $details = null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO audit_logs (admin_id, action, target_type, target_id, details) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$admin_id, $action, $target_type, $target_id, $details]);
    } catch (PDOException $e) {
        error_log("Error logging audit: " . $e->getMessage());
        return false;
    }
}
