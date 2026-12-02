<?php

namespace App\Exports;

use App\Models\Equipment;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection;

class EquipmentExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $query = Equipment::where('user_id', Auth::id());

        if (!empty($this->filters['category'])) {
            $query->where('category', $this->filters['category']);
        }
        if (!empty($this->filters['availability_status'])) {
            $query->where('availability_status', $this->filters['availability_status']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ['ID', 'Equipment Name', 'Category', 'Unit Price (PHP)', 'Availability Status', 'Description'];
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->equipment_name,
            ucfirst($item->category),
            $item->unit_price,
            ucfirst($item->availability_status),
            $item->description,
        ];
    }
}