<?php
require __DIR__.'/includes/app.php';
head('Links e canais oficiais','Acesse os principais links, contatos e canais da Lamon Serviços.');
try {
    $rows=db()->query("SELECT title,icon,href,new_tab FROM site_links WHERE status='active' ORDER BY sort_order,id")->fetchAll();
    $available=true;
} catch(Throwable $e) {
    $rows=[];
    $available=false;
    error_log('Lamon links: '.$e->getMessage());
}
?>
<main class="bio-page">
  <div class="bio-shell">
    <div class="bio-identity">
      <div class="bio-logo"><?=brand(true)?></div>
      <span class="bio-kicker"><i class="bi bi-patch-check" aria-hidden="true"></i> CANAIS OFICIAIS</span>
      <h1>Lamon Serviços</h1>
      <p>Gestão condominial, confiança e capacitação.</p>
    </div>
    <section class="bio-content" aria-label="Links oficiais">
      <div class="bio-section-title"><span>ACESSOS RÁPIDOS</span><span class="bio-rule"></span></div>
      <div class="bio-buttons">
      <?php $shown=0; foreach($rows as $r): if(!valid_link($r['href']))continue;
        $href=$r['href'];
        if(preg_match('~^/(?:links|admin/install|admin/index|index)\.php(?:[?#]|$)~',$href)){
          $href=preg_replace('~^/admin/index\.php(?=[?#]|$)~','/admin/',$href);
          $href=preg_replace('~^/index\.php(?=[?#]|$)~','/',$href);
          $href=preg_replace('~^/(links|admin/install)\.php(?=[?#]|$)~','/$1',$href);
        }
        $shown++; ?>
        <a class="bio-link" href="<?=h($href)?>" <?=$r['new_tab']?'target="_blank" rel="noopener noreferrer"':''?>>
          <span class="bio-link-icon"><i class="bi <?=h(ico($r['icon']))?>" aria-hidden="true"></i></span>
          <span class="bio-link-text"><?=h($r['title'])?></span>
          <i class="bi <?=$r['new_tab']?'bi-arrow-up-right':'bi-arrow-right'?> bio-arrow" aria-hidden="true"></i>
        </a>
      <?php endforeach; ?>
      <?php if(!$shown): ?>
        <p class="bio-empty"><?=$available?'Novos links serão publicados em breve.':'Os links estão temporariamente indisponíveis.'?></p>
      <?php endif; ?>
      </div>
    </section>
    <div class="bio-signature"><span class="bio-line"></span><span>Confiança · Capacitação · Excelência</span><small>© <?=date('Y')?> Lamon Serviços</small></div>
  </div>
</main>
</body></html>
