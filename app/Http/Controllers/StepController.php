<?php

namespace App\Http\Controllers;

use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StepController extends Controller
{
    public function update(Request $request, Step $step): RedirectResponse
    {
        abort_unless(
            $request->user()->ideas()->whereKey($step->idea_id)->exists(),
            403,
        );

        $step->update(['completed' => ! $step->completed]);

        return back();
    }
}
