<?php

namespace App\Http\Controllers;


use App\Models\Chama;
use App\Models\ChamaMember;
use App\Models\Contribution;
use App\Models\Loan;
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
            'contribution_amount' => 'required|numeric|min:50',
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
        $chama->load(['members.user', 'contributions.user', 'loans.user']);
        $currentMember = $chama->members->firstWhere('user_id', Auth::id());

        return view('chamas.show', compact('chama','currentMember'));

    }

    private function authorizeOfficial(Chama $chama, array $roles = ['chairperson', 'treasurer'])
    {
        $isOfficial = $chama->members()
             ->where('user_id', Auth::id())
             ->whereIn('role', $roles)
             ->exists();

             if (! $isOfficial) {
                abort(403, 'Unauthoried: Only Chama officials ca perform this action.');
             }
    }

    public function addMember(Request $request, Chama $chama)
    {
        $this->authorizeOfficial($chama, ['chairperson']);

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
        $validated= $request->validate([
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
        $this->authorizeOfficial($contribution->chama, ['chairperson', 'treasurer']);

        $contribution->update(['status' => 'verified']);

        return back()->with('success', 'Contribution verified and added to the Total Verified Pot!');

    }

    public function storeLoan(Request $request, Chama $chama)
    {
        $validated = $request->validate([
            'principal_amount' => 'required|numeric|min:100',
            'due_date' => 'required|date|after:today',

        ]);

        $verifiedPot = $chama->contributions()->where('status', 'verified')->sum('amount');

        if ($validated['principal_amount'] > $verifiedPot) {
            return back()->withErrors([
                'principal_amount' => 'Loan amount cannot exceed the Total Verified Pot (KES ' . number_format($verifiedPot, 2) . ').'

            ]);

        }

        $interestRate = 10.00;
        $totalRepayable = $validated['principal_amount'] * (1 +($interestRate / 100));

        Loan::create([
            'chama_id' => $chama->id,
            'user_id'  => Auth::id(),
            'principal_amount' =>$validated[ 'principal_amount'],
            'interest_rate' => $interestRate,
            'total_repayable' => $totalRepayable,
            'due_date' => $validated['due_date'],
            'status' => 'pending',

        ]);

        return back()->with('success', 'Loan request submitted!');

    }

    public function approveLoan(loan $loan)
    { 
        $this->authorizeOfficial($loan->chama, ['chairperson']);

        $loan->update(['status' => 'approved']);

        return back()->with('success', 'Loan approved for disbursement!');
    }

    public function repayLoan(Loan $loan)
    {
        $this->authorizeOfficial($loan->chama, ['chairperson', 'treasurer']);

        $loan->update(['status' => 'repaid']);

        return back()->with('success', 'loan marked as fully repaid!');
    }

}
