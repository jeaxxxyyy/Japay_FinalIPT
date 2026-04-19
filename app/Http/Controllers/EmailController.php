<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function index()
    {
        return view('admin.email.index');
    }

    public function send(Request $request)
    {
        return back()->with('success', 'Email sent successfully!');
    }

    public function saveDraft(Request $request)
    {
        return back()->with('success', 'Draft saved!');
    }
}
