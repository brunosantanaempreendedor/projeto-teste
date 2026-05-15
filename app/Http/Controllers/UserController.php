<?php

namespace App\Http\Controllers;

use App\Services\UserService As Service;
use App\Services\UserImportService;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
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
            return view('app.user.index', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar as usuários.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        return view('app.user.create');
    }

    public function edit($uuid)
    {
        try {
            $data = $this->service->findById($uuid);
            if (!$data) {
                return redirect()->route('registration.user.index')->with('error', 'usuário não encontrada.');
            }
            return view('app.user.edit', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao buscar a usuário.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
    {
        try {
            $this->service->store($request->except('_token'));
            return redirect()->route('registration.user.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ]);
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao criar a usuário.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, $uuid)
    {
        try {
            if ($request->has('password') && !empty($request->input('password'))) {
                $request->merge(['password' => bcrypt($request->input('password'))]);
            } else {
                $request->request->remove('password');
            }
            $this->service->update($uuid, $request->except('_token', '_method'));
            return redirect()->route('registration.user.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ]);
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao atualizar a usuário.',
                'error' => $e->getMessage()
            ]);
        }
    }
    public function destroy($uuid)
    {
        try {
            $this->service->destroy($uuid);
            return redirect()->route('registration.user.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao excluir a usuário.',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function pdf($uuid)
    {
        try {
            $user = $this->service->findById($uuid);

            if (!$user) {
                return redirect()->route('registration.user.index')->with('error', 'Usuário não encontrado.');
            }

            $pdf = Pdf::loadView('app.user.pdf', [
                'users' => collect([$user]),
                'isGeneral' => false,
                'printedAt' => now(),
            ])->setPaper('a4', 'portrait');

            $name = Str::slug($user->name ?? 'usuario');
            return $pdf->download("ficha-usuario-{$name}.pdf");
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao gerar o PDF do usuário.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function pdfAll()
    {
        try {
            $users = $this->service->findAll();

            if (!is_iterable($users) || (is_countable($users) && count($users) === 0)) {
                return redirect()->route('registration.user.index')->with('error', 'Não há usuários para gerar o PDF.');
            }

            $pdf = Pdf::loadView('app.user.pdf', [
                'users' => $users,
                'isGeneral' => true,
                'printedAt' => now(),
            ])->setPaper('a4', 'portrait');

            return $pdf->download('ficha-geral-usuarios-' . now()->format('Ymd_His') . '.pdf');
        } catch (\Exception $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao gerar o PDF geral.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function import(Request $request, UserImportService $importService)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,txt,xls,xlsx|max:20480',
        ]);

        try {
            $result = $importService->import($request->file('import_file'));

            if ($result['imported'] === 0) {
                $message = 'Nenhum usuário foi importado.';
                if (!empty($result['errors'])) {
                    $message .= ' Erros: ' . implode(' | ', array_slice($result['errors'], 0, 3));
                }

                return redirect()
                    ->route('registration.user.index')
                    ->with('warning', $message);
            }

            $message = "Importação concluída. Total lidas: {$result['total_rows']}, " .
                "importadas: {$result['imported']}, criadas: {$result['created']}, " .
                "atualizadas: {$result['updated']}, ignoradas: {$result['skipped']}.";

            if (!empty($result['errors'])) {
                $message .= ' Avisos: ' . implode(' | ', array_slice($result['errors'], 0, 3));
            }

            return redirect()
                ->route('registration.user.index')
                ->with('success', $message);
        } catch (\Throwable $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao importar usuários.',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function downloadImportTemplate(Request $request, UserImportService $importService)
    {
        $format = $request->query('format', 'csv');
        return $importService->downloadTemplate($format);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'user_uuids' => ['required', 'array', 'min:1'],
            'user_uuids.*' => ['required', 'string', 'exists:users,uuid'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        try {
            $updated = User::query()
                ->whereIn('uuid', $validated['user_uuids'])
                ->update(['status' => $validated['status']]);

            return redirect()
                ->route('registration.user.index')
                ->with('success', "{$updated} usuário(s) atualizado(s) com sucesso.");
        } catch (\Throwable $e) {
            return redirect()->route('registration.user.index')->with('error', [
                'message' => 'Ocorreu um erro ao atualizar o status dos usuários.',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
