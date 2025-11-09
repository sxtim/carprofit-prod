<?php
/*
Template Name: About
*/
?>

<?php get_header('black'); ?>

<div class="main">
  <!--about-->
  <section class="about _section">
    <div class="container">
      <h3 class="title about__title">О НАС</h3>
      <div class="about__inner _inner">
        <div class="about__inner-item">
          <img class="about__img" src="<?php bloginfo('template_url'); ?>/assets/images/about/about.png" alt="img">
        </div>
        <div class="about__content">
          <p> Компания Carprofitmsk создана для помощи автовладельцам оперативно закрывать вопросы касающиеся срочной продажи личных автомобилей, а также для помощи корпоративным клиентам быстро продать свои автопарки на самых выгодных условиях. </p>
          <br>
          <p> Carprofitmsk - частная компания с дилерскими стандартами, но без роботизированной структуры.       У нас каждый клиент получает то, что хочет, в индивидуальном порядке. Мы всегда находим компромисс. </p>
          <br>
          <p>	Опыт сотрудников подтвержден работой в крупнейших холдингах, таких как Major, Rolf, Автоспеццентр, Автомир.</p>

          <a class="about__link" href="<?php echo get_site_url(); ?>/rekvizity">Реквизиты компании</a>
        </div>
      </div>
    </div>
  </section>
  <section class="partners _section">
    <div class="container">
      <h3 class="title">НАШИ ПАРТНЕРЫ</h3>
      <div class="partners__inner _inner">
        <div class="partners__item">
          <img class="partners__item-img" src="<?php bloginfo('template_url'); ?>/assets/images/about/major.svg" alt="img">
        </div>
        <div class="partners__item">
          <img class="partners__item-img" src="<?php bloginfo('template_url'); ?>/assets/images/about/evro.svg" alt="img">
        </div>
        <div class="partners__item">
          <img class="partners__item-img" src="<?php bloginfo('template_url'); ?>/assets/images/about/rolf.svg" alt="img">
        </div>
        <div class="partners__item">
          <img class="partners__item-img" src="<?php bloginfo('template_url'); ?>/assets/images/about/carcade.svg" alt="img">
        </div>
        <div class="partners__item">
          <img class="partners__item-img" src="<?php bloginfo('template_url'); ?>/assets/images/about/lp.svg" alt="img">
        </div>
      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>
