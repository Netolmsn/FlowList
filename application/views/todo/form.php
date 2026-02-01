<?php
$this->load->view("layouts/header", ["title" => isset($todo) ? "Editar Tarefa" : "Nova Tarefa"]);
$status_options = [
    'backlog' => 'Backlog',
    'doing' => 'Em progresso',
    'review' => 'Em revisao',
    'blocked' => 'Bloqueado',
    'done' => 'Concluida',
];
$status_value = set_value('status', isset($todo) ? ($todo->status === 'pending' ? 'backlog' : $todo->status) : 'backlog');
?>
<div class="card">
    <div class="header">
        <h1><?= isset($todo) ? 'Editar tarefa' : 'Nova tarefa'; ?></h1>
        <a class="btn btn-ghost" href="<?= site_url('todo'); ?>">Voltar</a>
    </div>
    <?php if(validation_errors()): ?>
        <div class="errors"><?= validation_errors(); ?></div>
    <?php endif; ?>
    <form method="post" action="<?= isset($todo) ? site_url('todo/update/'.$todo->id) : site_url('todo/store'); ?>" class="grid">
        <div class="input-group">
            <label for="title">T?tulo</label>
            <input type="text" id="title" name="title" value="<?= set_value('title', isset($todo)?$todo->title:''); ?>" required>
        </div>
        <div class="input-group">
            <label for="description">Descri??o</label>
            <textarea id="description" name="description" rows="3"><?= set_value('description', isset($todo)?$todo->description:''); ?></textarea>
        </div>
        <div class="input-group">
            <label for="due_date">Prazo</label>
            <input type="date" id="due_date" name="due_date" value="<?= set_value('due_date', isset($todo)?$todo->due_date:''); ?>">
        </div>
        <div class="input-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach($status_options as $value => $label): ?>
                    <option value="<?= $value; ?>" <?= $status_value === $value ? 'selected' : ''; ?>><?= $label; ?></option>
                <?php endforeach; ?>
            </select>
            <span class="muted">Escolha a coluna do quadro Kanban.</span>
        </div>
        <div class="stack" style="justify-content: flex-end; gap:10px;">
            <a class="btn btn-ghost" href="<?= site_url('todo'); ?>">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </form>
</div>
<?php $this->load->view("layouts/footer"); ?>
