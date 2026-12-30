<?php get_header();?><main id="main" class="ata-section"><div class="ata-wrap ata-prose">
<?php if(have_posts()):while(have_posts()):the_post();?><article <?php post_class();?>>
<?php if(is_singular()):?><h1><?php the_title();?></h1><?php the_content();wp_link_pages();else:?><h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2><?php the_excerpt();endif;?>
</article><?php endwhile;the_posts_pagination();else:?><h1><?php ata_e('not_found');?></h1><a class="ata-button ata-button-dark" href="<?php echo esc_url(ata_home_url());?>"><?php ata_e('home');?></a><?php endif;?>
</div></main><?php get_footer();?>
