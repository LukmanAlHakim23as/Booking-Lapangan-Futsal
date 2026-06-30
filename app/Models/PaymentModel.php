<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'booking_id', 'payment_method', 'amount', 'proof_image',
        'bank_name', 'account_number', 'status', 'verified_by', 'verified_at', 'notes',
    ];

    protected $useTimestamps = true;

    public function getPendingPayments(): array
    {
        return $this->getFilteredPayments(['status' => 'pending']);
    }

    public function countPayments(array $filters = []): int
    {
        $builder = $this->db->table('payments p')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('fields f',   'f.id = b.field_id');
        $this->applyPaymentFilters($builder, $filters);
        return (int) $builder->countAllResults();
    }

    public function getFilteredPayments(array $filters = [], int $limit = 0, int $offset = 0): array
    {
        $builder = $this->db->table('payments p')
            ->select('p.*, b.booking_code, b.customer_name, b.customer_phone,
                      b.booking_date, b.start_time, b.end_time, b.total_price,
                      f.name as field_name')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('fields f',   'f.id = b.field_id')
            ->orderBy('p.created_at', 'ASC');
        $this->applyPaymentFilters($builder, $filters);
        if ($limit > 0) $builder->limit($limit, $offset);
        return $builder->get()->getResultArray();
    }

    private function applyPaymentFilters($builder, array $filters): void
    {
        if (! empty($filters['status'])) {
            $builder->where('p.status', $filters['status']);
        }
        if (! empty($filters['search'])) {
            $q = $filters['search'];
            $builder->groupStart()
                    ->like('b.booking_code', $q)
                    ->orLike('b.customer_name', $q)
                    ->orLike('b.customer_phone', $q)
                    ->groupEnd();
        }
        if (! empty($filters['date_from'])) {
            $builder->where('b.booking_date >=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('b.booking_date <=', $filters['date_to']);
        }
    }
}
