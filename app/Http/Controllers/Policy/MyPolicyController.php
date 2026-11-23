<?php

namespace App\Http\Controllers\Policy;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Policy\Concerns\PolicyDocuments;
use App\Models\Policy\Policy;
use App\Models\Policy\PolicyAcknowledgement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/** Employee side: read, accept and download own Policy & Advisory forms. */
class MyPolicyController extends Controller
{
    use PolicyDocuments;

    public function index()
    {
        $user     = Auth::user();
        $policies = Policy::published()->orderByDesc('published_at')->get();
        $acks     = $user->emp_id
            ? PolicyAcknowledgement::where('emp_id', $user->emp_id)->get()->keyBy('policy_id')
            : collect();

        // Archived policies the employee already accepted stay visible as history.
        $archived = $acks->isEmpty() ? collect() : Policy::where('status', 'Archived')
            ->whereIn('id', $acks->keys())->orderByDesc('published_at')->get();

        $policies = $policies->concat($archived);

        return view('policy.my.index', [
            'policies' => $policies,
            'acks'     => $acks,
            'total'    => $policies->where('status', 'Published')->count(),
            'accepted' => $policies->where('status', 'Published')->filter(fn ($p) => $acks->has($p->id))->count(),
        ]);
    }

    /** Landing page for the forced acknowledgement flow. */
    public function pending()
    {
        $user = Auth::user();
        $next = $user->emp_id ? Policy::pendingFor($user)->first() : null;

        if (! $next) {
            return redirect()->intended(route('home'));
        }

        return redirect()->route('policy.my.show', $next);
    }

    public function show(Policy $policy)
    {
        $user = Auth::user();
        $ack  = $user->emp_id
            ? PolicyAcknowledgement::where('policy_id', $policy->id)->where('emp_id', $user->emp_id)->first()
            : null;

        abort_unless($policy->status === 'Published' || $ack, 404);

        $pendingCount = $user->emp_id ? Policy::pendingFor($user)->count() : 0;
        $employee     = $user->emp_id ? $this->employeeDetails($user->emp_id) : null;

        return view('policy.my.show', compact('policy', 'ack', 'pendingCount', 'employee'));
    }

    public function accept(Request $request, Policy $policy)
    {
        $user = Auth::user();
        abort_unless($policy->status === 'Published', 404);

        if (! $user->emp_id) {
            return back()->with('error', 'Your login is not linked to an employee record. Please contact IT.');
        }

        $request->validate([
            'agree' => 'accepted',
        ], [
            'agree.accepted' => 'Please tick the box to confirm you have read and accept this ' . strtolower($policy->type) . '.',
        ]);

        PolicyAcknowledgement::firstOrCreate(
            ['policy_id' => $policy->id, 'emp_id' => $user->emp_id],
            [
                'user_id'         => $user->id,
                'method'          => 'Self',
                'acknowledged_at' => now(),
                'ip_address'      => $request->ip(),
                'user_agent'      => Str::limit((string) $request->userAgent(), 250, ''),
            ]
        );

        $next = Policy::pendingFor($user)->first();
        if ($next) {
            return redirect()->route('policy.my.show', $next)
                ->with('success', 'Thank you. Please review the next item.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Thank you for accepting "' . $policy->title . '".');
    }

    public function attachment(Policy $policy)
    {
        $this->authorizeView($policy);

        return $this->attachmentResponse($policy);
    }

    public function form(Policy $policy)
    {
        $this->authorizeView($policy);
        $user = Auth::user();

        return $this->formPdf($policy, $user->emp_id ? $this->employeeDetails($user->emp_id) : null);
    }

    private function authorizeView(Policy $policy): void
    {
        if ($policy->status === 'Published') {
            return;
        }

        $user = Auth::user();
        abort_unless($user->emp_id && PolicyAcknowledgement::where('policy_id', $policy->id)
            ->where('emp_id', $user->emp_id)->exists(), 404);
    }
}
