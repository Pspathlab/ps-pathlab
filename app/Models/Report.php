<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'report_view';   // name of your union view
    public $timestamps = false;         // views usually don’t have timestamps
    protected $primaryKey = 'record_id'; // must match your union column
    public $incrementing = false;       // because union/view IDs are not auto-increment
    protected $keyType = 'int';         // or 'string' if needed
    
   
}
