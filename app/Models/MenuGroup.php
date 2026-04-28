<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'title'])]
class MenuGroup extends Model
{
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'group_id');
    }

    public function rootMenus(): HasMany
    {
        return $this->hasMany(Menu::class, 'group_id')->whereNull('parent_id');
    }
}
