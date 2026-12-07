<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiRecipeAgentTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_agent_requires_message(): void
    {
        $response = $this->postJson(route('ai-agent.chat'), [
            'message' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_ai_agent_finds_recipes_by_diet_and_calories(): void
    {
        $response = $this->postJson(route('ai-agent.chat'), [
            'message' => 'Find vegan dinner under 400 kcal with chickpeas',
            'mode' => 'find',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.intent', 'find');

        $matches = $response->json('data.matches');
        $this->assertNotEmpty($matches);
        $this->assertStringContainsString('Chickpea', $matches[0]['title']);
        $this->assertLessThanOrEqual(400, $matches[0]['calories']);
    }

    public function test_ai_agent_searches_context_recipes_supplied_by_client(): void
    {
        $response = $this->postJson(route('ai-agent.chat'), [
            'message' => 'Find matcha pancake recipe',
            'mode' => 'find',
            'context_recipes' => [
                [
                    'id' => 999,
                    'title' => 'Matcha Oat Protein Pancakes',
                    'category' => 'Breakfast',
                    'tags' => ['High Protein'],
                    'calories' => 310,
                    'protein' => 24,
                    'carbs' => 35,
                    'fat' => 8,
                    'prepTime' => 10,
                    'cookTime' => 10,
                    'ingredients' => ['1 cup oats', '1 tsp matcha powder'],
                    'instructions' => ['Blend and cook on skillet.'],
                    'visibility' => 'public',
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $matches = $response->json('data.matches');
        $this->assertNotEmpty($matches);
        $this->assertSame('Matcha Oat Protein Pancakes', $matches[0]['title']);
    }

    public function test_ai_agent_creates_structured_recipe_for_contributors(): void
    {
        $contributor = User::factory()->create([
            'role' => 'contributor',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($contributor)->postJson(route('ai-agent.chat'), [
            'message' => 'Create a high-protein garlic salmon dinner for 3 servings under 480 kcal',
            'mode' => 'create',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.intent', 'create')
            ->assertJsonStructure([
                'data' => [
                    'reply',
                    'generated_recipe' => [
                        'title',
                        'category',
                        'servings',
                        'prepTime',
                        'cookTime',
                        'calories',
                        'protein',
                        'carbs',
                        'fat',
                        'imageUrl',
                        'description',
                        'tags',
                        'ingredients',
                        'instructions',
                    ],
                ],
            ]);

        $recipe = $response->json('data.generated_recipe');
        $this->assertSame('Dinner', $recipe['category']);
        $this->assertSame(3, $recipe['servings']);
        $this->assertLessThanOrEqual(480, $recipe['calories']);
        $this->assertNotEmpty($recipe['ingredients']);
        $this->assertNotEmpty($recipe['instructions']);
    }

    public function test_ai_agent_refines_generated_recipe(): void
    {
        $initial = [
            'title' => 'Herb Chicken Power Bowl',
            'category' => 'Dinner',
            'servings' => 2,
            'prepTime' => 10,
            'cookTime' => 15,
            'calories' => 440,
            'protein' => 38,
            'carbs' => 32,
            'fat' => 16,
            'tags' => ['High Protein'],
            'ingredients' => ['300g chicken breast', '1 cup quinoa'],
            'instructions' => ['Cook chicken and serve over quinoa.'],
        ];

        $response = $this->postJson(route('ai-agent.chat'), [
            'message' => 'Make it vegan and adjust for 4 servings',
            'mode' => 'refine',
            'current_recipe' => $initial,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $refined = $response->json('data.generated_recipe');
        $this->assertSame(4, $refined['servings']);
        $this->assertContains('Vegan', $refined['tags']);
        $this->assertStringContainsString('tofu', implode(' ', $refined['ingredients']));
    }

    public function test_views_include_free_ai_recipe_agent_ui(): void
    {
        $this->get(route('recipes'))
            ->assertStatus(200)
            ->assertSee('Dietora')
            ->assertSee('Ask Dietora');

        $seeker = User::factory()->create(['role' => 'seeker', 'status' => 'approved']);
        $this->actingAs($seeker)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Dietora AI Finder');

        $contributor = User::factory()->create(['role' => 'contributor', 'status' => 'approved']);
        $this->actingAs($contributor)->get(route('contributor.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dietora AI Studio')
            ->assertSee('Dietora · Free AI Recipe Studio');
    }
}
