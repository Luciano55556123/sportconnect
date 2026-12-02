<style>
.pc-auth{background:#f2f6fc;padding:48px 16px;min-height:75vh;display:flex;align-items:center;justify-content:center}
.pc-auth-shell{width:100%;max-width:1030px;display:grid;grid-template-columns:minmax(250px,.8fr) minmax(0,1.2fr);border:1px solid #dce5f1;border-radius:22px;overflow:hidden;background:white;box-shadow:0 18px 55px #132d5014}
.pc-auth-intro{background:linear-gradient(145deg,#102743,#1b4c8d);color:#fff;padding:40px;display:flex;flex-direction:column;justify-content:center;gap:18px}
.pc-auth-intro h2{color:white;font-size:clamp(1.6rem,3vw,2.3rem);line-height:1.15;font-weight:800;margin:0}
.pc-auth-intro p{color:#d7e6fa;line-height:1.65;margin:0}
.pc-auth-brand{display:flex;align-items:center;gap:10px;font-weight:700;font-size:1rem}
.pc-auth-benefit{display:flex;gap:12px;align-items:center;color:#e4efff;font-size:.93rem}
.pc-auth-benefit i{width:32px;height:32px;display:grid;place-items:center;background:#ffffff18;border-radius:9px;color:#ffcf40}
.pc-auth-form{padding:40px;min-width:0;color:#142b49}
.pc-auth-form h1{font-size:1.9rem;font-weight:800;margin:0 0 8px;color:#142b49}
.pc-auth-form .form-label{font-weight:600;font-size:.9rem;margin-bottom:6px}
.pc-auth-form .form-control{min-height:46px;border-color:#ccd8e6;border-radius:9px;background:#fbfdff}
.pc-auth-form .form-control:focus{border-color:#1769d5;box-shadow:0 0 0 3px #1769d51a}
.pc-auth-form .btn-primary{min-height:48px;font-weight:700;border-radius:9px}
.pc-auth-form .pc-auth-switch{border-top:1px solid #e2e9f1;padding-top:18px;margin-top:22px;text-align:center;font-size:.95rem}
.pc-auth-sports{display:flex;gap:8px;flex-wrap:wrap}
.pc-auth-sports label{display:flex;align-items:center;gap:7px;border:1px solid #d9e3ee;border-radius:9px;padding:8px 11px;cursor:pointer;font-size:.87rem}
.pc-auth-sports label:has(input:checked){background:#edf5ff;border-color:#1769d5;color:#1559ab}
.pc-auth-sports input{accent-color:#1769d5}
@media(max-width:767px){.pc-auth{padding:20px 12px}.pc-auth-shell{grid-template-columns:1fr}.pc-auth-intro{padding:25px;gap:10px}.pc-auth-intro .pc-auth-benefit{display:none}.pc-auth-form{padding:25px 20px}.pc-auth-intro h2{font-size:1.5rem}}
</style>
<section class="pc-auth">
 <div class="pc-auth-shell">
  <aside class="pc-auth-intro">
   <div class="pc-auth-brand"><i class="fa-solid fa-trophy"></i> Ponto Competitivo</div>
   <h2>Seu esporte, suas próximas conquistas.</h2>
   <p>Crie sua conta e descubra novas oportunidades de competir na sua região.</p>
   <div class="pc-auth-benefit"><i class="fa-solid fa-magnifying-glass"></i> Encontre competições</div>
   <div class="pc-auth-benefit"><i class="fa-solid fa-user-plus"></i> Faça inscrições online</div>
   <div class="pc-auth-benefit"><i class="fa-solid fa-chart-line"></i> Acompanhe seu desempenho</div>
  </aside>
  <form class="pc-auth-form" method="post">
   <?= csrf_field() ?>
   <span class="text-primary fw-semibold small text-uppercase">Faça parte</span>
   <h1>Crie sua conta</h1>
   <p class="text-muted mb-4">Preencha seus dados para começar.</p>
   <h2 class="fs-6 fw-bold mb-3">Dados pessoais</h2>
   <div class="row g-3 mb-4">
    <div class="col-12"><label class="form-label" for="regName">Nome completo *</label><input id="regName" class="form-control" name="name" autocomplete="name" placeholder="Seu nome completo" required></div>
    <div class="col-md-6"><label class="form-label" for="regEmail">E-mail *</label><input id="regEmail" class="form-control" type="email" name="email" autocomplete="email" placeholder="seu@email.com" required></div>
    <div class="col-md-6"><label class="form-label" for="regPassword">Senha *</label><input id="regPassword" class="form-control" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Mínimo de 8 caracteres" required></div>
    <div class="col-md-6"><label class="form-label" for="regPhone">Telefone</label><input id="regPhone" class="form-control" type="tel" name="phone" autocomplete="tel" placeholder="(00) 00000-0000"></div>
    <div class="col-md-6"><label class="form-label" for="regCity">Cidade</label><input id="regCity" class="form-control" name="city" autocomplete="address-level2" placeholder="Sua cidade"></div>
    <div class="col-md-6"><label class="form-label" for="regBirth">Data de nascimento</label><input id="regBirth" class="form-control" type="date" name="birth_date" autocomplete="bday"></div>
    <div class="col-md-6"><label class="form-label" for="regPrice">Valor máximo preferido (R$)</label><input id="regPrice" class="form-control" type="number" step="0.01" name="preferred_price_max" placeholder="Ex.: 100,00"></div>
   </div>
   <h2 class="fs-6 fw-bold mb-1">Seus esportes favoritos</h2>
   <p class="small text-muted mb-3">Escolha as modalidades que mais interessam a você (opcional).</p>
   <div class="pc-auth-sports mb-3"><?php foreach ($sports as $sport): ?><label><input type="checkbox" name="sports[]" value="<?= (int) $sport['id'] ?>"> <?= e($sport['name']) ?></label><?php endforeach; ?></div>
   <p class="small text-muted">* Campos obrigatórios.</p>
   <button class="btn btn-primary w-100"><i class="fa-solid fa-user-plus me-2"></i>Criar minha conta</button>
   <div class="pc-auth-switch">Já tem conta? <a class="fw-bold" href="<?= url('/login') ?>">Entrar</a></div>
  </form>
 </div>
</section>