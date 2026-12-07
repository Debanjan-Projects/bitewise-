<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiRecipeAgentService
{
    /**
     * Curated BiteWise default catalog so public/guest search always has rich verified recipes,
     * merged at runtime with any client/contributor recipes passed in context.
     */
    protected array $defaultCatalog = [
        [
            'id' => 1,
            'title' => 'Mediterranean Quinoa Bowl',
            'category' => 'Breakfast',
            'tags' => ['Vegan', 'High Protein', 'Mediterranean', 'Dairy-Free', 'Gluten-Free'],
            'calories' => 340,
            'protein' => 14,
            'carbs' => 42,
            'fat' => 12,
            'prepTime' => 15,
            'cookTime' => 0,
            'servings' => 2,
            'rating' => 4.8,
            'author' => 'Anna K. (Dietitian)',
            'imageUrl' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&auto=format&fit=crop&q=80',
            'description' => 'Fluffy organic quinoa tossed with fresh cucumbers, cherry tomatoes, Kalamata olives, chickpeas, and a bright lemon-tahini dressing.',
            'ingredients' => [
                '1 cup cooked organic quinoa',
                '0.5 cup diced Persian cucumbers',
                '0.5 cup halved cherry tomatoes',
                '0.25 cup Kalamata olives, pitted and halved',
                '0.5 cup rinsed chickpeas',
                '2 tbsp extra virgin olive oil & fresh lemon juice',
            ],
            'instructions' => [
                'Cook quinoa according to package instructions and leave to cool to room temperature.',
                'In a large serving bowl, combine cucumbers, cherry tomatoes, olives, and chickpeas.',
                'Whisk olive oil, lemon juice, sea salt, and black pepper together.',
                'Pour dressing over the quinoa and vegetables, gently toss, and garnish with fresh parsley.',
            ],
        ],
        [
            'id' => 2,
            'title' => 'Ginger Tofu Stir-Fry',
            'category' => 'Lunch',
            'tags' => ['Vegan', 'High Protein', 'Dairy-Free'],
            'calories' => 280,
            'protein' => 18,
            'carbs' => 26,
            'fat' => 10,
            'prepTime' => 10,
            'cookTime' => 10,
            'servings' => 2,
            'rating' => 4.5,
            'author' => 'Marcus R. (Chef)',
            'imageUrl' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80',
            'description' => 'Crispy pan-seared organic tofu and crisp seasonal vegetables tossed in a tangy fresh ginger, garlic, and low-sodium tamari reduction.',
            'ingredients' => [
                '200g extra firm organic tofu, pressed & cubed',
                '1 cup broccoli florets & sliced red bell peppers',
                '1 tbsp grated fresh ginger root & 2 minced garlic cloves',
                '2 tbsp low-sodium tamari or coconut aminos',
                '1 tsp toasted sesame oil & sesame seeds',
            ],
            'instructions' => [
                'Press tofu with paper towels and cut into 1-inch cubes.',
                'Heat sesame oil in a wok or skillet over medium-high heat. Sear tofu until golden on all sides.',
                'Add garlic, ginger, broccoli, and peppers. Stir-fry for 4-5 minutes until tender-crisp.',
                'Drizzle with tamari sauce, toss well to glaze, and sprinkle toasted sesame seeds before serving.',
            ],
        ],
        [
            'id' => 3,
            'title' => 'Avocado Toast Deluxe',
            'category' => 'Breakfast',
            'tags' => ['Keto', 'Low Carb', 'Vegan', 'Dairy-Free'],
            'calories' => 210,
            'protein' => 8,
            'carbs' => 24,
            'fat' => 11,
            'prepTime' => 10,
            'cookTime' => 0,
            'servings' => 2,
            'rating' => 4.9,
            'author' => 'Elena V. (Nutritionist)',
            'imageUrl' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&auto=format&fit=crop&q=80',
            'description' => 'Toasted artisan sourdough topped with creamy mashed Haas avocado, heirloom radish, chili flakes, and organic microgreens.',
            'ingredients' => [
                '2 slices toasted whole grain artisan sourdough',
                '1 ripe Haas avocado, mashed with lime juice',
                '3 slices heirloom red radish',
                '1 pinch pink Himalayan sea salt & red chili flakes',
                '1 tbsp fresh sunflower microgreens',
            ],
            'instructions' => [
                'Toast sourdough slices until crispy and warm.',
                'Mash ripe avocado with fresh lime juice, salt, and pepper.',
                'Spread generously onto toasted bread, top with radish slices, chili flakes, and microgreens.',
            ],
        ],
        [
            'id' => 4,
            'title' => 'Berry Antioxidant Bowl',
            'category' => 'Snack',
            'tags' => ['Vegan', 'Gluten-Free', 'Dairy-Free'],
            'calories' => 195,
            'protein' => 6,
            'carbs' => 38,
            'fat' => 3,
            'prepTime' => 8,
            'cookTime' => 0,
            'servings' => 1,
            'rating' => 4.9,
            'author' => 'Chef David',
            'imageUrl' => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=700&auto=format&fit=crop&q=80',
            'description' => 'Antioxidant-packed smoothie bowl blended with wild blueberries, acai berry puree, almond milk, chia seeds, and cacao nibs.',
            'ingredients' => [
                '1 cup frozen wild blueberries & banana',
                '1 packet unsweetened organic acai puree',
                '0.5 cup unsweetened almond milk',
                '1 tbsp organic chia seeds & raw cacao nibs',
            ],
            'instructions' => [
                'Blend berries, acai, banana, and almond milk until thick and smooth.',
                'Pour into a chilled bowl and arrange fresh berries, chia seeds, and cacao nibs on top.',
            ],
        ],
        [
            'id' => 5,
            'title' => 'Avocado Sourdough with Poached Egg',
            'category' => 'Breakfast',
            'tags' => ['High Protein', 'Dairy-Free'],
            'calories' => 360,
            'protein' => 16,
            'carbs' => 28,
            'fat' => 20,
            'prepTime' => 10,
            'cookTime' => 5,
            'servings' => 2,
            'rating' => 4.9,
            'author' => 'Sarah Johnson',
            'imageUrl' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&auto=format&fit=crop&q=80',
            'description' => 'Crispy artisan sourdough bread crowned with creamy Haas avocado, seasoned poached organic egg, and radish microgreens.',
            'ingredients' => [
                '2 slices artisanal sourdough bread',
                '1 ripe Haas avocado, lightly mashed',
                '2 organic pasture-raised eggs',
                '1 tbsp extra virgin olive oil',
            ],
            'instructions' => [
                'Toast sourdough in a skillet with olive oil until golden.',
                'Poach eggs in simmering water for 3 minutes for silky yolks.',
                'Layer mashed avocado onto toast, top with poached eggs, sea salt, and microgreens.',
            ],
        ],
        [
            'id' => 6,
            'title' => 'Honey Glazed Salmon & Asparagus',
            'category' => 'Dinner',
            'tags' => ['High Protein', 'Keto', 'Gluten-Free', 'Dairy-Free'],
            'calories' => 450,
            'protein' => 38,
            'carbs' => 14,
            'fat' => 22,
            'prepTime' => 10,
            'cookTime' => 15,
            'servings' => 2,
            'rating' => 4.9,
            'author' => 'Chef David',
            'imageUrl' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=700&auto=format&fit=crop&q=80',
            'description' => 'Wild-caught Atlantic salmon fillet glazed with raw honey, Dijon mustard, garlic, served beside tender roasted asparagus spears.',
            'ingredients' => [
                '2 fillets Atlantic salmon (6 oz each)',
                '1 bunch tender asparagus, trimmed',
                '1 tbsp raw honey & 1 tsp Dijon mustard',
                '2 tbsp olive oil & fresh lemon slices',
            ],
            'instructions' => [
                'Preheat oven to 400F (200C). Arrange salmon and asparagus on a parchment-lined sheet.',
                'Whisk honey, Dijon mustard, minced garlic, and olive oil. Brush generously over salmon.',
                'Roast for 12-15 minutes until salmon flakes easily with a fork.',
            ],
        ],
        [
            'id' => 7,
            'title' => 'Tuscan Chickpea & Spinach Stew',
            'category' => 'Dinner',
            'tags' => ['Vegan', 'Gluten-Free', 'Dairy-Free'],
            'calories' => 310,
            'protein' => 14,
            'carbs' => 48,
            'fat' => 6,
            'prepTime' => 10,
            'cookTime' => 20,
            'servings' => 3,
            'rating' => 4.7,
            'author' => 'Anna K. (Dietitian)',
            'imageUrl' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=700&auto=format&fit=crop&q=80',
            'description' => 'Hearty Italian stew featuring organic chickpeas, sweet San Marzano tomatoes, baby spinach, rosemary, and extra virgin olive oil.',
            'ingredients' => [
                '2 cans organic chickpeas, rinsed',
                '1 can crushed San Marzano tomatoes',
                '2 cups fresh baby spinach leaves',
                '1 small yellow onion & 3 garlic cloves',
            ],
            'instructions' => [
                'Saute onion and garlic in olive oil until translucent.',
                'Add crushed tomatoes, chickpeas, rosemary, and vegetable broth. Simmer for 20 minutes.',
                'Stir in baby spinach until wilted, season with sea salt, and serve warm.',
            ],
        ],
        [
            'id' => 8,
            'title' => 'Grilled Chicken Caesar Salad',
            'category' => 'Lunch',
            'tags' => ['High Protein', 'Keto', 'Low Carb', 'Gluten-Free'],
            'calories' => 420,
            'protein' => 42,
            'carbs' => 6,
            'fat' => 26,
            'prepTime' => 10,
            'cookTime' => 10,
            'servings' => 2,
            'rating' => 4.8,
            'author' => 'Marcus R. (Chef)',
            'imageUrl' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&auto=format&fit=crop&q=80',
            'description' => 'Herb-marinated grilled chicken breast sliced over crisp Romaine lettuce, shaved Parmesan cheese, and avocado oil Caesar dressing.',
            'ingredients' => [
                '1 large organic chicken breast, grilled & sliced',
                '3 cups chopped Romaine lettuce hearts',
                '2 tbsp shaved Aged Parmesan cheese',
                '2 tbsp avocado-oil based Caesar dressing',
            ],
            'instructions' => [
                'Season chicken breast with garlic powder, oregano, salt, and pepper. Grill for 6 minutes per side.',
                'Toss Romaine lettuce with Caesar dressing.',
                'Top with warm sliced chicken breast and shaved Parmesan.',
            ],
        ],
        [
            'id' => 9,
            'title' => 'Greek Lemon Herb Chicken Bowl',
            'category' => 'Dinner',
            'tags' => ['High Protein', 'Mediterranean', 'Gluten-Free'],
            'calories' => 460,
            'protein' => 44,
            'carbs' => 22,
            'fat' => 20,
            'prepTime' => 15,
            'cookTime' => 10,
            'servings' => 2,
            'rating' => 4.9,
            'author' => 'Chef Chloe',
            'imageUrl' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=700&auto=format&fit=crop&q=80',
            'description' => 'Tender grilled chicken skewers seasoned with oregano and garlic, served with tzatziki, cucumber salad, and brown rice.',
            'ingredients' => [
                '300g free-range chicken breast cubes',
                '1 cup cooked brown basmati rice',
                '3 tbsp authentic Greek tzatziki',
                '1 cup diced cucumber and red onion',
            ],
            'instructions' => [
                'Marinate chicken in lemon juice, oregano, olive oil, and salt for 15 minutes.',
                'Sear in skillet or grill pan for 8-10 minutes until internal temp reaches 165F.',
                'Assemble bowl with rice base, cucumber salad, chicken skewers, and tzatziki.',
            ],
        ],
        [
            'id' => 10,
            'title' => 'Golden Turmeric Scrambled Tofu',
            'category' => 'Breakfast',
            'tags' => ['Vegan', 'Low Carb', 'Gluten-Free', 'Dairy-Free'],
            'calories' => 230,
            'protein' => 16,
            'carbs' => 12,
            'fat' => 14,
            'prepTime' => 5,
            'cookTime' => 7,
            'servings' => 2,
            'rating' => 4.7,
            'author' => 'Elena V. (Nutritionist)',
            'imageUrl' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80',
            'description' => 'Scrambled high-protein tofu infused with turmeric, nutritional yeast, baby spinach, and roasted red pepper.',
            'ingredients' => [
                '250g firm organic tofu, crumbled',
                '1 tsp ground turmeric & cumin',
                '1 tbsp nutritional yeast (B12 rich)',
                '1 cup fresh baby spinach',
            ],
            'instructions' => [
                'Heat olive oil in a skillet. Add crumbled tofu with turmeric, salt, and nutritional yeast.',
                'Saute for 5 minutes until warm and fragrant. Fold in baby spinach until wilted.',
                'Serve with avocado slices or whole grain toast.',
            ],
        ],
        [
            'id' => 11,
            'title' => 'Dark Cocoa Protein Energy Bites',
            'category' => 'Snack',
            'tags' => ['High Protein', 'Vegan', 'Dairy-Free', 'Gluten-Free'],
            'calories' => 140,
            'protein' => 7,
            'carbs' => 16,
            'fat' => 6,
            'prepTime' => 10,
            'cookTime' => 0,
            'servings' => 6,
            'rating' => 4.9,
            'author' => 'Chef David',
            'imageUrl' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=700&auto=format&fit=crop&q=80',
            'description' => 'No-bake organic energy bites made with Medjool dates, plant protein, raw almond butter, and 85% dark cocoa.',
            'ingredients' => [
                '1 cup pitted Medjool dates',
                '0.5 cup raw almond butter',
                '2 scoops chocolate plant protein powder',
                '2 tbsp raw cocoa powder & chia seeds',
            ],
            'instructions' => [
                'Pulse dates and almond butter in a food processor until paste forms.',
                'Add protein powder and cocoa powder; blend until dough forms.',
                'Roll into 12 even balls. Chill in refrigerator for 20 minutes before serving.',
            ],
        ],
        [
            'id' => 12,
            'title' => 'Thai Red Coconut Chickpea Curry',
            'category' => 'Dinner',
            'tags' => ['Vegan', 'Gluten-Free', 'Dairy-Free'],
            'calories' => 390,
            'protein' => 15,
            'carbs' => 45,
            'fat' => 16,
            'prepTime' => 10,
            'cookTime' => 15,
            'servings' => 3,
            'rating' => 4.8,
            'author' => 'Marcus R. (Chef)',
            'imageUrl' => 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=700&auto=format&fit=crop&q=80',
            'description' => 'Creamy aromatic curry simmered with organic chickpeas, coconut milk, lemongrass, sweet peppers, and Thai basil.',
            'ingredients' => [
                '2 cans organic chickpeas, drained',
                '1 can light coconut milk',
                '2 tbsp Thai red curry paste',
                '1 cup sliced bell peppers & bamboo shoots',
            ],
            'instructions' => [
                'Warm curry paste in skillet until fragrant. Whisk in coconut milk.',
                'Add chickpeas and peppers. Simmer gently on medium heat for 15 minutes.',
                'Stir in fresh Thai basil and lime juice. Serve over jasmine or cauliflower rice.',
            ],
        ],
    ];

    /**
     * Handle an AI Recipe Agent request (find, create, refine, or auto).
     */
    public function handle(
        string $message,
        string $mode = 'auto',
        array $contextRecipes = [],
        ?array $currentRecipe = null,
        array $options = []
    ): array {
        $cleanMessage = trim($message);

        // Optional free-tier LLM enhancement if the user configured GROQ_API_KEY or GEMINI_API_KEY
        if ($mode === 'create' || ($mode === 'auto' && $this->looksLikeCreateIntent($cleanMessage))) {
            $llmRecipe = $this->tryOptionalFreeLlmCreate($cleanMessage, $options);
            if ($llmRecipe !== null) {
                return [
                    'intent' => 'create',
                    'provider' => $llmRecipe['provider'],
                    'reply' => $llmRecipe['reply'],
                    'matches' => [],
                    'generated_recipe' => $llmRecipe['recipe'],
                    'follow_up_suggestions' => [
                        'Make it higher protein (+15g)',
                        'Make it vegan & dairy-free',
                        'Lower calories under 350 kcal',
                        'Adjust for 4 servings',
                    ],
                ];
            }
        }

        if ($mode === 'refine' && $currentRecipe !== null) {
            return $this->refineRecipe($cleanMessage, $currentRecipe);
        }

        if ($mode === 'auto' && $currentRecipe !== null && $this->looksLikeRefineIntent($cleanMessage)) {
            return $this->refineRecipe($cleanMessage, $currentRecipe);
        }

        if ($mode === 'create') {
            return $this->createRecipeResponse($cleanMessage, $options);
        }

        if ($mode === 'find') {
            return $this->findRecipesResponse($cleanMessage, $contextRecipes, $options);
        }

        // Auto mode
        if ($this->looksLikeCreateIntent($cleanMessage)) {
            return $this->createRecipeResponse($cleanMessage, $options);
        }

        return $this->findRecipesResponse($cleanMessage, $contextRecipes, $options);
    }

    /**
     * Search and rank BiteWise recipes based on natural language constraints,
     * plus craft a tailored custom recipe if catalog matches are sparse.
     */
    public function findRecipesResponse(string $query, array $contextRecipes = [], array $options = []): array
    {
        $parsed = $this->parseQuery($query, $options);
        $catalog = $this->mergeCatalog($contextRecipes);

        $scored = [];
        foreach ($catalog as $recipe) {
            if (($recipe['visibility'] ?? 'public') === 'private' && empty($options['include_private'])) {
                continue;
            }
            $scoreData = $this->scoreRecipe($recipe, $parsed);
            if ($scoreData['score'] > 0 || $this->isBroadBrowseQuery($query)) {
                $recipe['match_score'] = $scoreData['score'];
                $recipe['match_reasons'] = $scoreData['reasons'];
                $scored[] = $recipe;
            }
        }

        usort($scored, fn (array $a, array $b) => ($b['match_score'] <=> $a['match_score']) ?: (($b['rating'] ?? 0) <=> ($a['rating'] ?? 0)));
        $topMatches = array_slice($scored, 0, 4);

        // If no strong matches or user listed specific ingredients not fully covered, generate 1 custom recipe idea too
        $generated = null;
        if (count($topMatches) === 0 || (!empty($parsed['ingredients']) && ($topMatches[0]['match_score'] ?? 0) < 35)) {
            $generated = $this->craftRecipeFromPrompt($query, $options);
        }

        $reply = $this->buildFinderReply($query, $parsed, $topMatches, $generated);

        return [
            'intent' => 'find',
            'provider' => 'Dietora (Free Culinary AI)',
            'reply' => $reply,
            'parsed_filters' => $parsed,
            'matches' => $topMatches,
            'generated_recipe' => $generated,
            'follow_up_suggestions' => $this->buildFinderSuggestions($parsed),
        ];
    }

    /**
     * Generate a complete, structured recipe ready for Contributors to preview, edit, or publish.
     */
    public function createRecipeResponse(string $prompt, array $options = []): array
    {
        $recipe = $this->craftRecipeFromPrompt($prompt, $options);

        $tagsText = empty($recipe['tags']) ? 'Balanced' : implode(', ', $recipe['tags']);
        $reply = sprintf(
            "I crafted a complete recipe for **%s** (%s · %d kcal · %dg protein · %dg carbs · %dg fat, %d servings). You can auto-fill the Contributor Recipe Form or publish it directly to your collection!",
            $recipe['title'],
            $tagsText,
            $recipe['calories'],
            $recipe['protein'],
            $recipe['carbs'],
            $recipe['fat'],
            $recipe['servings']
        );

        return [
            'intent' => 'create',
            'provider' => 'Dietora (Free Culinary AI)',
            'reply' => $reply,
            'matches' => [],
            'generated_recipe' => $recipe,
            'follow_up_suggestions' => [
                'Make it higher protein (+15g)',
                'Make it vegan & dairy-free',
                'Lower calories under 350 kcal',
                'Adjust for 4 servings',
            ],
        ];
    }

    /**
     * Refine a previously generated recipe based on a follow-up request.
     */
    public function refineRecipe(string $instruction, array $recipe): array
    {
        $lower = Str::lower($instruction);
        $updated = $recipe;
        $notes = [];

        // Adjust servings
        if (preg_match('/(\d+)\s*servings?/i', $instruction, $m)) {
            $newServings = max(1, min(12, (int) $m[1]));
            $updated['servings'] = $newServings;
            $notes[] = "updated servings to {$newServings}";
        }

        // Convert to Vegan / Dairy-Free
        if (Str::contains($lower, ['vegan', 'plant-based', 'plant based'])) {
            $updated['tags'] = array_values(array_unique(array_merge(
                array_diff($updated['tags'] ?? [], ['Keto']),
                ['Vegan', 'Dairy-Free']
            )));
            $updated['ingredients'] = array_map(function ($ing) {
                $ing = preg_replace('/\b(chicken breast|chicken|salmon|turkey|beef|shrimp|fish|tuna)\b/i', 'organic extra-firm tofu', $ing);
                $ing = preg_replace('/\b(eggs?|egg whites?)\b/i', 'chickpea flour & turmeric scramble mix', $ing);
                $ing = preg_replace('/\b(feta cheese|parmesan cheese|parmesan|greek yogurt|yogurt|butter|milk|cream|honey)\b/i', 'plant-based alternative', $ing);
                return $ing;
            }, $updated['ingredients'] ?? []);
            if (!Str::contains(Str::lower($updated['title'] ?? ''), 'vegan')) {
                $updated['title'] = 'Plant-Based ' . ($updated['title'] ?? 'Bowl');
            }
            $updated['protein'] = max(12, (int) round(($updated['protein'] ?? 24) * 0.8));
            $notes[] = 'converted ingredients to 100% plant-based vegan';
        } elseif (Str::contains($lower, ['dairy-free', 'dairy free', 'no dairy'])) {
            $updated['tags'] = array_values(array_unique(array_merge($updated['tags'] ?? [], ['Dairy-Free'])));
            $updated['ingredients'] = array_map(function ($ing) {
                return preg_replace('/\b(feta cheese|parmesan cheese|parmesan|greek yogurt|yogurt|butter|cheese|milk|cream)\b/i', 'olive oil or dairy-free alternative', $ing);
            }, $updated['ingredients'] ?? []);
            $notes[] = 'removed dairy ingredients';
        }

        // Gluten-Free
        if (Str::contains($lower, ['gluten-free', 'gluten free', 'no gluten'])) {
            $updated['tags'] = array_values(array_unique(array_merge($updated['tags'] ?? [], ['Gluten-Free'])));
            $updated['ingredients'] = array_map(function ($ing) {
                $ing = preg_replace('/\b(sourdough bread|whole wheat pasta|pasta|bread|pita|flour tortillas?)\b/i', 'gluten-free quinoa or rice base', $ing);
                $ing = preg_replace('/\bsoy sauce\b/i', 'gluten-free tamari', $ing);
                return $ing;
            }, $updated['ingredients'] ?? []);
            $notes[] = 'made ingredients gluten-free';
        }

        // Keto / Low Carb
        if (Str::contains($lower, ['keto', 'low carb', 'low-carb'])) {
            $updated['tags'] = array_values(array_unique(array_merge($updated['tags'] ?? [], ['Keto', 'Low Carb'])));
            $updated['carbs'] = min(14, (int) round(($updated['carbs'] ?? 30) * 0.35));
            $updated['fat'] = max(18, (int) round(($updated['fat'] ?? 14) * 1.35));
            $updated['calories'] = (int) round(($updated['protein'] ?? 25) * 4 + $updated['carbs'] * 4 + $updated['fat'] * 9);
            $updated['ingredients'] = array_map(function ($ing) {
                return preg_replace('/\b(brown rice|quinoa|jasmine rice|oats|sweet potato|pasta|bread|sourdough|honey)\b/i', 'cauliflower rice & leafy greens', $ing);
            }, $updated['ingredients'] ?? []);
            $notes[] = 'adjusted macros & swaps for Keto / Low Carb';
        }

        // Higher Protein
        if (Str::contains($lower, ['high protein', 'higher protein', 'more protein', 'boost protein', '+15g', 'protein'])) {
            $updated['tags'] = array_values(array_unique(array_merge($updated['tags'] ?? [], ['High Protein'])));
            $updated['protein'] = (int) ($updated['protein'] ?? 22) + 15;
            $updated['calories'] = (int) ($updated['calories'] ?? 360) + 60;
            $updated['ingredients'][] = '2 tbsp hemp hearts or extra lean protein boost';
            $notes[] = 'boosted protein by +15g';
        }

        // Lower Calories
        if (preg_match('/(?:under|below|max|less than|<)\s*(\d{3})\s*(?:kcal|cal|calories)?/i', $instruction, $m) || Str::contains($lower, ['lower cal', 'lighter', 'fewer calories', 'low cal'])) {
            $targetCal = isset($m[1]) ? max(180, (int) $m[1] - 20) : max(220, (int) round(($updated['calories'] ?? 420) * 0.78));
            $currentCal = max(1, (int) ($updated['calories'] ?? 400));
            $ratio = min(0.9, $targetCal / $currentCal);
            $updated['calories'] = $targetCal;
            $updated['carbs'] = max(6, (int) round(($updated['carbs'] ?? 30) * $ratio));
            $updated['fat'] = max(5, (int) round(($updated['fat'] ?? 15) * $ratio));
            $notes[] = "trimmed portion & fats to {$targetCal} kcal";
        }

        // Spicy
        if (Str::contains($lower, ['spicy', 'chili', 'heat', 'kick'])) {
            $updated['ingredients'][] = '1 tsp crushed red chili flakes & smoked paprika';
            $updated['instructions'][] = 'Finish with chili flakes and extra cracked black pepper for a spicy kick.';
            $notes[] = 'added spicy chili & smoked paprika finish';
        }

        if (empty($notes)) {
            $updated['description'] = ($updated['description'] ?? '') . ' Refined with chef-balanced seasoning and portioning.';
            $notes[] = 'polished recipe description and balance';
        }

        return [
            'intent' => 'create',
            'provider' => 'Dietora (Free Culinary AI)',
            'reply' => 'Updated **' . ($updated['title'] ?? 'your recipe') . '**: ' . implode(', ', $notes) . '.',
            'matches' => [],
            'generated_recipe' => $updated,
            'follow_up_suggestions' => [
                'Make it gluten-free',
                'Add a spicy kick',
                'Adjust for 4 servings',
                'Lower calories under 350 kcal',
            ],
        ];
    }

    protected function looksLikeCreateIntent(string $message): bool
    {
        $lower = Str::lower($message);
        $createPhrases = [
            'make a ', 'make me ', 'make recipe', 'create a ', 'create recipe', 'generate ',
            'craft a ', 'invent ', 'write a recipe', 'build a recipe', 'design a recipe',
            'add recipe', 'new recipe', 'recipe to add', 'for contributor', 'cook up a',
        ];
        foreach ($createPhrases as $phrase) {
            if (Str::contains($lower, $phrase)) {
                return true;
            }
        }
        return false;
    }

    protected function looksLikeRefineIntent(string $message): bool
    {
        $lower = Str::lower($message);
        $refinePhrases = [
            'make it ', 'adjust ', 'more protein', '+15g', 'lower cal', 'fewer cal',
            'convert to', 'swap ', 'without ', 'add spicy', 'spicy kick', 'servings',
        ];
        foreach ($refinePhrases as $phrase) {
            if (Str::contains($lower, $phrase)) {
                return true;
            }
        }
        return false;
    }

    protected function isBroadBrowseQuery(string $query): bool
    {
        $lower = Str::lower(trim($query));
        return $lower === '' || in_array($lower, ['all', 'recipes', 'show recipes', 'recommend recipes', 'popular', 'best', 'healthy recipes'], true);
    }

    protected function parseQuery(string $query, array $options = []): array
    {
        $lower = Str::lower($query);

        // Category
        $category = $options['category'] ?? null;
        foreach (['Breakfast', 'Lunch', 'Dinner', 'Snack', 'Dessert'] as $cat) {
            if (Str::contains($lower, Str::lower($cat))) {
                $category = $cat;
                break;
            }
        }
        if (!$category && Str::contains($lower, ['morning', 'brunch', 'oat', 'smoothie'])) {
            $category = 'Breakfast';
        } elseif (!$category && Str::contains($lower, ['sweet', 'treat', 'cake', 'cookie', 'chocolate'])) {
            $category = 'Dessert';
        }

        // Tags
        $tagMap = [
            'Vegan' => ['vegan', 'plant-based', 'plant based', 'meatless'],
            'Keto' => ['keto', 'ketogenic'],
            'Low Carb' => ['low carb', 'low-carb'],
            'High Protein' => ['high protein', 'high-protein', 'protein', 'muscle', 'workout'],
            'Gluten-Free' => ['gluten-free', 'gluten free', 'celiac'],
            'Dairy-Free' => ['dairy-free', 'dairy free', 'lactose'],
            'Mediterranean' => ['mediterranean', 'greek'],
        ];

        $tags = [];
        foreach ($tagMap as $tag => $keywords) {
            foreach ($keywords as $kw) {
                if (Str::contains($lower, $kw)) {
                    $tags[] = $tag;
                    break;
                }
            }
        }
        if (!empty($options['tags']) && is_array($options['tags'])) {
            $tags = array_values(array_unique(array_merge($tags, $options['tags'])));
        }

        // Max calories
        $maxCalories = !empty($options['max_calories']) ? (int) $options['max_calories'] : null;
        if (preg_match('/(?:under|below|less than|max|<|<=)\s*(\d{2,4})\s*(?:kcal|cal|calories)?/i', $query, $m)) {
            $maxCalories = (int) $m[1];
        } elseif (Str::contains($lower, ['low calorie', 'low-calorie', 'light meal', 'weight loss'])) {
            $maxCalories = $maxCalories ?? 350;
        }

        // Max prep+cook time
        $maxTime = null;
        if (preg_match('/(?:under|within|in|less than|<)\s*(\d{1,3})\s*(?:min|mins|minutes)/i', $query, $m)) {
            $maxTime = (int) $m[1];
        } elseif (Str::contains($lower, ['quick', 'fast', '15 min', '10 min', 'easy'])) {
            $maxTime = 20;
        }

        // Ingredients & food keywords
        $knownFoods = [
            'salmon', 'chicken', 'tofu', 'avocado', 'quinoa', 'chickpea', 'chickpeas', 'spinach',
            'egg', 'eggs', 'berry', 'berries', 'blueberry', 'acai', 'oats', 'oatmeal', 'tuna',
            'shrimp', 'turkey', 'lentil', 'lentils', 'paneer', 'broccoli', 'tomato', 'tomatoes',
            'cucumber', 'coconut', 'curry', 'salad', 'stew', 'stir-fry', 'stir fry', 'bowl',
            'toast', 'sourdough', 'cocoa', 'chocolate', 'date', 'dates', 'almond', 'rice', 'pasta',
            'asparagus', 'garlic', 'ginger', 'turmeric', 'lemon', 'mushroom', 'sweet potato',
        ];

        $ingredients = [];
        foreach ($knownFoods as $food) {
            if (Str::contains($lower, $food)) {
                $ingredients[] = $food;
            }
        }

        // General words fallback
        $stopWords = [
            'find', 'me', 'a', 'an', 'the', 'with', 'for', 'and', 'or', 'under', 'below', 'less',
            'than', 'kcal', 'cal', 'calories', 'recipe', 'recipes', 'meal', 'meals', 'dish', 'food',
            'healthy', 'quick', 'make', 'create', 'suggest', 'recommend', 'show', 'what', 'can', 'i',
            'cook', 'using', 'have', 'high', 'low', 'free', 'minutes', 'mins', 'min', 'please',
        ];
        $tokens = preg_split('/[^a-z0-9]+/i', $lower, -1, PREG_SPLIT_NO_EMPTY);
        $keywords = array_values(array_filter($tokens, fn ($t) => strlen($t) > 2 && !in_array($t, $stopWords, true) && !is_numeric($t)));

        return [
            'category' => $category,
            'tags' => array_values(array_unique($tags)),
            'max_calories' => $maxCalories,
            'max_time' => $maxTime,
            'ingredients' => array_values(array_unique($ingredients)),
            'keywords' => array_values(array_unique($keywords)),
        ];
    }

    protected function mergeCatalog(array $contextRecipes): array
    {
        $merged = [];
        $seenTitles = [];

        foreach (array_merge($contextRecipes, $this->defaultCatalog) as $item) {
            if (!is_array($item) || empty($item['title'])) {
                continue;
            }
            $key = Str::lower(trim($item['title']));
            if (isset($seenTitles[$key])) {
                continue;
            }
            $seenTitles[$key] = true;
            $merged[] = $item;
        }

        return $merged;
    }

    protected function scoreRecipe(array $recipe, array $parsed): array
    {
        $score = 0;
        $reasons = [];

        $title = Str::lower($recipe['title'] ?? '');
        $desc = Str::lower($recipe['description'] ?? '');
        $cat = $recipe['category'] ?? '';
        $tags = array_map(fn ($t) => Str::lower($t), $recipe['tags'] ?? []);
        $ingText = Str::lower(implode(' ', array_map(function ($i) {
            return is_array($i) ? (($i['name'] ?? '') . ' ' . ($i['unit'] ?? '')) : (string) $i;
        }, $recipe['ingredients'] ?? [])));

        if ($parsed['category']) {
            if (Str::lower($cat) === Str::lower($parsed['category'])) {
                $score += 25;
                $reasons[] = $cat;
            } else {
                $score -= 5;
            }
        }

        foreach ($parsed['tags'] as $wantedTag) {
            $wantedLower = Str::lower($wantedTag);
            if (in_array($wantedLower, $tags, true)) {
                $score += 22;
                $reasons[] = $wantedTag;
            } elseif ($wantedTag === 'High Protein' && ($recipe['protein'] ?? 0) >= 20) {
                $score += 18;
                $reasons[] = ($recipe['protein'] ?? 0) . 'g protein';
            } elseif ($wantedTag === 'Low Carb' && ($recipe['carbs'] ?? 99) <= 20) {
                $score += 15;
                $reasons[] = 'Low carb';
            }
        }

        if ($parsed['max_calories']) {
            $cals = (int) ($recipe['calories'] ?? 0);
            if ($cals > 0 && $cals <= $parsed['max_calories']) {
                $score += 16;
                $reasons[] = "{$cals} kcal";
            } elseif ($cals > $parsed['max_calories']) {
                $score -= 20;
            }
        }

        if ($parsed['max_time']) {
            $totalTime = (int) ($recipe['prepTime'] ?? 15) + (int) ($recipe['cookTime'] ?? 0);
            if ($totalTime <= $parsed['max_time']) {
                $score += 12;
                $reasons[] = "{$totalTime}m total";
            } else {
                $score -= 10;
            }
        }

        foreach ($parsed['ingredients'] as $ing) {
            $needle = rtrim($ing, 's');
            if (Str::contains($title, $needle) || Str::contains($ingText, $needle) || Str::contains($desc, $needle)) {
                $score += 24;
                $reasons[] = "Has {$ing}";
            }
        }

        foreach ($parsed['keywords'] as $kw) {
            if (Str::contains($title, $kw)) {
                $score += 15;
            } elseif (Str::contains($desc, $kw) || Str::contains($ingText, $kw)) {
                $score += 8;
            }
        }

        return [
            'score' => max(0, $score),
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    protected function buildFinderReply(string $query, array $parsed, array $matches, ?array $generated): string
    {
        if (count($matches) > 0 && $generated === null) {
            $count = count($matches);
            $names = implode(', ', array_map(fn ($m) => "**{$m['title']}**", array_slice($matches, 0, 3)));
            return "I found {$count} great BiteWise recipe match" . ($count > 1 ? 'es' : '') . " for you ({$names}). Click any card below to inspect macros, ingredients, and instructions!";
        }

        if (count($matches) > 0 && $generated !== null) {
            return "I found " . count($matches) . " close catalog match(es) and also crafted a custom **{$generated['title']}** ({$generated['calories']} kcal · {$generated['protein']}g protein) tailored to your request!";
        }

        if ($generated !== null) {
            return "No exact catalog match had all your criteria, so I crafted a custom **{$generated['title']}** ({$generated['calories']} kcal · {$generated['protein']}g protein) specifically for your prompt!";
        }

        return "Here are some top-rated BiteWise recipes you might enjoy. Try adding ingredients like *salmon*, *tofu*, *chickpeas*, or calorie targets like *under 350 kcal*!";
    }

    protected function buildFinderSuggestions(array $parsed): array
    {
        $suggestions = [
            'High protein dinner under 450 kcal',
            'Quick 15-minute vegan breakfast',
            'What can I make with chickpeas & spinach?',
            'Low-carb keto lunch with chicken',
        ];
        if (!empty($parsed['category'])) {
            $suggestions[0] = 'Quick ' . Str::lower($parsed['category']) . ' under 350 kcal';
        }
        return $suggestions;
    }

    /**
     * Craft a realistic, structured BiteWise recipe from natural language prompt + options.
     */
    protected function craftRecipeFromPrompt(string $prompt, array $options = []): array
    {
        $parsed = $this->parseQuery($prompt, $options);
        $lower = Str::lower($prompt);

        $isVegan = in_array('Vegan', $parsed['tags'], true);
        $isKeto = in_array('Keto', $parsed['tags'], true) || in_array('Low Carb', $parsed['tags'], true);
        $isHighProtein = in_array('High Protein', $parsed['tags'], true);
        $isGlutenFree = in_array('Gluten-Free', $parsed['tags'], true);
        $isDairyFree = $isVegan || in_array('Dairy-Free', $parsed['tags'], true);

        $category = $parsed['category'] ?? $this->inferCategory($lower);
        $servings = max(1, min(12, (int) ($options['servings'] ?? ($this->extractServings($prompt) ?? 2))));

        // Pick primary protein / base profile
        $profile = $this->selectCulinaryProfile($lower, $category, $isVegan, $isKeto, $isHighProtein);

        // Apply dietary modifications cleanly
        $tags = array_values(array_unique(array_merge($profile['tags'], $parsed['tags'])));
        if ($isVegan) {
            $tags = array_values(array_diff($tags, ['Keto']));
            if (!in_array('Vegan', $tags, true)) {
                $tags[] = 'Vegan';
            }
            if (!in_array('Dairy-Free', $tags, true)) {
                $tags[] = 'Dairy-Free';
            }
        }

        $calories = $profile['calories'];
        $protein = $profile['protein'];
        $carbs = $profile['carbs'];
        $fat = $profile['fat'];

        if ($isHighProtein && $protein < 28) {
            $protein += 12;
            $calories += 48;
        }
        if ($isKeto && $carbs > 16) {
            $carbs = 12;
            $fat += 6;
        }
        if ($parsed['max_calories'] && $calories > $parsed['max_calories']) {
            $target = max(180, $parsed['max_calories'] - 25);
            $ratio = $target / max(1, $calories);
            $calories = $target;
            $carbs = max(6, (int) round($carbs * $ratio));
            $fat = max(5, (int) round($fat * $ratio));
            $protein = max(10, (int) round($protein * max(0.82, $ratio)));
        }

        $prepTime = $profile['prepTime'];
        $cookTime = $profile['cookTime'];
        if ($parsed['max_time'] && ($prepTime + $cookTime) > $parsed['max_time']) {
            $prepTime = max(5, (int) floor($parsed['max_time'] * 0.4));
            $cookTime = max(0, $parsed['max_time'] - $prepTime);
        }

        // Incorporate any extra requested ingredients from prompt
        $ingredients = $profile['ingredients'];
        foreach ($parsed['ingredients'] as $ing) {
            $alreadyHas = collect($ingredients)->contains(fn ($line) => Str::contains(Str::lower($line), rtrim($ing, 's')));
            if (!$alreadyHas && count($ingredients) < 8) {
                $ingredients[] = '1/2 cup fresh ' . $ing . ' (prepped to taste)';
            }
        }

        if ($isGlutenFree && !in_array('Gluten-Free', $tags, true)) {
            $tags[] = 'Gluten-Free';
        }
        if ($isDairyFree && !in_array('Dairy-Free', $tags, true)) {
            $tags[] = 'Dairy-Free';
        }

        // Limit tags to BiteWise Contributor Studio supported checkboxes
        $allowedTags = ['Keto', 'Vegan', 'High Protein', 'Gluten-Free', 'Low Carb', 'Dairy-Free'];
        $tags = array_values(array_intersect($tags, $allowedTags));

        return [
            'id' => 'ai-' . substr(md5($prompt . microtime(true)), 0, 8),
            'title' => $profile['title'],
            'category' => $category,
            'servings' => $servings,
            'prepTime' => $prepTime,
            'cookTime' => $cookTime,
            'calories' => $calories,
            'protein' => $protein,
            'carbs' => $carbs,
            'fat' => $fat,
            'imageUrl' => $profile['imageUrl'],
            'description' => $profile['description'],
            'tags' => $tags,
            'ingredients' => $ingredients,
            'instructions' => $profile['instructions'],
            'visibility' => 'public',
            'author' => 'Dietora AI',
            'is_ai_generated' => true,
        ];
    }

    protected function inferCategory(string $lower): string
    {
        if (Str::contains($lower, ['oat', 'egg', 'toast', 'pancake', 'smoothie', 'breakfast', 'morning'])) {
            return 'Breakfast';
        }
        if (Str::contains($lower, ['snack', 'bite', 'energy', 'dip', 'hummus'])) {
            return 'Snack';
        }
        if (Str::contains($lower, ['dessert', 'cake', 'cookie', 'pudding', 'brownie', 'sweet'])) {
            return 'Dessert';
        }
        if (Str::contains($lower, ['salad', 'wrap', 'sandwich', 'lunch', 'bowl'])) {
            return 'Lunch';
        }
        return 'Dinner';
    }

    protected function extractServings(string $prompt): ?int
    {
        if (preg_match('/(\d+)\s*servings?/i', $prompt, $m)) {
            return (int) $m[1];
        }
        return null;
    }

    protected function selectCulinaryProfile(string $lower, string $category, bool $isVegan, bool $isKeto, bool $isHighProtein): array
    {
        if (Str::contains($lower, ['salmon', 'fish', 'cod', 'tuna'])) {
            return [
                'title' => $isKeto ? 'Garlic Herb Butter Salmon & Zoodles' : 'Lemon Herb Wild Salmon & Quinoa Greens',
                'tags' => $isKeto ? ['High Protein', 'Keto', 'Low Carb', 'Gluten-Free'] : ['High Protein', 'Gluten-Free', 'Dairy-Free'],
                'calories' => $isKeto ? 430 : 440,
                'protein' => 38,
                'carbs' => $isKeto ? 9 : 28,
                'fat' => $isKeto ? 26 : 19,
                'prepTime' => 10,
                'cookTime' => 15,
                'imageUrl' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=700&auto=format&fit=crop&q=80',
                'description' => 'Wild salmon fillet seared with crushed garlic, lemon zest, and fresh herbs over vibrant greens.',
                'ingredients' => [
                    '2 wild salmon fillets (170g each)',
                    $isKeto ? '2 cups spiralized zucchini noodles' : '1 cup cooked tri-color quinoa',
                    '1 bunch asparagus spears, trimmed',
                    '2 tbsp extra virgin olive oil',
                    '2 cloves garlic, minced & 1 fresh lemon, zested and juiced',
                    '1 tbsp chopped fresh dill & sea salt to taste',
                ],
                'instructions' => [
                    'Pat salmon fillets dry and season generously with garlic, lemon zest, sea salt, and black pepper.',
                    'Heat olive oil in a large skillet over medium-high heat and sear salmon 4 minutes per side until flaky.',
                    $isKeto ? 'Toss zucchini noodles and asparagus in the warm pan for 3 minutes with lemon juice.' : 'Saute asparagus in the pan for 4 minutes and serve alongside warm quinoa.',
                    'Garnish with fresh dill and an extra squeeze of lemon before serving.',
                ],
            ];
        }

        if ($isVegan || Str::contains($lower, ['tofu', 'chickpea', 'lentil', 'vegan', 'plant'])) {
            if ($category === 'Breakfast') {
                return [
                    'title' => 'Protein Berry Chia & Almond Smoothie Bowl',
                    'tags' => ['Vegan', 'High Protein', 'Gluten-Free', 'Dairy-Free'],
                    'calories' => 330,
                    'protein' => 22,
                    'carbs' => 38,
                    'fat' => 10,
                    'prepTime' => 8,
                    'cookTime' => 0,
                    'imageUrl' => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=700&auto=format&fit=crop&q=80',
                    'description' => 'Velvety plant-protein berry smoothie bowl layered with chia seeds, toasted almonds, and hemp hearts.',
                    'ingredients' => [
                        '1 cup frozen mixed berries & 1/2 frozen banana',
                        '1 scoop vanilla plant protein powder',
                        '3/4 cup unsweetened almond milk',
                        '1 tbsp organic chia seeds & 1 tbsp hemp hearts',
                        '1 tbsp sliced toasted almonds',
                    ],
                    'instructions' => [
                        'Blend frozen berries, banana, plant protein powder, and almond milk until thick and creamy.',
                        'Pour into a chilled serving bowl.',
                        'Top neatly with chia seeds, hemp hearts, toasted almonds, and extra berries.',
                    ],
                ];
            }

            if ($category === 'Snack' || $category === 'Dessert') {
                return [
                    'title' => 'Matcha Cocoa Plant Protein Bites',
                    'tags' => ['Vegan', 'High Protein', 'Gluten-Free', 'Dairy-Free'],
                    'calories' => 185,
                    'protein' => 11,
                    'carbs' => 18,
                    'fat' => 8,
                    'prepTime' => 10,
                    'cookTime' => 0,
                    'imageUrl' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=700&auto=format&fit=crop&q=80',
                    'description' => 'No-bake antioxidant-rich plant protein bites naturally sweetened with Medjool dates and almond butter.',
                    'ingredients' => [
                        '1 cup pitted Medjool dates',
                        '1/2 cup creamy almond butter',
                        '2 scoops plant-based vanilla or chocolate protein powder',
                        '2 tbsp rolled gluten-free oats & 1 tbsp chia seeds',
                        '1 tbsp raw cacao powder',
                    ],
                    'instructions' => [
                        'Pulse Medjool dates and almond butter in a food processor until smooth.',
                        'Add protein powder, oats, chia seeds, and cacao powder; blend until a pliable dough forms.',
                        'Roll into 10 bite-sized balls and chill for 15 minutes before serving.',
                    ],
                ];
            }

            return [
                'title' => Str::contains($lower, 'curry') ? 'Spiced Coconut Chickpea & Spinach Curry' : 'Crispy Herb Tofu & Rainbow Chickpea Bowl',
                'tags' => ['Vegan', 'High Protein', 'Gluten-Free', 'Dairy-Free'],
                'calories' => 375,
                'protein' => 22,
                'carbs' => 42,
                'fat' => 13,
                'prepTime' => 12,
                'cookTime' => 15,
                'imageUrl' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80',
                'description' => 'Protein-packed plant-based bowl featuring golden seared tofu, spiced chickpeas, baby spinach, and lemon-tahini drizzle.',
                'ingredients' => [
                    '200g extra-firm organic tofu, cubed',
                    '1 cup cooked chickpeas, rinsed and patted dry',
                    '2 cups fresh baby spinach & shredded red cabbage',
                    '1 tsp smoked paprika, cumin, & garlic powder',
                    '2 tbsp lemon-tahini dressing & 1 tbsp olive oil',
                ],
                'instructions' => [
                    'Toss tofu cubes and chickpeas with smoked paprika, cumin, garlic powder, and olive oil.',
                    'Sear in a hot non-stick skillet for 8-10 minutes until golden and crisp.',
                    'Arrange baby spinach and red cabbage in bowls, top with warm tofu and chickpeas, and drizzle with lemon-tahini.',
                ],
            ];
        }

        if ($category === 'Breakfast') {
            return [
                'title' => $isKeto ? 'Spinach Feta Avocado Egg Skillet' : 'High-Protein Avocado Egg & Herb Toast',
                'tags' => $isKeto ? ['Keto', 'Low Carb', 'High Protein', 'Gluten-Free'] : ['High Protein'],
                'calories' => $isKeto ? 340 : 370,
                'protein' => 24,
                'carbs' => $isKeto ? 8 : 26,
                'fat' => 22,
                'prepTime' => 8,
                'cookTime' => 8,
                'imageUrl' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=700&auto=format&fit=crop&q=80',
                'description' => 'Savory high-protein breakfast pairing pasture-raised eggs, creamy avocado, baby spinach, and cracked black pepper.',
                'ingredients' => [
                    '3 pasture-raised eggs',
                    '1/2 ripe Haas avocado, sliced',
                    '1 cup fresh baby spinach',
                    $isKeto ? '2 tbsp crumbled feta cheese' : '2 slices toasted whole-grain sourdough',
                    '1 tsp extra virgin olive oil & chili flakes',
                ],
                'instructions' => [
                    'Warm olive oil in a skillet over medium heat and wilt baby spinach for 1 minute.',
                    'Crack eggs into the skillet and cook gently for 4-5 minutes until whites are set.',
                    $isKeto ? 'Top with sliced avocado, crumbled feta, and chili flakes.' : 'Serve over warm toasted sourdough with sliced avocado and chili flakes.',
                ],
            ];
        }

        if ($category === 'Snack' || $category === 'Dessert') {
            return [
                'title' => 'Greek Yogurt Berry & Walnut Protein Parfait',
                'tags' => ['High Protein', 'Gluten-Free', 'Low Carb'],
                'calories' => 240,
                'protein' => 22,
                'carbs' => 16,
                'fat' => 9,
                'prepTime' => 6,
                'cookTime' => 0,
                'imageUrl' => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=700&auto=format&fit=crop&q=80',
                'description' => 'Creamy high-protein Greek yogurt layered with antioxidant berries, crushed walnuts, and a touch of cinnamon.',
                'ingredients' => [
                    '1 cup 0% or 2% plain Greek yogurt',
                    '1/2 cup fresh blueberries and sliced strawberries',
                    '2 tbsp chopped walnuts & 1 tsp chia seeds',
                    '1/2 tsp Ceylon cinnamon & 1 tsp raw honey (optional)',
                ],
                'instructions' => [
                    'Whisk Greek yogurt with Ceylon cinnamon until silky.',
                    'Layer yogurt and fresh berries in a glass or bowl.',
                    'Finish with chopped walnuts, chia seeds, and a light drizzle of honey.',
                ],
            ];
        }

        // Default savory High-Protein Chicken / Mediterranean Bowl
        return [
            'title' => Str::contains($lower, ['pasta', 'tuscan']) ? 'Tuscan Garlic Chicken & Spinach Skillet' : 'Mediterranean Herb Chicken & Power Bowl',
            'tags' => $isKeto ? ['High Protein', 'Keto', 'Low Carb', 'Gluten-Free'] : ['High Protein', 'Gluten-Free'],
            'calories' => $isKeto ? 410 : 445,
            'protein' => 42,
            'carbs' => $isKeto ? 11 : 32,
            'fat' => 17,
            'prepTime' => 12,
            'cookTime' => 15,
            'imageUrl' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=700&auto=format&fit=crop&q=80',
            'description' => 'Juicy oregano-garlic chicken breast seared to golden perfection and paired with crisp greens, tomatoes, and lemon olive oil.',
            'ingredients' => [
                '300g boneless skinless chicken breast, sliced',
                $isKeto ? '2 cups sauteed cauliflower rice & baby spinach' : '1 cup cooked quinoa or brown rice',
                '1 cup halved cherry tomatoes & diced cucumber',
                '2 tbsp extra virgin olive oil & 2 cloves minced garlic',
                '1 tsp dried oregano, 1 tbsp lemon juice, sea salt & pepper',
            ],
            'instructions' => [
                'Season chicken slices with oregano, minced garlic, lemon juice, olive oil, salt, and pepper.',
                'Sear in a hot skillet for 5-6 minutes per side until cooked through and golden.',
                'Assemble bowls with the base, cherry tomatoes, cucumber, and sliced warm chicken.',
                'Drizzle pan juices and extra lemon on top before serving.',
            ],
        ];
    }

    /**
     * Optionally call a free-tier LLM if the developer added GROQ_API_KEY or GEMINI_API_KEY in .env.
     * Falls back cleanly to null if not configured or on any network/SSL error.
     */
    protected function tryOptionalFreeLlmCreate(string $prompt, array $options = []): ?array
    {
        $groqKey = config('services.groq.key') ?: env('GROQ_API_KEY');
        $geminiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($groqKey) && empty($geminiKey)) {
            return null;
        }

        $systemPrompt = 'You are Dietora, the BiteWise AI Culinary Chef. Return ONLY valid JSON (no markdown) with keys: title, category (Breakfast|Lunch|Dinner|Snack|Dessert), servings (int), prepTime (int), cookTime (int), calories (int), protein (int), carbs (int), fat (int), description (string), tags (array from: Keto, Vegan, High Protein, Gluten-Free, Low Carb, Dairy-Free), ingredients (array of strings), instructions (array of strings).';
        $userPrompt = "Create a healthy recipe for: {$prompt}";
        if (!empty($options['category'])) {
            $userPrompt .= " Category: {$options['category']}.";
        }
        if (!empty($options['max_calories'])) {
            $userPrompt .= " Max calories: {$options['max_calories']} kcal.";
        }

        try {
            $rawText = null;
            if (!empty($groqKey)) {
                $resp = Http::timeout(8)->withToken($groqKey)->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'llama-3.1-8b-instant',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'temperature' => 0.6,
                ]);
                if ($resp->successful()) {
                    $rawText = $resp->json('choices.0.message.content');
                    $provider = 'Groq Free Llama AI';
                }
            } elseif (!empty($geminiKey)) {
                $resp = Http::timeout(8)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$geminiKey}", [
                    'contents' => [[
                        'parts' => [['text' => $systemPrompt . "\n\n" . $userPrompt]],
                    ]],
                ]);
                if ($resp->successful()) {
                    $rawText = $resp->json('candidates.0.content.parts.0.text');
                    $provider = 'Google Gemini Free Tier';
                }
            }

            if (!$rawText) {
                return null;
            }

            $cleaned = preg_replace('/^```(?:json)?|```$/m', '', trim($rawText));
            $decoded = json_decode(trim($cleaned), true);
            if (!is_array($decoded) || empty($decoded['title']) || empty($decoded['ingredients']) || empty($decoded['instructions'])) {
                return null;
            }

            $allowedTags = ['Keto', 'Vegan', 'High Protein', 'Gluten-Free', 'Low Carb', 'Dairy-Free'];
            $recipe = [
                'id' => 'ai-' . substr(md5($decoded['title'] . microtime(true)), 0, 8),
                'title' => (string) $decoded['title'],
                'category' => in_array($decoded['category'] ?? '', ['Breakfast', 'Lunch', 'Dinner', 'Snack', 'Dessert'], true) ? $decoded['category'] : 'Dinner',
                'servings' => max(1, (int) ($decoded['servings'] ?? 2)),
                'prepTime' => max(0, (int) ($decoded['prepTime'] ?? 10)),
                'cookTime' => max(0, (int) ($decoded['cookTime'] ?? 15)),
                'calories' => max(50, (int) ($decoded['calories'] ?? 380)),
                'protein' => max(0, (int) ($decoded['protein'] ?? 20)),
                'carbs' => max(0, (int) ($decoded['carbs'] ?? 30)),
                'fat' => max(0, (int) ($decoded['fat'] ?? 12)),
                'imageUrl' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&auto=format&fit=crop&q=80',
                'description' => (string) ($decoded['description'] ?? 'Crafted by Dietora AI.'),
                'tags' => array_values(array_intersect((array) ($decoded['tags'] ?? []), $allowedTags)),
                'ingredients' => array_values(array_map('strval', (array) $decoded['ingredients'])),
                'instructions' => array_values(array_map('strval', (array) $decoded['instructions'])),
                'visibility' => 'public',
                'author' => 'Dietora AI',
                'is_ai_generated' => true,
            ];

            return [
                'provider' => $provider ?? 'Free AI Provider',
                'recipe' => $recipe,
                'reply' => "I crafted **{$recipe['title']}** ({$recipe['calories']} kcal · {$recipe['protein']}g protein) using {$provider}. Ready to auto-fill or publish!",
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }
}
