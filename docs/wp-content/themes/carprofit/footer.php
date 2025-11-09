<!--footer-->
<footer class="footer" id="contacts">
	<div class="container">
		<div class="footer__inner">
			<div class="footer__contacts-container">
				<h3 class="footer__contacts-title title">КОНТАКТЫ</h3>
				<div class="footer__map">
					<map class="map">
						<iframe
							src="https://yandex.ru/map-widget/v1/?um=constructor%3A253f781c2952a4adca5880465a39498d7a12021ac3158e5c7161d03e204e41c9&amp;source=constructor"
							width="100%" height="100%" frameborder="0"></iframe>
					</map>
				</div>
				<ul class="footer__contacts-list">
					<li class="footer__list-item">
						<p class="footer__list-title">Адрес</p>
						<p class="footer__list-text"><?php echo get_theme_mod('section_contacts_address'); ?></p>
					</li>
					<li class="footer__list-item">
						<p class="footer__list-title">Email</p>
						<a class="footer__list-text" href="mailto:<?php echo get_theme_mod('section_contacts_email'); ?>"><?php echo get_theme_mod('section_contacts_email'); ?></a>
					</li>
					<li class="footer__list-item">
						<p class="footer__list-title">Телефон</p>
						<a class="footer__list-text" href="tel:<?php echo get_theme_mod('section_contacts_phone'); ?>"><?php echo get_theme_mod('section_contacts_phone'); ?></a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</footer>
<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(96202686, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/96202686" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<?php wp_footer(); ?>

</body>
</html>