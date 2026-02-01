<?php
// Conjunto de 50 tarefas de demonstracao distribuido por colunas do Kanban.
return [
    // Backlog
    ['title' => 'Mapear integrações de pagamento', 'description' => 'Listar PSPs e gateways compatíveis', 'status' => 'backlog', 'due_date' => '2026-02-12'],
    ['title' => 'Rever politicas de backup', 'description' => 'Atualizar RPO/RTO e storage offsite', 'status' => 'backlog', 'due_date' => '2026-02-20'],
    ['title' => 'Roadmap mobile 2026', 'description' => 'Definir features minimas para app', 'status' => 'backlog', 'due_date' => '2026-03-05'],
    ['title' => 'Pesquisa de NPS', 'description' => 'Preparar questionario curto para clientes B2B', 'status' => 'backlog', 'due_date' => '2026-02-28'],
    ['title' => 'Guia de onboarding de vendedores', 'description' => 'Fluxo de 30 minutos com checklist', 'status' => 'backlog', 'due_date' => '2026-03-10'],
    ['title' => 'Benchmark de precificação', 'description' => 'Comparar planos com 5 concorrentes', 'status' => 'backlog', 'due_date' => '2026-02-22'],
    ['title' => 'Pipeline de dados de marketing', 'description' => 'Mapear fontes GA4, Meta, TikTok', 'status' => 'backlog', 'due_date' => '2026-03-15'],
    ['title' => 'Catálogo de integrações de CRM', 'description' => 'Planilha com APIs e níveis de esforço', 'status' => 'backlog', 'due_date' => '2026-02-18'],
    ['title' => 'Programa de indicações', 'description' => 'Estrutura de bonus para clientes ativos', 'status' => 'backlog', 'due_date' => '2026-03-08'],
    ['title' => 'Documento de arquitetura alvo', 'description' => 'Visao 12 meses cloud + eventos', 'status' => 'backlog', 'due_date' => '2026-03-01'],

    // Doing
    ['title' => 'Refatorar modulo de login', 'description' => 'Trocar MD5 por bcrypt com salt', 'status' => 'doing', 'due_date' => '2026-02-02'],
    ['title' => 'Campanha de lançamento Q1', 'description' => 'Landing page e criativos para paid media', 'status' => 'doing', 'due_date' => '2026-02-07'],
    ['title' => 'Configurar monitoração no Grafana', 'description' => 'Dashboards de latencia e erros 5xx', 'status' => 'doing', 'due_date' => '2026-02-04'],
    ['title' => 'Treinamento de suporte N2', 'description' => 'Sessao sobre troubleshooting de pagamentos', 'status' => 'doing', 'due_date' => '2026-02-11'],
    ['title' => 'Ajustar funil de vendas B2B', 'description' => 'Rever etapas e SLA entre SDR e AE', 'status' => 'doing', 'due_date' => '2026-02-06'],
    ['title' => 'Setup de feature flags', 'description' => 'Criar tabela e middleware de toggles', 'status' => 'doing', 'due_date' => '2026-02-05'],
    ['title' => 'Criar roteiros de CS', 'description' => 'Sequencia de toques para clientes risco A', 'status' => 'doing', 'due_date' => '2026-02-09'],
    ['title' => 'Auditoria de acessos admin', 'description' => 'Revisar permissoes em bancos e VMs', 'status' => 'doing', 'due_date' => '2026-02-14'],
    ['title' => 'Atualizar biblioteca UI', 'description' => 'Subir para versao 1.7 sem quebrar layout', 'status' => 'doing', 'due_date' => '2026-02-16'],
    ['title' => 'Modelar KPIs de suporte', 'description' => 'CSAT, tempo medio, FCR', 'status' => 'doing', 'due_date' => '2026-02-08'],
    ['title' => 'Newsletter mensal', 'description' => 'Conteudo sobre novas integrações', 'status' => 'doing', 'due_date' => '2026-02-13'],
    ['title' => 'Criar script de migracao de dados', 'description' => 'ETL de clientes legados para nova base', 'status' => 'doing', 'due_date' => '2026-02-15'],

    // Review
    ['title' => 'Politica de seguranca', 'description' => 'Documento ISO-lite para parceiros', 'status' => 'review', 'due_date' => '2026-02-03'],
    ['title' => 'Teste de usabilidade do onboarding', 'description' => 'Gravar 5 entrevistas', 'status' => 'review', 'due_date' => '2026-02-06'],
    ['title' => 'Guia de estilo de emails', 'description' => 'Templates transacionais e marketing', 'status' => 'review', 'due_date' => '2026-02-05'],
    ['title' => 'Contrato de parceiro revenda', 'description' => 'Validacao juridica', 'status' => 'review', 'due_date' => '2026-02-12'],
    ['title' => 'Checklist de deploy canario', 'description' => 'Passo a passo com rollback', 'status' => 'review', 'due_date' => '2026-02-04'],
    ['title' => 'Dashboard financeiro', 'description' => 'Receita recorrente e churn', 'status' => 'review', 'due_date' => '2026-02-09'],
    ['title' => 'Manual de suporte multilanguage', 'description' => 'Priorizar PT/EN/ES', 'status' => 'review', 'due_date' => '2026-02-10'],
    ['title' => 'Playbook de vendas mid-market', 'description' => 'Histórias de uso + scripts', 'status' => 'review', 'due_date' => '2026-02-08'],

    // Blocked
    ['title' => 'Integração com ERP legado', 'description' => 'Aguardando credenciais do cliente', 'status' => 'blocked', 'due_date' => '2026-02-18'],
    ['title' => 'Homologação do gateway X', 'description' => 'Dependente de aprovacao do risco', 'status' => 'blocked', 'due_date' => '2026-02-20'],
    ['title' => 'Contrato com fornecedor de SMS', 'description' => 'Pendente retorno juridico', 'status' => 'blocked', 'due_date' => '2026-02-22'],
    ['title' => 'Upgrade do cluster Kubernetes', 'description' => 'Esperando janela de change', 'status' => 'blocked', 'due_date' => '2026-03-01'],
    ['title' => 'Migracao de dominio', 'description' => 'Cliente nao liberou DNS ainda', 'status' => 'blocked', 'due_date' => '2026-02-25'],

    // Done
    ['title' => 'Revisao de LGPD', 'description' => 'Adequar formulários de consentimento', 'status' => 'done', 'due_date' => '2026-01-28'],
    ['title' => 'Automacao de faturamento', 'description' => 'Exportar notas via API SEFAZ', 'status' => 'done', 'due_date' => '2026-01-30'],
    ['title' => 'CI para microsservicos', 'description' => 'Pipeline com testes e sonar', 'status' => 'done', 'due_date' => '2026-01-27'],
    ['title' => 'Treinamento de produto', 'description' => 'Sessao com time comercial', 'status' => 'done', 'due_date' => '2026-01-29'],
    ['title' => 'Documentar API publica', 'description' => 'Swagger hospedado no portal', 'status' => 'done', 'due_date' => '2026-01-25'],
    ['title' => 'Configurar SSO', 'description' => 'Login via SAML com Azure AD', 'status' => 'done', 'due_date' => '2026-01-24'],
    ['title' => 'Auditoria de logs', 'description' => 'Centralizacao em stack ELK', 'status' => 'done', 'due_date' => '2026-01-26'],
    ['title' => 'Template de proposta', 'description' => 'Modelo unificado com cases', 'status' => 'done', 'due_date' => '2026-01-23'],
    ['title' => 'Pesquisa de clima', 'description' => 'Rodada trimestral aplicada', 'status' => 'done', 'due_date' => '2026-01-22'],
    ['title' => 'Checklist de go-live', 'description' => 'Itens de infraestrutura e suporte', 'status' => 'done', 'due_date' => '2026-01-21'],
    ['title' => 'Landing page institucional', 'description' => 'Nova hero com CTA unica', 'status' => 'done', 'due_date' => '2026-01-20'],
    ['title' => 'Padronizar logs de auditoria', 'description' => 'Correlacao com user-id e sessao', 'status' => 'done', 'due_date' => '2026-01-19'],
    ['title' => 'Revisao de SLA', 'description' => 'Atualizacao para 99.5 com creditos', 'status' => 'done', 'due_date' => '2026-01-18'],
    ['title' => 'Setup de alertas por Whatsapp', 'description' => 'Mensagens apenas para P1', 'status' => 'done', 'due_date' => '2026-01-17'],
    ['title' => 'Padronizar nomenclatura de repos', 'description' => 'Guia curto no handbook', 'status' => 'done', 'due_date' => '2026-01-16'],
];
