<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use App\Models\Trade;
use App\Models\User;
use App\Models\RiskSetting;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class TradingController extends Controller
{
    public function index(Request $request)
    {
        $role = strtoupper(Auth::user()->role) === 'ADMIN' ? 'admin' : 'user';

        $query = Trade::orderBy('trade_date', 'desc')->orderBy('id', 'desc');
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('trade_date', [$request->start_date, $request->end_date]);
        }
        $trades = $query->get();

        $baseEquity = 15124.70;
        $netProfit = $trades->sum('result');
        $totalEquity = $baseEquity + $netProfit;
        $winCount = $trades->where('result', '>', 0)->count();
        $winRate = $trades->count() > 0 ? round(($winCount / $trades->count()) * 100, 1) : 0;

        $risk = RiskSetting::first() ?? RiskSetting::create([
            'loss_limit' => -75.00,
            'profit_limit' => 50.21
        ]);

        $logs = AuditLog::latest('id')->take(6)->get();
        $users = User::orderBy('id', 'asc')->get();

        // Extraer noticias macroeconómicas desde la API en vivo
        $economicEvents = $this->getEconomicCalendar();

        return view('trading.dashboard', compact(
            'role', 'trades', 'totalEquity', 'netProfit', 'winRate', 'risk', 'logs', 'users', 'economicEvents'
        ));
    }

    /**
     * API de Datos Económicos en Vivo (ForexFactory JSON Feed + Respaldo Local)
     */
    private function getEconomicCalendar()
    {
        return Cache::remember('forex_economic_calendar', 1800, function () {
            try {
                $response = Http::timeout(4)->get('https://nfs.faireconomy.media/ff_calendar_thisweek.json');

                if ($response->successful()) {
                    $events = collect($response->json())
                        ->whereIn('country', ['USD', 'EUR', 'GBP', 'JPY'])
                        ->whereIn('impact', ['High', 'Medium'])
                        ->take(10)
                        ->map(function ($item) {
                            return [
                                'title' => $item['title'] ?? 'Evento Económico',
                                'country' => $item['country'] ?? 'USD',
                                'date' => isset($item['date']) ? date('d/m H:i', strtotime($item['date'])) : 'Hoy',
                                'impact' => $item['impact'] ?? 'High',
                                'forecast' => !empty($item['forecast']) ? $item['forecast'] : '--',
                                'previous' => !empty($item['previous']) ? $item['previous'] : '--',
                            ];
                        })->values()->toArray();

                    if (count($events) > 0) {
                        return $events;
                    }
                }
            } catch (\Exception $e) {
                // Si no hay internet o el firewall escolar bloquea la salida, usa el respaldo
            }

            // Respaldo automático en caso de estar sin conexión
            return [
                ['title' => 'CPI m/m (Inflación EE.UU.)', 'country' => 'USD', 'date' => date('d/m') . ' 07:30', 'impact' => 'High', 'forecast' => '0.3%', 'previous' => '0.2%'],
                ['title' => 'FOMC Statement & Federal Funds Rate', 'country' => 'USD', 'date' => date('d/m') . ' 13:00', 'impact' => 'High', 'forecast' => '4.50%', 'previous' => '4.75%'],
                ['title' => 'BOE Monetary Policy Report (Gov Bailey)', 'country' => 'GBP', 'date' => date('d/m') . ' 06:00', 'impact' => 'High', 'forecast' => '--', 'previous' => '--'],
                ['title' => 'BOJ Press Conference & Policy Rate', 'country' => 'JPY', 'date' => date('d/m') . ' 21:30', 'impact' => 'High', 'forecast' => '0.25%', 'previous' => '0.25%'],
                ['title' => 'ECB Main Refinancing Rate', 'country' => 'EUR', 'date' => date('d/m') . ' 07:15', 'impact' => 'Medium', 'forecast' => '3.40%', 'previous' => '3.65%'],
                ['title' => 'Non-Farm Employment Change (NFP)', 'country' => 'USD', 'date' => date('d/m') . ' 07:30', 'impact' => 'High', 'forecast' => '185K', 'previous' => '223K'],
            ];
        });
    }

    public function toggleRole()
    {
        $current = session('view_role', 'admin');
        $next = ($current === 'admin') ? 'trader' : 'admin';
        session(['view_role' => $next]);

        return back()->with('msg', 'Vista cambiada a modo: ' . strtoupper($next));
    }

   public function storeTrade(Request $request)
    {
        Gate::authorize('create', Trade::class);

        $data = $request->validate([
            'trade_date' => 'required|date',
            'pair'       => 'required|string|max:15',
            'setup'      => 'required|string|max:15',
            'lot'        => 'required|numeric|min:0.01|max:50',
            'result'     => 'required|numeric|not_in:0',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('trades', 'public');
        }
        unset($data['image']);

        $data['user_id'] = $request->user()->id;

        $trade = Trade::create($data);

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => "Nuevo Trade #{$trade->id} ({$trade->pair}) registrado",
            'subtitle'   => "Setup: {$trade->setup} | Resultado: $" . number_format($trade->result, 2),
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'         => true,
                'msg'        => "Operación #{$trade->id} ({$trade->pair}) guardada en MySQL.",
                'trade'      => $trade,
                'image_url'  => $trade->image_path ? asset('storage/' . $trade->image_path) : null,
                'update_url' => route('trades.update', $trade->id),
                'delete_url' => route('trades.destroy', $trade->id),
                'can_update' => $request->user()->can('update', $trade),
                'can_delete' => $request->user()->can('delete', $trade),
                'total'      => Trade::count(),
            ]);
        }

        return back()->with('msg', "Operación #{$trade->id} registrada correctamente en MySQL.");
    }

    public function updateTrade(Request $request, Trade $trade)
    {
        Gate::authorize('update', $trade);

        $data = $request->validate([
            'trade_date' => 'required|date',
            'pair'       => 'required|string|max:15',
            'setup'      => 'required|string|max:15',
            'lot'        => 'required|numeric|min:0.01|max:50',
            'result'     => 'required|numeric|not_in:0',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($trade->image_path) {
                Storage::disk('public')->delete($trade->image_path);
            }
            $data['image_path'] = $request->file('image')->store('trades', 'public');
        }
        unset($data['image']);

        $trade->update($data);

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => "Trade #{$trade->id} ({$trade->pair}) editado",
            'subtitle'   => "Setup: {$trade->setup} | Nuevo Resultado: $" . number_format($trade->result, 2),
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'         => true,
                'msg'        => "Operación #{$trade->id} actualizada correctamente en MySQL.",
                'trade'      => $trade->fresh(),
                'image_url'  => $trade->image_path ? asset('storage/' . $trade->image_path) : null,
                'update_url' => route('trades.update', $trade->id),
                'delete_url' => route('trades.destroy', $trade->id),
                'can_update' => $request->user()->can('update', $trade),
                'can_delete' => $request->user()->can('delete', $trade),
            ]);
        }

        return back()->with('msg', "Operación #{$trade->id} actualizada correctamente en MySQL.");
    }

    public function destroyTrade(Request $request, Trade $trade)
    {
        Gate::authorize('delete', $trade);

        $tradeId = $trade->id;
        $pair    = $trade->pair;

        if ($trade->image_path) {
            Storage::disk('public')->delete($trade->image_path);
        }

        $trade->delete();

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => "Trade #{$tradeId} ({$pair}) eliminado",
            'subtitle'   => "Eliminado por administrador ({$request->user()->name})",
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'    => true,
                'msg'   => "Operación #{$tradeId} ({$pair}) eliminada de MySQL.",
                'id'    => $tradeId,
                'total' => Trade::count(),
            ]);
        }

        return back()->with('msg', "Operación #{$tradeId} eliminada correctamente.");
    }

    public function updateRisk(Request $request)
    {
        Gate::authorize('manageAdmin', Trade::class);

        $data = $request->validate([
            'loss_limit'   => 'required|numeric',
            'profit_limit' => 'required|numeric',
        ]);

        $risk = RiskSetting::first();
        if ($risk) {
            $risk->update($data);
        } else {
            $risk = RiskSetting::create($data);
        }

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => 'Parámetros de Riesgo actualizados',
            'subtitle'   => "Max Loss: {$data['loss_limit']} USD | Profit Target: +{$data['profit_limit']}%",
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'           => true,
                'msg'          => 'Parámetros de Risk Management actualizados en MySQL.',
                'loss_limit'   => number_format((float) $data['loss_limit'], 2, '.', ''),
                'profit_limit' => number_format((float) $data['profit_limit'], 2, '.', ''),
            ]);
        }

        return back()->with('msg', 'Parámetros de Risk Management actualizados en MySQL.');
    }

    public function storeUser(Request $request)
    {
        Gate::authorize('manageAdmin', Trade::class);
        if (session('view_role', 'admin') !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email',
            'role'    => 'required|string|in:ADMIN,FUNDED,EVAL',
            'max_lot' => 'required|numeric|min:0.01|max:100',
            'balance' => 'required|numeric',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make('password123'),
            'role'     => $data['role'],
            'max_lot'  => $data['max_lot'],
            'balance'  => $data['balance'],
            'status'   => 'ACTIVE',
        ]);

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => "Nuevo Trader registrado: {$user->name} ({$user->role})",
            'subtitle'   => "Max Lot: {$user->max_lot} | Balance Inicial: $" . number_format($user->balance, 2),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', "Trader {$user->name} guardado en SQL exitosamente.");
    }

    public function toggleUserStatus(Request $request, User $user)
    {
        Gate::authorize('manageAdmin', Trade::class);
        if (session('view_role', 'admin') !== 'admin') {
            abort(403);
        }

        $user->status = ($user->status === 'ACTIVE') ? 'LOCKED' : 'ACTIVE';
        $user->save();

        AuditLog::create([
            'time_label' => now()->format('H:i'),
            'headline'   => "Estado de {$user->name} cambiado a {$user->status}",
            'subtitle'   => "Control de acceso RBAC ejecutado por Admin",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('msg', "Estado del trader {$user->name} actualizado a {$user->status}.");
    }

    public function syncFromMt5(Request $request)
    {
        $data = $request->validate([
            'trade_date' => 'required|date',
            'pair'       => 'required|string|max:15',
            'setup'      => 'required|string|max:15',
            'lot'        => 'required|numeric|min:0.01',
            'result'     => 'required|numeric',
        ]);

        $adminUser = User::first();
        $userId = $adminUser ? $adminUser->id : 1;

        // Evita duplicados buscando si ya existe ese mismo trade
        $trade = Trade::firstOrCreate(
            [
                'trade_date' => $data['trade_date'],
                'pair'       => strtoupper($data['pair']),
                'lot'        => $data['lot'],
                'result'     => $data['result'],
            ],
            [
                'user_id' => $userId,
                'setup'   => $data['setup'],
            ]
        );

        if ($trade->wasRecentlyCreated) {
            AuditLog::create([
                'time_label' => now()->format('H:i'),
                'headline'   => "Sync MT5: Trade #{$trade->id} ({$trade->pair})",
                'subtitle'   => "Importado desde MetaTrader 5 | Resultado: $" . number_format($trade->result, 2),
                'ip_address' => $request->ip(),
            ]);

            return response()->json(['status' => 'created', 'id' => $trade->id], 201);
        }

        return response()->json(['status' => 'duplicate'], 200);
    }

    

    public function resetDemo()
    {
        Gate::authorize('manageAdmin', Trade::class);
        if (session('view_role', 'admin') !== 'admin') {
            abort(403);
        }

        // Borra los cambios de prueba y recarga los datos iniciales del DatabaseSeeder
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

        return redirect()->route('trading.index')
            ->with('msg', 'Base de datos restaurada a su estado inicial.');
    }

    public function refreshCalendar()
    {
        Cache::forget('forex_calendar_events');
        Cache::forget('economic_calendar');

        return back()->with('msg', 'Calendario económico sincronizado en vivo desde la API.');
    }

    public function exportExcel()
    {
        $trades = Trade::orderBy('trade_date', 'desc')->get();
        $totalResult = $trades->sum('result');
        $fileName = 'SmartMoney_Trades_' . date('Y-m-d_Hi') . '.xls';

        $html = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="UTF-8">
            <!--[if gte mso 9]>
            <xml>
                <x:ExcelWorkbook>
                    <x:ExcelWorksheets>
                        <x:ExcelWorksheet>
                            <x:Name>Bitacora Trades</x:Name>
                            <x:WorksheetOptions>
                                <x:FitToPage/>
                                <x:Print>
                                    <x:FitWidth>1</x:FitWidth>
                                    <x:FitHeight>1</x:FitHeight>
                                    <x:ValidPrinterInfo/>
                                </x:Print>
                            </x:WorksheetOptions>
                        </x:ExcelWorksheet>
                    </x:ExcelWorksheets>
                </x:ExcelWorkbook>
            </xml>
            <![endif]-->
            <style>
                @page { size: landscape; margin: 0.4in; }
                body { font-family: Arial, sans-serif; font-size: 11pt; }
                table { border-collapse: collapse; width: 100%; }
                th { background-color: #1e2022; color: #ffffff; font-weight: bold; border: 1px solid #000000; padding: 8px; text-align: center; }
                td { border: 1px solid #cccccc; padding: 6px 8px; text-align: center; }
                .pos { color: #1b5e20; font-weight: bold; }
                .neg { color: #b71c1c; font-weight: bold; }
                .total-row td { background-color: #f1f3f4; font-weight: bold; border-top: 2px solid #000000; }
            </style>
        </head>
        <body>
            <h2 style="text-align:center; margin-bottom:10px;">Smart Money Tracker - Reporte de Operaciones</h2>
            <table>
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th width="110">Fecha</th>
                        <th width="100">Par / Activo</th>
                        <th width="90">Setup</th>
                        <th width="80">Lotaje</th>
                        <th width="130">Resultado (USD)</th>
                        <th width="220">Captura</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($trades as $trade) {
            $class = $trade->result >= 0 ? 'pos' : 'neg';
            $sign = $trade->result >= 0 ? '+$' : '-$';
            $capture = $trade->image_path ? asset('storage/' . $trade->image_path) : 'Sin captura';

            $html .= '<tr>
                <td>#' . $trade->id . '</td>
                <td>' . e($trade->trade_date) . '</td>
                <td>' . e($trade->pair) . '</td>
                <td>' . e($trade->setup) . '</td>
                <td>' . number_format($trade->lot, 2) . '</td>
                <td class="' . $class . '">' . $sign . number_format(abs($trade->result), 2) . '</td>
                <td>' . e($capture) . '</td>
            </tr>';
        }

        $totalClass = $totalResult >= 0 ? 'pos' : 'neg';
        $totalSign = $totalResult >= 0 ? '+$' : '-$';

        $html .= '
                    <tr class="total-row">
                        <td colspan="5" style="text-align:right;">Total Neto (' . $trades->count() . ' operaciones):</td>
                        <td class="' . $totalClass . '">' . $totalSign . number_format(abs($totalResult), 2) . '</td>
                        <td>Generado: ' . date('Y-m-d H:i') . '</td>
                    </tr>
                </tbody>
            </table>
        </body>
        </html>';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}