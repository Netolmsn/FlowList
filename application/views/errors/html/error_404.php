<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>404 - Não encontrado</title>
    <style>
        body{background:#0f172a;color:#e2e8f0;font-family:Segoe UI,system-ui,sans-serif;padding:32px;}
        h1{margin:0 0 12px;}
        p{color:#94a3b8;}
    </style>
</head>
<body>
<h1>Página não encontrada</h1>
<p><?php echo isset($message)?$message:'O recurso solicitado não foi localizado.'; ?></p>
</body>
</html>
