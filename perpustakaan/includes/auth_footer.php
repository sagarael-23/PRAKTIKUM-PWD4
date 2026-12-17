    </div>
  </section>
</div>
<script>
(function(){
  document.getElementById('btnTheme').onclick=function(){
    var d=document.documentElement, n=d.getAttribute('data-theme')==='dark'?'light':'dark';
    d.setAttribute('data-theme',n); try{localStorage.setItem('theme',n)}catch(e){}
  };
  // tombol lihat/sembunyikan password
  document.querySelectorAll('[data-toggle-pw]').forEach(function(b){
    b.onclick=function(){
      var i=document.getElementById(b.dataset.togglePw);
      i.type = i.type==='password' ? 'text' : 'password';
    };
  });
})();
</script>
</body>
</html>
