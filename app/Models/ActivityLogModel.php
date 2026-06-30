<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'action', 'description', 'ip_address', 'user_agent'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    /**
     * Log aktivitas untuk user tertentu (notifikasi customer)
     */
    public function logForUser(int $userId, string $action, string $description): void
    {
        $this->db->table('activity_logs')->insert([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function log(string $action, string $description, ?int $userId = null): void
    {
        $request = \Config\Services::request();
        $this->insert([
            'user_id'    => $userId ?? session()->get('user_id'),
            'action'     => $action,
            'description' => $description,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => substr($request->getUserAgent()->getAgentString(), 0, 255),
        ]);
    }

    public function getRecentLogs(int $limit = 50): array
    {
        return $this->db->table('activity_logs al')
            ->select('al.*, u.name as user_name, u.role')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    /**
     * Notifikasi customer (PAYMENT_VERIFIED / PAYMENT_REJECTED) yang belum dilihat
     * "belum dilihat" = created_at > last_seen_at di session, atau ambil 7 hari terakhir
     */
    public function getCustomerNotifications(int $userId, int $limit = 10): array
    {
        return $this->db->table('activity_logs')
            ->whereIn('action', ['PAYMENT_VERIFIED', 'PAYMENT_REJECTED'])
            ->where('user_id', $userId)
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')))
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function countCustomerUnread(int $userId, string $since): int
    {
        return (int) $this->db->table('activity_logs')
            ->whereIn('action', ['PAYMENT_VERIFIED', 'PAYMENT_REJECTED'])
            ->where('user_id', $userId)
            ->where('created_at >', $since)
            ->countAllResults();
    }

    public function countLogs(string $search = '', string $action = ''): int
    {
        $builder = $this->db->table('activity_logs al')
            ->join('users u', 'u.id = al.user_id', 'left');
        if ($search) {
            $builder->groupStart()
                    ->like('al.description', $search)
                    ->orLike('u.name', $search)
                    ->groupEnd();
        }
        if ($action) $builder->where('al.action', $action);
        return (int) $builder->countAllResults();
    }

    public function getFilteredLogs(string $search = '', string $action = '', int $limit = 50, int $offset = 0): array
    {
        $builder = $this->db->table('activity_logs al')
            ->select('al.*, u.name as user_name, u.role as user_role')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.created_at', 'DESC');
        if ($search) {
            $builder->groupStart()
                    ->like('al.description', $search)
                    ->orLike('u.name', $search)
                    ->groupEnd();
        }
        if ($action) $builder->where('al.action', $action);
        return $builder->limit($limit, $offset)->get()->getResultArray();
    }

    public function getDistinctActions(): array
    {
        return $this->db->table('activity_logs')
            ->select('action')
            ->distinct()
            ->orderBy('action', 'ASC')
            ->get()->getResultArray();
    }
}
