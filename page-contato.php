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
            <form action="">
               <div class="imput-solo">
                    <label for="nome">Nome</label>   
                    <input type="text" placeholder="Informe seu nome" name="nome" id="nome">
               </div>
               <div class="imput-solo">
                    <label for="email">E-mail</label>   
                    <input type="email" placeholder="Informe seu e-mail" name="email" id="email">
               </div>
               <div class="imput-solo">
                    <label for="tel">Telemóvel</label>   
                    <input type="tel" placeholder="Informe seu telefone" name="telemovel" id="telemovel">
               </div>
               <div class="input-triple">
                    <h4>Preferência de contacto</h4>
                    <div class="content-input-triple">
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Telemóvel</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Whatsapp</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>E-mail</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                    </div>
                    <h4>Preferência de horário para contacto</h4>
                    <div class="content-input-triple">
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Entre 9h e 12h</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Entre 12h e 15h</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                        <div class="item-input">
                            <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Entre 15h e 18h</span>
                            </label>
                            <input type="radio" name="tel-pref" id="tel-pref">
                        </div>
                    </div>
               </div>
               <h4>Qual é a sua necessidade?</h4>
               <div class="input-double">
                    <div class="item-input">
                        <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Medicina dentária</span>
                        </label>
                        <input type="radio" name="tel-pref" id="tel-pref">
                    </div>
                    <div class="item-input">
                        <label for="tel-pref" >
                            <div class="icon-checked">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                            </div>
                            <span>Estética facial</span>
                        </label>
                        <input type="radio" name="tel-pref" id="tel-pref">
                    </div>
               </div>
               <button type="submit">Solicitar contacto</button>
            </form>
        </div>
    </div>
</section>

<?php include 'instagram.php';?>

<?php get_footer()?>