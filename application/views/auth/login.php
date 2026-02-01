<?php $this->load->view("layouts/header", ["title" => "Login"]); ?>
<div class="card">
    <div class="header"><h1>Entrar</h1><span class="muted">Acesse sua conta para gerenciar suas tarefas.</span></div>
    <?php if(validation_errors()): ?>
        <div class="errors"><?= validation_errors(); ?></div>
    <?php endif; ?>
    <?php if(isset($auth_error) && $auth_error): ?>
        <div class="errors"><?= $auth_error; ?></div>
    <?php elseif($this->session->flashdata("auth_error")): ?>
        <div class="errors"><?= $this->session->flashdata("auth_error"); ?></div>
    <?php endif; ?>
    <form method="post" action="<?= site_url('auth/login'); ?>" class="grid">
        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= set_value('email'); ?>" required>
        </div>
        <div class="input-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="stack" style="justify-content: space-between;">
            <button type="submit" class="btn btn-primary">Entrar</button>
            <a href="<?= site_url('auth/register'); ?>" class="btn btn-ghost">Criar conta</a>
        </div>
    </form>
</div>
<?php $this->load->view("layouts/footer"); ?>
