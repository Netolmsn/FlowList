<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title . " | " : "" ?>FlowList</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --accent: #22d3ee;
            --accent2: #a855f7;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --danger: #f87171;
        }
        body { margin:0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: radial-gradient( circle at 20% 20%, rgba(34,211,238,0.08), transparent 30%), radial-gradient(circle at 80% 0%, rgba(168,85,247,0.08), transparent 30%), var(--bg); color: var(--text); min-height:100vh; }
        a { color: var(--accent); text-decoration: none; }
        a:hover { color: var(--accent2); }
        .shell { max-width: 1180px; margin: 0 auto; padding: 32px 20px 48px; }
        .card { background: linear-gradient(135deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02)); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; padding: 24px 24px 28px; box-shadow: 0 25px 80px rgba(0,0,0,0.35); backdrop-filter: blur(6px); }
        h1, h2, h3 { margin-top: 0; }
        .header { display:flex; align-items:center; justify-content: space-between; gap:12px; margin-bottom: 20px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 16px; border-radius: 10px; border:1px solid transparent; font-weight:600; cursor:pointer; transition: all .15s ease; }
        .btn-primary { background: linear-gradient(135deg, var(--accent), var(--accent2)); color:#0b1220; box-shadow: 0 12px 35px rgba(34,211,238,0.35); }
        .btn-primary:hover { transform: translateY(-1px); }
        .btn-ghost { background: transparent; color: var(--text); border-color: rgba(255,255,255,0.12); }
        .btn-ghost:hover { border-color: var(--accent); color: var(--accent); }
        .btn-danger { background: rgba(248,113,113,0.12); border-color: rgba(248,113,113,0.4); color: #fecdd3; }
        .btn-sm { padding:7px 10px; font-size: 0.9rem; }
        .input-group { display:flex; flex-direction:column; gap:6px; margin-bottom:14px; }
        label { font-size: 0.9rem; color: var(--muted); }
        input, textarea, select { background: rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius: 10px; padding:12px 12px; color: var(--text); font-size: 1rem; outline:none; }
        input:focus, textarea:focus, select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,211,238,0.2); }
        .grid { display:grid; gap:12px; }
        .table { width:100%; border-collapse:collapse; margin-top:8px; }
        .table th, .table td { text-align:left; padding:12px 10px; border-bottom:1px solid rgba(255,255,255,0.05); }
        .badge { padding:6px 10px; border-radius: 999px; font-size: 0.85rem; font-weight:600; }
        .badge-pending { background: rgba(248,180,0,0.15); color: #fbbf24; }
        .badge-done { background: rgba(52,211,153,0.15); color: #34d399; }
        .muted { color: var(--muted); font-size:0.95rem; }
        .errors { background: rgba(248,113,113,0.12); border:1px solid rgba(248,113,113,0.4); color:#fecdd3; padding:10px 12px; border-radius:10px; margin-bottom:12px; }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px; }
        .stack { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .stack-col { display:flex; flex-direction:column; align-items:flex-start; gap:6px; }
        .pill { padding:6px 10px; border-radius:999px; border:1px solid rgba(255,255,255,0.18); font-weight:600; font-size:0.85rem; background: rgba(255,255,255,0.04); color: var(--text); }
        .pill-muted { color: var(--muted); border-color: rgba(255,255,255,0.08); background: rgba(255,255,255,0.02); }
        .pill-soft { background: rgba(255,255,255,0.08); color: var(--text); }
        .pill-filter { cursor:pointer; user-select:none; }
        .pill-filter:focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        .pill-filter.is-active { background: rgba(255,255,255,0.12); color: var(--text); border-color: currentColor; box-shadow: 0 0 0 3px rgba(255,255,255,0.06); }
        .card-ghost { background: rgba(255,255,255,0.02); border-style:dashed; }
        .kanban { margin-top:18px; display:grid; gap:14px; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
        .kanban-column { background: rgba(17,24,39,0.65); border:1px solid rgba(255,255,255,0.06); border-radius: 14px; padding:14px; min-height: 160px; }
        .kanban-column.is-hidden { display:none; }
        .column-head { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px; }
        .column-hint { margin:4px 0 0; color: var(--muted); font-size:0.9rem; }
        .column-list { display:flex; flex-direction:column; gap:10px; }
        .card-task { background: rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.06); border-radius:12px; padding:12px; box-shadow:0 18px 40px rgba(0,0,0,0.3); }
        .card-task:hover { border-color: rgba(34,211,238,0.3); }
        .task-top { display:flex; align-items:flex-start; justify-content:space-between; gap:10px; }
        .task-title { font-weight:700; margin-bottom:4px; }
        .task-desc { margin:0; color: var(--muted); font-size:0.95rem; }
        .task-meta { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:10px; }
        .badge-soft { padding:6px 10px; border-radius:10px; border:1px solid rgba(255,255,255,0.08); color: var(--muted); font-size:0.9rem; background: rgba(255,255,255,0.03); }
        .badge-warn { color:#fbbf24; border-color: rgba(251,191,36,0.35); }
        .badge-info { color:#38bdf8; border-color: rgba(56,189,248,0.35); }
        .badge-good { color:#34d399; border-color: rgba(52,211,153,0.35); }
        .status-dot { width:10px; height:10px; border-radius:50%; display:inline-block; }
        .task-actions { display:flex; gap:6px; align-items:center; }
    </style>
</head>
<body>
<div class="shell">
