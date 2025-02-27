<?php // Template Name: Depoimentos ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="hero-interno">
    <div class="container content-interno-hero">
        <h4>Confira alguns</h4>
        <h5>Depoimentos</h5>
        <img id="icon-equipa01" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-01.png" alt="">
        <img id="icon-equipa02" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-02.png" alt="">
        <img id="icon-equipa03" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-03.png" alt="">
        <img id="icon-equipa04" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-04.png" alt="">
    </div>
</section>
<div class="depoimentos-page-section">
    <div class="container">
        <?php echo do_shortcode('[trustindex no-registration=google]');?>
        <div class="ver-mais">
            <a href="https://g.co/kgs/nALhz9d" target="_blank">Veja outros depoimentos</a>
        </div>
    </div>
</div>
<section class="info-depoimentos">
    <h3>Depoimentos</h3>
</section>
<?php include 'instagram.php';?>

<?php get_footer()?>