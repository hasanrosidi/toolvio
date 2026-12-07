<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table            = 'contact_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'name', 'email', 'subject', 'message', 'status', 'ip_hash', 'replied_at'
    ];

    protected $validationRules = [
        'name'    => 'required|min_length[2]|max_length[120]',
        'email'   => 'required|valid_email|max_length[150]',
        'subject' => 'permit_empty|max_length[255]',
        'message' => 'required|min_length[10]',
    ];

    /**
     * Count new (unread) messages
     */
    public function countNew(): int
    {
        return $this->where('status', 'new')->countAllResults();
    }
}
