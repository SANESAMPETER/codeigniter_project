<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffModel extends Model
{
    protected $table = 'users_nov_15';
    protected $primaryKey = 'id';

    // VERY IMPORTANT — Add all DB columns except id
    protected $allowedFields = [
        'name',
        'email',
        'gender',
        'q_edu',
        'q_course',
        'q_yearpssed',
        'work_experience'
    ];
    public function get_details()
    {
        return $this->findAll();   // Correct CI4 method
    }

    public function get_by_id($id)
    {
        return $this->where('id', $id)->first();
    }
}
