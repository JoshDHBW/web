<div class="content content-last">
	<div class="content-bg">
		<div class="content-bg-bottom">
			<h2>Metin2 - Konzultáció</h2>
			<div class="firststeps-inner-content">
				<ul class="tabs-nav tabs2">
					<li id="tab1"><a href="?s=howto">Első lépések</a></li>
					<li id="tab2" class="selected"><a href="?s=tutorials">Konzultáció</a></li>
				</ul>
				<div class="tutorialsbox">
					<p>Üdvözlünk az online MMORPG Metin2-n! A bejelentkezésed után itt további információkat kapsz és megismered a sokrétű birodalmakat és az online szerepjáték lehetőségeit. Egy részletes konzultáció bevezet téged az MMORPG rejtelmeibe, és billentyűkombinációkat nevez meg, melyek egy folyékony és izgalmas játékot tesznek lehetővé.</p>
					<a href="main/tutorial_createcharacter.php" rel="#overlay" class="tutorial-btn">Karakter létrehozása</a>
					<a href="main/tutorial_introduction.php" rel="#overlay" class="tutorial-btn">Bevezetés</a>
				</div>
				<div class="box-foot"></div>
			</div>
		</div>
	</div>
</div>
<div class="shadow">&nbsp;</div>
<script type="text/javascript">
$(document).ready(function(){
	$(".tutorialsbox a[rel]").overlay({ 
		target: '#overlay',
		expose: 'black',
		 onBeforeLoad: function() { 
            // grab wrapper element inside content 
            var wrap = this.getContent().find(".contentWrap"); 
 
            // load the page specified in the trigger 
            wrap.load(this.getTrigger().attr("href")); 
        }
	});
});
</script>
