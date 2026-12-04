<?php
if (!defined('SAGARA_APP')) { http_response_code(403); exit('Forbidden'); }

class Feedback extends Model
{
    protected static string $table = 'feedbacks';
    protected static array $fillable = ['name', 'email', 'phone', 'message', 'is_read'];

    public static function unreadCount(): int
    {
        return (int) Database::scalar('SELECT COUNT(*) FROM feedbacks WHERE is_read = 0');
    }

    public static function markRead(int $id): void
    {
        Database::run('UPDATE feedbacks SET is_read = 1 WHERE id = ?', [$id]);
    }

    public static function search(string $q, int $limit, int $offset): array
    {
        $like = '%' . $q . '%';
        return Database::all(
            'SELECT * FROM feedbacks WHERE name LIKE ? OR email LIKE ? OR message LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?',
            [$like, $like, $like, $limit, $offset]
        );
    }

    public static function searchCount(string $q): int
    {
        $like = '%' . $q . '%';
        return (int) Database::scalar(
            'SELECT COUNT(*) FROM feedbacks WHERE name LIKE ? OR email LIKE ? OR message LIKE ?',
            [$like, $like, $like]
        );
    }
}
