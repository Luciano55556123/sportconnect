<section class="sc-public-hero">
    <?php $registrationsOpen = in_array($championship['registrations_open'] ?? false, [true, 1, '1', 't', 'true', 'yes', 'on'], true); ?>
    <?php $maximumSpots = (int) ($championship['max_participants'] ?? 0); ?>
    <?php $isFull = $maximumSpots > 0 && (int) ($occupiedSpots ?? 0) >= $maximumSpots; ?>
    <?php $registrationsClosed = !championship_registration_open($championship) || $isFull; ?>
    <?php $closedLabel = in_array($championship['status'] ?? '', ['encerrado', 'finished'], true) ? 'Campeonato encerrado' : (!championship_registration_open($championship) ? 'Inscrições encerradas' : 'Vagas esgotadas'); ?>
    <?php $contactWhatsapp = (string) (($championship['whatsapp_contato'] ?? '') ?: ($championship['organizer_phone'] ?? '')); ?>
    <?php $contactWhatsappNumber = whatsapp_number($contactWhatsapp); ?>
    <div class="container">
        <div class="sc-public-hero-grid">
            <div class="sc-public-copy">
                <span class="sc-status-chip"><?= e(championship_status_label($championship)) ?></span>
                <h1><?= e($championship['name']) ?></h1>
                <?php if (championship_is_demo($championship)): ?><span class="badge text-bg-warning">Campeonato demonstrativo — dados fictícios</span><?php endif; ?>
                <p><?= e($championship['description']) ?></p>
                <div class="sc-hero-meta">
                    <span><i class="fa-solid fa-trophy"></i><?= e(in_array((int) ($championship['sport_id'] ?? 0), [3, 15], true) ? 'Vôlei' : ($championship['sport_name'] ?? '')) ?></span>
                    <span><i class="fa-solid fa-layer-group"></i><?= e(ucfirst($championship['modality'] ?? 'misto')) ?></span>
                    <span><i class="fa-solid fa-calendar"></i><?= e(date('d/m/Y', strtotime($championship['event_date']))) ?></span>
                    <span><i class="fa-solid fa-location-dot"></i><?= e($championship['location']) ?></span>
                    <span><i class="fa-solid fa-user-tie"></i><?= e($championship['organizer_name'] ?? 'Organizador') ?></span>
                </div>
                <div class="sc-public-actions" id="registrationBack">
                    <?php if (!$registrationsClosed): ?>
                        <a class="btn btn-warning btn-lg px-4 py-3 fw-bold shadow-sm rounded-3" href="#registerForm"><i class="fa-solid fa-user-plus me-2"></i>Quero participar <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <?php else: ?>
                        <span class="badge text-bg-secondary"><?= $closedLabel ?></span>
                    <?php endif; ?>
                    <?php $mapLink = (string) ($championship['map_link'] ?? ''); ?>
                    <?php if (filter_var($mapLink, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $mapLink)): ?><a class="btn btn-outline-light btn-lg" target="_blank" rel="noopener" href="<?= e($mapLink) ?>">Abrir mapa</a><?php endif; ?>
                    <?php if ($championship['rules_file']): ?><a class="btn btn-outline-light btn-lg" href="<?= url('/campeonatos/' . (int) $championship['id'] . '/regulamento') ?>" target="_blank" rel="noopener">Regulamento</a><?php endif; ?>
                </div>
            </div>
            <aside class="sc-public-media">
                <img src="<?= url($championship['image']) ?>" alt="Imagem do campeonato <?= e($championship['name']) ?>">
                <div class="sc-public-price">
                    <span>Inscrição</span>
                    <strong>R$ <?= number_format((float) $championship['registration_fee'], 2, ',', '.') ?></strong>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="container py-4">
    <div class="row g-4">
        <div class="col-xl-8">
            <?php require BASE_PATH . '/app/Views/championships/_competition.php'; ?>
            <section class="sc-panel mt-4">
                <div class="sc-panel-head"><div><span class="sc-eyebrow">Comunidade</span><h2>Comentários e avaliações</h2></div></div>
                <?php foreach ($reviews as $review): ?>
                    <article class="sc-log"><strong><?= e($review['name']) ?> - <?= str_repeat('*', (int) $review['rating']) ?></strong><span><?= e($review['comment']) ?></span></article>
                <?php endforeach; ?>
                <?php if (!$reviews): ?><p class="text-muted mb-0">Nenhuma avaliação publicada.</p><?php endif; ?>
            </section>
        </div>

        <aside class="col-xl-4">
            <div class="sc-side-cta">
                <div class="sc-side-price"><span>Valor da inscrição</span><strong>R$ <?= number_format((float) $championship['registration_fee'], 2, ',', '.') ?></strong></div>
                <div class="sc-side-info">
                    <span><i class="fa-solid fa-users"></i><?= (int) ($occupiedSpots ?? 0) ?><?= $maximumSpots > 0 ? ' / ' . $maximumSpots : '' ?> vagas ocupadas</span>
                    <span><i class="fa-solid fa-city"></i><?= e($championship['city']) ?></span>
                    <span><i class="fa-brands fa-whatsapp"></i><?= e($contactWhatsapp) ?></span>
                </div>
                <?php if (!$registrationsClosed && !empty($championship['requires_payment']) && (float) ($championship['registration_fee'] ?? 0) > 0): ?>
                    <div class="alert alert-warning">Pagamento via PIX após a inscrição. Status inicial: aguardando pagamento.</div>
                <?php endif; ?>
                <form method="post" action="<?= url('/campeonatos/' . $championship['id'] . '/favoritar') ?>"><?= csrf_field() ?><button class="btn btn-outline-danger w-100"><i class="fa-solid fa-heart"></i> Favoritar</button></form>
                <?php if ($contactWhatsappNumber !== ''): ?><a class="btn btn-success w-100" target="_blank" href="https://wa.me/<?= e($contactWhatsappNumber) ?>"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a><?php endif; ?>
                <button class="btn btn-outline-primary w-100" onclick="navigator.share ? navigator.share({title: document.title, url: location.href}) : navigator.clipboard.writeText(location.href)"><i class="fa-solid fa-share-nodes"></i> Compartilhar</button>
                <?php if (!$registrationsClosed): ?>
                    <a class="btn btn-primary w-100 py-3 fw-semibold" href="#registerForm"><i class="fa-solid fa-user-plus me-2"></i>Realizar inscrição</a>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0"><?= $closedLabel ?></div>
                <?php endif; ?>
                <hr>
                <form method="post" action="<?= url('/campeonatos/' . $championship['id'] . '/avaliar') ?>" class="stack-form">
                    <?= csrf_field() ?>
                    <label class="form-label">Avaliar campeonato</label>
                    <select class="form-select" name="rating"><?php foreach ([5, 4, 3, 2, 1] as $stars): ?><option value="<?= $stars ?>"><?= $stars ?> <?= $stars === 1 ? 'estrela' : 'estrelas' ?></option><?php endforeach; ?></select>
                    <textarea class="form-control" name="comment" maxlength="1500" placeholder="Comentário (opcional)"></textarea>
                    <button class="btn btn-outline-primary">Avaliar</button>
                </form>
            </div>
        </aside>
    </div>
</section>

<?php if (!$registrationsClosed): ?>
<style>
#registerForm { display:none; scroll-margin-top: 90px; }
#registerForm:target { display:block; }
#registerForm .registration-card { max-width: 850px; margin: 0 auto; }
</style>
<section class="container py-4" id="registerForm" aria-labelledby="registerTitle">
    <div class="registration-card">
        <div class="card border-0 rounded-4 overflow-hidden shadow">
            <div class="d-flex justify-content-between align-items-start text-white border-0 p-4" style="background:#132d50">
                <div><span class="small text-white-50 text-uppercase fw-semibold">Ponto Competitivo · Inscrição online</span><h2 class="modal-title fs-4 mt-1" id="registerTitle">Garanta sua participação</h2><p class="mb-0 mt-1 text-white-50"><?= e($championship['name']) ?></p></div>
                <a class="btn-close btn-close-white" href="#registrationBack" aria-label="Fechar"></a>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 mb-4">
                    <div class="col-sm-4"><div class="border rounded-3 p-3 h-100"><small class="text-muted d-block"><i class="fa-solid fa-calendar me-1"></i> Data do evento</small><strong><?= e(date('d/m/Y', strtotime($championship['event_date']))) ?></strong></div></div>
                    <div class="col-sm-4"><div class="border rounded-3 p-3 h-100"><small class="text-muted d-block"><i class="fa-solid fa-users me-1"></i> Vagas</small><strong><?= $maximumSpots > 0 ? max(0, $maximumSpots - (int) ($occupiedSpots ?? 0)) . ' disponíveis' : 'Consulte o organizador' ?></strong></div></div>
                    <div class="col-sm-4"><div class="border rounded-3 p-3 h-100"><small class="text-muted d-block"><i class="fa-solid fa-wallet me-1"></i> Inscrição</small><strong class="text-success">R$ <?= number_format((float) ($championship['registration_fee'] ?? 0), 2, ',', '.') ?></strong></div></div>
                </div>
                <form method="post" action="<?= url('/campeonatos/' . $championship['id'] . '/inscrever') ?>" id="registrationSubmission">
                    <?= csrf_field() ?>
                    <h3 class="fs-6 fw-bold mb-3"><span class="badge text-bg-primary me-2">1</span> Dados do participante</h3>
                    <div class="row g-3 mb-4">
                        <div class="col-12"><label for="regName" class="form-label">Nome completo *</label><input id="regName" class="form-control" name="name" autocomplete="name" required placeholder="Seu nome completo"></div>
                        <div class="col-md-6"><label for="regPhone" class="form-label">Telefone / WhatsApp *</label><input id="regPhone" class="form-control" name="phone" type="tel" autocomplete="tel" required placeholder="(00) 00000-0000"></div>
                        <div class="col-md-6"><label for="regEmail" class="form-label">E-mail *</label><input id="regEmail" class="form-control" type="email" name="email" autocomplete="email" required placeholder="voce@email.com"></div>
                        <div class="col-md-6"><label for="regCity" class="form-label">Cidade *</label><input id="regCity" class="form-control" name="city" autocomplete="address-level2" required placeholder="Sua cidade"></div>
                        <div class="col-md-6"><label for="regCpf" class="form-label">CPF (opcional)</label><input id="regCpf" class="form-control" name="cpf" inputmode="numeric" placeholder="000.000.000-00"></div>
                    </div>
                    <h3 class="fs-6 fw-bold mb-3"><span class="badge text-bg-primary me-2">2</span> Informações da competição</h3>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6"><label for="regTeam" class="form-label">Equipe</label><input id="regTeam" class="form-control" name="team" placeholder="Nome da equipe" <?= ($championship['registration_type'] ?? '') === 'team' ? 'required' : '' ?>></div>
                        <div class="col-md-6"><label for="regCategory" class="form-label">Categoria</label><input id="regCategory" class="form-control" name="category" placeholder="Sua categoria"></div>
                        <div class="col-12"><label for="regNotes" class="form-label">Observações (opcional)</label><textarea id="regNotes" class="form-control" name="notes" rows="2" placeholder="Informações adicionais"></textarea></div>
                    </div>
                    <div class="rounded-3 bg-light p-3 mb-2">
                        <h3 class="fs-6 fw-bold"><span class="badge text-bg-primary me-2">3</span> Próximos passos</h3>
                        <?php if (!empty($championship['requires_payment']) && (float) ($championship['registration_fee'] ?? 0) > 0): ?><p class="small mb-0">Após enviar a inscrição, siga as orientações de pagamento via PIX. A confirmação depende da análise do organizador.</p><?php else: ?><p class="small mb-0">Após enviar, acompanhe a situação da inscrição pelo sistema.</p><?php endif; ?>
                    </div>
                    <p class="small text-muted mb-0">* Campos obrigatórios.</p>
                </form>
            </div>
            <div class="card-footer bg-white border-top p-3 p-md-4 d-flex justify-content-between">
                <a class="btn btn-outline-secondary" href="#registrationBack">Voltar</a>
                <button type="submit" form="registrationSubmission" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fa-solid fa-check me-2"></i>Enviar inscrição</button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
