@extends('layouts.app')
@section('title', 'Usuários')

@section('content')
    @php
        $permMap = [
            1 => ['label' => 'Administrador', 'class' => 'label-danger'],
            2 => ['label' => 'Usuário', 'class' => 'label-primary'],
        ];

        $selectedPerm = (int) request()->query('permission', 0);
        $q = request()->query('q', '');
    @endphp

    <section class="content-header">
        <h1>
            Usuários <small>Cadastro e listagem</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Início</a></li>
            <li class="active">Usuários</li>
        </ol>
    </section>

    <section class="content">
        {{-- Importação de planilha --}}
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Importar usuários (CSV / XLS / XLSX)</h3>
            </div>

            <div class="box-body">
                <form method="POST" action="{{ route('registration.user.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label for="import_file">Arquivo da planilha</label>
                            <input type="file" name="import_file" id="import_file" class="form-control"
                                accept=".csv,.xls,.xlsx" required>
                            <p class="help-block" style="margin-bottom:0;">
                                Use o modelo para garantir os cabeçalhos corretos (compatível com seu <code>users.csv</code>).
                            </p>
                        </div>

                        <div class="col-md-6" style="padding-top:25px;">
                            <button type="submit" class="btn btn-warning">
                                <i class="fa fa-upload"></i> Importar Planilha
                            </button>

                            <a href="{{ route('registration.user.import.template', ['format' => 'csv']) }}"
                                class="btn btn-default">
                                <i class="fa fa-download"></i> Baixar Modelo CSV
                            </a>

                            <a href="{{ route('registration.user.import.template', ['format' => 'xlsx']) }}"
                                class="btn btn-default">
                                <i class="fa fa-file-excel-o"></i> Baixar Modelo XLSX
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Filtros --}}
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Filtros</h3>
            </div>

            <div class="box-body">
                <form method="GET" action="{{ route('registration.user.index') }}">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Busca:</label>
                            <input type="text" name="q" class="form-control" value="{{ $q }}"
                                placeholder="Nome, e-mail ou documento">
                        </div>

                        <div class="col-md-3">
                            <label>Permissão:</label>
                            <select name="permission" class="form-control">
                                <option value="">Todas</option>
                                @foreach ($permMap as $code => $meta)
                                    <option value="{{ $code }}" {{ $selectedPerm === $code ? 'selected' : '' }}>
                                        {{ $meta['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12" style="margin-top:15px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-filter"></i> Filtrar
                            </button>

                            <a href="{{ route('registration.user.index') }}" class="btn btn-default">
                                <i class="fa fa-eraser"></i> Limpar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabela de usuários --}}
        <div class="box box-info">
            <div class="box-header with-border">

                <h3 class="box-title">Lista de Usuários</h3>

                <div class="box-tools pull-right">
                    <a href="{{ route('registration.user.pdf.all') }}" class="btn btn-default btn-sm" target="_blank">
                        <i class="fa fa-file-pdf-o"></i> Gerar Ficha Geral
                    </a>

                    <a href="{{ route('registration.user.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Novo Usuário
                    </a>
                </div>

            </div>

            <div class="box-body table-responsive">
                <form id="bulk-status-form" method="POST" action="{{ route('registration.user.bulk-status') }}">
                    @csrf
                    <input type="hidden" name="status" id="bulk-status-input">
                </form>

                <div style="margin-bottom: 10px;">
                    <button type="button" class="btn btn-success btn-sm" id="btn-bulk-active">
                        <i class="fa fa-check"></i> Ativar selecionados
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" id="btn-bulk-inactive">
                        <i class="fa fa-ban"></i> Desativar selecionados
                    </button>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">
                                <input type="checkbox" id="check-all-users">
                            </th>
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Documento</th>
                            <th>Permissão</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Cidade/UF</th>
                            <th>Conta</th>
                            <th>Status</th>
                            <th>Criado em</th>
                            <th style="width:150px">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $person)
                            @php
                                $perm = $permMap[(int) ($person->permission ?? 0)] ?? null;
                                $uuidOrId = $person->uuid ?? ($person->id ?? null);
                            @endphp

                            <tr>
                                <td class="text-center">
                                    @if ($uuidOrId)
                                        <input type="checkbox" class="user-checkbox" form="bulk-status-form"
                                            name="user_uuids[]" value="{{ $uuidOrId }}">
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($person->path))
                                        <img src="{{ asset($person->path) }}" alt="Imagem"
                                            style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>{{ $person->name ?? '—' }}</td>

                                <td>{{ $person->document ?? '—' }}</td>

                                <td>
                                    @if ($perm)
                                        <span class="label {{ $perm['class'] }}">{{ $perm['label'] }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>{{ $person->email ?? '—' }}</td>

                                <td>{{ $person->phone ?? '—' }}</td>

                                <td>
                                    {{ $person->city ?? '—' }}{{ !empty($person->state) ? '/' . $person->state : '' }}
                                </td>

                                <td>{{ $person->account->name ?? '—' }}</td>

                                <td>
                                    @if (!empty($person->status))
                                        @php
                                            $statusLabelClass = 'label-default';
                                            if (in_array(strtolower((string) $person->status), ['active', 'filiado'], true)) {
                                                $statusLabelClass = 'label-success';
                                            } elseif (strtolower((string) $person->status) === 'inactive') {
                                                $statusLabelClass = 'label-danger';
                                            } elseif (strtolower((string) $person->status) === 'pending') {
                                                $statusLabelClass = 'label-warning';
                                            }
                                        @endphp
                                        <span class="label {{ $statusLabelClass }}">{{ $person->status }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    {{ !empty($person->created_at) ? formatDateTimeToView($person->created_at) : '—' }}
                                </td>

                                <td>
                                    <a href="{{ route('registration.user.pdf', $uuidOrId) }}"
                                        class="btn btn-xs btn-default" title="Baixar PDF" target="_blank">
                                        <i class="fa fa-file-pdf-o"></i>
                                    </a>

                                    <a href="{{ route('registration.user.edit', $uuidOrId) }}"
                                        class="btn btn-xs btn-primary" title="Editar">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('registration.user.delete', $uuidOrId) }}" method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-xs btn-danger" title="Excluir">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center">Nenhum usuário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if (method_exists($data, 'links'))
                    <div class="text-center">
                        {{ $data->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        (function () {
            const form = document.getElementById('bulk-status-form');
            const statusInput = document.getElementById('bulk-status-input');
            const checkAll = document.getElementById('check-all-users');
            const checkboxes = Array.from(document.querySelectorAll('.user-checkbox'));
            const btnActive = document.getElementById('btn-bulk-active');
            const btnInactive = document.getElementById('btn-bulk-inactive');

            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    checkboxes.forEach(function (checkbox) {
                        checkbox.checked = checkAll.checked;
                    });
                });
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    if (!checkAll) return;
                    checkAll.checked = checkboxes.length > 0 && checkboxes.every(function (item) {
                        return item.checked;
                    });
                });
            });

            function submitBulkStatus(statusValue) {
                const selected = checkboxes.filter(function (item) { return item.checked; });
                if (selected.length === 0) {
                    alert('Selecione pelo menos um usuário.');
                    return;
                }

                statusInput.value = statusValue;
                form.submit();
            }

            if (btnActive) {
                btnActive.addEventListener('click', function () {
                    submitBulkStatus('active');
                });
            }

            if (btnInactive) {
                btnInactive.addEventListener('click', function () {
                    submitBulkStatus('inactive');
                });
            }
        })();
    </script>
@endsection
