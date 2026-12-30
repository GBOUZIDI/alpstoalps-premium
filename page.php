<?php get_header();$e=ata_current();if($e && $e['type']==='home'){get_template_part('template-parts/home');get_footer();return;}?>
<main id="main">
<?php while(have_posts()): the_post();?>
<?php if($e):?>
  <section class="ata-inner-hero">
     <?php if(has_post_thumbnail()):the_post_thumbnail('large',array('class'=>'ata-inner-photo','loading'=>'eager','fetchpriority'=>'high'));elseif(!ata_render_real_photo($e,'ata-inner-photo',true)):ata_photo($e['image'],'ata-inner-photo',true);endif;?>
     <div class="ata-inner-shade"></div><div class="ata-wrap ata-inner-hero-text"><?php ata_breadcrumb($e);?><h1><?php echo esc_html(ata_editorial_heading($e));?></h1><p><?php echo esc_html(get_the_excerpt() ?: $e['lead']);?></p><a class="ata-button ata-button-gold" href="#book"><?php ata_e('book');?> <span aria-hidden="true">↗</span></a></div>
  </section>
  <?php if(!has_post_thumbnail())ata_photo_credit($e);?>
  <?php if($e['key']==='routes')ata_full_directory($e['lang']);?>
  <?php get_template_part('template-parts/booking');?>
  <?php ata_resort_choices($e);?>
  <?php if(in_array($e['type'],array('route','airport','resort'),true) || $e['key']==='fleet'):?><div class="ata-wrap"><?php ata_capacities();?></div><?php endif;?>
  <?php if($e['type']==='hub' && $e['key']!=='routes'):ata_related($e['related'],$e['lang'],8);endif;?>
  <div class="ata-wrap ata-article-layout"><article <?php post_class('ata-prose');?>><?php the_content();?></article>
  <aside class="ata-aside"><div class="ata-aside-box"><h2><?php ata_e('check');?></h2><ul><?php for($i=1;$i<=4;$i++):?><li><?php ata_e('checklist'.$i);?></li><?php endfor;?></ul><a class="ata-button ata-button-dark" href="#book"><?php ata_e('quote');?></a></div></aside></div>
  <?php if($e['key']!=='routes')ata_directory($e);if($e['type']!=='hub')ata_related($e['related'],$e['lang'],8);?>
<?php else:?>
  <section class="ata-section"><article <?php post_class('ata-wrap ata-prose ata-standalone');?>> <h1><?php the_title();?></h1><?php if(has_post_thumbnail())the_post_thumbnail('large');the_content();wp_link_pages();?></article></section>
<?php endif;endwhile;?>
</main><?php get_footer();?>
