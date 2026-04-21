<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class habitacion extends Model
{
    use HasFactory;

public function hotel(){
    return $this->belongsTo(hotel::class);
}
public function agencias(){
    return $this->belongsToMany(agencia::class);
}
public function particulars(){
    return $this->belongsToMany(particular::class);
}


}
