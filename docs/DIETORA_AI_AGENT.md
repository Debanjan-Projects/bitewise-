# Dietora · BiteWise Free AI Recipe Agent Documentation

**Dietora** is BiteWise's free, built-in AI culinary agent designed to help **Seekers and Public Visitors** discover recipes by natural-language queries and help **Contributors** craft, refine, and publish complete recipes directly into the Contributor Studio.

---

## 1. Key Capabilities

1. **100% Free & Zero-Setup by Default**
   - Runs locally inside the Laravel application (`App\Services\AiRecipeAgentService`) with no paid API keys, credit cards, or external dependencies required.
   - Optionally supports free-tier external LLMs (`GROQ_API_KEY` or `GEMINI_API_KEY` in `.env`) with automatic fallback to the local engine if keys are absent or a network request fails.
2. **Natural-Language Recipe Finder (`find` mode)**
   - Understands meal categories (`Breakfast`, `Lunch`, `Dinner`, `Snack`, `Dessert`), dietary tags (`Vegan`, `Keto`, `Low Carb`, `High Protein`, `Gluten-Free`, `Dairy-Free`, `Mediterranean`), calorie limits (e.g., `under 450 kcal`), prep/cook time limits (e.g., `quick`, `under 15 mins`), and ingredient lists.
   - Searches across BiteWise's catalog merged with live client-side recipes (`context_recipes`).
   - If catalog matches are sparse or missing requested ingredients, Dietora automatically crafts a tailored custom recipe.
3. **Structured Recipe Maker for Contributors (`create` mode)**
   - Generates complete, publication-ready recipes including `title`, `category`, `servings`, `prepTime`, `cookTime`, `calories`, `protein`, `carbs`, `fat`, `description`, `tags`, `ingredients`, `instructions`, and curated `imageUrl`.
   - Allows one-click **Auto-Fill Add Recipe Form** or **Publish to My Recipes** inside the Contributor Studio.
4. **Interactive Recipe Refiner (`refine` mode)**
   - Modifies a previously generated recipe in place via follow-up prompts (e.g., `"Make it vegan & dairy-free"`, `"Make it higher protein (+15g)"`, `"Make it keto low carb"`, `"Lower calories under 350 kcal"`, `"Make it gluten-free"`, `"Adjust for 4 servings"`, `"Add a spicy kick"`).

---

## 2. System Architecture

```mermaid
flowchart LR
    UI["Frontend UI<br/>(Floating Widget / Seeker / Contributor Studio)"] -->|"POST /ai-agent/chat<br/>{message, mode, context_recipes, current_recipe, options}"| CTRL["AiRecipeAgentController::chat"]
    CTRL --> SVC["AiRecipeAgentService::handle"]
    SVC -->|"Optional (if .env key set)"| LLM["Free-Tier LLM<br/>(Groq / Gemini)"]
    LLM -->|"Success"| RESP["Structured JSON Response"]
    LLM -->|"Not configured / Error"| ENGINE["Built-in Culinary AI Engine"]
    SVC --> ENGINE
    ENGINE -->|"mode: find"| FIND["parseQuery + mergeCatalog + scoreRecipe"]
    ENGINE -->|"mode: create"| CREATE["craftRecipeFromPrompt"]
    ENGINE -->|"mode: refine"| REFINE["refineRecipe"]
    FIND --> RESP
    CREATE --> RESP
    REFINE --> RESP
    RESP --> UI
```

---

## 3. File Inventory

| Layer | File | Responsibility |
| :--- | :--- | :--- |
| **Route** | `routes/web.php` | Registers `POST /ai-agent/chat` (`ai-agent.chat`). |
| **Controller** | `app/Http/Controllers/AiRecipeAgentController.php` | Validates requests, checks contributor/admin visibility permissions, delegates to `AiRecipeAgentService`. |
| **Core Service** | `app/Services/AiRecipeAgentService.php` | Intent detection, NLP query parsing, catalog merging & scoring, structured recipe generation, recipe refinement, optional LLM integration. |
| **Reusable UI Component** | `resources/views/components/ai-recipe-agent.blade.php` | Floating `"Ask Dietora"` button, chat drawer, mode tabs (`Find Recipes` / `Make Recipe`), quick chips, and inline recipe preview cards. |
| **Public Recipes Page** | `resources/views/recipes.blade.php` | `"Ask Dietora"` button in the search bar, `getBiteWiseRecipesContext()`, `onAiSelectRecipe()` opening `openRecipeModal()`. |
| **Welcome Page** | `resources/views/welcome.blade.php` | Includes `<x-ai-recipe-agent roleMode="finder" />`. |
| **Seeker Dashboard** | `resources/views/seeker/dashboard.blade.php` | Sidebar `"Dietora AI Finder"` link, `"Ask Dietora"` button, `onAiSelectRecipe()`, and `onAiSaveSeekerRecipe()` to save AI recipes to `recipesData` and favorites. |
| **Contributor Studio** | `resources/views/contributor/dashboard.blade.php` | Dedicated `"Dietora AI Studio"` tab (`#page-ai-assistant`), inline `"Generate with Dietora"` bar in `#page-add-recipe`, `onAiFillContributorForm()`, and `onAiPublishContributorRecipe()`. |
| **Feature Tests** | `tests/Feature/AiRecipeAgentTest.php` | Automated tests for validation, recipe finding, client context search, recipe creation, refinement, and UI rendering. |

---

## 4. API Endpoint Specification

### `POST /ai-agent/chat` (`route('ai-agent.chat')`)

#### Request Payload (JSON)

```json
{
  "message": "Create a high-protein garlic salmon dinner for 3 servings under 480 kcal",
  "mode": "create",
  "context_recipes": [],
  "current_recipe": null,
  "options": {
    "category": "Dinner",
    "servings": 3,
    "max_calories": 480,
    "tags": ["High Protein"]
  }
}
```

- `message` *(required, string, max 1000)*: Natural-language prompt from the user.
- `mode` *(optional, `auto` | `find` | `create` | `refine`, default `auto`)*: Explicit agent mode.
- `context_recipes` *(optional, array, max 100)*: Client-loaded recipes (e.g., from `localStorage` or `ALL_RECIPES`) merged into search.
- `current_recipe` *(optional, array)*: Last generated recipe object, used when refining.
- `options` *(optional, array)*: Structured filters (`category`, `servings`, `max_calories`, `tags`, `include_private`).

#### Response Payload (JSON)

```json
{
  "success": true,
  "data": {
    "intent": "create",
    "provider": "Dietora (Free Culinary AI)",
    "reply": "I crafted a complete recipe for **Lemon Herb Wild Salmon & Quinoa Greens**...",
    "matches": [],
    "generated_recipe": {
      "id": "ai-...",
      "title": "Lemon Herb Wild Salmon & Quinoa Greens",
      "category": "Dinner",
      "servings": 3,
      "prepTime": 10,
      "cookTime": 15,
      "calories": 440,
      "protein": 38,
      "carbs": 28,
      "fat": 19,
      "imageUrl": "https://images.unsplash.com/...",
      "description": "Wild salmon fillet seared with crushed garlic, lemon zest, and fresh herbs over vibrant greens.",
      "tags": ["High Protein", "Gluten-Free", "Dairy-Free"],
      "ingredients": ["..."],
      "instructions": ["..."],
      "visibility": "public",
      "author": "Dietora AI",
      "is_ai_generated": true
    },
    "follow_up_suggestions": [
      "Make it higher protein (+15g)",
      "Make it vegan & dairy-free",
      "Lower calories under 350 kcal",
      "Adjust for 4 servings"
    ]
  }
}
```

---

## 5. How the Internal Engine Works

### 5.1 Intent Detection (`AiRecipeAgentService::handle`)
- When `mode` is `find`, `create`, or `refine`, Dietora executes that pipeline directly.
- When `mode` is `auto`:
  - If `current_recipe` is present and the message matches refinement phrases (`make it `, `adjust `, `more protein`, `lower cal`, `swap `, `servings`, etc.), it calls `refineRecipe()`.
  - If the message contains creation phrases (`make a `, `create recipe`, `generate `, `craft a `, `write a recipe`, `add recipe`, etc.), it calls `createRecipeResponse()`.
  - Otherwise, it calls `findRecipesResponse()`.

### 5.2 Natural-Language Query Parser (`parseQuery`)
Extracts structured constraints from free text:
- **Category**: Matches `Breakfast`, `Lunch`, `Dinner`, `Snack`, `Dessert` (plus cues like `morning`/`smoothie` -> `Breakfast`).
- **Dietary Tags**: Maps synonyms (e.g., `plant-based` -> `Vegan`, `ketogenic` -> `Keto`, `muscle`/`workout` -> `High Protein`).
- **Calorie Bounds**: Regex matches `under|below|less than|max|<|<= NNN kcal/cal/calories` or keywords like `low calorie` / `weight loss` (defaults to `350`).
- **Time Bounds**: Regex matches `under|within|in|less than|< NN min/mins/minutes` or `quick` / `fast` (defaults to `20`).
- **Ingredients & Keywords**: Extracts known food terms (`salmon`, `chicken`, `tofu`, `chickpeas`, `quinoa`, `avocado`, `spinach`, etc.) and non-stopword tokens.

### 5.3 Catalog Merging & Scoring (`mergeCatalog`, `scoreRecipe`)
- Deduplicates `context_recipes` + `$defaultCatalog` by lowercase title.
- Filters out `private` recipes unless the authenticated user is a `contributor` or `admin`.
- Scores each recipe based on category (`+25`), matching tags (`+22`), calorie compliance (`+16` or `-20` penalty if over budget), time compliance (`+12`), ingredient matches (`+24`), and keyword matches (`+15` in title, `+8` in description/ingredients).
- Returns top 4 ranked matches, and falls back to `craftRecipeFromPrompt()` if no exact match meets the threshold.

### 5.4 Recipe Crafting & Refinement (`craftRecipeFromPrompt`, `refineRecipe`)
- **Crafting**: Selects a base culinary profile matching the requested protein/cuisine/category, adjusts macros and ingredient swaps for `Vegan`, `Keto`, `High Protein`, `Gluten-Free`, `Dairy-Free`, scales to `max_calories` and `max_time`, and appends any extra requested ingredients from the prompt.
- **Refining**: Transforms an existing `generated_recipe` array (e.g., replacing meat/dairy with tofu/plant-based alternatives for vegan requests, swapping grains for cauliflower rice for keto, incrementing protein by `+15g`, or scaling calories/servings).

---

## 6. Frontend Integration Hooks

The `<x-ai-recipe-agent roleMode="..." />` component integrates cleanly with any Blade view via optional global JavaScript hooks:

- `window.getBiteWiseRecipesContext()` -> Returns the current page's array of recipes so Dietora can search local/user-created recipes.
- `window.onAiSelectRecipe(recipe)` -> Triggered when the user clicks **Open Recipe** on a catalog match.
- `window.onAiSaveSeekerRecipe(recipe)` -> Used on Seeker Dashboard to save an AI-crafted recipe into `recipesData` and `userFavorites`.
- `window.onAiFillContributorForm(recipe)` -> Used on Contributor Studio to populate `#recipeForm` (`#recipeTitle`, `#recipeCategory`, `#recipeServings`, `#recipeCalories`, macros, dietary checkboxes, `#ingredientsList`, `#instructionsList`) and open `#page-add-recipe`.
- `window.onAiPublishContributorRecipe(recipe)` -> Used on Contributor Studio to publish an AI-crafted recipe straight into the contributor's `recipes` list and `localStorage`.
- `window.openBiteWiseAi(preferredMode, initialPrompt)` -> Programmatically opens the Dietora drawer in `'find'` or `'create'` mode.

---

## 7. Optional Free-Tier External LLM Setup

Dietora works out of the box with no keys. If you ever want responses enhanced by an external free-tier LLM, add either key to `.env` and clear config (`php artisan config:clear`):

```env
# Optional: Free tier from console.groq.com
GROQ_API_KEY=

# Optional: Free tier from aistudio.google.com
GEMINI_API_KEY=
```

If an external call times out (8s) or fails, Dietora automatically falls back to its built-in engine without interrupting the user.

---

## 8. Running Automated Tests

```bash
php artisan test --filter=AiRecipeAgentTest
```

Or run the entire test suite:

```bash
php artisan test
```
