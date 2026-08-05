<?php

namespace App\Exports;

use App\Models\Mark;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MarksExport implements FromCollection, WithHeadings
{
    protected $marks;

    public function __construct($marks)
    {
        $this->marks = $marks;
    }

    public function headings(): array
    {
        return [
            'name',
            'description',
        ];
    }

    public function collection()
    {
        return $this->marks;
    }
}
