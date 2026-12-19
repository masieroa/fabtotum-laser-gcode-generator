<iframe id="lasergen-frame" src="<?php echo $app_url; ?>" style="width:100%;height:1500px;border:0;display:block;background:#f4f2ee"></iframe>
<script>
(function(){
  var f = document.getElementById('lasergen-frame');
  function fit(){ try{ var h = f.contentWindow.document.documentElement.scrollHeight; if(h>300) f.style.height = (h+20)+'px'; }catch(e){} }
  f.addEventListener('load', function(){ fit(); setInterval(fit, 1500); });
})();
</script>
