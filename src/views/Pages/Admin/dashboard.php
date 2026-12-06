<?php
$pageTitle = 'MetaBlog - Dashboard do Autor';
$extraCss = ['dashboard.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';

$authorPosts = [
    [
        'title' => 'The Impact of Technology on the Workplace: How Technology is Changing',
        'category' => 'Technology',
        'status' => 'published',
        'statusLabel' => 'Publicado',
        'date' => '20 Ago, 2022',
        'views' => '1.420',
        'image' => 'posts.svg',
    ],
    [
        'title' => 'Exploring Remote Work Culture and Productivity Tools in 2026',
        'category' => 'Lifestyle',
        'status' => 'published',
        'statusLabel' => 'Publicado',
        'date' => '14 Ago, 2022',
        'views' => '980',
        'image' => 'post.svg',
    ],
    [
        'title' => 'Modern Web Architecture: Simple Patterns That Scale',
        'category' => 'Technology',
        'status' => 'draft',
        'statusLabel' => 'Rascunho',
        'date' => '02 Set, 2022',
        'views' => '—',
        'image' => 'post2.svg',
    ],
    [
        'title' => 'Sustainable Travel Tips for Digital Nomads',
        'category' => 'Travel',
        'status' => 'published',
        'statusLabel' => 'Publicado',
        'date' => '28 Jul, 2022',
        'views' => '645',
        'image' => 'posts.svg',
    ],
];
?>

<section class="dashboard-section">
    <div class="dashboard-header">
        <div class="dashboard-author">
            <img class="dashboard-avatar" src="<?= $imgPath ?>Jason2.svg" alt="Jonathan Doe">
            <div class="dashboard-author-info">
                <h1>Dashboard do Autor</h1>
                <p>Bem-vindo de volta, Jonathan Doe · Collaborator &amp; Editor</p>
            </div>
        </div>
        <div class="dashboard-actions">
            <a class="btn-secondary" href="<?= $pagesPath ?>author.php">Ver Perfil Público</a>
            <button type="button" class="btn-primary" id="open-new-post-dialog">+ Novo Artigo</button>
        </div>
    </div>

    <div class="dashboard-stats">
        <article class="stat-card">
            <span class="stat-label">Total de Artigos</span>
            <strong class="stat-value">12</strong>
            <span class="stat-meta">+2 este mês</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Publicados</span>
            <strong class="stat-value">9</strong>
            <span class="stat-meta">75% do total</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Rascunhos</span>
            <strong class="stat-value">3</strong>
            <span class="stat-meta">Prontos para revisão</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Visualizações</span>
            <strong class="stat-value">8.450</strong>
            <span class="stat-meta">+18% vs. mês anterior</span>
        </article>
    </div>

    <div class="dashboard-panel">
        <div class="panel-toolbar">
            <div class="panel-title-group">
                <h2>Meus Artigos</h2>
            </div>

            <div class="panel-controls">
                <div class="filter-tabs" role="tablist" aria-label="Filtrar artigos por status">
                    <button type="button" class="filter-tab is-active" data-filter="all" role="tab" aria-selected="true">Todos</button>
                    <button type="button" class="filter-tab" data-filter="published" role="tab" aria-selected="false">Publicados</button>
                    <button type="button" class="filter-tab" data-filter="draft" role="tab" aria-selected="false">Rascunhos</button>
                </div>

                <label class="dashboard-search">
                    <img src="<?= $imgPath ?>Search.svg" alt="" width="16" height="16">
                    <input type="search" id="dashboard-search-input" placeholder="Buscar artigo..." aria-label="Buscar artigo">
                </label>
            </div>
        </div>

        <div class="table-responsive">
            <table class="posts-table">
                <thead>
                    <tr>
                        <th>Artigo</th>
                        <th>Categoria</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Visualizações</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="dashboard-posts-body">
                    <?php foreach ($authorPosts as $post): ?>
                        <tr data-status="<?= htmlspecialchars($post['status']) ?>">
                            <td>
                                <div class="table-post-info">
                                    <img class="table-post-thumb" src="<?= $imgPath . htmlspecialchars($post['image']) ?>" alt="">
                                    <a class="table-post-title" href="<?= $pagesPath ?>post.php">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <span class="category-badge"><?= htmlspecialchars($post['category']) ?></span>
                            </td>
                            <td>
                                <span class="status-pill status-pill--<?= $post['status'] === 'published' ? 'published' : 'draft' ?>">
                                    <?= htmlspecialchars($post['statusLabel']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($post['date']) ?></td>
                            <td><?= htmlspecialchars($post['views']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="action-btn">Editar</button>
                                    <a class="action-btn" href="<?= $pagesPath ?>post.php">Ver</a>
                                    <button type="button" class="action-btn action-btn--danger">Excluir</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<dialog class="post-dialog" id="new-post-dialog" closedby="any" aria-labelledby="new-post-dialog-title">
    <div class="dialog-header">
        <h3 id="new-post-dialog-title">Novo Artigo</h3>
        <button type="button" class="dialog-close" id="close-new-post-dialog" aria-label="Fechar modal">&times;</button>
    </div>

    <form class="dialog-form" method="POST" action="/dashboard">
        <div class="dialog-field">
            <label for="post-title">Título do artigo</label>
            <input id="post-title" name="title" type="text" placeholder="Ex: Tendências de Tecnologia em 2026" required>
        </div>

        <div class="dialog-field">
            <label for="post-category">Categoria</label>
            <select id="post-category" name="category" required>
                <option value="Technology">Technology</option>
                <option value="Lifestyle">Lifestyle</option>
                <option value="Travel">Travel</option>
                <option value="Business">Business</option>
                <option value="Economy">Economy</option>
                <option value="Sports">Sports</option>
            </select>
        </div>

        <div class="dialog-field">
            <label for="post-content">Conteúdo</label>
            <textarea id="post-content" name="content" rows="5" placeholder="Escreva o conteúdo do seu artigo..." required></textarea>
        </div>

        <div class="dialog-footer">
            <button type="button" class="btn-secondary" id="cancel-new-post-dialog">Cancelar</button>
            <button type="submit" class="btn-primary">Salvar Artigo</button>
        </div>
    </form>
</dialog>

<script>
(() => {
    const dialog = document.getElementById('new-post-dialog');
    const openBtn = document.getElementById('open-new-post-dialog');
    const closeBtn = document.getElementById('close-new-post-dialog');
    const cancelBtn = document.getElementById('cancel-new-post-dialog');

    if (dialog && openBtn) {
        openBtn.addEventListener('click', () => dialog.showModal());
        closeBtn?.addEventListener('click', () => dialog.close());
        cancelBtn?.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    }

    const tabs = document.querySelectorAll('.filter-tab');
    const searchInput = document.getElementById('dashboard-search-input');
    const rows = document.querySelectorAll('#dashboard-posts-body tr');
    let activeFilter = 'all';

    const applyFilters = () => {
        const query = (searchInput?.value || '').trim().toLowerCase();
        rows.forEach((row) => {
            const matchesStatus = activeFilter === 'all' || row.dataset.status === activeFilter;
            const title = row.querySelector('.table-post-title')?.textContent.toLowerCase() || '';
            const matchesSearch = title.includes(query);
            row.style.display = matchesStatus && matchesSearch ? '' : 'none';
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            tabs.forEach((item) => {
                item.classList.remove('is-active');
                item.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');
            activeFilter = tab.dataset.filter || 'all';
            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);
})();
</script>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
