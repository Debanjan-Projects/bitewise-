@props([
    'roleMode' => 'finder', // 'finder' | 'contributor'
])

<style>
  .bw-ai-fab {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 1040;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #1e4a3b 0%, #2e694e 100%);
    color: #ffffff;
    border: 1.5px solid rgba(217, 168, 75, 0.55);
    border-radius: 60px;
    padding: 13px 20px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 14px 32px rgba(19, 38, 32, 0.28);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .bw-ai-fab:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 40px rgba(19, 38, 32, 0.36);
  }
  .bw-ai-fab-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #d9a84b;
    color: #132620;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
  }
  .bw-ai-free-pill {
    background: rgba(217, 168, 75, 0.2);
    color: #f6d58e;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 2px 7px;
    border-radius: 20px;
  }

  .bw-ai-drawer {
    position: fixed;
    right: 24px;
    bottom: 84px;
    width: 420px;
    max-width: calc(100vw - 28px);
    height: 600px;
    max-height: calc(100vh - 110px);
    background: #fbf9f4;
    border: 1px solid #e2ddd3;
    border-radius: 24px;
    box-shadow: 0 28px 64px rgba(19, 38, 32, 0.28);
    z-index: 1050;
    display: none;
    flex-direction: column;
    overflow: hidden;
    font-family: inherit;
  }
  .bw-ai-drawer.open {
    display: flex;
    animation: bwAiPop 0.22s cubic-bezier(0.16, 1, 0.3, 1);
  }
  @keyframes bwAiPop {
    from { opacity: 0; transform: translateY(14px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }

  .bw-ai-header {
    background: linear-gradient(135deg, #132620 0%, #1e4a3b 100%);
    color: #ffffff;
    padding: 16px 18px 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .bw-ai-header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }
  .bw-ai-title-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .bw-ai-avatar {
    width: 36px;
    height: 36px;
    border-radius: 12px;
    background: linear-gradient(135deg, #d9a84b, #c49439);
    color: #132620;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }
  .bw-ai-header h4 {
    font-size: 15px;
    font-weight: 800;
    margin: 0;
    color: #ffffff;
  }
  .bw-ai-header p {
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.75);
    margin: 1px 0 0;
  }
  .bw-ai-close {
    background: rgba(255, 255, 255, 0.12);
    border: none;
    color: #ffffff;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
  }
  .bw-ai-close:hover {
    background: rgba(255, 255, 255, 0.24);
  }

  .bw-ai-mode-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
    background: rgba(0, 0, 0, 0.22);
    padding: 4px;
    border-radius: 12px;
  }
  .bw-ai-mode-tab {
    border: none;
    background: transparent;
    color: rgba(255, 255, 255, 0.78);
    font-size: 12px;
    font-weight: 700;
    padding: 7px 10px;
    border-radius: 9px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s;
  }
  .bw-ai-mode-tab.active {
    background: #d9a84b;
    color: #132620;
  }

  .bw-ai-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .bw-ai-msg {
    max-width: 92%;
    padding: 11px 14px;
    border-radius: 16px;
    font-size: 13px;
    line-height: 1.5;
    word-wrap: break-word;
  }
  .bw-ai-msg.user {
    align-self: flex-end;
    background: #1e4a3b;
    color: #ffffff;
    border-bottom-right-radius: 4px;
  }
  .bw-ai-msg.bot {
    align-self: flex-start;
    background: #ffffff;
    color: #1e2a2f;
    border: 1px solid #e6e1d8;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 8px rgba(30, 74, 59, 0.04);
  }

  .bw-ai-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 0 16px 10px;
  }
  .bw-ai-chip {
    background: #eef6f1;
    color: #1e4a3b;
    border: 1px solid rgba(46, 105, 78, 0.22);
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.18s;
  }
  .bw-ai-chip:hover {
    background: #1e4a3b;
    color: #ffffff;
  }

  .bw-ai-recipe-card {
    margin-top: 8px;
    background: #fbf9f4;
    border: 1px solid #e4dfd5;
    border-radius: 14px;
    padding: 11px;
    display: flex;
    flex-direction: column;
    gap: 7px;
  }
  .bw-ai-recipe-head {
    display: flex;
    gap: 10px;
    align-items: center;
  }
  .bw-ai-recipe-thumb {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
  }
  .bw-ai-recipe-title {
    font-size: 13px;
    font-weight: 800;
    color: #1e2a2f;
    line-height: 1.25;
  }
  .bw-ai-recipe-meta {
    font-size: 11px;
    color: #5e7178;
    margin-top: 2px;
  }
  .bw-ai-recipe-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
  }
  .bw-ai-tag {
    background: #e6f0ea;
    color: #1e4a3b;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 12px;
  }
  .bw-ai-card-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 2px;
  }
  .bw-ai-btn-sm {
    border: none;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.18s;
  }
  .bw-ai-btn-primary {
    background: #1e4a3b;
    color: #ffffff;
  }
  .bw-ai-btn-primary:hover { background: #143b2e; }
  .bw-ai-btn-gold {
    background: #d9a84b;
    color: #132620;
  }
  .bw-ai-btn-gold:hover { background: #c49439; }
  .bw-ai-btn-outline {
    background: #ffffff;
    color: #1e4a3b;
    border: 1px solid #d7d0c4;
  }
  .bw-ai-btn-outline:hover { background: #f0ede6; }

  .bw-ai-preview-details {
    margin-top: 6px;
    padding-top: 8px;
    border-top: 1px dashed #dcd6cb;
    font-size: 11.5px;
    color: #38464d;
  }
  .bw-ai-preview-details ul, .bw-ai-preview-details ol {
    padding-left: 16px;
    margin: 4px 0 8px;
  }

  .bw-ai-input-bar {
    padding: 12px 14px;
    background: #ffffff;
    border-top: 1px solid #e6e1d8;
    display: flex;
    gap: 8px;
    align-items: center;
  }
  .bw-ai-input {
    flex: 1;
    border: 1.5px solid #e2ddd3;
    border-radius: 12px;
    padding: 9px 12px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    color: #1e2a2f;
    background: #fbf9f4;
  }
  .bw-ai-input:focus {
    border-color: #2e694e;
    background: #ffffff;
  }
  .bw-ai-send {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    border: none;
    background: #1e4a3b;
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .bw-ai-send:disabled {
    opacity: 0.55;
    cursor: not-allowed;
  }
</style>

<button type="button" class="bw-ai-fab" id="bwAiFabBtn" onclick="toggleBiteWiseAi()">
  <span class="bw-ai-fab-icon"><i class="fas fa-wand-magic-sparkles"></i></span>
  <span>Ask Dietora</span>
  <span class="bw-ai-free-pill">Free</span>
</button>

<div class="bw-ai-drawer" id="bwAiDrawer" aria-label="Dietora Free AI Recipe Agent">
  <div class="bw-ai-header">
    <div class="bw-ai-header-top">
      <div class="bw-ai-title-wrap">
        <div class="bw-ai-avatar"><i class="fas fa-robot"></i></div>
        <div>
          <h4>Dietora · BiteWise AI</h4>
          <p>Free culinary agent · Find &amp; craft healthy recipes</p>
        </div>
      </div>
      <button type="button" class="bw-ai-close" onclick="toggleBiteWiseAi(false)" aria-label="Close AI Agent">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="bw-ai-mode-tabs">
      <button type="button" class="bw-ai-mode-tab {{ $roleMode === 'finder' ? 'active' : '' }}" id="bwAiTabFind" onclick="setBiteWiseAiMode('find')">
        <i class="fas fa-search"></i> Find Recipes
      </button>
      <button type="button" class="bw-ai-mode-tab {{ $roleMode === 'contributor' ? 'active' : '' }}" id="bwAiTabCreate" onclick="setBiteWiseAiMode('create')">
        <i class="fas fa-wand-magic-sparkles"></i> Make Recipe
      </button>
    </div>
  </div>

  <div class="bw-ai-messages" id="bwAiMessages">
    <div class="bw-ai-msg bot">
      @if ($roleMode === 'contributor')
        Hi! I'm <strong>Dietora</strong>, your free BiteWise AI culinary agent. Tell me a dish idea, dietary goal, or ingredients—I'll craft a full recipe with macros, ingredients, and steps so you can <strong>auto-fill your Add Recipe form</strong> or publish directly!
      @else
        Hi! I'm <strong>Dietora</strong>, your free BiteWise AI culinary agent. Ask me to find recipes by ingredients, calorie budget, protein goal, or diet (e.g. <em>"High protein dinner under 450 kcal"</em>), or switch to <strong>Make Recipe</strong> to craft a brand-new recipe!
      @endif
    </div>
  </div>

  <div class="bw-ai-chips" id="bwAiChips"></div>

  <form class="bw-ai-input-bar" onsubmit="submitBiteWiseAiChat(event)">
    <input type="text" class="bw-ai-input" id="bwAiInput" placeholder="Ask Dietora to find or make a recipe..." autocomplete="off" />
    <button type="submit" class="bw-ai-send" id="bwAiSendBtn" aria-label="Send">
      <i class="fas fa-paper-plane"></i>
    </button>
  </form>
</div>

<script>
(function () {
  const DEFAULT_MODE = @json($roleMode === 'contributor' ? 'create' : 'find');
  let bwAiMode = DEFAULT_MODE;
  let bwAiLastGenerated = null;
  let bwAiCacheMap = {};

  function getChipsForMode(mode) {
    if (mode === 'create') {
      return [
        'Make a high-protein Mediterranean chicken bowl under 460 kcal',
        'Create a quick 10-min vegan berry smoothie breakfast',
        'Make a keto garlic salmon & asparagus dinner for 2',
        'Craft a no-bake plant protein snack bite'
      ];
    }
    return [
      'High protein dinner under 450 kcal',
      'Quick 15-min vegan breakfast',
      'Recipes with chickpeas & spinach',
      'Low carb keto lunch'
    ];
  }

  function renderChips(customChips) {
    const container = document.getElementById('bwAiChips');
    if (!container) return;
    const chips = customChips && customChips.length ? customChips : getChipsForMode(bwAiMode);
    container.innerHTML = chips.map(c =>
      `<button type="button" class="bw-ai-chip" onclick="sendBiteWiseAiQuick(${JSON.stringify(c)})">${escapeHtml(c)}</button>`
    ).join('');
  }

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function formatInlineMarkdown(text) {
    return escapeHtml(text).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
  }

  window.toggleBiteWiseAi = function (forceState) {
    const drawer = document.getElementById('bwAiDrawer');
    if (!drawer) return;
    const willOpen = typeof forceState === 'boolean' ? forceState : !drawer.classList.contains('open');
    drawer.classList.toggle('open', willOpen);
    if (willOpen) {
      renderChips();
      setTimeout(() => document.getElementById('bwAiInput')?.focus(), 80);
    }
  };

  window.setBiteWiseAiMode = function (mode) {
    bwAiMode = mode === 'create' ? 'create' : 'find';
    document.getElementById('bwAiTabFind')?.classList.toggle('active', bwAiMode === 'find');
    document.getElementById('bwAiTabCreate')?.classList.toggle('active', bwAiMode === 'create');
    const inp = document.getElementById('bwAiInput');
    if (inp) {
      inp.placeholder = bwAiMode === 'create'
        ? 'Describe a recipe to create (e.g. vegan tofu bowl)...'
        : 'Search by ingredients, calories, or diet...';
    }
    renderChips();
  };

  window.openBiteWiseAi = function (preferredMode, initialPrompt) {
    if (preferredMode) window.setBiteWiseAiMode(preferredMode);
    window.toggleBiteWiseAi(true);
    if (initialPrompt) {
      const inp = document.getElementById('bwAiInput');
      if (inp) inp.value = initialPrompt;
      window.sendBiteWiseAiQuick(initialPrompt);
    }
  };

  window.sendBiteWiseAiQuick = function (promptText) {
    const inp = document.getElementById('bwAiInput');
    if (inp) inp.value = promptText;
    submitBiteWiseAiChat(new Event('submit'));
  };

  function appendMessage(html, who) {
    const box = document.getElementById('bwAiMessages');
    if (!box) return null;
    const div = document.createElement('div');
    div.className = `bw-ai-msg ${who}`;
    div.innerHTML = html;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    return div;
  }

  function renderRecipeCardHtml(recipe, isGenerated) {
    const cacheKey = 'r_' + Math.random().toString(36).slice(2, 10);
    bwAiCacheMap[cacheKey] = recipe;
    const tags = (recipe.tags || []).slice(0, 4).map(t => `<span class="bw-ai-tag">${escapeHtml(t)}</span>`).join('');
    const totalTime = (Number(recipe.prepTime || 10) + Number(recipe.cookTime || 0));
    const hasContributorFill = typeof window.onAiFillContributorForm === 'function';
    const hasContributorPublish = typeof window.onAiPublishContributorRecipe === 'function';
    const hasSeekerSave = typeof window.onAiSaveSeekerRecipe === 'function';
    const hasHostSelect = typeof window.onAiSelectRecipe === 'function';

    const ingredientsList = (recipe.ingredients || []).map(i => {
      if (typeof i === 'object' && i !== null) {
        return `<li>${escapeHtml((i.amount ?? '') + ' ' + (i.unit ?? '') + ' ' + (i.name ?? ''))}</li>`;
      }
      return `<li>${escapeHtml(i)}</li>`;
    }).join('');

    const instructionsList = (recipe.instructions || []).map(s => `<li>${escapeHtml(s)}</li>`).join('');

    return `
      <div class="bw-ai-recipe-card">
        <div class="bw-ai-recipe-head">
          <img class="bw-ai-recipe-thumb" src="${escapeHtml(recipe.imageUrl || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&auto=format&fit=crop&q=80')}" alt="${escapeHtml(recipe.title)}" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&auto=format&fit=crop&q=80'">
          <div>
            <div class="bw-ai-recipe-title">${isGenerated ? '✨ ' : ''}${escapeHtml(recipe.title)}</div>
            <div class="bw-ai-recipe-meta">${escapeHtml(recipe.category || 'Dinner')} · ${recipe.calories || 0} kcal · ${recipe.protein || 0}g P · ${totalTime}m</div>
          </div>
        </div>
        ${tags ? `<div class="bw-ai-recipe-tags">${tags}</div>` : ''}
        <div class="bw-ai-card-actions">
          <button type="button" class="bw-ai-btn-sm bw-ai-btn-outline" onclick="toggleBwAiRecipeDetails('${cacheKey}', this)">
            <i class="fas fa-eye"></i> Preview
          </button>
          ${!isGenerated && hasHostSelect ? `
            <button type="button" class="bw-ai-btn-sm bw-ai-btn-primary" onclick="triggerBwAiSelect('${cacheKey}')">
              <i class="fas fa-book-open"></i> Open Recipe
            </button>
          ` : ''}
          ${isGenerated && hasContributorFill ? `
            <button type="button" class="bw-ai-btn-sm bw-ai-btn-gold" onclick="triggerBwAiFill('${cacheKey}')">
              <i class="fas fa-wand-magic-sparkles"></i> Fill Recipe Form
            </button>
          ` : ''}
          ${isGenerated && hasContributorPublish ? `
            <button type="button" class="bw-ai-btn-sm bw-ai-btn-primary" onclick="triggerBwAiPublish('${cacheKey}')">
              <i class="fas fa-plus-circle"></i> Add to My Recipes
            </button>
          ` : ''}
          ${isGenerated && hasSeekerSave ? `
            <button type="button" class="bw-ai-btn-sm bw-ai-btn-primary" onclick="triggerBwAiSeekerSave('${cacheKey}')">
              <i class="fas fa-bookmark"></i> Save Recipe
            </button>
          ` : ''}
        </div>
        <div class="bw-ai-preview-details" id="details_${cacheKey}" style="display:none;">
          <p style="margin-bottom:6px;">${escapeHtml(recipe.description || '')}</p>
          <strong>Ingredients (${recipe.servings || 2} servings):</strong>
          <ul>${ingredientsList}</ul>
          <strong>Steps:</strong>
          <ol>${instructionsList}</ol>
        </div>
      </div>
    `;
  }

  window.toggleBwAiRecipeDetails = function (cacheKey, btn) {
    const el = document.getElementById('details_' + cacheKey);
    if (!el) return;
    const show = el.style.display === 'none';
    el.style.display = show ? 'block' : 'none';
    if (btn) {
      btn.innerHTML = show
        ? '<i class="fas fa-chevron-up"></i> Hide'
        : '<i class="fas fa-eye"></i> Preview';
    }
  };

  window.triggerBwAiSelect = function (cacheKey) {
    const recipe = bwAiCacheMap[cacheKey];
    if (recipe && typeof window.onAiSelectRecipe === 'function') {
      window.onAiSelectRecipe(recipe);
    }
  };
  window.triggerBwAiFill = function (cacheKey) {
    const recipe = bwAiCacheMap[cacheKey];
    if (recipe && typeof window.onAiFillContributorForm === 'function') {
      window.onAiFillContributorForm(recipe);
      window.toggleBiteWiseAi(false);
    }
  };
  window.triggerBwAiPublish = function (cacheKey) {
    const recipe = bwAiCacheMap[cacheKey];
    if (recipe && typeof window.onAiPublishContributorRecipe === 'function') {
      window.onAiPublishContributorRecipe(recipe);
    }
  };
  window.triggerBwAiSeekerSave = function (cacheKey) {
    const recipe = bwAiCacheMap[cacheKey];
    if (recipe && typeof window.onAiSaveSeekerRecipe === 'function') {
      window.onAiSaveSeekerRecipe(recipe);
    }
  };

  window.submitBiteWiseAiChat = async function (e) {
    if (e) e.preventDefault();
    const inp = document.getElementById('bwAiInput');
    const sendBtn = document.getElementById('bwAiSendBtn');
    const message = (inp?.value || '').trim();
    if (!message) return;

    appendMessage(escapeHtml(message), 'user');
    inp.value = '';
    if (sendBtn) sendBtn.disabled = true;

    const loadingNode = appendMessage('<i class="fas fa-spinner fa-spin"></i> Dietora is crafting healthy recipe suggestions...', 'bot');

    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const contextRecipes = typeof window.getBiteWiseRecipesContext === 'function'
        ? window.getBiteWiseRecipesContext()
        : [];

      const resp = await fetch(@json(route('ai-agent.chat')), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
          message: message,
          mode: bwAiMode,
          context_recipes: contextRecipes,
          current_recipe: bwAiLastGenerated
        })
      });

      const payload = await resp.json();
      if (loadingNode) loadingNode.remove();

      if (!resp.ok || !payload.success) {
        appendMessage('Sorry, I could not process that request right now. Please try another prompt!', 'bot');
        return;
      }

      const data = payload.data || {};
      let html = `<div>${formatInlineMarkdown(data.reply || '')}</div>`;

      if (Array.isArray(data.matches) && data.matches.length > 0) {
        html += data.matches.map(r => renderRecipeCardHtml(r, false)).join('');
      }
      if (data.generated_recipe) {
        bwAiLastGenerated = data.generated_recipe;
        html += renderRecipeCardHtml(data.generated_recipe, true);
      }

      appendMessage(html, 'bot');
      if (Array.isArray(data.follow_up_suggestions)) {
        renderChips(data.follow_up_suggestions);
      }
    } catch (err) {
      if (loadingNode) loadingNode.remove();
      appendMessage('Network error while contacting Dietora AI. Please try again.', 'bot');
    } finally {
      if (sendBtn) sendBtn.disabled = false;
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    renderChips();
  });
})();
</script>
