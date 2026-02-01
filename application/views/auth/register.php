<?php $this->load->view("layouts/header", ["title" => "Criar Conta"]); ?>
<div class="card">
    <div class="header"><h1>Criar conta</h1><span class="muted">Novo por aqui? Cadastre-se para começar a usar o FlowList.</span></div>
    <?php if(validation_errors()): ?>
        <div class="errors"><?= validation_errors(); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata("auth_error")): ?>
        <div class="errors"><?= $this->session->flashdata("auth_error"); ?></div>
    <?php endif; ?>
    <form method="post" action="<?= site_url('auth/register'); ?>" class="grid">
        <div class="input-group">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="<?= set_value('name'); ?>" required>
        </div>
        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= set_value('email'); ?>" required>
        </div>
        <div class="input-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="input-group">
            <label for="passconf">Confirmar senha</label>
            <input type="password" id="passconf" name="passconf" required>
        </div>
        <div class="stack" style="justify-content: space-between;">
            <a href="<?= site_url('auth'); ?>" class="btn btn-ghost">Voltar ao login</a>
            <button type="submit" class="btn btn-primary">Cadastrar</button>
        </div>
    </form>
</div>
<?php $this->load->view("layouts/footer"); ?>
