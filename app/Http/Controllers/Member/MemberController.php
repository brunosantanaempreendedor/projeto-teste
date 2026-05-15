<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function home()
    {
        $user = Auth::user();

        $yearsAsMember = $this->yearsSince($user->registration_date);
        $yearsInProfession = $this->yearsSince($user->post_date);

        $cnvDate = !empty($user->cnv_date) ? Carbon::parse($user->cnv_date) : null;
        $cnvStatus = null;

        if ($cnvDate) {
            $today = Carbon::today();
            $diff = $today->diffInDays($cnvDate, false);

            if ($diff < 0) {
                $cnvStatus = 'Vencida há ' . abs($diff) . ' dia(s)';
            } elseif ($diff === 0) {
                $cnvStatus = 'Vence hoje';
            } else {
                $cnvStatus = 'Vence em ' . $diff . ' dia(s)';
            }
        }

        $requestedUsers = User::query()
            ->where('permission', 1)
            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado'])
            ->orderBy('name')
            ->get(['uuid', 'name']);

        return view('app.member.home', compact(
            'user',
            'yearsAsMember',
            'yearsInProfession',
            'cnvDate',
            'cnvStatus',
            'requestedUsers'
        ));
    }

    public function social()
    {
        $posts = Post::with('user')->orderByDesc('created_at')->get();

        return view('app.member.social', compact('posts'));
    }

    public function notices()
    {
        $notifications = Notification::with('user')->orderByDesc('created_at')->get();

        return view('app.member.notices', compact('notifications'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('app.member.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'document' => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date'],
            'registration_date' => ['nullable', 'date'],
            'post_date' => ['nullable', 'date'],
            'cnv_date' => ['nullable', 'date'],
            'course_completion_date' => ['nullable', 'date'],
            'last_recycling_date' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('member.profile')->with('success', 'Perfil atualizado com sucesso!');
    }

    private function yearsSince($date): int
    {
        if (empty($date)) {
            return 0;
        }

        return Carbon::parse($date)->diffInYears(Carbon::today());
    }
}
