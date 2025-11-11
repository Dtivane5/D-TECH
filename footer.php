<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package SKT Full Width
 */
?>

	</div><!-- #content -->
    <div class="clear"></div>
	<footer id="colophon" class="site-footer" role="contentinfo">
    	<div class="foot_col_container">
            <div class="footer-menu"><h2><?php esc_html_e('Main Menu','skt-full-width'); ?></h2>
                <?php wp_nav_menu( array('theme_location' => 'primary', 'container' => '', 'menu_class' => '') ); ?>
            </div><!-- footer-menu -->
            <div class="social"><h2><?php esc_html_e('Get In Touch','skt-full-width'); ?></h2>
                <div class="container">
                    <?php if ( of_get_option('facebook', true) != "") { ?>
                     <a target="_blank" href="<?php echo esc_url(of_get_option('facebook', true)); ?>" title="<?php esc_attr_e('Facebook','skt-full-width'); ?>" ><div class="fb"><?php esc_html_e('Facebook','skt-full-width'); ?></div></a>
                     <?php } ?>
                    <?php if ( of_get_option('twitter', true) != "") { ?>
                     <a target="_blank" href="<?php echo esc_url("https://twitter.com/". esc_attr(of_get_option('twitter', true)) ); ?>" title="<?php esc_attr_e('Twitter','skt-full-width'); ?>" ><div class="twitt"><?php esc_html_e('Twitter','skt-full-width'); ?></div></a>
                     <?php } ?>
                     <?php if ( of_get_option('google', true) != "") { ?>
                     <a target="_blank" href="<?php echo esc_url(of_get_option('google', true)); ?>" title="<?php esc_attr_e('Google Plus','skt-full-width'); ?>" > <div class="gplus"><?php esc_html_e('Google +','skt-full-width'); ?></div></a>
                     <?php } ?>
                     <?php if ( of_get_option('linkedin', true) != "") { ?>
                     <a target="_blank" href="<?php echo esc_url(of_get_option('linkedin', true)); ?>" title="<?php esc_attr_e('Linkedin','skt-full-width'); ?>" ><div class="linkedin"><?php esc_html_e('Linkedin','skt-full-width'); ?></div></a>
                     <?php } ?>
                    
                </div>
            </div><!-- social -->
            <div class="contact"><h2>Contact Info</h2>
                 <p><strong><?php esc_html_e('Phone :','skt-full-width'); ?></strong> +258 842323171/872323151</p>
                 <p><strong><?php esc_html_e('Email :','skt-full-width'); ?></strong> info@dtech.co.mz</p>
            </div><!-- contact -->
            <div class="google-translate"><h2><?php esc_html_e('Languages','skt-full-width'); ?></h2>
                <div id="google_translate_element"></div>
            </div><!-- google-translate -->
            <div class="clear"></div>
        </div>
	</footer><!-- #colophon -->
  <div class="footer-bottom">
	  <div class="foot_col_container">
        <div class="bottom-left">
        	<?php
			if ( (function_exists( 'of_get_option' ) && (of_get_option('footertext2', true) != 1) ) ) {
			 	echo esc_html( of_get_option('footertext2', true) ); 
			} ?>
        </div><!-- bottom-left -->    
        <div class="bottom-right">
			<?php do_action( 'skt_full_width_credits' ); ?>
				<?php echo esc_html('Design By'); ?> <a href="<?php echo esc_url('https://www.sktthemes.org/');?>" target="_blank">
        	<?php esc_html_e('D-TECH','skt-full-width'); ?>
        	</a>
		</div><!-- bottom-right --><div class="clear"></div>
        </div><!-- footer-bottom -->
	</div>
</div><!-- #page -->

</div><!-- #primary -->
  </div><!-- wrapper -->
  <?php if( is_home() ) { ?>
<div id="supersized-loader"></div>
<?php } ?>

<script type="text/javascript">
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'pt-PT',
        includedLanguages: 'pt,pt-PT,en,es,fr,de,it',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
}

// Adicionar bandeiras após o widget carregar
function addFlags() {
    setTimeout(function() {
        var selectElement = document.querySelector('.goog-te-combo');
        if (selectElement) {
            var options = selectElement.options;
            for (var i = 0; i < options.length; i++) {
                var option = options[i];
                var flagIcon = '';
                
                switch(option.value) {
                    case 'pt':
                        flagIcon = '🇧🇷 ';
                        break;
                    case 'pt-PT':
                        flagIcon = '🇵🇹 ';
                        break;
                    case 'en':
                        flagIcon = '🇺🇸 ';
                        break;
                    case 'es':
                        flagIcon = '🇪🇸 ';
                        break;
                    case 'fr':
                        flagIcon = '🇫🇷 ';
                        break;
                    case 'de':
                        flagIcon = '🇩🇪 ';
                        break;
                    case 'it':
                        flagIcon = '🇮🇹 ';
                        break;
                }
                
                if (flagIcon && !option.text.includes(flagIcon)) {
                    option.text = flagIcon + option.text;
                }
            }
        }
    }, 1000);
}

// Executar quando o widget carregar
window.addEventListener('load', addFlags);
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
/* Remover completamente o logo do Google Tradutor */
.goog-te-gadget-icon,
.goog-te-gadget img,
.goog-te-gadget-simple img {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
}

/* Esconder texto "Powered by" */
.goog-te-gadget .goog-te-gadget-simple .goog-te-menu-value span:first-child {
    display: none !important;
}

/* Remover qualquer imagem dentro do widget */
#google_translate_element img {
    display: none !important;
}

/* Estilizar o seletor sem logo */
.goog-te-gadget-simple {
    background-color: #fff !important;
    border: 1px solid #fff !important;
    border-radius: 3px !important;
    padding: 5px 8px !important;
    font-size: 14px !important;
}

.goog-te-gadget-simple .goog-te-menu-value {
    color: #fff !important;
}

/* Layout Full Width - Remover limitações de largura da sidebar */
#primary {
    width: 100% !important;
    float: none !important;
}

#content {
    width: 100% !important;
    max-width: 100% !important;
}

.blog-post {
    width: 100% !important;
    float: none !important;
}

/* Remover sidebar completamente */
#sidebar {
    display: none !important;
}

/* Garantir que o conteúdo principal ocupe toda a largura */
.site-main {
    width: 100% !important;
    margin: 0 !important;
}

</style>

<!-- Script de Segurança e Proteção -->
<script type="text/javascript" src="<?php echo esc_url(get_template_directory_uri()); ?>/js/security-protection.js"></script>

<?php wp_footer(); ?>
</body>
</html>