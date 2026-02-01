<?php
$this->load->view("layouts/header", ["title" => "Quadro Kanban"]);

$columns = [
    'backlog' => ['title' => 'Backlog', 'hint' => 'Ideias e itens prontos para priorizacao', 'tone' => '#38bdf8'],
    'doing'   => ['title' => 'Em progresso', 'hint' => 'Executando agora', 'tone' => '#a855f7'],
    'review'  => ['title' => 'Em revisao', 'hint' => 'Aguardando avaliacao', 'tone' => '#fbbf24'],
    'blocked' => ['title' => 'Bloqueado', 'hint' => 'Dependencias ou impedimentos', 'tone' => '#f97316'],
    'done'    => ['title' => 'Concluido', 'hint' => 'Entregue', 'tone' => '#22c55e'],
];

$is_demo = empty($todos);
$grouped = [];
foreach ($columns as $key => $meta) {
    $grouped[$key] = [];
}

$sourceTodos = $is_demo ? require __DIR__ . '/demo_tasks.php' : $todos;

$get = function ($item, $key, $default = null) {
    if (is_array($item)) {
        return $item[$key] ?? $default;
    }
    if (is_object($item)) {
        return $item->$key ?? $default;
    }
    return $default;
};

foreach ($sourceTodos as $todo) {
    $status = $get($todo, 'status', 'backlog');
    if ($status === 'pending') {
        $status = 'backlog';
    }
    if (!isset($grouped[$status])) {
        $status = 'backlog';
    }
    $grouped[$status][] = $todo;
}

$hero_title = "FlowList";
?>

<div class="topbar">
    <div class="stack-col">
        <div class="stack">
            <span class="pill">FlowList</span>
        </div>
        <h1 style="margin:0;">FlowList</h1>
        <span class="muted">Organize por colunas, mova status no formulario e mantenha foco.</span>
    </div>
    <div class="stack">
        <span class="muted">Ola, <?= html_escape($user->name); ?></span>
        <a class="btn btn-ghost" href="<?= site_url('auth/logout'); ?>">Sair</a>
        <a class="btn btn-primary" href="<?= site_url('todo/create'); ?>">Nova tarefa</a>
    </div>
</div>

<div class="card card-ghost">
    <div class="stack">
        <div class="pill">Colunas</div>
        <span class="muted">Backlog → Em progresso → Revisao → Bloqueado → Concluido</span>
    </div>
    <div class="stack" style="flex-wrap:wrap; gap:6px; margin-top:6px;">
        <?php foreach ($columns as $key => $meta): ?>
            <button type="button"
                    class="pill pill-muted pill-filter"
                    data-column-filter="<?= $key; ?>"
                    aria-pressed="false"
                    style="border-color: <?= $meta['tone']; ?>; color: <?= $meta['tone']; ?>;">
                <?= $meta['title']; ?> (<?= count($grouped[$key]); ?>)
            </button>
        <?php endforeach; ?>
    </div>
</div>

<div class="kanban">
    <?php foreach ($columns as $key => $meta): ?>
        <div class="kanban-column" data-column="<?= $key; ?>">
            <div class="column-head">
                <div>
                    <div class="stack">
                        <span class="status-dot" style="background: <?= $meta['tone']; ?>"></span>
                        <h3 style="margin:0;"><?= $meta['title']; ?></h3>
                        <span class="pill pill-soft"><?= count($grouped[$key]); ?></span>
                    </div>
                    <p class="column-hint"><?= $meta['hint']; ?></p>
                </div>
            </div>
            <div class="column-list">
                <?php if (empty($grouped[$key])): ?>
                    <p class="muted">Nada aqui ainda.</p>
                <?php else: ?>
                    <?php foreach ($grouped[$key] as $todo): ?>
                        <?php
                            $title = $get($todo, 'title', '');
                            $description = trim((string) $get($todo, 'description', ''));
                            $due = $get($todo, 'due_date', null);
                            $id = $get($todo, 'id', null);
                        ?>
                        <div class="card-task">
                            <div class="task-top">
                                <div>
                                    <div class="task-title"><?= html_escape($title); ?></div>
                                    <?php if ($description !== ''): ?>
                                        <p class="task-desc"><?= html_escape($description); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if (!$is_demo && $id): ?>
                                    <div class="task-actions">
                                        <a class="btn btn-ghost btn-sm" href="<?= site_url('todo/edit/'.$id); ?>">Editar</a>
                                        <form method="post" action="<?= site_url('todo/delete/'.$id); ?>" onsubmit="return confirm('Excluir esta tarefa?');" style="margin:0;">
                                            <button class="btn btn-danger btn-sm" type="submit">Excluir</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="pill pill-muted">Exemplo</span>
                                <?php endif; ?>
                            </div>
                            <div class="task-meta">
                                <span class="badge-soft">
                                    <?php if ($due): ?>
                                        Prazo <?= date('d/m', strtotime($due)); ?>
                                    <?php else: ?>
                                        Sem prazo
                                    <?php endif; ?>
                                </span>
                                <?php if ($key === 'blocked'): ?>
                                    <span class="badge-soft badge-warn">Verificar impedimento</span>
                                <?php elseif ($key === 'review'): ?>
                                    <span class="badge-soft badge-info">Pendente revisao</span>
                                <?php elseif ($key === 'done'): ?>
                                    <span class="badge-soft badge-good">Entregue</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
(() => {
    const filterButtons = document.querySelectorAll('[data-column-filter]');
    if (!filterButtons.length) return;

    const columns = document.querySelectorAll('[data-column]');
    const activeKeys = new Set();

    const applyFilter = () => {
        const hasFilter = activeKeys.size > 0;
        columns.forEach(col => {
            const matches = activeKeys.has(col.dataset.column);
            col.classList.toggle('is-hidden', hasFilter && !matches);
        });
        filterButtons.forEach(btn => {
            const isActive = activeKeys.has(btn.dataset.columnFilter);
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    };

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.columnFilter;
            if (activeKeys.has(key)) {
                activeKeys.delete(key);
            } else {
                activeKeys.add(key);
            }
            applyFilter();
        });
        btn.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter' || ev.key === ' ') {
                ev.preventDefault();
                btn.click();
            }
        });
    });

    // Nenhum filtro ativo inicialmente (todas visíveis).
    applyFilter();
})();
</script>

<?php $this->load->view("layouts/footer"); ?>
