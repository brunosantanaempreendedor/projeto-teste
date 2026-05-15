@extends('layouts.app')
@section('title', 'Dashboard de Usuários')

@push('styles')
    <style>
        .small-box {
            border-radius: 10px;
        }

        .box {
            border-radius: 10px;
        }

        .box-header {
            border-bottom: 1px solid #f4f4f4;
        }

        .table>thead>tr>th {
            background: #f9fafb;
        }

        .dashboard-users .chart-legend {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .dashboard-users .chart-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #6b7280;
        }

        .dashboard-users .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            display: inline-block;
        }

        .dashboard-users .resume-item {
            padding: 12px 14px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            margin-bottom: 12px;
            background: #fff;
        }

        .dashboard-users .resume-item .title {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .dashboard-users .resume-item .value {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }

        .dashboard-users .mini-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .dashboard-users .mini-badge.success {
            background: #d1fae5;
            color: #065f46;
        }

        .dashboard-users .mini-badge.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .dashboard-users .mini-badge.info {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .dashboard-users .mini-badge.danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .dashboard-users .user-avatar-mini {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #eaf2ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 10px;
        }

        .dashboard-users .month-growth {
            font-size: 12px;
            color: #16a34a;
            font-weight: 600;
        }

        .dashboard-users .chart-box {
            position: relative;
            width: 100%;
            height: 240px;
        }

        .dashboard-users .chart-box-sm {
            position: relative;
            width: 100%;
            height: 260px;
        }
    </style>
@endpush

@section('content')
    @php
        function initialsName($name)
        {
            $name = trim((string) $name);
            if ($name === '') {
                return '--';
            }

            $parts = preg_split('/\s+/', $name);
            $first = mb_substr($parts[0] ?? '', 0, 1);
            $second = mb_substr($parts[1] ?? ($parts[0] ?? ''), 0, 1);

            return mb_strtoupper($first . $second);
        }

        function permissionLabel($permission)
        {
            return (string) $permission === '1' ? 'Administrador' : 'Usuário';
        }

        function statusLabelClass($status)
        {
            if ($status === 'active') {
                return ['Ativo', 'success'];
            }

            if ($status === 'pending') {
                return ['Pendente', 'warning'];
            }

            if ($status === 'inactive') {
                return ['Inativo', 'danger'];
            }

            return ['—', 'info'];
        }
    @endphp

    <section class="content-header">
        <h1>
            Dashboard de Usuários
            <small>Visão geral dos registros e crescimento mensal</small>
        </h1>

        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard de Usuários</li>
        </ol>
    </section>

    <section class="content dashboard-users">
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="small-box bg-aqua">
                    <div class="inner">
                        <p>Total de Usuários</p>
                        <h3>{{ $totalUsers }}</h3>
                    </div>
                    <div class="icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <a href="javascript:void(0)" class="small-box-footer">
                        Ver detalhes <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="small-box bg-green">
                    <div class="inner">
                        <p>Usuários Ativos</p>
                        <h3>{{ $activeUsers }}</h3>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-circle"></i>
                    </div>
                    <a href="javascript:void(0)" class="small-box-footer">
                        Ver detalhes <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <p>Novos no Mês</p>
                        <h3>{{ $newUsersMonth }}</h3>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-plus"></i>
                    </div>
                    <a href="javascript:void(0)" class="small-box-footer">
                        Ver detalhes <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="small-box bg-red">
                    <div class="inner">
                        <p>Inativos</p>
                        <h3>{{ $inactiveUsers }}</h3>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-times"></i>
                    </div>
                    <a href="javascript:void(0)" class="small-box-footer">
                        Ver detalhes <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Cadastro mensal de usuários</h3>
                        <div class="box-tools pull-right">
                            <span class="label label-success">{{ $currentYear }}</span>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="chart-box">
                            <canvas id="usersMonthlyChart"></canvas>
                        </div>

                        <div class="chart-legend">
                            <span><i class="dot" style="background:#3c8dbc"></i> Usuários cadastrados</span>
                            <span><i class="dot" style="background:#00a65a"></i> Usuários ativos</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="resume-item">
                    <div class="title">Crescimento no mês</div>
                    <div class="value">
                        {{ $growthPercent >= 0 ? '+' . number_format($growthPercent, 1, ',', '.') : number_format($growthPercent, 1, ',', '.') }}%
                    </div>
                    <div class="month-growth">Comparado ao mês anterior</div>
                </div>

                <div class="resume-item">
                    <div class="title">Administradores</div>
                    <div class="value">{{ $admins }}</div>
                </div>

                <div class="resume-item">
                    <div class="title">Usuários padrão</div>
                    <div class="value">{{ $defaultUsers }}</div>
                </div>

                <div class="resume-item">
                    <div class="title">Taxa de ativação</div>
                    <div class="value">{{ number_format($activationRate, 1, ',', '.') }}%</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Distribuição por status</h3>
                    </div>
                    <div class="box-body">
                        <div class="chart-box-sm">
                            <canvas id="usersStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Últimos usuários cadastrados</h3>
                    </div>

                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Usuário</th>
                                    <th>E-mail</th>
                                    <th>Permissão</th>
                                    <th>Status</th>
                                    <th>Data cadastro</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestUsers as $user)
                                    @php
                                        [$statusText, $statusClass] = statusLabelClass($user->status ?? null);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div style="display:flex; align-items:center;">
                                                <span class="user-avatar-mini">{{ initialsName($user->name ?? '') }}</span>
                                                {{ $user->name ?? '—' }}
                                            </div>
                                        </td>
                                        <td>{{ $user->email ?? '—' }}</td>
                                        <td>
                                            <span class="mini-badge info">
                                                {{ permissionLabel($user->permission ?? null) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="mini-badge {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ !empty($user->created_at) ? formatDateTimeToView($user->created_at) : '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Nenhum usuário encontrado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Resumo mensal de cadastros</h3>
                    </div>

                    <div class="box-body table-responsive no-padding">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Mês</th>
                                    <th>Usuários cadastrados</th>
                                    <th>Usuários ativos</th>
                                    <th>Administradores</th>
                                    <th>Inativos</th>
                                    <th>Variação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($month = 1; $month <= 12; $month++)
                                    <tr>
                                        <td>{{ $monthLabelsFull[$month] }}</td>
                                        <td>{{ $monthlyRegistered[$month] ?? 0 }}</td>
                                        <td>{{ $monthlyActive[$month] ?? 0 }}</td>
                                        <td>{{ $monthlyAdmins[$month] ?? 0 }}</td>
                                        <td>{{ $monthlyInactive[$month] ?? 0 }}</td>
                                        <td>
                                            @php
                                                $variation = $monthlyVariation[$month] ?? 0;
                                                $labelClass = $variation >= 0 ? 'success' : 'warning';
                                                $prefix = $variation > 0 ? '+' : '';
                                            @endphp
                                            <span class="label label-{{ $labelClass }}">
                                                {{ $prefix . $variation }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        (function() {
            var monthlyCtx = document.getElementById('usersMonthlyChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($monthLabels),
                        datasets: [{
                                label: 'Cadastrados',
                                data: @json(array_values($monthlyRegistered)),
                                backgroundColor: 'rgba(60, 141, 188, 0.75)',
                                borderColor: 'rgba(60, 141, 188, 1)',
                                borderWidth: 1,
                                barThickness: 22,
                                maxBarThickness: 28
                            },
                            {
                                label: 'Ativos',
                                type: 'line',
                                data: @json(array_values($monthlyActive)),
                                borderColor: 'rgba(0, 166, 90, 1)',
                                backgroundColor: 'rgba(0, 166, 90, 0.15)',
                                borderWidth: 3,
                                fill: false,
                                tension: 0.35,
                                pointRadius: 4,
                                pointHoverRadius: 5
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        layout: {
                            padding: {
                                top: 5,
                                bottom: 5
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            var statusCtx = document.getElementById('usersStatusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Ativos', 'Inativos', 'Pendentes'],
                        datasets: [{
                            data: [{{ $activeUsers }}, {{ $inactiveUsers }}, {{ $pendingUsers }}],
                            backgroundColor: [
                                '#00a65a',
                                '#dd4b39',
                                '#f39c12'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
                        cutout: '62%'
                    }
                });
            }
        })();
    </script>
@endpush
