<?php
/*
Template Name: Home
*/
?>
<?php get_header(); ?>

<div class="main">
  <!--top-->
  <section class="top _section"
           style="background-image: url(<?php bloginfo('template_url'); ?>/assets/images/top-bg2.jpg);">
    <div class="container">
      <div class="top__content">
        <h1 data-wow-delay=".5s" class="top__title"
        <p>ВЫКУП АВТО</p>
        <p>“в любом состоянии”</p>
        </h1>
        <!--        <h2 class="top__subtitle">От вас только желание Оценить</h2>-->
        <img class="top__banner" src="<?php bloginfo('template_url'); ?>/assets/images/svg/banner.svg" alt="banner">
        <button class="button button__white top__button btn-open-modal-buyback" type="button">нажми оценим
        </button>
      </div>
    </div>
  </section>
  <!--benefits-->
  <section class="benefits _section">
    <div class="container">
      <h3 class="title">ПОЧЕМУ CARPROFITMSK?</h3>
      <div class="benefits__inner _inner">
        <div class="benefits__content">
          <ol class="benefits__list">
            <li class="benefits__item">
              <p class="benefits__item-title">Сделаем все за Вас</p>
              <p class="benefits__item-text">Нет желания общаться с “перекупами”, не уверены что авто
                “переживет” диагностику у дилера. Приедем, продиагностируем на месте
              </p>
            </li>
            <li class="benefits__item">
              <p class="benefits__item-title">Деньги сразу</p>
              <p class="benefits__item-text">Привезем наличные, переведем на карту или расчетный счет.
                В договоре укажем нужную для Вас сумму.</p>
            </li>
            <li class="benefits__item">
              <p class="benefits__item-title">Предложим лучший вариант</p>
              <p class="benefits__item-text">Выкупим авто по рыночной стоимости, дороже дилера.
                не будем забивать голову ненужной информацией.</p>
            </li>
            <!--            <li class="benefits__item">-->
            <!--              <p class="benefits__item-title">Диагностика в подарок</p>-->
            <!--              <p class="benefits__item-text">Диагностика на месте, заключение эксперта на почту или в-->
            <!--                мессенджеры. Данная процедура вас ни к чему не обязывает.</p>-->
            <!--            </li>-->
            <!--            <li class="benefits__item">-->
            <!--              <p class="benefits__item-title">Доступ в закрытый VIP клуб</p>-->
            <!--              <p class="benefits__item-text">Знакомство с партнерами по детейлингу, малярами,-->
            <!--                мастерами агрегатного цеха, кредитными специалистами. Все услуги по выгодным-->
            <!--                ценам.</p>-->
            <!--            </li>-->
            <li class="benefits__item">
              <p class="benefits__item-title">Выезд по России</p>
              <p class="benefits__item-text">Область выкупа авто Москва +1500км. Вы в Москве, авто в
                Уфе - не проблема.</p>
            </li>
          </ol>
          <img class="benefits__img" src="<?php bloginfo('template_url'); ?>/assets/images/lexus-right.png" alt="car">
        </div>
        <div class="banner-socials">
          <img class="banner-socials__img" src="<?php bloginfo('template_url'); ?>/assets/images/banners/img-phone.png"
               alt="cars">
          <div class="banner-socials__content">
            <p class="banner-socials__t1">Присылайте фото, видео и описание Вашего автомобиля для предварительной
              оценки его стоимости в наши мессенджеры</p>
            <div class="header__social banner-socials__icons">
              <a class="header__social-link banner-socials__link" href="https://t.me/<?php echo get_theme_mod('section_contacts_telegram'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="64" viewBox="-2 0 45 31" fill="none">
                  <path id="telegram"
                        d="M36.7528 0.382654L1.31463 14.1191C-0.111446 14.7587 -0.593796 16.0398 0.969888 16.735L10.0614 19.6392L32.0432 5.98373C33.2434 5.12643 34.4722 5.35505 33.4149 6.29806L14.5354 23.4805L13.9423 30.7521C14.4917 31.8748 15.4975 31.88 16.139 31.322L21.3623 26.3541L30.308 33.0874C32.3857 34.3239 33.5162 33.526 33.9632 31.2598L39.8309 3.33249C40.4401 0.542967 39.4011 -0.686092 36.7528 0.382654Z"
                        fill="#0088cc"/>
                </svg>
              </a>
              <a class="header__social-link banner-socials__link" href="https://wa.me/<?php echo get_theme_mod('section_contacts_whatsapp'); ?>">
                <svg width="64" height="64" viewBox="-2 0 45 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path id="whatsapp" fill-rule="evenodd" clip-rule="evenodd"
                        d="M19.9942 0C8.96855 0 0 8.97106 0 19.9998C0 24.3737 1.41054 28.43 3.80834 31.7225L1.31632 39.1532L9.0037 36.6963C12.1655 38.7892 15.9387 40 20.0058 40C31.0314 40 40 31.0286 40 20.0002C40 8.97142 31.0314 0.000330607 20.0058 0.000330607L19.9942 0ZM14.4107 10.159C14.0229 9.23023 13.729 9.19506 13.1415 9.17117C12.9414 9.15955 12.7185 9.14795 12.4714 9.14795C11.707 9.14795 10.9079 9.37127 10.4259 9.86504C9.83836 10.4647 8.38069 11.8636 8.38069 14.7327C8.38069 17.6017 10.473 20.3764 10.755 20.7647C11.0489 21.1523 14.834 27.1253 20.7111 29.5596C25.307 31.4643 26.6708 31.2878 27.7167 31.0644C29.2447 30.7353 31.1608 29.606 31.6429 28.2425C32.1249 26.8784 32.1249 25.7143 31.9835 25.4674C31.8426 25.2205 31.4544 25.0798 30.8669 24.7855C30.2794 24.4915 27.4228 23.0806 26.8821 22.8924C26.3529 22.6926 25.8477 22.7633 25.4483 23.3278C24.884 24.1155 24.3317 24.9153 23.8848 25.3971C23.5322 25.7734 22.9559 25.8205 22.4743 25.6204C21.8277 25.3503 20.0178 24.7148 17.7842 22.7278C16.0561 21.1878 14.8808 19.2715 14.5401 18.6954C14.1991 18.1077 14.5049 17.7663 14.7749 17.449C15.0689 17.0844 15.3509 16.8259 15.6448 16.4847C15.9387 16.1439 16.1033 15.9674 16.2914 15.5676C16.4914 15.1796 16.35 14.7798 16.2091 14.4858C16.0681 14.1918 14.8927 11.3228 14.4107 10.159Z"
                        fill="#25d366"/>
                </svg>
              </a>
            </div>
            <p class="banner-socials__t2">Оценить Авто</p>
          </div>
        </div>
        <!--        <div class="banner">-->
        <!--          <img class="banner__img" src="-->
        <?php //bloginfo('template_url'); ?><!--/assets/images/cars-banner.png" alt="cars">-->
        <!--          <div class="banner__content">-->
        <!--            <p class="banner__t1 benefits__banner-t1">ИМПОРТ АВТО ИЗ АЗИИ: <span> Корея, Китай, ОАЭ </span></p>-->
        <!--            <p class="benefits__banner-t2">с выгодой в 10-20% от цены в РФ-->
        <!--              <img src="-->
        <?php //bloginfo('template_url'); ?><!--/assets/images/svg/korea-flag.svg" alt="flag"><img-->
        <!--                  src="--><?php //bloginfo('template_url'); ?><!--/assets/images/svg/flag-of-china.svg"-->
        <!--                  alt="flag"><img-->
        <!--                  src="-->
        <?php //bloginfo('template_url'); ?><!--/assets/images/svg/arab-emirates-flag.svg" alt="flag"></p>-->
        <!--            <p class="banner__t3">Автоподбор</p>-->
        <!--            <button class="button button__white docs__button btn-open-modal-buyback" type="button">ПОДОБРАТЬ-->
        <!--              автомобиль-->
        <!--            </button>-->
        <!--          </div>-->
        <!--        </div>-->
      </div>
    </div>
  </section>
  <!--buyback-->
  <section class="buyback _section">
    <div class="container">
      <h3 class="title buyback__title">МЫ ВЫКУПАЕМ</h3>
      <div class="buyback__inner _inner">
        <ul class="buyback__list">
          <li class="buyback__item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/ic-car1.svg" alt="car"
                 class="buyback__item-img">
            <div class="buyback__item-content">
              <p class="buyback__item-title">автомобили любой ценовой категории</p>
              <p class="buyback__item-text">бюджетные, стандартные или премиум класса</p>
            </div>
          </li>
          <li class="buyback__item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/ic-car2.svg" alt="car"
                 class="buyback__item-img">
            <div class="buyback__item-content">
              <p class="buyback__item-title">автомобили любой степени износа</p>
              <p class="buyback__item-text">от идеального состояния до аварийного: битые и не на ходу </p>
            </div>
          </li>
          <li class="buyback__item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/ic-car3.svg" alt="car"
                 class="buyback__item-img">
            <div class="buyback__item-content">
              <p class="buyback__item-title">автомобили с разными правами долга</p>
              <p class="buyback__item-text">кредитные, находящиеся в ломбарде или в залоге у банка</p>
            </div>
          </li>
        </ul>
        <img class="buyback__image" src="<?php bloginfo('template_url'); ?>/assets/images/car1.png" alt="car">
      </div>
    </div>
  </section>
  <!--docs-->
  <section class="docs _section">
    <div class="container">
      <h3 class="title">Необходимые документы</h3>
      <div class="docs__inner _inner">
        <ul class="docs__list">
          <li class="docs__list-item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/docs/passport.svg" alt="pass"
                 class="docs__list-img">
            <p class="docs__item-title">ПАСПОРТ</p>
            <p class="docs__item-text">Оригинал паспорта <br> гражданина РФ</p>
          </li>
          <li class="docs__list-item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/docs/sts.svg" alt="sts"
                 class="docs__list-img">
            <p class="docs__item-title">СТС</p>
            <p class="docs__item-text">Регистрационное <br> свидетельство</p>
          </li>
          <li class="docs__list-item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/docs/pts.svg" alt="pts"
                 class="docs__list-img">
            <p class="docs__item-title">ПТС</p>
            <p class="docs__item-text">Паспорт <br> транспортного средства</p>
          </li>
          <li class="docs__list-item">
            <img src="<?php bloginfo('template_url'); ?>/assets/images/svg/docs/document.svg" alt="doc"
                 class="docs__list-img">
            <p class="docs__item-title">ДОВЕРЕННОСТЬ</p>
            <p class="docs__item-text">Генеральная, если вы не <br> являетесь собственником</p>
          </li>
        </ul>
        <div class="banner banner__valuation">
          <img class="banner__img banner__valuation-img"
               src="<?php bloginfo('template_url'); ?>/assets/images/saler.jpg" alt="car">
          <div class="banner__content banner__valuation-content">
            <p class="banner__t1 banner__valuation-t1">Закажите <span>бесплатный</span> выезд оценщика</p>
            <p class="banner__t2 banner__valuation-t2">Укажите телефон - наш оценщик перезвонит вам в течение 5 минут и
              договорится о времени и месте встречи для оценки автомобиля</p>
            <p class="banner__t3 banner__valuation-t3">Автовыкуп</p>
            <!--            <div class="open-form-short">-->
            <!--            --><?php //echo do_shortcode('[contact-form-7 id="a52d522" title="contact_form"]')?>
            <!--            </div>-->
            <button class="button button__white docs__button btn-open-modal-buyback" type="button">оцени свой
              автомобиль
            </button>
          </div>
        </div>
        <!--        <div class="banner">-->
        <!--          <img class="banner__img" src="-->
        <?php //bloginfo('template_url'); ?><!--/assets/images/mercedes.png" alt="car">-->
        <!--          <div class="banner__content">-->
        <!--            <p class="banner__t1">Автовыкуп <span>Москва</span> уже сегодня</p>-->
        <!--            <p class="banner__t2">ВЫКУП АВТО МОСКВА <span>+1500км</span></p>-->
        <!--            <p class="banner__t3">Автовыкуп</p>-->
        <!--            <button class="button button__white docs__button btn-open-modal-buyback" type="button">оцени свой-->
        <!--              автомобиль-->
        <!--            </button>-->
        <!--          </div>-->
        <!--        </div>-->
      </div>
    </div>
  </section>
  <!--carousel-->
  <section class="carousel _section" id="buyback-cars">
    <div class="container">
      <h2 class="title carousel__title">выкупленные Авто</h2>
      <div class="carousel__inner _inner">
        <?php
        global $post;
        $myposts = get_posts([
            'numberposts' => -1,
            'category_name' => '_slider',
        ]);
        if ($myposts) {
          foreach ($myposts as $post) {
            setup_postdata($post);
            ?>
            <div class="carousel__item">
              <div class="carousel__item-box">
                <?php the_post_thumbnail(
                    array(380, 250),
                    array(
                        'class' => 'carousel__item-img'
                    )
                ); ?>
                <h4 class="carousel__item-title"><?php the_title(); ?></h4>
                <p class="carousel__item-text"><?php the_content(); ?></p>
              </div>
            </div>
          <?php }
        }
        wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
  <!--blog-->
  <section class="blog _section">
    <div class="container">
      <h3 class="title">ЭКСПЕРТНОЕ МНЕНИЕ</h3>
      <div class="blog__inner _inner">
        <?php
        global $post;
        $myposts = get_posts([
            'numberposts' => -1,
            'category_name' => '_blog',
        ]);
        if ($myposts) {
          foreach ($myposts as $post) {
            setup_postdata($post);
            ?>
            <div class="blog__item">
              <?php the_post_thumbnail(
                  array(580, 385),
                  array('class' => 'blog__item-img')); ?>
              <h4 class="blog__item-title"><?php the_title(); ?></h4>
              <?php the_content(); ?>
              <form action="<?php echo get_permalink(); ?>">
                <button class="button button__white blog__button">Читать</button>
              </form>
            </div>
          <?php }
        }
        wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>

