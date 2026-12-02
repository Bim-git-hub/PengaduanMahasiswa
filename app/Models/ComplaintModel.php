<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintModel extends Model
{
    protected $table         = 'complaints';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'ticket_code', 'category', 'title', 'description',
        'is_anonymous', 'reporter_name', 'status', 'created_at', 'deleted_at',
    ];
}
