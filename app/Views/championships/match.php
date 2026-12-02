<?php
$current = null;
foreach ($matches as $row) {
    if ((int) $row['id'] === (int) $match['id']) {
        $current = $row;
        break;
    }
}
$current ??= $match;
$events = $eventsByMatch[(int) $match['id']] ?? [];
$sets = $setsByMatch[(int) $match['id']] ?? [];
$home = $current['home_team_name'] ?? $current['home_athlete_name'] ?? 'A definir';
$away = $current['away_team_name'] ?? $current['away_athlete_name'] ?? 'A definir';
$sport = mb_strtolower((string) ($championship['sport_name'] ?? ''), 'UTF-8');
$isGoalSport = in_array($sport, ['futebol', 'futsal', 'handebol'], true);
$user = \App\Core\Auth::user();
$canManage = $user && (($user['role'] ?? '') === 'admin' || (($user['role'] ?? '') === 'organizer' && (int) $user['id'] === (int) $championship['organizer_id']));
$statusLabels = ['agendada'=>'Agendada','em_andamento'=>'Em andamento','finalizada'=>'Finalizada','adiada'=>'Adiada','cancelada'=>'Cancelada'];
$eventLabels = ['gol'=>'Gol','gol_contra'=>'Gol contra','penalti_convertido'=>'Pênalti convertido','penalti_perdido'=>'Pênalti perdido','cartao_amarelo'=>'Cartão amarelo','cartao_vermelho'=>'Cartão vermelho','substituicao'=>'Substituição','ponto'=>'Ponto','saque'=>'Saque','bloqueio'=>'Bloqueio','observacao'=>'Observação'];
?>
<section class="page-band"><div class="container"><div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-outline-secondary btn-sm" href="<?= url('/campeonatos/' . (int) $championship['id']) ?>"><i class="fa-solid fa-arrow-left me-1"></i>Voltar ao campeonato</a><?php if ($canManage): ?><a class="btn btn-primary btn-sm" href="<?= url('/organizador/campeonatos/' . (int) $championship['id'] . '/partidas/' . (int) $match['id'] . '/gerenciar') ?>">Gerenciar partida</a><a class="btn btn-outline-primary btn-sm" href="<?= url('/organizador/campeonatos/' . (int) $championship['id'] . '/gerenciar#partidas') ?>">Todas as partidas</a><?php endif; ?></div><h1><?= e($home) ?> x <?= e($away) ?></h1><p><?= e($championship['name']) ?></p><span class="badge bg-primary"><?= e($statusLabels[$current['status'] ?? ''] ?? ($current['status'] ?? 'Agendada')) ?></span><?php if (championship_is_demo($championship)): ?> <span class="badge bg-warning text-dark">Demonstrativo</span><?php endif; ?></div></section>
<section class="container py-4 match-public-page">
    <div class="match-score-hero">
        <div class="match-score-team"><img src="<?= e(team_shield_url(['name' => $home])) ?>" alt="Escudo de <?= e($home) ?>"><strong><?= e($home) ?></strong></div>
        <div class="match-score-result"><span><?= $current['home_score'] !== null ? (int) $current['home_score'] : '-' ?></span><small>x</small><span><?= $current['away_score'] !== null ? (int) $current['away_score'] : '-' ?></span></div>
        <div class="match-score-team"><img src="<?= e(team_shield_url(['name' => $away])) ?>" alt="Escudo de <?= e($away) ?>"><strong><?= e($away) ?></strong></div>
        <div class="info-grid mt-3">
            <span><i class="fa-solid fa-layer-group"></i><?= e($current['phase']) ?></span>
            <span><i class="fa-solid fa-calendar"></i><?= e($current['match_date'] ? date('d/m/Y', strtotime($current['match_date'])) : 'Nao informado') ?></span>
            <span><i class="fa-solid fa-clock"></i><?= e($current['match_time'] ? substr($current['match_time'], 0, 5) : 'Nao informado') ?></span>
            <span><i class="fa-solid fa-location-dot"></i><?= e($current['venue'] ?? 'Nao informado') ?></span>
        </div>
    </div>
    <div class="row g-3 mt-1">
        <div class="<?= $isGoalSport && !$sets ? 'col-12' : 'col-lg-6' ?>"><div class="panel h-100 timeline-modern"><h2>Eventos da partida</h2><?php foreach ($events as $event): ?><div class="timeline-item"><strong><?= e(($event['minute'] ?? '') . (!empty($event['additional_time']) ? '+' . $event['additional_time'] : '') . "'") ?></strong> <?= e($event['athlete_name'] ?? 'Evento') ?> - <?= e($eventLabels[$event['event_type']] ?? str_replace('_', ' ', $event['event_type'])) ?> - <?= e($event['team_name'] ?? '') ?></div><?php endforeach; ?><?php if (!$events): ?><p class="text-muted">Nenhum evento registrado.</p><?php endif; ?></div></div>
        <?php if (!$isGoalSport || $sets): ?><div class="col-lg-6"><div class="panel h-100 timeline-modern"><h2>Sets</h2><?php foreach ($sets as $set): ?><div class="timeline-item">Set <?= (int) $set['set_number'] ?>: <?= (int) $set['home_score'] ?> x <?= (int) $set['away_score'] ?></div><?php endforeach; ?><?php if (!$sets): ?><p class="text-muted">Nenhum set registrado.</p><?php endif; ?></div></div><?php endif; ?>
    </div>
</section>
