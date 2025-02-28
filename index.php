<?php // Template Name: Blog ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="hero-interno">
    <div class="container content-interno-hero">
        <h4>Saiba mais com nosso</h4>
        <h5>Blog</h5>
        <img id="icon-equipa01" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-01.png" alt="">
        <img id="icon-equipa02" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-02.png" alt="">
        <img id="icon-equipa03" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-03.png" alt="">
        <img id="icon-equipa04" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-04.png" alt="">
    </div>
</section>
<section class="blog-interno">
    <div class="container content-blog">
        <h1><?php the_title()?></h1>
        <h5>Botox: O que é e quais são seus benefícios na odontologia?</h5>
        <!-- <span>8 min de leitura | 20 de fevereiro 2025</span> -->
        <span class="data"><?php echo get_the_date('j \d\e F \d\e Y'); ?>
        </span>
        <?php the_post_thumbnail();?>
        <?php the_content(); ?>
    </div>
</section>

<section class="lista-blog lista-interna">
    <div class="container contet-lista-interna">
        <div class="confira">
            <h4>Confira também</h4>
        </div>
        <div class="content-article-blog">
        <?php
            $args = array (
                'post_type' => 'post',
                'posts_per_page' => 3
            );
            $the_query = new WP_Query ( $args );?>
            <?php if ( have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
            <article>
                <a href="<?php the_permalink(); ?>">
                    <div class="col-img">
                        <?php the_post_thumbnail();?>
                    </div>
                    <div class="col-info">
                        <h3><?php the_title('')?></h3>
                        
                        <span>Botox: O que é e quais são seus benefícios na odontologia?</span>
                        <?php $excerpt = get_the_excerpt(); ?>
                        <?php $trimmed_excerpt = mb_substr($excerpt, 0, 233);?>
                        <p><?php echo $trimmed_excerpt;?>...</p>
                    </div>
                </a>
            </article>
            <?php endwhile;?> <?php endif; ?>
            <?php  wp_reset_postdata();?>  
        </div>
    </div>
</section>
<?php include 'instagram.php';?>

<?php get_footer()?>