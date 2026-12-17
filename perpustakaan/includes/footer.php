  </main>
  <footer class="footer">&copy; <?= date('Y') ?> PustakaKu · Sistem Perpustakaan Sederhana (PHP &amp; MySQL)</footer>
</div>

<!-- TOAST -->
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="toast toast-<?= e($f['type']) ?>" id="toast">
    <span class="toast-ic"><?= icon($f['type'] === 'success' ? 'check' : 'alert', 18) ?></span>
    <span><?= e($f['msg']) ?></span>
    <button class="toast-x" onclick="this.parentElement.remove()" aria-label="Tutup"><?= icon('x', 16) ?></button>
  </div>
<?php endif; ?>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal" id="modalHapus" role="dialog" aria-modal="true" aria-labelledby="mTitle">
  <div class="modal-box">
    <div class="modal-ic"><?= icon('trash', 26) ?></div>
    <h3 id="mTitle">Hapus buku ini?</h3>
    <p>Buku <b id="mJudul"></b> akan dihapus permanen dan tidak bisa dikembalikan.</p>
    <form method="post" action="hapus.php" class="modal-actions">
      <input type="hidden" name="id" id="mId">
      <button type="button" class="btn" id="mBatal">Batal</button>
      <button type="submit" class="btn btn-danger-solid">Ya, Hapus</button>
    </form>
  </div>
</div>

<script>
(function(){
  var $=function(s){return document.querySelector(s)};
  var sb=$('#sidebar'), ov=$('#overlay');
  function toggle(open){sb.classList.toggle('open',open);ov.classList.toggle('show',open)}
  var bm=$('#btnMenu'); if(bm) bm.onclick=function(){toggle(true)};
  ov.onclick=function(){toggle(false)};

  $('#btnTheme').onclick=function(){
    var d=document.documentElement, n=d.getAttribute('data-theme')==='dark'?'light':'dark';
    d.setAttribute('data-theme',n); try{localStorage.setItem('theme',n)}catch(e){}
  };

  var um=$('#userMenu');
  $('#btnUser').onclick=function(ev){ev.stopPropagation();um.classList.toggle('open')};
  document.addEventListener('click',function(){um.classList.remove('open')});

  var t=$('#toast'); if(t) setTimeout(function(){t.classList.add('hide');setTimeout(function(){t.remove()},400)},4000);

  var m=$('#modalHapus');
  document.querySelectorAll('[data-hapus]').forEach(function(b){
    b.onclick=function(){ $('#mId').value=b.dataset.id; $('#mJudul').textContent='“'+b.dataset.judul+'”'; m.classList.add('show'); };
  });
  function tutup(){m.classList.remove('show')}
  $('#mBatal').onclick=tutup;
  m.onclick=function(ev){if(ev.target===m)tutup()};
  document.addEventListener('keydown',function(ev){if(ev.key==='Escape'){tutup();toggle(false)}});
})();
</script>
</body>
</html>
