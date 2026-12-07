@extends('layouts.app')

@section('title', 'Smart Money Tracker - Dashboard')

@push('styles')
    <style>
        /* Barra de Pestañas */
        .sketch-tabs-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            background: #fdfbf7;
            padding: 10px 14px;
            border: 2.5px solid var(--ink-black);
            border-radius: 16px;
            box-shadow: 5px 5px 0px var(--ink-black);
        }
        .sketch-tab-btn {
            border: 2px solid var(--ink-black);
            border-radius: 12px;
            background: #ffffff;
            color: var(--ink-black);
            font-weight: bold;
            padding: 7px 15px;
            cursor: pointer;
            box-shadow: 3px 3px 0px var(--ink-black);
            transition: all 0.15s ease;
            font-size: 1rem;
        }
        .sketch-tab-btn:hover {
            background: #fff9c4;
            transform: translateY(-2px);
        }
        .sketch-tab-btn.active {
            background: #ffca28;
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0px var(--ink-black);
        }
        .sketch-tab-btn.admin-tab.active {
            background: #ff8a80;
            color: #1e2022;
        }

        .tab-panel-view {
            display: none;
            animation: fadeIn 0.35s ease both;
        }
        .tab-panel-view.active {
            display: block;
        }

        .live-dot {
            height: 11px;
            width: 11px;
            background-color: var(--neon-green);
            border: 1.5px solid var(--ink-black);
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            box-shadow: 0 0 8px var(--neon-green);
            animation: pulse-glow 1.5s infinite;
        }
        @keyframes pulse-glow {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 230, 118, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 8px rgba(0, 230, 118, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 230, 118, 0); }
        }

        .table-hover tbody tr {
            transition: transform 0.15s ease, background-color 0.15s ease;
        }
        .table-hover tbody tr:hover {
            background-color: #fffde7 !important;
            transform: scale(1.003);
        }

        .sketch-progress {
            height: 12px;
            border: 2px solid var(--ink-black);
            border-radius: 10px;
            background: #e9ecef;
            overflow: hidden;
        }
        .sketch-progress-bar {
            height: 100%;
            background: repeating-linear-gradient(45deg, #66bb6a, #66bb6a 10px, #43a047 10px, #43a047 20px);
            transition: width 1.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .swal2-popup.sketch-swal {
            border: 3px solid var(--ink-black) !important;
            border-radius: 18px !important;
            box-shadow: 8px 8px 0px var(--ink-black) !important;
            font-family: 'Patrick Hand', cursive !important;
            background: #fdfbf7 !important;
        }

        /* Ajustes de impresion PDF en una sola hoja sin pagina inicial en blanco */
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }
            html, body {
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print, .sketch-tabs-bar, .btn, form, .modal {
                display: none !important;
            }
            .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
            header {
                margin-bottom: 10px !important;
                padding-bottom: 6px !important;
            }
            header h1 {
                font-size: 1.5rem !important;
            }
            .tab-panel-view {
                display: none !important;
            }
            .tab-panel-view.active {
                display: block !important;
                animation: none !important;
            }
            .row {
                display: flex !important;
                flex-wrap: nowrap !important;
            }
            .sketch-card {
                box-shadow: none !important;
                border: 1.5px solid #000000 !important;
                transform: none !important;
                transform-style: flat !important;
                height: auto !important;
                padding: 10px !important;
                margin-bottom: 10px !important;
                page-break-inside: auto !important;
                break-inside: auto !important;
            }
            .h-100 {
                height: auto !important;
            }
            .table-responsive {
                overflow: visible !important;
            }
            table {
                width: 100% !important;
                font-size: 10.5px !important;
            }
            th, td {
                padding: 4px 6px !important;
            }
            tr {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            canvas {
                max-height: 220px !important;
            }
        }
    </style>
@endpush

@section('content')
    <svg width="0" height="0" class="d-none">
        <filter id="crayon-stroke">
            <feTurbulence type="fractalNoise" baseFrequency="0.04" numOctaves="3" result="noise" />
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.2" xChannelSelector="R" yChannelSelector="G" />
        </filter>
    </svg>

    <div class="container-fluid py-3 px-lg-4">
        <!-- BARRA SUPERIOR -->
        <header class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom border-dark" style="gap: 16px;">
            <div class="d-flex align-items-center">
                <span class="sketch-pill crayon-teal px-3 py-1" style="font-size: 1.05rem;">
                    <i class="bi bi-person-circle mr-1"></i> Hola, {{ Auth::user()->name }} ({{ Auth::user()->role }})
                </span>
            </div>

            <h1 class="sketch-title m-0 text-center" style="text-shadow: 2px 2px 0px rgba(0,0,0,0.12);">
                Smart Money Tracker
            </h1>

            <div class="no-print d-flex flex-wrap align-items-center" style="gap: 10px;">
                @can('manageAdmin', \App\Models\Trade::class)
                    <form action="{{ route('demo.reset') }}" method="POST" class="m-0 form-reset-demo">
                        @csrf
                        <button type="button" class="btn btn-sm btn-danger btn-sketch btn-confirm-reset">
                            <i class="bi bi-arrow-counterclockwise mr-1"></i> Restaurar Datos
                        </button>
                    </form>
                @endcan

                <!-- Botón Exportar Excel: solo visible en Pestaña 2 (Bitácora Trading) -->
                <a id="btn-export-excel" href="{{ route('trades.export') }}" class="btn btn-sm btn-success btn-sketch d-none">
                    <i class="bi bi-file-earmark-excel mr-1"></i> Exportar Excel
                </a>

                <button onclick="window.print()" class="btn btn-sm crayon-teal text-dark btn-sketch">
                    <i class="bi bi-printer mr-1"></i> Imprimir PDF
                </button>

                <!-- Botón Salir: limpia la pestaña guardada en localStorage -->
                <form action="{{ route('logout') }}" method="POST" class="m-0" onsubmit="localStorage.removeItem('smt_active_tab')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-dark btn-sketch">
                        <i class="bi bi-box-arrow-right mr-1"></i> Salir
                    </button>
                </form>
            </div>
        </header>

        <!-- Errores de validacion -->
        @if($errors->any())
            <div class="alert alert-danger border border-dark font-weight-bold no-print">
                <i class="bi bi-exclamation-triangle-fill mr-1"></i> Revisa los campos:
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- BARRA DE PESTAÑAS -->
        <nav class="sketch-tabs-bar mb-4 no-print">
            <button type="button" class="sketch-tab-btn active" onclick="switchTab('tab-resumen', this)">
                <i class="bi bi-speedometer2 mr-1"></i> 1. Resumen y KPIs
            </button>
            <button type="button" class="sketch-tab-btn" onclick="switchTab('tab-bitacora', this)">
                <i class="bi bi-journal-text mr-1"></i> 2. Bitácora Trading (<span id="tab-trades-count">{{ $trades->count() }}</span>)
            </button>
            <button type="button" class="sketch-tab-btn" onclick="switchTab('tab-api', this)">
                <i class="bi bi-globe2 mr-1"></i> 3. API Calendario Económico
            </button>
            <button type="button" class="sketch-tab-btn" onclick="switchTab('tab-graficas', this)">
                <i class="bi bi-graph-up-arrow mr-1"></i> 4. Gráficas y Setups
            </button>
            <button type="button" class="sketch-tab-btn" onclick="switchTab('tab-auditoria', this)">
                <i class="bi bi-shield-check mr-1"></i> 5. Riesgo y Auditoría
            </button>
            @can('manageAdmin', \App\Models\Trade::class)
                <button type="button" class="sketch-tab-btn admin-tab ml-md-auto" onclick="switchTab('tab-usuarios', this)">
                    <i class="bi bi-people-fill mr-1"></i> 6. Gestión de Traders ({{ $users->count() }})
                </button>
            @endcan
        </nav>

        <!-- PESTAÑA 1: RESUMEN GENERAL -->
        <div id="tab-resumen" class="tab-panel-view active">
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <div class="sketch-card h-100 p-3" data-tilt data-tilt-max="4" data-tilt-speed="400">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="sketch-title m-0"><i class="bi bi-wallet2 mr-1"></i> Total Equity</h4>
                            <span class="badge badge-dark border border-dark px-2 py-1">LIVE SQL</span>
                        </div>
                        <div style="font-size: 2.6rem; font-weight: bold;" class="my-1">
                            $<span id="counter-equity" data-target="{{ $totalEquity }}">0.00</span>
                        </div>
                        <div class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }} font-weight-bold mb-2" style="font-size: 1.2rem;">
                            Net Profit: {{ $netProfit >= 0 ? '+' : '-' }}$<span id="counter-profit" data-target="{{ abs($netProfit) }}">0.00</span>
                            | Win Rate: <span id="counter-winrate" data-target="{{ $winRate }}">0</span>%
                        </div>
                        <div class="sketch-progress">
                            <div class="sketch-progress-bar" style="width: {{ $winRate }}%;"></div>
                        </div>
                    </div>
                </div>

                <!-- TARJETA RISK MANAGEMENT (AJAX sin recargar) -->
                <div class="col-lg-4 mb-3">
                    <div class="sketch-card h-100 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="sketch-title m-0"><i class="bi bi-shield-lock mr-1"></i> Risk Management</h4>
                            <span class="sketch-pill crayon-green py-0 px-2" style="font-size: 0.8rem;">Firewall ON</span>
                        </div>
                        <div class="row text-center my-3">
                            <div class="col-6 border-right border-dark">
                                <small class="text-muted font-weight-bold">MAX LOSS LIMIT</small>
                                <div class="h3 text-danger font-weight-bold mb-0">
                                    <span id="display-loss-limit">{{ $risk->loss_limit }}</span> USD
                                </div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted font-weight-bold">PROFIT TARGET</small>
                                <div class="h3 text-success font-weight-bold mb-0">
                                    +<span id="display-profit-limit">{{ $risk->profit_limit }}</span>%
                                </div>
                            </div>
                        </div>

                        @can('manageAdmin', \App\Models\Trade::class)
                            <form id="form-update-risk" action="{{ route('risk.update') }}" method="POST" class="border-top border-dark pt-2 no-print">
                                @csrf
                                @method('PUT')
                                <small class="font-weight-bold text-primary d-block mb-1">
                                    <i class="bi bi-sliders mr-1"></i> Ajuste Rápido Admin:
                                </small>
                                <div class="form-row">
                                    <div class="col-5">
                                        <input type="number" step="0.01" name="loss_limit" value="{{ $risk->loss_limit }}" class="form-control form-control-sm border-dark font-weight-bold" required>
                                    </div>
                                    <div class="col-5">
                                        <input type="number" step="0.01" name="profit_limit" value="{{ $risk->profit_limit }}" class="form-control form-control-sm border-dark font-weight-bold" required>
                                    </div>
                                    <div class="col-2">
                                        <button type="submit" class="btn btn-sm btn-warning btn-sketch btn-block">OK</button>
                                    </div>
                                </div>
                            </form>
                        @endcan
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="sketch-card h-100 p-3" data-tilt data-tilt-max="4" data-tilt-speed="400">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="sketch-title m-0"><span class="live-dot"></span>Noticias API Forex</h4>
                            <button type="button" class="btn btn-sm btn-outline-dark py-0 font-weight-bold no-print" onclick="document.querySelectorAll('.sketch-tab-btn')[2].click()">
                                Ver Todo <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                        <ul class="list-unstyled mb-0 mt-2" style="max-height: 175px; overflow-y: auto;">
                            @foreach(collect($economicEvents)->take(4) as $ev)
                                <li class="border-bottom border-secondary py-1 d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge {{ $ev['impact'] === 'High' ? 'badge-danger' : 'badge-warning' }} border border-dark mr-1">
                                            {{ $ev['country'] }}
                                        </span>
                                        <strong style="font-size: 0.92rem;">{{ $ev['title'] }}</strong>
                                        <div class="small text-muted">{{ $ev['date'] }} | Prev: {{ $ev['previous'] }}</div>
                                    </div>
                                    <span class="badge badge-dark">Fcst: {{ $ev['forecast'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="sketch-card p-3 mt-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="sketch-title m-0"><i class="bi bi-clock-history mr-1"></i> Últimas Operaciones en Base de Datos</h4>
                    <button type="button" class="btn btn-sm btn-warning btn-sketch no-print" onclick="document.querySelectorAll('.sketch-tab-btn')[1].click()">
                        <i class="bi bi-plus-circle mr-1"></i> Registrar o Gestionar Trades
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-hover bg-white mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th><th>FECHA</th><th>PAR</th><th>SETUP</th><th>LOTE</th><th>RESULTADO</th>
                            </tr>
                        </thead>
                        <tbody class="font-weight-bold">
                            @foreach($trades->take(5) as $trade)
                                <tr>
                                    <td>#{{ $trade->id }}</td>
                                    <td>{{ $trade->trade_date }}</td>
                                    <td>{{ $trade->pair }}</td>
                                    <td><x-setup-badge :setup="$trade->setup" /></td>
                                    <td>{{ number_format($trade->lot, 2) }}</td>
                                    <td class="{{ $trade->result >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $trade->result >= 0 ? '+$' : '-$' }}{{ number_format(abs($trade->result), 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PESTAÑA 2: BITÁCORA COMPLETA DE TRADING -->
        <div id="tab-bitacora" class="tab-panel-view">
            <div class="sketch-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                    <h3 class="sketch-title m-0"><i class="bi bi-journal-bookmark-fill mr-1"></i> TRADING JOURNAL (BD MySQL)</h3>
                    
                    <form action="{{ route('trading.index') }}" method="GET" class="form-inline no-print">
                        <label class="small font-weight-bold mr-2">Filtrar Fechas:</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm border-dark mr-2" required>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm border-dark mr-2" required>
                        <button type="submit" class="btn btn-sm btn-dark btn-sketch mr-1">
                            <i class="bi bi-search mr-1"></i> Filtrar
                        </button>
                        @if(request('start_date'))
                            <a href="{{ route('trading.index') }}" class="btn btn-sm btn-outline-secondary btn-sketch">Limpiar</a>
                        @endif
                    </form>

                    <span class="sketch-pill crayon-green">Total Operaciones: <span id="badge-total-trades">{{ $trades->count() }}</span></span>
                </div>

                <!-- Formulario Nuevo Trade (AJAX sin recargar) -->
                <form id="form-store-trade" action="{{ route('trades.store') }}" method="POST" enctype="multipart/form-data" class="mb-3 p-3 bg-light border border-dark rounded no-print">
                    @csrf
                    <div class="form-row align-items-end">
                        <div class="col-md-2">
                            <label class="small font-weight-bold mb-1">Fecha</label>
                            <input type="date" name="trade_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm border-dark font-weight-bold" required>
                        </div>
                        <div class="col-md-2">
                            <label class="small font-weight-bold mb-1">Par / Activo</label>
                            <select name="pair" class="form-control form-control-sm border-dark font-weight-bold">
                                <option value="GBPJPY">GBPJPY</option>
                                <option value="EURUSD">EURUSD</option>
                                <option value="GBPUSD">GBPUSD</option>
                                <option value="CADCHF">CADCHF</option>
                                <option value="SPX500">SPX500</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small font-weight-bold mb-1">Setup</label>
                            <select name="setup" class="form-control form-control-sm border-dark font-weight-bold">
                                <option value="SMC">SMC (Smart Money)</option>
                                <option value="CRT">CRT (Candle Range)</option>
                                <option value="FVG">FVG (Fair Value Gap)</option>
                                <option value="BRK">BRK (Breaker Block)</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="small font-weight-bold mb-1">Lote</label>
                            <input type="number" step="0.01" name="lot" value="1.00" class="form-control form-control-sm border-dark font-weight-bold" required>
                        </div>
                        <div class="col-md-2">
                            <label class="small font-weight-bold mb-1">Resultado ($)</label>
                            <input type="number" step="0.01" name="result" placeholder="150.50 o -45" class="form-control form-control-sm border-dark font-weight-bold" required>
                        </div>
                        <div class="col-md-3">
                            <label class="small font-weight-bold mb-1">Captura del Trade (Opcional)</label>
                            <input type="file" name="image" accept="image/*" class="form-control-file form-control-sm">
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-sm btn-success btn-sketch">
                                <i class="bi bi-plus-lg mr-1"></i> Guardar Trade en MySQL
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover bg-white mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th><th>FECHA</th><th>PAR</th><th>SETUP</th><th>LOTE</th><th>RESULTADO</th><th class="text-center">CAPTURA</th>
                                <th class="text-center no-print" width="185">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody id="trades-table-body" class="font-weight-bold">
                            @foreach($trades as $trade)
                                <tr id="trade-row-{{ $trade->id }}">
                                    <td>#{{ $trade->id }}</td>
                                    <td>{{ $trade->trade_date }}</td>
                                    <td>{{ $trade->pair }}</td>
                                    <td><x-setup-badge :setup="$trade->setup" /></td>
                                    <td>{{ number_format($trade->lot, 2) }}</td>
                                    <td class="{{ $trade->result >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 1.08rem;">
                                        {{ $trade->result >= 0 ? '+$' : '-$' }}{{ number_format(abs($trade->result), 2) }}
                                    </td>
                                    <td class="text-center">
                                        @if($trade->image_path)
                                            <a href="{{ asset('storage/' . $trade->image_path) }}" target="_blank" title="Ver captura completa">
                                                <img src="{{ asset('storage/' . $trade->image_path) }}" alt="Trade" style="height: 40px; border-radius: 6px; border: 1.5px solid #1e2022;">
                                            </a>
                                        @else
                                            <span class="text-muted small">--</span>
                                        @endif
                                    </td>

                                    <td class="text-center no-print">
                                        <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                            @can('update', $trade)
                                                <button type="button"
                                                    class="btn btn-sm btn-warning btn-sketch btn-edit-trade"
                                                    data-url="{{ route('trades.update', $trade->id) }}"
                                                    data-id="{{ $trade->id }}"
                                                    data-date="{{ $trade->trade_date }}"
                                                    data-pair="{{ $trade->pair }}"
                                                    data-setup="{{ $trade->setup }}"
                                                    data-lot="{{ $trade->lot }}"
                                                    data-result="{{ $trade->result }}">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </button>
                                            @endcan

                                            @can('delete', $trade)
                                                <form action="{{ route('trades.destroy', $trade->id) }}" method="POST" class="d-inline form-delete-trade m-0">
                                                    @csrf @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger btn-sketch btn-confirm-delete" data-pair="{{ $trade->pair }}">
                                                        <i class="bi bi-trash"></i> Borrar
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PESTAÑA 3: API CALENDARIO ECONÓMICO -->
        <div id="tab-api" class="tab-panel-view">
            <div class="sketch-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="sketch-title m-0"><span class="live-dot"></span>CALENDARIO MACROECONÓMICO EN VIVO (REST API)</h3>
                        <small class="text-muted font-weight-bold">
                            Fuente: Endpoint JSON de ForexFactory (<code>nfs.faireconomy.media/ff_calendar_thisweek.json</code>) filtrado para divisas mayores (USD, GBP, EUR, JPY).
                        </small>
                    </div>
                    <div class="d-flex align-items-center mt-2 mt-md-0 no-print">
                        <span class="sketch-pill crayon-teal mr-2">Caché: 30 min</span>
                        <form action="{{ route('calendar.refresh') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning btn-sketch">
                                <i class="bi bi-arrow-repeat mr-1"></i> Sincronizar API Ahora
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover bg-white mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>DIVISA</th>
                                <th>FECHA / HORA</th>
                                <th>EVENTO / NOTICIA MACROECONÓMICA</th>
                                <th>IMPACTO</th>
                                <th>PRONÓSTICO (FORECAST)</th>
                                <th>ANTERIOR (PREVIOUS)</th>
                            </tr>
                        </thead>
                        <tbody class="font-weight-bold">
                            @foreach($economicEvents as $ev)
                                <tr>
                                    <td><span class="sketch-pill crayon-teal py-0 px-2">{{ $ev['country'] }}</span></td>
                                    <td>{{ $ev['date'] }}</td>
                                    <td>{{ $ev['title'] }}</td>
                                    <td>
                                        @if($ev['impact'] === 'High')
                                            <span class="badge badge-danger px-2 py-1 border border-dark">ALTO IMPACTO</span>
                                        @else
                                            <span class="badge badge-warning px-2 py-1 border border-dark">IMPACTO MEDIO</span>
                                        @endif
                                    </td>
                                    <td class="text-primary">{{ $ev['forecast'] }}</td>
                                    <td class="text-muted">{{ $ev['previous'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PESTAÑA 4: GRÁFICAS -->
        <div id="tab-graficas" class="tab-panel-view">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="sketch-card p-4 h-100">
                        <h4 class="sketch-title mb-3"><i class="bi bi-graph-up mr-1"></i> Curva de Crecimiento de Capital (Equity Curve SQL)</h4>
                        <div style="height: 300px;">
                            <canvas id="equityChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="sketch-card p-4 h-100">
                        <h4 class="sketch-title mb-3"><i class="bi bi-pie-chart mr-1"></i> Distribución por Setup</h4>
                        <div style="height: 300px;">
                            <canvas id="setupChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PESTAÑA 5: RIESGO Y AUDITORÍA -->
        <div id="tab-auditoria" class="tab-panel-view">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="sketch-card p-4 h-100">
                        <h4 class="sketch-title"><i class="bi bi-shield-check mr-1"></i> Parámetros Institucionales de Riesgo</h4>
                        <p class="text-muted">Reglas activas sincronizadas en la tabla <code>risk_settings</code>:</p>
                        <hr class="border-dark">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="font-weight-bold">Límite de Pérdida Diaria (Drawdown):</span>
                            <span class="text-danger font-weight-bold"><span id="audit-loss-limit">{{ $risk->loss_limit }}</span> USD</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="font-weight-bold">Meta de Rendimiento (Profit Target):</span>
                            <span class="text-success font-weight-bold">+<span id="audit-profit-limit">{{ $risk->profit_limit }}</span>%</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="font-weight-bold">Estado del Firewall SQL:</span>
                            <span class="badge badge-success px-2 py-1">PROTECCIÓN ACTIVA</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 mb-4">
                    <div class="sketch-card p-4 h-100">
                        <h4 class="sketch-title"><span class="live-dot"></span>Historial de Eventos en Base de Datos (Audit Log)</h4>
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered bg-white mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>HORA</th><th>EVENTO REGISTRADO</th><th>DETALLE TÉCNICO</th>
                                    </tr>
                                </thead>
                                <tbody class="font-weight-bold">
                                    @foreach($logs as $log)
                                        <tr>
                                            <td><span class="badge badge-dark">{{ $log->time_label }}</span></td>
                                            <td>{{ $log->headline }}</td>
                                            <td class="text-muted">{{ $log->subtitle }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PESTAÑA 6: GESTIÓN DE TRADERS (EXCLUSIVO ADMIN) -->
        @can('manageAdmin', \App\Models\Trade::class)
            <div id="tab-usuarios" class="tab-panel-view">
                <div class="sketch-card p-4 mb-4 border-danger">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="sketch-title m-0 text-danger"><i class="bi bi-people-fill mr-1"></i> GESTIÓN DE TRADERS (SQL USERS y RBAC)</h3>
                        <span class="badge badge-danger px-3 py-1">Control de Acceso Exclusivo Administrador</span>
                    </div>

                    <form action="{{ route('users.store') }}" method="POST" class="mb-4 p-3 bg-light border border-dark rounded no-print">
                        @csrf
                        <h6 class="font-weight-bold mb-2"><i class="bi bi-person-plus-fill mr-1"></i> Dar de Alta Nuevo Trader en SQL:</h6>
                        <div class="form-row align-items-end">
                            <div class="col-md-3">
                                <label class="small font-weight-bold mb-1">Nombre del Trader</label>
                                <input type="text" name="name" placeholder="Ej. M. Garcia" class="form-control form-control-sm border-dark font-weight-bold" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small font-weight-bold mb-1">Correo Electrónico</label>
                                <input type="email" name="email" placeholder="trader@smartmoney.com" class="form-control form-control-sm border-dark font-weight-bold" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small font-weight-bold mb-1">Nivel / Rol</label>
                                <select name="role" class="form-control form-control-sm border-dark font-weight-bold">
                                    <option value="EVAL">EVAL (Evaluación)</option>
                                    <option value="FUNDED">FUNDED (Fondeado)</option>
                                    <option value="ADMIN">ADMIN</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="small font-weight-bold mb-1">Max Lot</label>
                                <input type="number" step="0.01" name="max_lot" value="5.00" class="form-control form-control-sm border-dark font-weight-bold" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small font-weight-bold mb-1">Balance Inicial ($)</label>
                                <input type="number" step="0.01" name="balance" value="10000.00" class="form-control form-control-sm border-dark font-weight-bold" required>
                            </div>
                            <div class="col-md-1 mt-2 mt-md-0">
                                <button type="submit" class="btn btn-sm btn-primary btn-sketch btn-block">
                                    <i class="bi bi-plus-lg"></i> Alta
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover bg-white mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>TRADER</th><th>EMAIL</th><th>ROL</th><th>MAX LOT</th><th>BALANCE</th><th>ESTADO</th><th class="no-print text-center">ACCIÓN</th>
                                </tr>
                            </thead>
                            <tbody class="font-weight-bold">
                                @foreach($users as $u)
                                    <tr>
                                        <td>{{ $u->name }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td><span class="badge badge-secondary px-2 py-1">{{ $u->role }}</span></td>
                                        <td>{{ $u->max_lot }}</td>
                                        <td class="{{ $u->balance >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($u->balance, 2) }}</td>
                                        <td>
                                            <span class="sketch-pill {{ $u->status === 'ACTIVE' ? 'crayon-green' : 'crayon-red' }} py-0 px-2">
                                                {{ $u->status }}
                                            </span>
                                        </td>
                                        <td class="no-print text-center">
                                            <form action="{{ route('users.toggle', $u->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm {{ $u->status === 'ACTIVE' ? 'btn-outline-danger' : 'btn-outline-success' }} btn-sketch">
                                                    <i class="bi {{ $u->status === 'ACTIVE' ? 'bi-lock-fill' : 'bi-unlock-fill' }} mr-1"></i>
                                                    {{ $u->status === 'ACTIVE' ? 'Bloquear' : 'Activar' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endcan

        <!-- MODAL EDITAR TRADE (AJAX sin recargar) -->
        <div class="modal fade no-print" id="editTradeModal" tabindex="-1" role="dialog" aria-labelledby="editTradeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content sketch-card">
                    <div class="modal-header border-bottom border-dark">
                        <h5 class="modal-title sketch-title" id="editTradeModalLabel">
                            <i class="bi bi-pencil-square mr-1"></i> Editar Operación <span id="edit-trade-id-label"></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="form-edit-trade" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold">Fecha</label>
                                    <input type="date" name="trade_date" id="edit-date" class="form-control form-control-sm border-dark font-weight-bold" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="small font-weight-bold">Par / Activo</label>
                                    <input type="text" name="pair" id="edit-pair" class="form-control form-control-sm border-dark font-weight-bold" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold">Setup</label>
                                    <select name="setup" id="edit-setup" class="form-control form-control-sm border-dark font-weight-bold">
                                        <option value="SMC">SMC</option>
                                        <option value="CRT">CRT</option>
                                        <option value="FVG">FVG</option>
                                        <option value="BRK">BRK</option>
                                        <option value="MT5">MT5</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold">Lote</label>
                                    <input type="number" step="0.01" name="lot" id="edit-lot" class="form-control form-control-sm border-dark font-weight-bold" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="small font-weight-bold">Resultado ($)</label>
                                    <input type="number" step="0.01" name="result" id="edit-result" class="form-control form-control-sm border-dark font-weight-bold" required>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold">Reemplazar Captura (Opcional)</label>
                                <input type="file" name="image" id="edit-image" accept="image/*" class="form-control-file form-control-sm">
                            </div>
                        </div>
                        <div class="modal-footer border-top border-dark">
                            <button type="button" class="btn btn-sm btn-secondary btn-sketch" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-sm btn-warning btn-sketch">
                                <i class="bi bi-check-lg mr-1"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        let chartsInitialized = false;

        function switchTab(tabId, btnElement) {
            const targetPanel = document.getElementById(tabId);
            if (!targetPanel) return;

            document.querySelectorAll('.tab-panel-view').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.sketch-tab-btn').forEach(b => b.classList.remove('active'));

            targetPanel.classList.add('active');
            if (btnElement) btnElement.classList.add('active');

            localStorage.setItem('smt_active_tab', tabId);

            // Mostrar el botón Exportar Excel únicamente en la pestaña de Bitácora
            const btnExport = document.getElementById('btn-export-excel');
            if (btnExport) {
                btnExport.classList.toggle('d-none', tabId !== 'tab-bitacora');
            }

            if (tabId === 'tab-graficas' && !chartsInitialized) {
                initCharts();
                chartsInitialized = true;
            }
        }

        function animateValue(id, decimals = 2) {
            const el = document.getElementById(id);
            if (!el) return;
            const target = parseFloat(el.getAttribute('data-target')) || 0;
            const duration = 1000;
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const current = target * easeOut;

                el.innerText = current.toLocaleString('en-US', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });

                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        }

        function showToast(msg, icon = 'success') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: msg,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                customClass: { popup: 'sketch-swal' }
            });
        }

        // Construye el contenido interno de una fila <tr> de trade (usado al crear y al editar por AJAX)
        function buildTradeCellsHtml(data) {
            const t = data.trade;
            const setupColors = { SMC: 'crayon-teal', CRT: 'crayon-green', FVG: 'bg-warning text-dark', BRK: 'crayon-red' };
            const setupClass = setupColors[(t.setup || '').toUpperCase()] || 'crayon-teal';
            const resNum = parseFloat(t.result);
            const resClass = resNum >= 0 ? 'text-success' : 'text-danger';
            const resFormatted = `${resNum >= 0 ? '+$' : '-$'}${Math.abs(resNum).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

            const imgHtml = data.image_url
                ? `<a href="${data.image_url}" target="_blank" title="Ver captura completa"><img src="${data.image_url}" alt="Trade" style="height: 40px; border-radius: 6px; border: 1.5px solid #1e2022;"></a>`
                : `<span class="text-muted small">--</span>`;

            const csrfToken = document.querySelector('input[name="_token"]').value;
            const editBtnHtml = data.can_update
                ? `<button type="button" class="btn btn-sm btn-warning btn-sketch btn-edit-trade"
                        data-url="${data.update_url}" data-id="${t.id}" data-date="${t.trade_date}"
                        data-pair="${t.pair}" data-setup="${t.setup}" data-lot="${t.lot}" data-result="${t.result}">
                        <i class="bi bi-pencil-square"></i> Editar
                   </button>` : '';

            const deleteBtnHtml = data.can_delete
                ? `<form action="${data.delete_url}" method="POST" class="d-inline form-delete-trade m-0">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" class="btn btn-sm btn-danger btn-sketch btn-confirm-delete" data-pair="${t.pair}">
                            <i class="bi bi-trash"></i> Borrar
                        </button>
                   </form>` : '';

            return `
                <td>#${t.id}</td>
                <td>${t.trade_date}</td>
                <td>${t.pair}</td>
                <td><span class="sketch-pill py-0 px-2 ${setupClass}">${(t.setup || '').toUpperCase()}</span></td>
                <td>${parseFloat(t.lot).toFixed(2)}</td>
                <td class="${resClass}" style="font-size: 1.08rem;">${resFormatted}</td>
                <td class="text-center">${imgHtml}</td>
                <td class="text-center no-print">
                    <div class="d-inline-flex align-items-center" style="gap: 6px;">
                        ${editBtnHtml}
                        ${deleteBtnHtml}
                    </div>
                </td>
            `;
        }

        document.addEventListener('DOMContentLoaded', () => {
            animateValue('counter-equity', 2);
            animateValue('counter-profit', 2);
            animateValue('counter-winrate', 1);

            const savedTab = localStorage.getItem('smt_active_tab');
            if (savedTab && document.getElementById(savedTab)) {
                const matchingBtn = document.querySelector(`.sketch-tab-btn[onclick*="${savedTab}"]`);
                if (matchingBtn) switchTab(savedTab, matchingBtn);
            }

            @if(session('msg'))
                showToast(@json(session('msg')));
            @endif

            // 1. CREAR NUEVO TRADE SIN RECARGAR (AJAX)
            const formStoreTrade = document.getElementById('form-store-trade');
            if (formStoreTrade) {
                formStoreTrade.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const btnSubmit = this.querySelector('button[type="submit"]');
                    const originalText = btnSubmit.innerHTML;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="bi bi-hourglass-split mr-1"></i> Guardando...';

                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(this)
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Error al guardar');
                            Swal.fire({ icon: 'error', title: 'Revisa los datos', text: firstError, customClass: { popup: 'sketch-swal' } });
                            return;
                        }

                        const tr = document.createElement('tr');
                        tr.id = `trade-row-${data.trade.id}`;
                        tr.innerHTML = buildTradeCellsHtml(data);
                        document.getElementById('trades-table-body').prepend(tr);

                        document.getElementById('badge-total-trades').innerText = data.total;
                        document.getElementById('tab-trades-count').innerText = data.total;
                        this.reset();

                        showToast(data.msg);
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor.', customClass: { popup: 'sketch-swal' } });
                    } finally {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalText;
                    }
                });
            }

            // 2. EDITAR TRADE SIN RECARGAR (AJAX)
            const formEditTrade = document.getElementById('form-edit-trade');
            if (formEditTrade) {
                formEditTrade.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const btnSubmit = this.querySelector('button[type="submit"]');
                    const originalText = btnSubmit.innerHTML;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="bi bi-hourglass-split mr-1"></i> Guardando...';

                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(this)
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Error al actualizar');
                            Swal.fire({ icon: 'error', title: 'Revisa los datos', text: firstError, customClass: { popup: 'sketch-swal' } });
                            return;
                        }

                        const row = document.getElementById(`trade-row-${data.trade.id}`);
                        if (row) {
                            row.innerHTML = buildTradeCellsHtml(data);
                        }

                        document.getElementById('edit-image').value = '';
                        $('#editTradeModal').modal('hide');
                        showToast(data.msg);
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor.', customClass: { popup: 'sketch-swal' } });
                    } finally {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalText;
                    }
                });
            }

            // 3. ACTUALIZAR RISK MANAGEMENT SIN RECARGAR (AJAX)
            const formUpdateRisk = document.getElementById('form-update-risk');
            if (formUpdateRisk) {
                formUpdateRisk.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const btnSubmit = this.querySelector('button[type="submit"]');
                    const originalText = btnSubmit.innerHTML;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '...';

                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(this)
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Error al actualizar');
                            Swal.fire({ icon: 'error', title: 'Revisa los datos', text: firstError, customClass: { popup: 'sketch-swal' } });
                            return;
                        }

                        document.getElementById('display-loss-limit').innerText = data.loss_limit;
                        document.getElementById('display-profit-limit').innerText = data.profit_limit;
                        const auditLoss = document.getElementById('audit-loss-limit');
                        const auditProfit = document.getElementById('audit-profit-limit');
                        if (auditLoss) auditLoss.innerText = data.loss_limit;
                        if (auditProfit) auditProfit.innerText = data.profit_limit;

                        showToast(data.msg);
                    } catch (err) {
                        Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor.', customClass: { popup: 'sketch-swal' } });
                    } finally {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalText;
                    }
                });
            }

            // 4. DELEGACIÓN DE EVENTOS: ABRIR MODAL EDITAR Y ELIMINAR SIN RECARGAR (AJAX)
            document.addEventListener('click', function (e) {
                const editBtn = e.target.closest('.btn-edit-trade');
                if (editBtn) {
                    document.getElementById('form-edit-trade').action = editBtn.dataset.url;
                    document.getElementById('edit-trade-id-label').innerText = '#' + editBtn.dataset.id;
                    document.getElementById('edit-date').value = editBtn.dataset.date;
                    document.getElementById('edit-pair').value = editBtn.dataset.pair;
                    document.getElementById('edit-setup').value = editBtn.dataset.setup;
                    document.getElementById('edit-lot').value = editBtn.dataset.lot;
                    document.getElementById('edit-result').value = editBtn.dataset.result;
                    document.getElementById('edit-image').value = '';

                    $('#editTradeModal').modal('show');
                }

                const delBtn = e.target.closest('.btn-confirm-delete');
                if (delBtn) {
                    const form = delBtn.closest('.form-delete-trade');
                    const pair = delBtn.getAttribute('data-pair');

                    Swal.fire({
                        title: '¿Eliminar registro SQL?',
                        text: `Se borrará la operación de ${pair} y quedará registrado en el Audit Log.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d32f2f',
                        cancelButtonColor: '#263238',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        customClass: { popup: 'sketch-swal' }
                    }).then(async (result) => {
                        if (!result.isConfirmed) return;

                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                                body: new FormData(form)
                            });
                            const data = await response.json();

                            if (!response.ok) {
                                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'No se pudo eliminar', customClass: { popup: 'sketch-swal' } });
                                return;
                            }

                            const row = document.getElementById(`trade-row-${data.id}`);
                            if (row) row.remove();

                            document.getElementById('badge-total-trades').innerText = data.total;
                            document.getElementById('tab-trades-count').innerText = data.total;
                            showToast(data.msg);
                        } catch (err) {
                            Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor.', customClass: { popup: 'sketch-swal' } });
                        }
                    });
                }
            });

            const resetBtn = document.querySelector('.btn-confirm-reset');
            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    const form = this.closest('.form-reset-demo');

                    Swal.fire({
                        title: '¿Restaurar datos iniciales?',
                        text: 'Se borrarán los cambios de prueba y se volverán a cargar los datos base desde el Seeder SQL.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#d32f2f',
                        cancelButtonColor: '#263238',
                        confirmButtonText: 'Sí, restaurar todo',
                        cancelButtonText: 'Cancelar',
                        customClass: { popup: 'sketch-swal' }
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            }
        });

        function initCharts() {
            const rawTrades = @json($trades->reverse()->values());
            let runningBalance = 15124.70;
            const labels = ['Base'];
            const dataPoints = [runningBalance];
            const setupCounts = { SMC: 0, CRT: 0, FVG: 0, BRK: 0, MT5: 0 };

            rawTrades.forEach(t => {
                runningBalance += parseFloat(t.result);
                labels.push(`${t.pair} (${t.setup})`);
                dataPoints.push(runningBalance.toFixed(2));
                if (setupCounts[t.setup] !== undefined) {
                    setupCounts[t.setup]++;
                } else {
                    setupCounts[t.setup] = 1;
                }
            });

            new Chart(document.getElementById('equityChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Equity ($ USD)',
                        data: dataPoints,
                        borderColor: '#1e2022',
                        backgroundColor: 'rgba(102, 187, 106, 0.28)',
                        borderWidth: 3,
                        pointBackgroundColor: '#ffca28',
                        pointBorderColor: '#1e2022',
                        pointRadius: 5,
                        tension: 0.25,
                        fill: true
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById('setupChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(setupCounts),
                    datasets: [{
                        data: Object.values(setupCounts),
                        backgroundColor: ['#80cbc4', '#ffca28', '#a5d6a7', '#ff8a80', '#90caf9'],
                        borderColor: '#1e2022',
                        borderWidth: 2
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    </script>
@endpush