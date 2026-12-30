<footer class="ata-footer"><div class="ata-wrap">
  <div class="ata-footer-grid">
  <div><a class="ata-brand ata-brand-footer" href="<?php echo esc_url(ata_home_url());?>"><span class="ata-mark" aria-hidden="true"><i></i><i></i></span><span class="ata-wordmark">ALPS<span>TO</span>ALPS<small><?php ata_e('brand_tag');?></small></span></a><p><?php ata_e('footer_copy');?></p></div>
  <div><h2><?php ata_e('nav_resorts');?></h2><ul><?php foreach(array('resort-courchevel','resort-meribel','resort-val-thorens','resort-chamonix','resort-verbier') as $key){if($url=ata_page_url($key)){?><li><a href="<?php echo esc_url($url);?>"><?php echo esc_html(ata_entry($key,ata_lang())['title']);?></a></li><?php }}?><li><a href="<?php echo esc_url(ata_link('resorts',null,'destinations'));?>"><?php ata_e('nav_resorts');?></a></li></ul></div>
  <div><h2><?php ata_e('nav_airports');?></h2><ul><?php foreach(array('airport-geneva','airport-lyon','airport-chambery','airport-grenoble','airport-zurich') as $key){if($url=ata_page_url($key)){?><li><a href="<?php echo esc_url($url);?>"><?php echo esc_html(ata_entry($key,ata_lang())['title']);?></a></li><?php }}?><li><a href="<?php echo esc_url(ata_link('airports',null,'airports'));?>"><?php ata_e('nav_airports');?></a></li></ul></div>
  <div><h2><?php ata_e('nav_contact');?></h2><ul>
  <?php foreach(array('about','partners','contact','fleet') as $key){if($url=ata_page_url($key)){?><li><a href="<?php echo esc_url($url);?>"><?php ata_e('nav_'.$key);?></a></li><?php }}?>
  <?php $email=ata_email();$phone=ata_phone();$wa=ata_wa_url();if($email):?><li class="ata-footer-contact"><a href="mailto:<?php echo esc_attr($email);?>"><span aria-hidden="true">✉</span> <?php echo esc_html($email);?></a></li><?php endif;if($phone):?><li class="ata-footer-contact"><a href="tel:<?php echo esc_attr(ata_tel());?>"><span aria-hidden="true">☎</span> <?php echo esc_html($phone);?></a></li><?php endif;if($wa):?><li class="ata-footer-contact"><a href="<?php echo esc_url($wa);?>" target="_blank" rel="noopener noreferrer"><?php ata_wa_icon();?> <span>WhatsApp · <?php echo esc_html(ata_wa_display());?></span></a></li><?php endif;?>
  <?php if($directory=ata_page_url('routes')):?><li><a href="<?php echo esc_url($directory);?>"><?php ata_e('nav_routes');?></a></li><?php endif;?>
  <li><a href="<?php echo esc_url(ata_booking_url());?>"><?php ata_e('book');?></a></li>
  </ul></div></div>
  <?php if(has_nav_menu('footer'))wp_nav_menu(array('theme_location'=>'footer','container'=>false,'menu_class'=>'ata-footer-menu','fallback_cb'=>false));?>
  <?php ata_reassurance('footer');ata_company_footer();?>
  <div class="ata-footer-bottom"><span>© <?php echo esc_html(wp_date('Y'));?> AlpsToAlps</span><?php foreach(array('ata_legal_notice_page'=>'legal_notice','ata_legal_terms_page'=>'legal_terms') as $opt=>$label):if($legal=ata_legal_page_link($opt)):?><a href="<?php echo esc_url($legal);?>"><?php ata_e($label);?></a><?php endif;endforeach;?><?php if(get_privacy_policy_url()):?><a href="<?php echo esc_url(get_privacy_policy_url());?>"><?php ata_e('legal');?></a><?php endif;?></div>
</div></footer>
<?php if(ata_has_booking()):?><a class="ata-mobile-cta" href="<?php echo esc_url(ata_booking_url());?>"><?php ata_e('book');?> <span aria-hidden="true">↗</span></a><?php endif;?>
<?php ata_whatsapp_float(); wp_footer();?></body></html>
