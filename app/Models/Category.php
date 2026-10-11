<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    use HasFactory;
    protected $guarded = ['id'];

    // protected static function booted(): void 
    // {   
        
    //     self:delete(function(Douments $customerDouments){

    //         Storage::disk('public')->delete($customerDouments->file_path);
    //     });
    // }
}
