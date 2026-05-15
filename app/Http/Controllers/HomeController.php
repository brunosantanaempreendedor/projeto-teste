<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->middleware('auth');
        $this->userService = $userService;
    }

    public function index()
    {
        $accountId = Auth::user()->account_id;

        $users = collect($this->userService->findAll([
            'account_id' => $accountId,
            // Inclui usuários sem conta vinculada (caso comum após importação em lote).
            'include_unassigned' => true,
        ]));

        $now = Carbon::now();
        $currentYear = (int) $now->year;
        $currentMonth = (int) $now->month;

        $totalUsers = $users->count();
        $statusOf = function ($status) {
            $value = Str::of((string) $status)->ascii()->lower()->trim()->toString();
            return match ($value) {
                'filiado', 'ativo' => 'active',
                'inativo' => 'inactive',
                'pendente' => 'pending',
                default => $value,
            };
        };

        $activeUsers = $users->filter(fn($user) => $statusOf($user->status ?? null) === 'active')->count();
        $inactiveUsers = $users->filter(fn($user) => $statusOf($user->status ?? null) === 'inactive')->count();
        $pendingUsers = $users->filter(fn($user) => $statusOf($user->status ?? null) === 'pending')->count();

        $newUsersMonth = $users->filter(function ($user) use ($currentYear, $currentMonth) {
            if (empty($user->created_at)) {
                return false;
            }

            $date = Carbon::parse($user->created_at);
            return $date->year === $currentYear && $date->month === $currentMonth;
        })->count();

        $admins = $users->where('permission', '1')->count();
        $defaultUsers = $users->where('permission', '!=', '1')->count();

        $activationRate = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0;

        $previousMonthDate = Carbon::now()->subMonth();
        $previousMonthUsers = $users->filter(function ($user) use ($previousMonthDate) {
            if (empty($user->created_at)) {
                return false;
            }

            $date = Carbon::parse($user->created_at);
            return $date->year === $previousMonthDate->year && $date->month === $previousMonthDate->month;
        })->count();

        $growthPercent = 0;
        if ($previousMonthUsers > 0) {
            $growthPercent = round((($newUsersMonth - $previousMonthUsers) / $previousMonthUsers) * 100, 1);
        } elseif ($newUsersMonth > 0) {
            $growthPercent = 100;
        }

        $monthLabels = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $monthLabelsFull = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ];

        $monthlyRegistered = [];
        $monthlyActive = [];
        $monthlyAdmins = [];
        $monthlyInactive = [];
        $monthlyVariation = [];

        for ($month = 1; $month <= 12; $month++) {
            $usersInMonth = $users->filter(function ($user) use ($currentYear, $month) {
                if (empty($user->created_at)) {
                    return false;
                }

                $date = Carbon::parse($user->created_at);
                return $date->year === $currentYear && $date->month === $month;
            });

            $registeredCount = $usersInMonth->count();
            $activeCount = $usersInMonth->filter(fn($user) => $statusOf($user->status ?? null) === 'active')->count();
            $adminCount = $usersInMonth->where('permission', '1')->count();
            $inactiveCount = $usersInMonth->filter(fn($user) => $statusOf($user->status ?? null) === 'inactive')->count();

            $monthlyRegistered[$month] = $registeredCount;
            $monthlyActive[$month] = $activeCount;
            $monthlyAdmins[$month] = $adminCount;
            $monthlyInactive[$month] = $inactiveCount;

            $prevRegistered = $month > 1 ? $monthlyRegistered[$month - 1] : 0;

            if ($month === 1) {
                $monthlyVariation[$month] = 0;
            } else {
                if ($prevRegistered > 0) {
                    $monthlyVariation[$month] = round((($registeredCount - $prevRegistered) / $prevRegistered) * 100);
                } elseif ($registeredCount > 0) {
                    $monthlyVariation[$month] = 100;
                } else {
                    $monthlyVariation[$month] = 0;
                }
            }
        }

        $latestUsers = $users->sortByDesc('created_at')->take(5);

        return view('app.dashboard.index', compact(
            'users',
            'currentYear',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'pendingUsers',
            'newUsersMonth',
            'admins',
            'defaultUsers',
            'activationRate',
            'growthPercent',
            'monthLabels',
            'monthLabelsFull',
            'monthlyRegistered',
            'monthlyActive',
            'monthlyAdmins',
            'monthlyInactive',
            'monthlyVariation',
            'latestUsers'
        ));
    }
}
