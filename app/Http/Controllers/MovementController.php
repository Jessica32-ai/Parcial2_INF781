<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Illuminate\Support\Facades\Gate;

class MovementController extends Controller
{
    public function approve(Movement $movement)
    {
        if (! Gate::allows('approve', $movement)) {
            abort(403, 'No tienes permiso para aprobar este movimiento.');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Movimiento aprobado correctamente.');
    }
}