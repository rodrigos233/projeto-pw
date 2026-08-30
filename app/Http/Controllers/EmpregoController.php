<?php

namespace App\Http\Controllers;

use App\Models\Emprego;
use Illuminate\Http\Request;

class EmpregoController extends Controller
{
    // List all jobs with search functionality
    public function index(Request $request)
    {
        $search = $request->input('search'); // Get the search query if it exists

        $empregos = Emprego::when($search, function ($query, $search) {
            return $query->where('titulo', 'LIKE', '%' . $search . '%');
        })->paginate(10); // Paginate results (10 per page)

        return view('empregos.index', [
            'empregos' => $empregos,
            'search' => $search ?? '' // Ensure $search is not undefined
        ]);
    }

    public function create()
    {
        return view('empregos.create');
    }

    // In EmpregoController.php

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'localizacao' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'habilitacoes' => 'required|string|max:255',
            'descricao' => 'required|string',
        ]);

        // Automatically set the authenticated user as the recruiter
        $validatedData['user_id'] = auth()->id();

        // Create the new emprego record
        Emprego::create($validatedData);

        return redirect()->route('empregos.index')->with('success', 'Emprego criado com sucesso!');
    }



    // Show job details
    public function show($id)
    {
        $emprego = Emprego::findOrFail($id);
        return view('empregos.show', compact('emprego'));
    }

    // Edit a job
    // Edit a job
    public function edit($id)
    {
        $emprego = Emprego::findOrFail($id);

        // Check if the logged-in user is the recruiter
        if (auth()->user()->id !== $emprego->user_id) {
            return redirect()->route('empregos.index')->with('error', 'Você não tem permissão para editar este emprego.');
        }

        return view('empregos.edit', compact('emprego'));
    }


    // Update a job
    // Update a job
    public function update(Request $request, $id)
    {
        $emprego = Emprego::findOrFail($id);

        // Check if the logged-in user is the recruiter
        if (auth()->user()->id !== $emprego->user_id) {
            return redirect()->route('empregos.index')->with('error', 'Você não tem permissão para atualizar este emprego.');
        }

        $emprego->update($request->all());
        return redirect()->route('empregos.index')->with('message', 'Emprego atualizado com sucesso!');
    }


    // Delete a job
    public function destroy($id)
    {
        $emprego = Emprego::findOrFail($id);

        // Check if the logged-in user is the recruiter
        if (auth()->user()->id !== $emprego->user_id) {
            return redirect()->route('empregos.index')->with('error', 'Você não tem permissão para excluir este emprego.');
        }

        $emprego->delete();
        return redirect()->route('empregos.index')->with('message', 'Emprego excluído com sucesso!');
    }


    public function apply($id, Request $request)
    {
        $emprego = Emprego::findOrFail($id);

        // Check if the user already applied
        if ($emprego->applications()->where('user_id', auth()->id())->exists()) {
            return redirect()->route('empregos.index')->with('message', 'You have already applied for this job.');
        }

        // Add the application (with an optional cover letter)
        $emprego->applications()->create([
            'user_id' => auth()->id(),
            'cover_letter' => $request->input('cover_letter') // Optional field
        ]);

        return redirect()->route('empregos.index')->with('message', 'Application successful!');
    }

}

