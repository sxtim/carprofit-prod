<?php
/*
Template Name: Post
Template Post Type: post, pages
*/
?>
<?php get_header( 'black' ); ?>

<main class="main">
    <section class="post _section">
        <div class="container">
            <h3 class="post__title"><?php the_title(); ?></h3>
            <div class="post__inner _inner">
                <div class="post__inner-item">
                    <?php the_post_thumbnail(); ?>
                </div>
              <br>
                <div class="post__content">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
