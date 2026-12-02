<?php
$favoriteNames = [];
foreach ($sports as $sport) {
    if (in_array((int) $sport['id'], $favoriteSports, true)) $favoriteNames[] = $sport['name'];
}
$requestStatus = $organizerRequest['status'] ?? '';
?>
<style>
.pc-athlete-head{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.pc-athlete-avatar{display:grid;place-items:center;width:58px;height:58px;background:#dce9fc;color:#1559af;border-radius:14px;font-size:24px;flex-shrink:0}
.pc-athlete-card{background:#fff;border:1px solid #dce5ef;border-radius:12px;padding:20px;box-shadow:0 5px 20px #132d5008}
.pc-athlete-card h2{font-size:1.08rem;font-weight:750;margin:0 0 12px}
.pc-athlete-link{display:flex;align-items:center;gap:12px;text-decoration:none;color:inherit;height:100%}
.pc-athlete-link:hover{border-color:#1769d5;background:#fbfdff;color:#1559af}
.pc-athlete-icon{display:grid;place-items:center;flex-shrink:0;width:42px;height:42px;border-radius:10px;background:#eaf2ff;color:#1769d5}
.pc-athlete-link small{display:block;color:#67758a;margin-top:3px}
.pc-athlete-profile summary{cursor:pointer;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:12px}
.pc-athlete-profile summary::-webkit-details-marker{display:none}
.pc-athlete-profile[open] summary .fa-chevron-down{transform:rotate(180deg)}
.pc-athlete-profile .form-label{font-size:.85rem;font-weight:600;margin-bottom:5px}
.pc-athlete-profile .form-control{border-radius:8px;min-height:40px}
.pc-athlete-sports{display:flex;flex-wrap:wrap;gap:6px}
.pc-athlete-sports label{display:flex;align-items:center;gap:5px;border:1px solid #dce5ef;padding:6px 9px;border-radius:7px;font-size:.83rem;cursor:pointer}
.pc-athlete-sports input{accent-color:#1769d5}
.pc-athlete-note{border-left:3px solid #1769d5;background:#f4f7fc;padding:12px;margin-bottom:8px;border-radius:4px;font-size:.9rem}
</style>
<section class="page-band"><div class="container pc-athlete-head">
    <div class="pc-athlete-avatar"><i class="fa-solid fa-user"></i></div>
    <div><h1 class="mb-1">Painel do atleta</h1><p class="mb-0"><?= e($user['name'] ?? '') ?><?php if (!empty($user['city'])): ?> · <?= e($user['city']) ?><?php endif; ?></p></div>
</div></section>
<section class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4"><a class="pc-athlete-card pc-athlete-link" href="<?= url('/atleta/historico') ?>"><span class="pc-athlete-icon"><i class="fa-solid fa-clipboard-list"></i></span><div><strong>Minhas inscrições</strong><small>Histórico e pagamentos</small></div><i class="fa-solid fa-chevron-right ms-auto"></i></a></div>
        <div class="col-md-4"><a class="pc-athlete-card pc-athlete-link" href="<?= url('/atleta/favoritos') ?>"><span class="pc-athlete-icon"><i class="fa-solid fa-heart"></i></span><div><strong>Favoritos</strong><small>Campeonatos salvos</small></div><i class="fa-solid fa-chevron-right ms-auto"></i></a></div>
        <div class="col-md-4"><a class="pc-athlete-card pc-athlete-link" href="<?= url('/campeonatos') ?>"><span class="pc-athlete-icon"><i class="fa-solid fa-trophy"></i></span><div><strong>Campeonatos</strong><small>Pesquisar competições</small></div><i class="fa-solid fa-chevron-right ms-auto"></i></a></div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><h2 class="h5 fw-bold mb-0">Campeonatos recomendados</h2><a href="<?= url('/atleta/recomendacoes') ?>" class="small">Ver todos</a></div>
            <div class="row g-3 mb-4"><?php foreach (array_slice($recommendations, 0, 3) as $event): require BASE_PATH . '/app/Views/championships/_card.php'; endforeach; ?><?php if (!$recommendations): ?><div class="col-12"><div class="pc-athlete-card text-muted">Nenhum campeonato recomendado no momento. <a href="<?= url('/campeonatos') ?>">Ver campeonatos</a>.</div></div><?php endif; ?></div>
            <section class="pc-athlete-card"><h2><i class="fa-regular fa-bell text-primary me-2"></i>Notificações</h2>
            <?php foreach (array_slice($notifications, 0, 5) as $note): ?><div class="pc-athlete-note"><?= e($note['message']) ?></div><?php endforeach; ?>
            <?php if (!$notifications): ?><p class="text-muted mb-0">Nenhuma notificação.</p><?php elseif (count($notifications) > 5): ?><details class="mt-2"><summary>Ver outras notificações</summary><?php foreach (array_slice($notifications, 5) as $note): ?><div class="pc-athlete-note"><?= e($note['message']) ?></div><?php endforeach; ?></details><?php endif; ?>
            </section>
        </div>
        <aside class="col-lg-4">
            <section class="pc-athlete-card mb-3">
                <h2><i class="fa-regular fa-user text-primary me-2"></i>Meu perfil</h2>
                <strong><?= e($user['name'] ?? '') ?></strong><p class="small text-muted mb-2"><?= e($user['city'] ?? '') ?></p>
                <?php if ($favoriteNames): ?><p class="small mb-3"><strong>Esportes favoritos</strong><br><?= e(implode(' · ', $favoriteNames)) ?></p><?php endif; ?>
                <details class="pc-athlete-profile"><summary class="btn btn-outline-primary w-100"><span>Editar perfil</span><i class="fa-solid fa-chevron-down"></i></summary>
                    <form method="post" action="<?= url('/atleta/perfil') ?>" class="mt-3">
                        <?= csrf_field() ?>
                        <div class="mb-3"><label for="profileName" class="form-label">Nome</label><input id="profileName" class="form-control" name="name" value="<?= e($user['name'] ?? '') ?>" required></div>
                        <div class="mb-3"><label for="profilePhone" class="form-label">Telefone</label><input id="profilePhone" class="form-control" type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
                        <div class="mb-3"><label for="profileCity" class="form-label">Cidade</label><input id="profileCity" class="form-control" name="city" value="<?= e($user['city'] ?? '') ?>"></div>
                        <div class="mb-3"><label for="profileBirth" class="form-label">Data de nascimento</label><input id="profileBirth" class="form-control" type="date" name="birth_date" value="<?= e($user['birth_date'] ?? '') ?>"></div>
                        <div class="mb-3"><label for="profilePrice" class="form-label">Valor máximo preferido (R$)</label><input id="profilePrice" class="form-control" type="number" step="0.01" name="preferred_price_max" value="<?= e($user['preferred_price_max'] ?? '') ?>"></div>
                        <label class="form-label">Esportes favoritos</label><div class="pc-athlete-sports"><?php foreach ($sports as $sport): ?><label><input type="checkbox" name="sports[]" value="<?= (int) $sport['id'] ?>" <?= in_array((int) $sport['id'], $favoriteSports, true) ? 'checked' : '' ?>> <?= e($sport['name']) ?></label><?php endforeach; ?></div>
                        <button class="btn btn-primary w-100 mt-3">Salvar alterações</button>
                    </form>
                </details>
            </section>
            <?php if (($user['role'] ?? '') !== 'organizer'): ?>
            <section class="pc-athlete-card">
                <h2><i class="fa-solid fa-calendar-plus text-primary me-2"></i>Organizar campeonatos</h2>
                <?php if ($requestStatus === 'pending'): ?><span class="badge text-bg-warning mb-2">Em análise</span><p class="small text-muted mb-0">Sua solicitação aguarda avaliação.</p>
                <?php elseif ($requestStatus === 'approved'): ?><span class="badge text-bg-success">Aprovada</span><p class="small mt-2 mb-0">Acesso de organizador autorizado.</p>
                <?php else: ?>
                    <?php if ($requestStatus === 'rejected'): ?><span class="badge text-bg-danger mb-2">Solicitação rejeitada</span><?php if (!empty($organizerRequest['rejection_reason'])): ?><p class="small"><?= e($organizerRequest['rejection_reason']) ?></p><?php endif; ?><?php else: ?><p class="small text-muted">Solicite acesso para criar e gerenciar competições.</p><?php endif; ?>
                    <a class="btn btn-outline-primary w-100" href="<?= url('/organizador/solicitar') ?>">Solicitar acesso</a>
                <?php endif; ?>
                <?php if (!empty($organizerRequest['created_at'])): ?><details class="small mt-3"><summary>Detalhes da solicitação</summary><p class="mb-1 mt-2">Enviada: <?= e($organizerRequest['created_at']) ?></p><?php $reviewDate = $organizerRequest['reviewed_at'] ?? $organizerRequest['approved_at'] ?? ''; if ($reviewDate): ?><p class="mb-0">Análise: <?= e($reviewDate) ?></p><?php endif; ?></details><?php endif; ?>
            </section>
            <?php endif; ?>
        </aside>
    </div>
</section>
