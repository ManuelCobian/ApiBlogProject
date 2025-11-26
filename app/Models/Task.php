<?php

namespace App\Models;

use App\Models\Scopes\FilterScope;
use App\Models\Scopes\IncludeScope;
use App\Models\Scopes\SelectScope;
use App\Models\Scopes\SortScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\Include_;


class Task extends Api
{
    use HasFactory;
    //
    protected $table = 'tasks';

    protected $perPage = 20;

    protected $fillable = ['body', 'user_id'];

    protected $guarded = ['paid'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
