<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AppointmentService as Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    protected $service;
    private const TALK_TO_OPTIONS = ['Presidente', 'Diretoria', 'Advogado', 'Homologação', 'Secretária'];

    public function __construct(Service $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only(['user_profissional_id', 'user_requested_id', 'user_request_id', 'date_from', 'date_to']);
            $data = $this->service->findAll($filters);

            $users = User::orderBy('name')->get(['uuid', 'name', 'permission']);

            return view('app.appointment.index', compact('data', 'users', 'filters'));
        } catch (\Exception $e) {
            return redirect()->route('appointment.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar os agendamentos.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function create()
    {
        $professionals = $this->activeUsersByPermission(2)->get(['uuid', 'name']);
        $requestedUsers = $this->activeUsersByPermission(1)->get(['uuid', 'name']);

        return view('app.appointment.create', compact('professionals', 'requestedUsers'));
    }

    public function store(Request $request)
    {
        $isMember = (int) (Auth::user()->permission ?? 0) === 2;

        if ($isMember) {
            $request->validate([
                'user_requested_id' => [
                    'required',
                    Rule::exists('users', 'uuid')->where(function ($query) {
                        $query->where('permission', 1)
                            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado']);
                    }),
                ],
                'reason' => ['nullable', Rule::in(self::TALK_TO_OPTIONS)],
                'date' => 'required|date',
                'time' => [
                    'required',
                    'date_format:H:i',
                    Rule::unique('appointments', 'time')->where(function ($query) use ($request) {
                        return $query
                            ->where('user_profissional_id', Auth::user()->uuid)
                            ->whereDate('date', $request->input('date'));
                    }),
                ],
            ], [
                'time.unique' => 'Já existe um agendamento para este profissional na mesma data e hora.',
            ]);
        } else {
            $request->validate([
                'user_profissional_id' => [
                    'required',
                    Rule::exists('users', 'uuid')->where(function ($query) {
                        $query->where('permission', 2)
                            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado']);
                    }),
                ],
                'user_requested_id' => [
                    'required',
                    Rule::exists('users', 'uuid')->where(function ($query) {
                        $query->where('permission', 1)
                            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado']);
                    }),
                ],
                'reason' => ['nullable', Rule::in(self::TALK_TO_OPTIONS)],
                'date' => 'required|date',
                'time' => [
                    'required',
                    'date_format:H:i',
                    Rule::unique('appointments', 'time')->where(function ($query) use ($request) {
                        return $query
                            ->where('user_profissional_id', $request->input('user_profissional_id'))
                            ->whereDate('date', $request->input('date'));
                    }),
                ],
            ], [
                'time.unique' => 'Já existe um agendamento para este profissional na mesma data e hora.',
            ]);
        }

        try {
            $payload = $request->only(['user_requested_id', 'reason', 'date', 'time']);
            $payload['user_profissional_id'] = $isMember ? Auth::user()->uuid : $request->input('user_profissional_id');
            $payload['user_request_id'] = Auth::user()->uuid;

            $this->service->store($payload);

            $redirectRoute = (int) (Auth::user()->permission ?? 0) === 2 ? 'member.home' : 'appointment.index';
            return redirect()->route($redirectRoute)->with('success', 'Agendamento cadastrado com sucesso!');
        } catch (\Exception $e) {
            $redirectRoute = (int) (Auth::user()->permission ?? 0) === 2 ? 'member.home' : 'appointment.index';
            return redirect()->route($redirectRoute)->with('error', [
                'message' => 'Ocorreu um erro ao criar o agendamento.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function edit($uuid)
    {
        try {
            $data = $this->service->findById($uuid);

            if (!$data) {
                return redirect()->route('appointment.index')->with('error', 'Agendamento não encontrado.');
            }

            $professionals = $this->activeUsersByPermission(2)->get(['uuid', 'name']);
            $requestedUsers = $this->activeUsersByPermission(1)->get(['uuid', 'name']);

            return view('app.appointment.edit', compact('data', 'professionals', 'requestedUsers'));
        } catch (\Exception $e) {
            return redirect()->route('appointment.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar o agendamento.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function update(Request $request, $uuid)
    {
        $request->validate([
            'user_profissional_id' => [
                'required',
                Rule::exists('users', 'uuid')->where(function ($query) {
                    $query->where('permission', 2)
                        ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado']);
                }),
            ],
            'user_requested_id' => [
                'required',
                Rule::exists('users', 'uuid')->where(function ($query) {
                    $query->where('permission', 1)
                        ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado']);
                }),
            ],
            'reason' => ['nullable', Rule::in(self::TALK_TO_OPTIONS)],
            'date' => 'required|date',
            'time' => [
                'required',
                'date_format:H:i',
                Rule::unique('appointments', 'time')
                    ->ignore($uuid, 'uuid')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('user_profissional_id', $request->input('user_profissional_id'))
                            ->whereDate('date', $request->input('date'));
                    }),
            ],
        ], [
            'time.unique' => 'Já existe um agendamento para este profissional na mesma data e hora.',
        ]);

        try {
            $payload = $request->only(['user_profissional_id', 'user_requested_id', 'reason', 'date', 'time']);

            $this->service->update($uuid, $payload);
            return redirect()->route('appointment.index')->with('success', 'Agendamento atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('appointment.index')->with('error', [
                'message' => 'Ocorreu um erro ao atualizar o agendamento.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function destroy($uuid)
    {
        try {
            $this->service->destroy($uuid);
            return redirect()->route('appointment.index')->with('success', 'Agendamento excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('appointment.index')->with('error', [
                'message' => 'Ocorreu um erro ao excluir o agendamento.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function activeUsersByPermission(int $permission)
    {
        return User::query()
            ->where('permission', $permission)
            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), ['active', 'filiado'])
            ->orderBy('name');
    }
}
