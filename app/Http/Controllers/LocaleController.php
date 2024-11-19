<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
	public function index($locale): RedirectResponse
	{
		session()->put('locale', $locale);
		return redirect()->back();
	}
}
