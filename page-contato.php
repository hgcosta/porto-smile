<?php // Template Name: Contato ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="contato-interno">
    <div class="container content-contanto">
        <div class="col-infos">
            <div class="img-info">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/img-contato.png" alt="">
            </div>
            <h3>Oferecemos tratamentos odontológicos personalizados que vão além das suas expectativas.</h3>
            <p>Confiança e responsabilidade com mais de 10 mil pacientes.</p>
            <div class="divisor"></div>
            <h4>Horario de funcionamento</h4>
            <span>Segunda à Sexta: 9h30 - 19h</span>
        </div>
        <div class="col-form">
            <h3>Deixe seus dados e entraremos em contato para marcarmos uma avaliação.</h3>
            <?php echo do_shortcode('[contact-form-7 id="2b0b98b" title="form"]');?>
        </div>
    </div>
</section>


<?php get_footer()?>