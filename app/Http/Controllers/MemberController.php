<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function show()
    {
        return view('members.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:50',
            'preferred_times' => 'required|array|min:1',
            'preferred_times.*' => 'string',
        ]);

        $data['preferred_times'] = implode(', ', $data['preferred_times']);

        Member::create($data);

        return redirect()->back()->with('success', 'Registration successful!');
    }
}
