<?php if(!defined('ABSPATH'))exit;$ata_lang=ata_lang();$ata_entry=ata_current();?>
<!doctype html>
<html <?php language_attributes();?>><head><meta charset="<?php bloginfo('charset');?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head();?></head>
<body <?php body_class('ata-site');?>>
<?php wp_body_open();?>
<a class="ata-skip" href="#main"><?php ata_e('info');?></a>
<header class="ata-header">
  <div class="ata-top"><div class="ata-wrap ata-top-inner">
     <span><?php ata_e('brand_tag');?></span>
     <div class="ata-top-right">
       <?php if($email=ata_email()):?><a class="ata-top-email" href="mailto:<?php echo esc_attr($email);?>"><?php echo esc_html($email);?></a><?php endif;?>
       <?php if($wa=ata_wa_url()):?><a class="ata-top-whatsapp" href="<?php echo esc_url($wa);?>" target="_blank" rel="noopener noreferrer"><?php ata_wa_icon();?> WhatsApp</a><?php endif;?>
       <?php $phone=ata_phone();if($phone):?><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$phone));?>"><?php echo esc_html($phone);?></a><?php endif;?>
       <details class="ata-lang"><summary aria-label="Language"><?php echo esc_html(strtoupper($ata_lang));?> <span aria-hidden="true">⌄</span></summary><div class="ata-lang-menu">
       <?php foreach(ata_languages() as $l=>$label):
         $key=$ata_entry?$ata_entry['key']:'home';
         $u=ata_page_url($key,$l);if(!$u)$u=ata_page_url('home',$l);
         if($u):?><a href="<?php echo esc_url($u);?>" lang="<?php echo esc_attr($l);?>" <?php if($l===$ata_lang)echo 'aria-current="true"';?>><?php echo esc_html($label);?></a><?php elseif(current_user_can('manage_options')):?><span class="ata-lang-unavailable"><?php echo esc_html($label);?></span><?php endif;
       endforeach;?></div></details>
     </div>
  </div></div>
  <div class="ata-wrap ata-nav-row">
    <a class="ata-brand" href="<?php echo esc_url(ata_home_url());?>">
      <?php if(has_custom_logo()):echo wp_get_attachment_image(get_theme_mod('custom_logo'),'medium',false,array('class'=>'ata-custom-logo'));else:?>
      <span class="ata-mark" aria-hidden="true"><i></i><i></i></span>
      <span class="ata-wordmark">ALPS<span>TO</span>ALPS<small><?php ata_e('brand_tag');?></small></span>
      <?php endif;?>
    </a>
    <button class="ata-menu-button" type="button" aria-controls="ata-primary" aria-expanded="false" aria-label="Menu"><span></span><span></span></button>
    <nav id="ata-primary" class="ata-primary" aria-label="Navigation">
     <?php if(has_nav_menu('primary') && !$ata_entry):wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>false));else:?>
     <ul>
      <?php foreach(array('airports'=>'airports','resorts'=>'destinations','routes'=>'routes','fleet'=>'fleet','contact'=>'') as $key=>$anchor):
        $href=ata_link($key,$ata_lang,$anchor);
        if($href):?><li><a href="<?php echo esc_url($href);?>"><?php ata_e('nav_'.$key);?></a></li><?php endif;endforeach;?>
     </ul><?php endif;?>
    </nav>
    <a class="ata-button ata-button-dark ata-header-book" href="<?php echo esc_url(ata_booking_url());?>"><?php ata_e('book');?> <span aria-hidden="true">↗</span></a>
  </div>
</header>
