<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VisitorLimit extends Model { protected $fillable=['browser_token_hash','last_submitted_at']; protected $casts=['last_submitted_at'=>'datetime']; }
