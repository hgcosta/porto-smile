<?php // Template Name: Estética ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="hero-interno">
    <div class="container content-interno-hero">
        <h4>Conheça nossos</h4>
        <h5>Serviços estéticos</h5>
        <img id="icon-equipa01" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-01.png" alt="">
        <img id="icon-equipa02" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-02.png" alt="">
        <img id="icon-equipa03" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-03.png" alt="">
        <img id="icon-equipa04" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-04.png" alt="">
    </div>
</section>
<section class="harmonizacao-section">
    <div class="content-harmonizacao container">
        <div class="col-img">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/estetico.png" alt="">
        </div>
        <div class="col-info">
            <h3>Harmonização Facial</h3>
            <p>A Harmonização Facial é um conjunto de procedimentos estéticos não cirúrgicos que visam equilibrar os traços do rosto, realçando a beleza natural e corrigindo pequenas assimetrias. Através de técnicas personalizadas, é possível melhorar a simetria facial, redefinir contornos e suavizar sinais do envelhecimento, proporcionando um aspeto mais rejuvenescido e harmonioso.</p>
        </div>
    </div>
    <div class="container contet-harmonizacao-bottom">
        <h4>Benefícios da Harmonização Facial</h4>
        <div class="content-article-item">
            <article class="item">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/smile-icon.png" alt="Smile Icon">
                <p>Melhoria da <strong>simetria facial</strong> e do equilíbrio entre os traços</p>
            </article>
            <article class="item">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/smile-icon.png" alt="Smile Icon">
                <p>Atenuação de rugas e linhas de expressão, proporcionando um <strong>ar mais jovem</strong> e descansado</p>
            </article>
            <article class="item">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/smile-icon.png" alt="Smile Icon">
                <p>Definição de contornos como mandíbula e queixo, conferindo maior <strong>harmonia</strong> ao rosto</p>
            </article>
            <article class="item">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/smile-icon.png" alt="Smile Icon">
                <p>Realce de características faciais como lábios e maçãs do rosto, <strong>sem exageros artificiais</strong></p>
            </article>
            <article class="item">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/smile-icon.png" alt="Smile Icon">
                <p>Aspeto rejuvenescido e revitalizado mantendo a <strong>naturalidade</strong> das expressões</p>
            </article>
        </div>
        <p class="chamada">A Harmonização Facial é altamente personalizada, adaptando-se às necessidades e objetivos de cada paciente. Enquanto algumas mulheres procuram realçar os lábios e a projeção das maçãs do rosto, os homens tendem a dar prioridade à definição da mandíbula e do queixo.</p>
    </div>
</section>
<section class="info-procedimentos">
    <h3>Procedimentos mais utilizados</h3>
    <p class="chamada">Todos os tratamentos são realizados exclusivamente por médicos qualificados, garantindo segurança e resultados naturais.</p>
    <div class="content-procedimento-destaque container">
        <div class="row content-flex">
            <div class="navs-itens-estetica">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="item-nav active" id="v-toxina-tab" data-toggle="pill" data-target="#v-toxina" type="button" role="tab" aria-controls="v-toxina" aria-selected="true"><p>Toxina Botulínica </br>(Botox)</p></button>
                    <button class="item-nav" id="v-preenchimento-tab" data-toggle="pill" data-target="#v-preenchimento" type="button" role="tab" aria-controls="v-preenchimento" aria-selected="false"><p>Preenchimento com Ácido Hialurónico</p></button>
                    <button class="item-nav" id="v-peelings-tab" data-toggle="pill" data-target="#v-peelings" type="button" role="tab" aria-controls="v-peelings" aria-selected="false"><p>Peelings Químicos</p></button>
                    <button class="item-nav" id="v-skinboosters-tab" data-toggle="pill" data-target="#v-skinboosters" type="button" role="tab" aria-controls="v-skinboosters" aria-selected="false"><p>Skinboosters</p></button>
                    <button class="item-nav" id="v-bioestimuladores-tab" data-toggle="pill" data-target="#v-bioestimuladores" type="button" role="tab" aria-controls="v-bioestimuladores" aria-selected="false"><p>Bioestimuladores de Colagénio (Radiesse)</p></button>

                </div>
            </div>
            <div class="col-9 col-infos">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-toxina" role="tabpanel" aria-labelledby="v-toxina-tab">
                        <h4>Toxina Botulínica (Botox)</h4>
                        <p>Redução de rugas e linhas de expressão</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/botox.png" alt="Toxina Botulínica (Botox)">
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="">Saiba mais</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-preenchimento" role="tabpanel" aria-labelledby="v-preenchimento-tab">
                        <h4>Preenchimento com Ácido Hialurónico</h4>
                        <p>Melhoria do volume e contorno facial</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/preenchimento.png" alt="Preenchimento com Ácido Hialurónico">
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="">Saiba mais</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-peelings" role="tabpanel" aria-labelledby="v-peelings-tab">
                        <h4>Peelings Químicos</h4>
                        <p>Renovação celular para uma pele mais saudável</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/peeling.png" alt="Peelings Químicos">
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="">Saiba mais</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-skinboosters" role="tabpanel" aria-labelledby="v-skinboosters-tab">
                        <h4>Skinboosters</h4>
                        <p>Hidratação profunda e melhoria da qualidade da pele</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/skin.png" alt="Skinboosters">
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="">Saiba mais</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-bioestimuladores" role="tabpanel" aria-labelledby="v-bioestimuladores-tab">
                        <h4>Bioestimuladores de Colagénio (Radiesse)</h4>
                        <p>Firmeza e efeito lifting natural</p>
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/estetico/bio.png" alt="Bioestimuladores">
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="">Saiba mais</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<section class="depoimentos-estetica">
    <h3>Depoimentos</h3>
    <div class="content-depoimentos">
        <div class="container">
            <div class="owl-carousel owl-theme">
                <div class="item">
                   <h4>Toxina Botulínica (Botox)</h4>
                   <p>“Sempre tive receio de perder a naturalidade das minhas expressões, mas depois de fazer o tratamento com toxina botulínica percebi que era um medo infundado. O resultado foi discreto e elegante, apenas com um aspeto mais jovem e descansado. Recomendo a 100%!”</p>
                   <div class="nome-depoimentos">
                        <strong>Margarida, </strong>
                        <span>42 anos, Porto</span>
                   </div>
                </div>
                 <div class="item">
                   <h4>Preenchimento com Ácido Hialurónico</h4>
                   <p>“Sempre tive os lábios finos e queria algo subtil, sem exageros. O resultado ficou perfeito: realçou os meus lábios sem que parecesse artificial. Adorei o atendimento e a personalização do tratamento.”</p>
                   <div class="nome-depoimentos">
                        <strong>Sofia, </strong>
                        <span>29 anos, Braga</span>
                   </div>
                </div>
                 <div class="item">
                   <h4>Preenchimento com Ácido Hialurónico</h4>
                   <p>“Comecei a notar um certo afundamento no rosto e um ar constantemente cansado. O preenchimento com ácido hialurónico foi a solução ideal para devolver volume às maçãs do rosto e definir o contorno. O efeito foi imediato e ficou super natural!”</p>
                   <div class="nome-depoimentos">
                        <strong>João, </strong>
                        <span>38 anos, Ermesinde</span>
                   </div>
                </div>
                <div class="item">
                   <h4>Peelings Químicos</h4>
                   <p>"Tinha algumas manchas de sol e marcas de acne que me incomodavam há anos. Fiz um tratamento com peeling químico e a diferença na textura da minha pele foi incrível. Mais uniforme, luminosa e saudável. Valeu muito a pena!"</p>
                   <div class="nome-depoimentos">
                        <strong>Carla, </strong>
                        <span>35 anos, Coimbra</span>
                   </div>
                </div>
                <div class="item">
                   <h4>Peelings Químicos</h4>
                   <p>"Tinha algumas manchas de sol e marcas de acne que me incomodavam há anos. Fiz um tratamento com peeling químico e a diferença na textura da minha pele foi incrível. Mais uniforme, luminosa e saudável. Valeu muito a pena!"</p>
                   <div class="nome-depoimentos">
                        <strong>Carla, </strong>
                        <span>35 anos, Coimbra</span>
                   </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'instagram.php';?>
<script>

$('.owl-carousel').owlCarousel({
    loop:true,
    margin:10,
    nav:false,
    dots:true,
    loop:true,
    autoplay:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        900:{
            items:2
        },
        1000:{
            items:3
        }
    }
})
</script>
<?php get_footer()?>