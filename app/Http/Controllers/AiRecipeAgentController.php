<?php

namespace App\Http\Controllers;

use App\Services\AiRecipeAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiRecipeAgentController extends Controller
{
    public function __construct(
        protected AiRecipeAgentService $agent
    ) {}

    /**
     * Handle natural-language recipe finding and AI recipe creation/refinement.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'mode' => ['nullable', 'string', 'in:auto,find,create,refine'],
            'context_recipes' => ['nullable', 'array', 'max:100'],
            'current_recipe' => ['nullable', 'array'],
            'options' => ['nullable', 'array'],
        ]);

        $options = $validated['options'] ?? [];
        $user = Auth::user();
        if ($user && ($user->isContributor() || $user->isAdmin())) {
            $options['include_private'] = $options['include_private'] ?? true;
        }

        $result = $this->agent->handle(
            message: $validated['message'],
            mode: $validated['mode'] ?? 'auto',
            contextRecipes: $validated['context_recipes'] ?? [],
            currentRecipe: $validated['current_recipe'] ?? null,
            options: $options,
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
