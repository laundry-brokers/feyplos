<?php

namespace App\Imports;

use App\Models\Mark;
use Maatwebsite\Excel\Concerns\ToModel;

class MarksImport implements ToModel
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function model(array $row)
    {
        return new Mark([
            'name'          => $row[0],
            'description'   => $row[1],
            'created_by_id' => $this->userId,
        ]);
    }
}
