<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Erro PHP</title>
<style>body{background:#0f172a;color:#e2e8f0;font-family:Segoe UI,system-ui,sans-serif;padding:32px;} h1{margin:0 0 12px;} pre{background:#111827;padding:16px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);overflow:auto;}
</style>
</head>
<body>
<h1>Erro PHP</h1>
<p>Severity: <?php echo $severity; ?></p>
<p>Mensagem: <?php echo $message; ?></p>
<p>Arquivo: <?php echo $filepath; ?></p>
<p>Linha: <?php echo $line; ?></p>
</body>
</html>
