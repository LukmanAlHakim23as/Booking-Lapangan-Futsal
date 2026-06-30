<?php

namespace App\Models;

use CodeIgniter\Model;

class FieldModel extends Model
{
    protected $table         = 'fields';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'description', 'type', 'price_per_hour', 'image', 'is_active', 'open_time', 'close_time'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActiveFields(): array
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function getFieldWithOccupancy(string $date): array
    {
        $fields = $this->getActiveFields();
        if (empty($fields)) return [];

        // 1 query GROUP BY untuk semua lapangan — tidak N+1
        $fieldIds = array_column($fields, 'id');
        $bookedMap = [];

        $rows = $this->db->table('bookings')
            ->select('field_id, SUM(duration) as total_booked')
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'checkin'])
            ->whereIn('field_id', $fieldIds)
            ->groupBy('field_id')
            ->get()->getResultArray();

        foreach ($rows as $row) {
            $bookedMap[(int) $row['field_id']] = (int) $row['total_booked'];
        }

        foreach ($fields as &$field) {
            $openTs  = strtotime('1970-01-01 ' . $field['open_time']);
            $closeTs = strtotime('1970-01-01 ' . $field['close_time']);
            $totalAvailable = (int) round(($closeTs - $openTs) / 3600);
            $totalBooked    = $bookedMap[(int) $field['id']] ?? 0;

            $field['booked_hours']    = $totalBooked;
            $field['available_hours'] = max(0, $totalAvailable - $totalBooked);
            $field['occupancy_rate']  = $totalAvailable > 0
                ? round(($totalBooked / $totalAvailable) * 100, 1)
                : 0;
        }

        return $fields;
    }
}
