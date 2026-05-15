<?php

namespace App\Http\Controllers;

use App\Services\NotificationService As Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected $service;

    public function __construct(Service $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {
            $data = $this->service->findAll();
            return view('app.notification.index', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar as registros.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        return view('app.notification.create');
    }
    public function edit($uuid)
    {
        try {
            $data = $this->service->findById($uuid);
            if (!$data) {
                return redirect()->route('notification.index')->with('error', 'registro não encontrado.');
            }
            return view('app.notification.edit', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar a registro.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
    {
        try {
            $request['account_id'] = Auth::user()->account_id;
            $request['user_id'] = Auth::user()->uuid;
            $this->service->store($request->except('_token'));
            return redirect()->route('notification.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ]);
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Ocorreu um erro ao criar a registro.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, $uuid)
    {
        try {
            $this->service->update($uuid, $request->except('_token', '_method'));
            return redirect()->route('notification.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ]);
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Ocorreu um erro ao atualizar a registro.',
                'error' => $e->getMessage()
            ]);
        }
    }
    public function destroy($uuid)
    {
        try {
            $this->service->destroy($uuid);
            return redirect()->route('notification.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('notification.index')->with('error', [
                'message' => 'Ocorreu um erro ao excluir a registro.',
                'error' => $e->getMessage()
            ]);
        }
    }
}
