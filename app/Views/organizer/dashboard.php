<?php
$pending = (int) ($pendingRegistrations ?? 0);
$active = (int) ($stats['active_events'] ?? 0);
$closed = (int) ($stats['closed_events'] ?? 0);
$tracked = $active + $closed;
$activePercent = $tracked > 0 ? (int) round(100 * $active / $tracked) : 0;
$metrics = [
    ['fa-trophy', 'Campeonatos', (int) ($stats['total_championships'] ?? 0), 'Total de eventos cadastrados'],
    ['fa-calendar-check', 'Ativos', $active, 'Eventos ativos'],
    ['fa-user-plus', 'Inscrições online', (int) ($stats['total_registrations'] ?? 0), 'Registros de inscrição'],
    ['fa-user-check', 'Inscrições manuais', (int) ($stats['manual_registrations'] ?? 0), 'Atletas individuais cadastrados'],
    ['fa-wallet', 'Arrecadação confirmada', 'R$ ' . number_format((float) ($stats['revenue'] ?? 0), 2, ',', '.'), 'Pagamentos confirmados'],
    ['fa-clock', 'Aguardando pagamento', 'R$ ' . number_format((float) ($stats['pending_revenue'] ?? 0), 2, ',', '.'), 'Valores ainda não confirmados'],
];
?>
<section class="page-band">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div><span class="text-muted small fw-semibold">ÁREA DO ORGANIZADOR</span><h1 class="mb-2">Painel do organizador</h1><p class="mb-0">Acompanhe seus eventos, inscrições e pagamentos em um só lugar.</p></div>
        <a class="btn btn-warning px-3" href="<?= url('/organizador/campeonatos/novo') ?>"><i class="fa-solid fa-plus me-2"></i>Novo campeonato</a>
    </div>
</section>
<section class="container py-4">
    <div class="row g-3 mb-4">
        <?php foreach ($metrics as [$icon, $label, $value, $description]): ?>
            <div class="col-6 col-lg">
                <div class="panel h-100 p-3">
                    <div class="d-flex align-items-center gap-2 mb-2 text-primary"><i class="fa-solid <?= e($icon) ?>"></i><span class="small fw-semibold text-muted"><?= e($label) ?></span></div>
                    <div class="fs-3 fw-bold text-primary text-break"><?= e((string) $value) ?></div>
                    <div class="small text-muted mt-1"><?= e($description) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="panel mb-4 p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-3 p-3 <?= $pending > 0 ? 'bg-warning bg-opacity-25 text-dark' : 'bg-success bg-opacity-10 text-success' ?>"><i class="fa-solid <?= $pending > 0 ? 'fa-clock' : 'fa-circle-check' ?> fa-lg"></i></div>
                <div><h2 class="h5 mb-1">Inscrições aguardando análise <?php if ($pending > 0): ?><span class="badge bg-warning text-dark"><?= $pending ?></span><?php endif; ?></h2>
                    <p class="text-muted mb-0"><?= $pending > 0 ? 'Revise as solicitações pendentes para dar continuidade às inscrições.' : 'Tudo em dia! Nenhuma inscrição aguardando análise.' ?></p></div>
            </div>
            <a class="btn btn-primary" href="<?= url('/organizador/inscricoes') ?>"><i class="fa-solid fa-clipboard-list me-2"></i>Gerenciar inscrições</a>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel p-3 p-md-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div><h2 class="h5 mb-1">Meus campeonatos</h2><p class="text-muted small mb-0">Gerencie participantes, partidas e resultados.</p></div>
                    <span class="badge bg-light text-dark border"><?= count($championships) ?> cadastrados</span>
                </div>
                <?php foreach ($championships as $c): ?>
                    <?php
                    $occupied = (int) ($c['occupied_spots'] ?? $c['registrations_count'] ?? 0);
                    $capacity = (int) ($c['max_participants'] ?? 0);
                    $percent = $capacity > 0 ? min(100, max(0, (int) round($occupied * 100 / $capacity))) : 0;
                    $isOpen = championship_registration_open($c);
                    $label = championship_status_label($c);
                    ?>
                    <article class="border rounded-3 p-3 mb-3">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                            <div class="flex-grow-1">
                                <h3 class="h6 fw-bold mb-1"><?= e($c['name']) ?></h3>
                                <div class="small text-muted"><i class="fa-solid fa-trophy me-1"></i><?= e(in_array((int) ($c['sport_id'] ?? 0), [3, 15], true) ? 'Vôlei' : ($c['sport_name'] ?? '')) ?><?php if (!empty($c['event_date'])): ?> <span class="mx-1">·</span><i class="fa-regular fa-calendar me-1"></i><?= e(date('d/m/Y', strtotime($c['event_date']))) ?><?php endif; ?></div>
                                <?php if (championship_is_demo($c)): ?><span class="badge bg-warning text-dark mt-2">Demonstrativo</span><?php endif; ?>
                            </div>
                            <span class="badge <?= $isOpen ? 'bg-success' : 'bg-secondary' ?>"><?= e($label) ?></span>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between gap-2 small mb-1"><span class="text-muted">Vagas ocupadas</span><strong><?= $occupied ?><?= $capacity > 0 ? ' / ' . $capacity : '' ?></strong></div>
                            <?php if ($capacity > 0): ?><div class="progress" style="height:6px"><div class="progress-bar" role="progressbar" aria-label="Vagas ocupadas" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?= $percent ?>%"></div></div><?php endif; ?>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a class="btn btn-primary btn-sm" href="<?= url('/organizador/campeonatos/' . (int) $c['id'] . '/gerenciar') ?>"><i class="fa-solid fa-gear me-1"></i>Gerenciar competição</a>
                            <a class="btn btn-outline-secondary btn-sm" href="<?= url('/organizador/campeonatos/' . (int) $c['id'] . '/editar') ?>"><i class="fa-solid fa-pen me-1"></i>Editar</a>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$championships): ?><div class="text-center py-4 text-muted"><i class="fa-solid fa-trophy fa-2x mb-3"></i><p>Nenhum campeonato cadastrado.</p><a class="btn btn-outline-primary" href="<?= url('/organizador/campeonatos/novo') ?>">Criar campeonato</a></div><?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel p-3 p-md-4 mb-4">
                <h2 class="h5 mb-3">Situação dos eventos</h2>
                <div class="d-flex justify-content-between mb-2"><span><i class="fa-solid fa-circle text-primary me-2"></i>Ativos</span><strong><?= $active ?></strong></div>
                <div class="d-flex justify-content-between mb-3"><span><i class="fa-solid fa-circle text-secondary me-2"></i>Encerrados</span><strong><?= $closed ?></strong></div>
                <?php if ($tracked > 0): ?><div class="progress" style="height:10px" aria-label="Distribuição de eventos ativos e encerrados"><div class="progress-bar bg-primary" style="width:<?= $activePercent ?>%"></div><div class="progress-bar bg-secondary" style="width:<?= 100 - $activePercent ?>%"></div></div><?php else: ?><p class="small text-muted mb-0">Nenhum evento ativo ou encerrado.</p><?php endif; ?>
                <hr><h3 class="h6 mb-3">Ações rápidas</h3>
                <div class="d-grid gap-2"><a class="btn btn-outline-primary text-start" href="<?= url('/organizador/inscricoes') ?>"><i class="fa-solid fa-list-check me-2"></i>Ver inscrições</a><a class="btn btn-outline-secondary text-start" href="<?= url('/organizador/relatorios/inscricoes') ?>"><i class="fa-solid fa-file-csv me-2"></i>Exportar inscrições (CSV)</a></div>
            </div>
            <div class="panel p-3 p-md-4">
                <h2 class="h5 mb-3"><i class="fa-regular fa-bell me-2"></i>Notificações</h2>
                <?php foreach (($notifications ?? []) as $notification): ?>
                    <?php $link = $notification['link'] ?? ''; ?>
                    <?php if ($link !== ''): ?>
                        <a class="note notification-link" href="<?= url($link) ?>"><strong><?= e($notification['title'] ?? 'Notificação') ?></strong><span><?= e($notification['message']) ?></span></a>
                    <?php else: ?>
                        <p class="note"><strong><?= e($notification['title'] ?? 'Notificação') ?></strong><br><?= e($notification['message']) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (empty($notifications)): ?><p class="text-muted mb-0">Nenhuma notificação recente.</p><?php endif; ?>
            </div>
        </div>
    </div>
</section>
