<?php // Template Name: Servicos ?> 
<?php get_header()?>
<?php include 'menu.php';?>
<section class="hero-interno">
    <div class="container content-interno-hero">
        <h4>Conheça nossos</h4>
        <h5>Serviços</h5>
        <img id="icon-equipa01" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-01.png" alt="">
        <img id="icon-equipa02" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-02.png" alt="">
        <img id="icon-equipa03" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-03.png" alt="">
        <img id="icon-equipa04" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/equipa/equipa-icon-04.png" alt="">
    </div>
</section>
<section class="servicos-destaque">
    <div class="content-servico-destaque container">
        <div class="row content-flex">
            <div class="navs-itens-servicos">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="item-nav active" id="v-dentaria-tab" data-toggle="pill" data-target="#v-dentaria" type="button" role="tab" aria-controls="v-dentaria" aria-selected="true"><p>Medicina </br> dentária</p> <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/dentaria-icon.png" alt="Medicina dentária"></button>
                    <button class="item-nav" id="v-ortodontia-tab" data-toggle="pill" data-target="#v-ortodontia" type="button" role="tab" aria-controls="v-ortodontia" aria-selected="false"><p>Ortodontia</p><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/ortodontia-icon.png" alt="Ortodontia"></button>
                    <button class="item-nav" id="v-periodontologia-tab" data-toggle="pill" data-target="#v-periodontologia" type="button" role="tab" aria-controls="v-periodontologia" aria-selected="false"><p>Periodontologia</p> <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/periodontologia-icon.png" alt="Periodontologia"></button>
                    <button class="item-nav" id="v-endodontia-tab" data-toggle="pill" data-target="#v-endodontia" type="button" role="tab" aria-controls="v-endodontia" aria-selected="false"><p>Endodontia</p> <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/endon-icon.png" alt="Endodontia"></button>
                    <button class="item-nav" id="v-estetica-tab" data-toggle="pill" data-target="#v-estetica" type="button" role="tab" aria-controls="v-estetica" aria-selected="false"><p>Estética facial</p> <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/estetica-icon.png" alt="Estética Facial"></button>

                </div>
            </div>
            <div class="col-9 col-infos">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-dentaria" role="tabpanel" aria-labelledby="v-dentaria-tab">
                        <h4>Medicina dentária</h4>
                        <p>Medicina dentária é a área da saúde responsável pelo diagnóstico, prevenção e tratamento de doenças e condições que afetam os dentes, gengivas e estruturas da cavidade oral. Envolve especialidades como ortodontia, periodontia, implantodontia e endodontia, promovendo a saúde bucal e o bem-estar geral dos pacientes.</p>
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-ortodontia" role="tabpanel" aria-labelledby="v-ortodontia-tab">
                        <h4>Ortodontia</h4>
                        <p>Ortodontia é a especialidade da medicina dentária que diagnostica, previne e corrige o alinhamento irregular dos dentes e ossos maxilares. Utiliza dispositivos como aparelhos fixos e móveis para melhorar a função mastigatória, a estética do sorriso e a saúde bucal, prevenindo problemas como cáries e disfunções na articulação temporomandibular (ATM).</p>
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-periodontologia" role="tabpanel" aria-labelledby="v-periodontologia-tab">
                        <h4>Periodontologia</h4>
                        <p>Periodontologia é a especialidade da medicina dentária focada na prevenção, diagnóstico e tratamento das doenças que afetam os tecidos de suporte dos dentes, como gengivas, ligamentos periodontais e osso alveolar. Trata principalmente a gengivite e a periodontite, que podem levar à perda dentária se não forem tratadas. Os procedimentos incluem limpezas profundas, raspagem e alisamento radicular, além de cirurgias para regeneração dos tecidos afetados.</p>
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-endodontia" role="tabpanel" aria-labelledby="v-endodontia-tab">
                        <h4>Endodontia</h4>
                        <p>Endodontia é a especialidade da medicina dentária que trata doenças e lesões na polpa dentária, o tecido interno dos dentes. O principal procedimento é o tratamento do canal, que remove a polpa infectada ou danificada, desinfeta o canal radicular e preenche-o para preservar a estrutura dentária. Este tratamento evita a extração do dente e alivia dores causadas por infecções ou traumas.</p>
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="v-estetica" role="tabpanel" aria-labelledby="v-estetica-tab">
                        <h4>Estética facial</h4>
                        <p>Estética facial na medicina dentária envolve procedimentos que melhoram a harmonia do rosto, complementando a saúde bucal e o sorriso. Inclui técnicas como aplicação de ácido hialurónico, toxina botulínica (botox), reabilitação oral com facetas e clareamento dental. O objetivo é equilibrar a estética e a funcionalidade, proporcionando um sorriso mais harmonioso e rejuvenescido.</p>
                        <div class="agendar">
                            <a class="btn-agendar" href="<?php bloginfo('url') ?>/contato/">Agendar avaliação gratuita</a>
                            <a class="link-saiba" href="<?php bloginfo('url') ?>/estetica">Saiba mais</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'alinhadores.php';?>
<section class="rotina">
    <div class="container content-rotina">
        <h3>Rotina</h3>
       <div class="rotinas-content">
        <article class="item">
            <a href="https://www.instagram.com/p/DEDQTOUocds/" target="_blank">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/servicos/rotina-01.png" alt="">
            </a>
            <div class="icon-rotina">
                <img src="" alt="">
            </div>
        </article>
        <article class="item">
            <a href="https://www.instagram.com/reels/Cy6VpdlNtYt/" target="blank">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/servicos/rotina-02.png" alt="">
            </a>
            <div class="icon-rotina">
                <img src="" alt="">
            </div>
        </article>
        <article class="item">
            <a href="https://www.instagram.com/reels/CyiOdXVN7UP/" target="_blank">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/servicos/rotina-03.png" alt="">
            </a>
            <div class="icon-rotina">
                <img src="" alt="">
            </div>
        </article>
        <article class="item">
            <a href="https://www.instagram.com/reels/C7g6TCItqy5/" target="_blank">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/servicos/rotina-04.png" alt="">
            </a>
            <div class="icon-rotina">
                <img src="" alt="">
            </div>
        </article>
        <article class="item">
            <a href="https://www.instagram.com/reels/C3965fiO0Qd/" target="_blank">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/servicos/rotina-05.png" alt="">
            </a>
            <div class="icon-rotina">
                <img src="" alt="">
            </div>
        </article>

       </div>
    </div>
</section>
<?php include 'instagram.php';?>
<?php get_footer()?>