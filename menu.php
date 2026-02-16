<header>
    <div class="container content-header">
        <div class="logo">
            <a href="<?php bloginfo('url') ?>/home/"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/logo.png" alt="Poto Smile Clinic"></a>
        </div>
        <nav>
            <ul class="list-unstyled">
                <li><a href="<?php bloginfo('url') ?>/home">Home</a></li>
                <li><a href="<?php bloginfo('url') ?>/servicos">Serviços</a></li>
                <li><a href="<?php bloginfo('url') ?>/depoimentos">Depoimentos</a></li>
                <li><a href="<?php bloginfo('url') ?>/equipa">Equipa</a></li>
                <li><a href="<?php bloginfo('url') ?>/estetica">Estética</a></li>
                <!-- <li><a href="<?php bloginfo('url') ?>/blog">Blog</a></li> -->
                <li><a href="<?php bloginfo('url') ?>/contato">Contato</a></li>
                <li class="agendar"><a href="<?php bloginfo('url') ?>/contato">Agendar consulta</a></li>
                <li class="linguagem"><?php echo do_shortcode(' [language-switcher]');?></li>
            
            </ul>
        </nav>
    </div>
    <div class="menu-icon hover-target" onclick="openNav()">
        <span class="menu-icon__line menu-icon__line-left"></span>
        <span class="menu-icon__line line-center"></span>
        <span class="menu-icon__line menu-icon__line-right"></span>
    </div>
    <div id="myNav" class="overlay">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <ul class="overlay-content list-unstyled">
            <li><a href="<?php bloginfo('url') ?>/home/">Home</a></li>
            <li><a href="<?php bloginfo('url') ?>/servicos/">Serviços</a></li>
            <li><a href="<?php bloginfo('url') ?>/depoimentos/">Depoimentos</a></li>
            <li><a href="<?php bloginfo('url') ?>/equipa/">Equipa</a></li>
            <li><a href="<?php bloginfo('url') ?>/estetica">Estética</a></li>
            <!-- <li><a href="<?php bloginfo('url') ?>/blog">Blog</a></li> -->
            <li><a href="<?php bloginfo('url') ?>/contato">Contato</a></li>
            <li class="agendar"><a href="<?php bloginfo('url') ?>/contato">Agendar consulta</a></li>
        </ul>
    </div>
</header>