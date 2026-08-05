<?php

namespace App\Imports;

use App\Models\WhatsappClient;
use Maatwebsite\Excel\Concerns\ToModel;

class WhatsappsClientsImport implements ToModel
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function model(array $row)
    {
        return new WhatsappClient([
            'name_client' => $row[0],
            'phone'       => $row[1],
            'user_id'     => $this->userId,
        ]);
    }
}
