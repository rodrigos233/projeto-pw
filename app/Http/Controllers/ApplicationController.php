<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Emprego;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request, $empregoId)
    {
        // Validate the input
        $validated = $request->validate([
            'cover_letter' => 'nullable|string',
        ]);

        // Get the logged-in user
        $user = auth()->user();

        // Find the job the user is applying for
        $emprego = Emprego::findOrFail($empregoId);

        // Create the application
        $application = $user->applications()->create([
            'emprego_id' => $emprego->id,
            'cover_letter' => $request->input('cover_letter'),
            'status' => 'pending', // Default status
        ]);

        // Redirect or return a response
        return redirect()->route('empregos.show', $empregoId)->with('success', 'Application submitted!');
    }
    // In ApplicationController
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $application = Application::findOrFail($id);
        $application->status = $validated['status'];
        $application->save();

        return redirect()->back()->with('success', 'Application status updated.');
    }

}
