<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateCitaRequest;
use App\Mail\CitaConfirmadaMail;
use App\Models\Cita;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Cita::class);

        $citas = Cita::query()
            ->when(!$request->user()->isStaff(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($request->filled('estado'), fn ($query) => $query->where('estado', $request->input('estado')))
            ->when($request->filled('buscar'), function ($query) use ($request): void {
                $search = '%'.$request->string('buscar')->trim().'%';
                $query->where(fn ($nested) => $nested->where('cliente', 'like', $search)->orWhere('telefono', 'like', $search));
            })
            ->when($request->boolean('hoy'), fn ($query) => $query->whereDate('inicio', today()))
            ->orderBy('inicio')
            ->paginate(12)
            ->withQueryString();

        return view('citas.index', compact('citas'));
    }

    public function create(): View
    {
        return view('citas.create');
    }

    public function store(StoreUpdateCitaRequest $request): RedirectResponse
    {
        if ($request->user() && !$request->user()->can('create', Cita::class)) {
            abort(403);
        }

        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()?->id;
        $data['estado'] = 'pendiente';
        Cita::create($data);

        return redirect()->route('home')->with('status', 'Tu cita quedó solicitada. Chiqui Nails se pondrá en contacto para confirmarla.');
    }

    public function show(Cita $cita): View
    {
        $this->authorize('view', $cita);

        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita): View
    {
        $this->authorize('update', $cita);

        return view('citas.edit', compact('cita'));
    }

    public function update(StoreUpdateCitaRequest $request, Cita $cita): RedirectResponse
    {
        $this->authorize('update', $cita);
        $data = $this->validatedData($request);
        if ($request->user()->isStaff()) {
            $data['estado'] = $request->input('estado', $cita->estado);
        }
        $cita->update($data);

        if ($cita->estado === 'confirmada' && $cita->correo && !$cita->confirmation_sent_at) {
            Mail::to($cita->correo)->send(new CitaConfirmadaMail($cita));
            $cita->forceFill(['confirmation_sent_at' => now()])->save();
        }

        return redirect()->route('citas.show', $cita)->with('status', 'La cita se actualizó correctamente.');
    }

    public function destroy(Cita $cita): RedirectResponse
    {
        $this->authorize('delete', $cita);
        $cita->update(['estado' => 'cancelada']);

        return redirect()->route('citas.index')->with('status', 'La cita fue cancelada.');
    }

    public function calendario(): View
    {
        $this->authorize('viewAny', Cita::class);

        return view('citas.calendario');
    }

    public function eventos(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Cita::class);
        $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after_or_equal:start'],
        ]);

        $citas = Cita::query()
            ->when(!$request->user()->isStaff(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($request->filled('start'), fn ($query) => $query->where('fin', '>=', Carbon::parse($request->query('start'))))
            ->when($request->filled('end'), fn ($query) => $query->where('inicio', '<=', Carbon::parse($request->query('end'))))
            ->get();

        return response()->json($citas->map(fn (Cita $cita): array => [
            'id' => $cita->id,
            'title' => $cita->cliente.' · '.$cita->servicio_nombre,
            'start' => $cita->inicio->toIso8601String(),
            'end' => $cita->fin->toIso8601String(),
            'url' => route('citas.show', $cita),
            'backgroundColor' => $cita->estado === 'cancelada' ? '#9ca3af' : '#c26d8b',
        ]));
    }

    public function dashboard(Request $request): View
    {
        $this->authorize('viewAny', Cita::class);
        $citas = Cita::query()
            ->when(!$request->user()->isStaff(), fn ($query) => $query->where('user_id', $request->user()->id));
        $hoy = (clone $citas)->whereDate('inicio', today())->where('estado', '!=', 'cancelada')->count();
        $proximas = (clone $citas)->where('inicio', '>=', now())->where('estado', '!=', 'cancelada')->orderBy('inicio')->take(5)->get();
        $completadas = (clone $citas)->where('estado', 'completada')->count();
        $inicioSemana = null;
        $finSemana = null;
        $resumenSemanal = collect();

        if ($request->user()->role === User::ROLE_ADMIN) {
            $inicioSemana = now()->startOfWeek(Carbon::MONDAY);
            $finSemana = $inicioSemana->copy()->endOfWeek(Carbon::SUNDAY);
            $resumenSemanal = collect(Cita::SERVICIOS)->map(fn (array $servicio): array => [
                'nombre' => $servicio['nombre'],
                'pendiente' => 0,
                'confirmada' => 0,
                'completada' => 0,
                'total' => 0,
            ]);

            (clone $citas)
                ->whereBetween('inicio', [$inicioSemana, $finSemana])
                ->whereIn('estado', ['pendiente', 'confirmada', 'completada'])
                ->selectRaw('servicio, estado, COUNT(*) AS total')
                ->groupBy('servicio', 'estado')
                ->get()
                ->each(function (object $registro) use ($resumenSemanal): void {
                    if (!$resumenSemanal->has($registro->servicio)) {
                        return;
                    }

                    $resumen = $resumenSemanal->get($registro->servicio);
                    $cantidad = (int) $registro->total;
                    $resumen[$registro->estado] = $cantidad;
                    $resumen['total'] += $cantidad;
                    $resumenSemanal->put($registro->servicio, $resumen);
                });
        }

        return view('dashboard', compact('hoy', 'proximas', 'completadas', 'inicioSemana', 'finSemana', 'resumenSemanal'));
    }

    private function validatedData(StoreUpdateCitaRequest $request): array
    {
        $validated = $request->validated();
        $start = Carbon::parse($validated['fecha'].' '.$validated['hora']);

        return [
            'cliente' => $validated['cliente'],
            'telefono' => $validated['telefono'],
            'correo' => $validated['correo'] ?? null,
            'servicio' => $validated['servicio'],
            'inicio' => $start,
            'fin' => $start->copy()->addMinutes(Cita::SERVICIOS[$validated['servicio']]['minutos']),
            'notas' => $validated['notas'] ?? null,
        ];
    }
}
