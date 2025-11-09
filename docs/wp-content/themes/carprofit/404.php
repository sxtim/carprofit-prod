<?php
/*
Template Name: 404
*/
?>
<?php get_header(); ?>
<main class="main">
  <section class="top _section _top-404"
           style="background-image: url(<?php bloginfo('template_url'); ?>/assets/images/top-bg.jpg);">
    <div class="container">
      <div class="top__content">
        <h1 class="top__title">такой страницы не существует</h1>
        <h2 class="top__subtitle">Вы пытаетесь зайти на страницу которой нет. Возможно она была раньше по этому адресу, а теперь мы перенесли ее в новое место. Вы можете вернуться на главную страницу</h2>
        <form action="/">
        <button class="button button__white top__button" type="submit">ВЕРНУТЬСЯ НА ГЛАВНУЮ
        </button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php get_footer()?>;
