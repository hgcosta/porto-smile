<?php // Template Name: Home ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="hero-home">
    <div class="container content-hero">
        <div class="col-info">
            <h3>Nossa missão é</h3>
            <h2>fazer-te sorrir!</h2>
            <p>Cuidando do seu sorriso e bem-estar com excelência em odontologia e estética.</p>
            <a href="<?php bloginfo('url') ?>/contato" class="agendar-cta">Agendar avaliação gratuita</a>
        </div>
        <div class="col-img">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/hero.png" alt="Nossa missão é fazer-te sorrir!">
        </div>
    </div>
    <div class="container content-info-hero">
        <a href="<?php bloginfo('url') ?>/contato">
            <article class="item">
                <h4>Agende uma avaliação gratuita</h4>
                <p>Avaliação gratuita para todos os tipos de procedimento</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/servicos/">
            <article class="item">
                <h4>Serviços</h4>
                <p>Confira os serviços ofertados</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/equipa/">
            <article class="item">
                <h4>Equipa de especialistas</h4>
                <p>Todos os tratamentos são realizados exclusivamente por médicos qualificados.</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
    </div>
</section>
<section class="chamada-mobile">
<div class="container content-info-hero">
        <a href="<?php bloginfo('url') ?>/contato/">
            <article class="item">
                <h4>Agende uma avaliação gratuita</h4>
                <p>Avaliação gratuita para todos os tipos de procedimento</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/servicos/">
            <article class="item">
                <h4>Serviços</h4>
                <p>Confira os serviços ofertados</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/equipa/">
            <article class="item">
                <h4>Equipa de especialistas</h4>
                <p>Todos os tratamentos são realizados exclusivamente por médicos qualificados.</p>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
            </article>
        </a>
    </div>
</section>
<section class="info-transforme">
    <div class="container content-transform">
        <div class="col-double">
            <div class="col-infos-double">
                <article>
                   <a href="<?php bloginfo('url') ?>/equipa/">
                        <h4>+20</h4>
                        <p>Anos de experiência</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
                   </a>
                </article>
                <article>
                   <a href="<?php bloginfo('url') ?>/depoimentos/">
                    <h4>+5k</h4>
                    <p>Clientes satisfeitos</p>
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="arrow click">
                   </a>
                </article>
            </div>
            <div class="col-img-double">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/img-transforme.png" alt="">
            </div>
        </div>
        <div class="col-info">
            <h3>Transforme seu sorriso!</h3>
            <p>Oferecemos tratamentos odontológicos personalizados que dão além das suas expectativas.</p>
            <a href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
        </div>
    </div>
    <aside class="infos-servicos container">
        <a href="<?php bloginfo('url') ?>/servicos/">
            <article>
                <h5>Medicina dentária</h5>
                <img class="icon-servico" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/dentaria-icon.png" alt="Medicina dentária">
                <p>Medicina dentária é a área da saúde responsável pelo diagnóstico, prevenção e tratamento de…</p>
                <img class="arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="" class="icon-seta">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/servicos/">
            <article>
                <h5>Ortodontia</h5>
                <img class="icon-servico" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/ortodontia-icon.png" alt="Ortodontia">
                <p>Ortodontia é a especialidade da medicina dentária que diagnostica, previne e corrige o alinhamento irregular dos dentes e…</p>
                <img class="arrow"  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="" class="icon-seta">
            </article>
        </a>
        <a href="<?php bloginfo('url') ?>/servicos/">
            <article>
                <h5>Periodontologia</h5>
                <img class="icon-servico" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/periodontologia-icon.png" alt="Periodontologia">
                <p>Periodontologia é a especialidade da medicina dentária focada na prevenção, diagnóstico e tratamento das…</p>
                <img class="arrow"  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="" class="icon-seta">
            </article>
        </a>
       <a href="<?php bloginfo('url') ?>/servicos/">
        <article>
            <h5>Endodontia</h5>
            <img class="icon-servico" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/endon-icon.png" alt="Endodontia">
            <p>Endodontia é a especialidade da medicina dentária que trata doenças e lesões na polpa dentária, o tecido interno dos…</p>
            <img class="arrow"  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="" class="icon-seta">
        </article>
       </a>
       <a href="<?php bloginfo('url') ?>/servicos/">
        <article>
            <h5>Estetica fácial</h5>
            <img class="icon-servico" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/estetica-icon.png" alt="Estetica fácial">
            <p>Estética facial na medicina dentária envolve procedimentos que melhoram a harmonia do rosto, complementando…</p>
            <img class="arrow"  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="" class="icon-seta">
        </article>
       </a>
    </aside>
</section>
<section class="chamada-confie">
    <div class="container content-chamada">
        <h3>Confie no seu sorriso!</h3>
        <p>A Porto Smile oferece a melhor experiência em tratamentos odontológicos e estéticos, sempre priorizando o bem-estar de nossos pacientes. Contamos com uma equipe especializada e equipamentos de última geração para garantir resultados excepcionais.</p>
        <a href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
    </div>
</section>
<section class="cuidados-tratamentos">
    <div class="content-cuidados container">
        <div class="col-info">
            <h3>Cuidados com tratamentos</h3>
            <p>Todos os tratamentos são realizados exclusivamente por médicos qualificados, garantindo segurança e resultados naturais.</p>
            <a href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
        </div>
            <div class="content-imgs-tratamentos">
                <div class="item">
                    <a href="https://www.instagram.com/p/DDFeYWrRjEU/" target="_blank">
                        <img class="img-insta" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/carrosel-cuidado-01.png" alt="">
                        <div class="icon">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-play.png" alt="">
                        </div>
                    </a>
                </div>
                <div class="item">
                    <a href="https://www.instagram.com/p/C5B-oOftsl5/" target="_blank">
                        <img  class="img-insta" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/carrosel-cuidado-02.png" alt="">
                        <div class="icon">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-play.png" alt="">
                        </div>
                    </a>
                </div>
                <div class="item">
                    <a href="https://www.instagram.com/p/C6HHiQUtW-p/" target="_blank">
                        <img  class="img-insta" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/carrosel-cuidado-03.png" alt="">
                        <div class="icon">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-play.png" alt="">
                        </div>
                    </a>
                </div>
        </div>
    </div>
</section>
<section class="equipa">
    <h3>Equipa</h3>
    <div class="container contet-equipa">
        <article>
            <img class="img-equipa" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/equipa-01.png" alt="">
            <div class="legenda">
                <h5>Nome do profissional</h5>
                <p>Texto curto aqui sobre o especialista. Texto curto aqui sobre o especialista</p>
                <img class="seta" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="">
            </div>
        </article>
        <article>
            <img class="img-equipa" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/equipa-02.png" alt="">
            <div class="legenda">
                <h5>Nome do profissional</h5>
                <p>Texto curto aqui sobre o especialista. Texto curto aqui sobre o especialista</p>
                <img class="seta" src="<<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="">
            </div>
        </article>
        <article>
            <img class="img-equipa" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/equipa-03.png" alt="">
            <div class="legenda">
                <h5>Nome do profissional</h5>
                <p>Texto curto aqui sobre o especialista. Texto curto aqui sobre o especialista</p>
                <img class="seta" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/seta-hero.svg" alt="">
            </div>
        </article>
    </div>
</section>
<?php include 'alinhadores.php';?>
<?php include 'instagram.php';?>
<script>

$('.owl-carousel').owlCarousel({
    loop:true,
    margin:10,
    nav:false,
    dots:false,
    loop:true,
    autoplay:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:3
        }
    }
})
</script>

<?php get_footer()?>