</main><footer class="kb-footer"><p>© <?=date('Y')?> <?=h(SITE_NAME)?> · Kino dünyan səninlə.</p></footer>
<?php if(current_user()):?><script>
(()=>{let last=Date.now();let active=true;document.addEventListener('visibilitychange',()=>{active=!document.hidden;last=Date.now()});setInterval(()=>{const now=Date.now();const sec=Math.min(60,Math.floor((now-last)/1000));last=now;if(active&&sec>0){const fd=new FormData();fd.append('csrf_token',<?=json_encode(csrf_token())?>);fd.append('seconds',String(sec));fetch('/activity.php',{method:'POST',body:fd,credentials:'same-origin'}).catch(()=>{});}},60000);})();
</script><?php endif;?>
</body></html>
