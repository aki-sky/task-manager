<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

<<<<<<< HEAD
    protected $fillable = ['name'];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
=======
    protected $fillable = ['content'];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
>>>>>>> 12db387 (Initial commit)
    }
}
