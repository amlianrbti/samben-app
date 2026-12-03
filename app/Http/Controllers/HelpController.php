<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function index(): View
    {
        return view('help', [
            'faqs'    => Faq::orderBy('id')->get(),
            'adminWa' => preg_replace('/\D/', '', (string) config('samben.admin_wa')),
        ]);
    }
}
