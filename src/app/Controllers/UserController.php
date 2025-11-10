<?php

namespace App\Controllers;

use App\View;

class UserController
{
	public function register(): string
	{
		return View::make('register')->render();
	}
}