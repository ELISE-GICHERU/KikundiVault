<?php

namespace App\Http\Controllers;


use App\Models\Chama;
use App\Models\ChamaMember;
use App\Models\Contribution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChamaController extends Controller
{ 

    public function index()
    {
        $chamas = Chama::whereHas('members', function ($query) {
            $query->where('user_id', Auth::id());
        })->withCount('members')->latest()->get();

        return view('chamas.index', compact('chamas'));

    }

    public function create()
    {
        return view('chamas.create');

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contribution_amount' => 'required|number|min:50',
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
           ->with('success', 'Chama created successfully!');

    }

    public function show(Chama $chama)
    {
        $chama->load(['member.user', 'contributions.user', 'loan.user']);

        return view('chamas.show', compact('chama'));

    public function addMember(Request $request, Chama $chama)
    {
        $request->validate([
            'email' =>'required|email|exists:users,email',
            'role'  =>'required|in:treasurer, member',

        ]);

        $user = User::where('email', $request->email)->first();

        if ($chama->members()->where('user_id', $user->id)->exists()){
            return back()->withErrors(['email' => 'This user is already a member of this Chama.']);

        }

        $nextOrder = ($chama->members()->max('payout_order') ?? 0) + 1;

        ChamaMember::create([
            'chama_id' => $chama->id,
            'user_id'  => $User->id,
            'role' => $request->role,
            'payout_order' => $nextOrder,
            'status' => 'active',

        ]);

        return back()->with('success', "{$user->name} added to the Chama at payout position #{$nextOder}!");

    }

    public function storeContribution(Request $request, Chama $chama)
    {
        $validated= $request->validated([
            'amount' => 'required|numeric|min:50',
            'mpesa_code' => 'required|string|max:20',
        ]);

        Contribution::create([
            'chama_id' => $chama->id,
            'user_id'  => Auth::id(),
            'amount' => $validated['amount'],
            'mpesa_code' => strtoupper($validated['mpesa_code']),
            'status' => 'pending',
            'paid_at' => now(),

        ]);

        return back()->with('success', 'Mpesa contribution logged! Awaiting treasurer verification.');
    }

    public function verifyContribution(Contribution $contribution)
    {
        $contribution->update(['status' => 'verified']);

        return back()->with('success', 'Contribution verified and added to the Total Verified Pot!');

    }
  
}
