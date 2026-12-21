<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

abstract class Controller
{
    // The message shown in the corner of the next page
    protected function toast(string $message, string $type = 'success'): void
    {
        Inertia::flash('toast', ['type' => $type, 'message' => $message]);
    }
}
