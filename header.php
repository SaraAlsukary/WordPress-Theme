<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" > 
    
        <?php
        wp_head();
        ?>
</head> 

<body> 
     <header class="header text-center">	    
	    <a class="site-title pt-lg-4 mb-0" href="index.html">
            <?php echo get_bloginfo('name'); ?>
        </a>
        
	    <nav class="navbar navbar-expand-lg navbar-dark" >
           
		
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
			<div id="navigation" class="collapse navbar-collapse flex-column" >
              <?php
                if ( function_exists( 'the_custom_logo' ) ) {

                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );

                    if ( $logo ) :
                ?>
                        <img class="mb-3 mx-auto logo" src="<?php echo esc_url( $logo[0] ); ?>" alt="logo">
                <?php
                    endif;
                }
                ?>         <?php
                            wp_nav_menu([
                                'theme_location' => 'primary',
                                'container'      => false,
                                'menu_class'     => 'navbar-nav flex-column text-sm-center text-md-left',
                                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                            ]);
                                      ?>      
				
				<hr>
			
				  <?php 
                      dynamic_sidebar('sidebar-1');
                     ?>

			</div>
          
		</nav>
    </header>

    <div class="main-wrapper">
	    <header class="page-title theme-bg-light text-center gradient py-5">
			<h1 class="heading"><?php
            the_title();
            ?></h1>
		</header>