<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Message extends Model { protected $fillable=['name','message','displayed','displayed_at']; protected $casts=['displayed'=>'boolean','displayed_at'=>'datetime']; }
