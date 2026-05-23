<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    
    // Allow the controller to insert these fields
    protected $allowedFields = ['name', 'avatar']; 
}