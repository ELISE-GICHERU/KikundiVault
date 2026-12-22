<?php

namespace App\Http\Controllers;

use App\Models\Chama;
use App\Models\ChamaMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChamaController extends Controller
{
    public function index()
    {
        $chamas = Chama::whereHas('members', function ($query) {
            $query->where('user_id', Auth::id());
        })->withCount('members')->latest()->get();

        return view(, compact('chamas'));

        }

        public function create()
        {
            return view('chamas.create');

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' =>'required|string|max:255',
            'description' => 'nullable|string',
            'conribution_amount' => 'required|numeric|min:50',
            'frequency' => 'required|in:weekly,monthly',
        ]); 
        
        $chama = Chama::create([
            ...$validated,
            'created_by' => Auth::id(),

        ]);
        ChamaMember::create([
            'chama_id' => $chama->id,
            'user_id'  => Auth::id(),
            'role'     => 'chairperson',
            'payout_order' => 1,
            'status' => 'active',

        ]);

        return redirect()->route('chamas.show', $chama)
           ->with('success', 'Chama creted successfully!');

    }

    public function show(Chama $chama)
    {
        $chama->load(['members.user', 'contributions.user', 'loans.user']);

        return view('chamas.show', compact('chama'));
    }
}
