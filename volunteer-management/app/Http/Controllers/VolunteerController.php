<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    // Save a new volunteer
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:volunteers,email',
            'mobile' => 'required|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $volunteer = Volunteer::create($request->all());

        return response()->json([
            'message' => 'Volunteer created successfully',
            'volunteer' => $volunteer
        ], 201);
    }

    // Get all volunteers
    public function index()
    {
        $volunteers = Volunteer::all();

        return response()->json($volunteers);
    }
}
