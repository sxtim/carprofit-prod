<?php

$test = 0;

add_action( 'wp_enqueue_scripts', function () {

//	<link rel="preconnect" href="https://fonts.googleapis.com">
//	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
//	<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600;700&display=swap" rel="stylesheet">
	
	wp_enqueue_style( 'google', 'https://fonts.googleapis.com' );
	wp_enqueue_style( 'fonts-gstatic', 'https://fonts.gstatic.com' );
	wp_enqueue_style( 'fonts', 'https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600;700&display=swap' );
	wp_enqueue_style( 'reset', get_template_directory_uri() . '/assets/css/reset.css' );
	wp_enqueue_style( 'slick', get_template_directory_uri() . '/assets/css/slick.css' );
	wp_enqueue_style( 'style', get_template_directory_uri() . '/assets/css/style.css' );
	
	
	wp_deregister_script( 'jquery' );
	wp_register_script( 'jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js');
	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'just-validate', get_template_directory_uri() . '/assets/js/just-validate.min.js', array('jquery'), 'null', true );
	wp_enqueue_script( 'inputmask', get_template_directory_uri() . '/assets/js/inputmask.min.js', array('jquery'), 'null', true );
	wp_enqueue_script( 'main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), 'null', true );
	wp_enqueue_script( 'slick', get_template_directory_uri() . '/assets/js/slick.min.js', array('jquery'), 'null', true );
});



add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('custom-logo');


//function wp_maintenance_mode(){
//	if(!current_user_can('edit_themes') || !is_user_logged_in()){
//		wp_die('<h1 style="color:red">Сайт находится на техническом обслуживании</h1><br />Как только работы будут завершены мы снова с вами встретимся!');
//	}
//}
//add_action('get_header', 'wp_maintenance_mode');

//Customizer
add_action( 'customize_register', function ( $customizer ) {
	global $global_email;
	
	$customizer->add_section(
		'section_contacts',
		array(
			'title'       => 'Контакты сайта',
			'description' => 'Контактная информация для страниц сайта',
			'priority'    => 20,
		)
	);
	$customizer->add_setting(
		'section_contacts_phone',
		array(
			'default' => '',
		)
	);
	$customizer->add_control(
		'section_contacts_phone',
		array(
			'label'   => 'Телефон',
			'section' => 'section_contacts',
			'type'    => 'text',
		)
	);
	$customizer->add_setting(
		'section_contacts_address',
		array(
			'default' => '',
		)
	);
	$customizer->add_control(
		'section_contacts_address',
		array(
			'label'   => 'Адрес',
			'section' => 'section_contacts',
			'type'    => 'text',
		)
	);
	$customizer->add_setting(
		'section_contacts_email',
		array(
			'default' => '',
		)
	);
	$customizer->add_control(
		'section_contacts_email',
		array(
			'label'   => 'Email',
			'section' => 'section_contacts',
			'type'    => 'text',
		)
	);
    $customizer->add_setting(
        'section_contacts_telegram',
        array(
            'default' => '',
        )
    );
    $customizer->add_control(
        'section_contacts_telegram',
        array(
            'label'   => 'Telegram',
            'section' => 'section_contacts',
            'type'    => 'text',
        )
    );
    $customizer->add_setting(
        'section_contacts_whatsapp',
        array(
            'default' => '',
        )
    );
    $customizer->add_control(
        'section_contacts_whatsapp',
        array(
            'label'   => 'WhatsApp',
            'section' => 'section_contacts',
            'type'    => 'text',
        )
    );
} );

?>