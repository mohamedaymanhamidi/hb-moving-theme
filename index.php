<?php get_header(); ?>
   
<main class="container" style="padding:4rem 2rem;">

<?php if (have_posts()) : ?>

    <?php while (have_posts()) : the_post(); ?>

        <article <?php post_class(); ?>>
            <h2>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h2>

            <div class="entry-content">
                <?php the_excerpt(); ?>
            </div>
        </article>

        <hr>

    <?php endwhile; ?>

<?php else : ?>

    <p>No content found.</p>

<?php endif; ?>

</main>

<?php get_footer(); ?>