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
 <div class="pc-auth-shell" style="max-width:880px">
  <aside class="pc-auth-intro">
   <div class="pc-auth-brand"><i class="fa-solid fa-trophy"></i> Ponto Competitivo</div>
   <h2>O próximo desafio começa aqui.</h2>
   <p>Encontre campeonatos, acompanhe seus resultados e faça parte da comunidade esportiva.</p>
   <div class="pc-auth-benefit"><i class="fa-solid fa-calendar-days"></i> Campeonatos em um só lugar</div>
   <div class="pc-auth-benefit"><i class="fa-solid fa-ranking-star"></i> Resultados e classificações</div>
   <div class="pc-auth-benefit"><i class="fa-solid fa-users"></i> Conexão com o esporte regional</div>
  </aside>
  <form class="pc-auth-form" method="post">
   <?= csrf_field() ?>
   <span class="text-primary fw-semibold small text-uppercase">Área de acesso</span>
   <h1>Bem-vindo de volta!</h1>
   <p class="text-muted mb-4">Entre com sua conta para continuar.</p>
   <div class="mb-3"><label for="loginEmail" class="form-label">E-mail</label><input id="loginEmail" class="form-control" type="email" name="email" autocomplete="email" placeholder="seu@email.com" required></div>
   <div class="mb-4"><label for="loginPassword" class="form-label">Senha</label><input id="loginPassword" class="form-control" type="password" name="password" autocomplete="current-password" placeholder="Digite sua senha" required></div>
   <button class="btn btn-primary w-100"><i class="fa-solid fa-right-to-bracket me-2"></i>Entrar na minha conta</button>
   <div class="pc-auth-switch">Ainda não tem conta? <a class="fw-bold" href="<?= url('/cadastro') ?>">Criar conta</a></div>
  </form>
 </div>
</section>