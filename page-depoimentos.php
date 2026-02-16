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
    <div class="depoimentos-info-geral">
        <div class="container content-depoimentos-info-geral">
            <div class="col-info">
                <div class="itens-principal">
                    <h4>Depoimentos</h4>
                    <p>Um sorriso renovado que encheu de felicidade a D. Teresa e a todos à sua volta. Veja como este momento transformou a sua vida!</p>
                </div>
                <div class="item-info-01">
                    <h5>Confiança ao sorrir</h5>
                    <p>O sorriso da D. Teresa voltou e com ele, a confiança de sorrir e de falar em público sem tapar a boca com a mão.</p>
                    <span>D. Teresa</span>
                </div>
                <div class="item-info-02">
                    <h5>Confiança na Porto Smile Clinic</h5>
                    <p>O Dr. Elton põe as pessoas à vontade. É muito gentil e explica tudo muito bem.</p>
                    <span>D. Teresa</span>
                </div>
            </div>
            <div class="col-video">
                <a href="https://www.instagram.com/p/DCpIfwehiAc/" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/depoimentos-img.png" alt=""></a>
            </div>
        </div>
    </div>
</section>
<?php include 'instagram.php';?>

<?php get_footer()?>