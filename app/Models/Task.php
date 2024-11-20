<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Task extends Model
{
	/** @use HasFactory<\Database\Factories\TaskFactory> */
	use HasFactory;

	//use HasTranslations;

	//public $translatable = ['title', 'description'];

	protected $guarded = [];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
