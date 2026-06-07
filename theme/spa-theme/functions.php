<?php
// Sécurité : Empêche l'accès direct au fichier
if (!defined('ABSPATH')) {
    exit;
}

// Activer la prise en charge des images mises en avant
add_theme_support('post-thumbnails');

// Enregistrer un menu personnalisé
function mon_theme_register_menus() {
    register_nav_menus(array(
        'main-menu' => __('Menu Principal', 'mon-theme'),
    ));
}
add_action('after_setup_theme', 'mon_theme_register_menus');

// Ajouter un fichier CSS et JS
function mon_theme_enqueue_styles_scripts() {
    wp_enqueue_style('mon-style', get_stylesheet_uri());
    wp_enqueue_script('mon-spa', get_template_directory_uri() . '/spa.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'mon_theme_enqueue_styles_scripts');


// Configurer SMTP pour MailHog
add_action('phpmailer_init', function($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host = 'mailhog';
    $phpmailer->Port = 1025;
    $phpmailer->SMTPAuth = false;
});


// ==========================
// 🔥 NEWS API AVEC FILTRES
// ==========================
function get_belgium_news(WP_REST_Request $request) {

    $apiKey = getenv('NEWS_API_KEY');

    $category = $request->get_param('category');
    $search = $request->get_param('q');

    // URL de base
    $url = "https://newsapi.org/v2/top-headlines?language=en&pageSize=5&apiKey=" . $apiKey;

    // 🔥 Filtre catégorie (business, technology, sports, health, entertainment)
    if (!empty($category)) {
        $url .= "&category=" . urlencode($category);
    }

    // 🔥 Recherche texte (prioritaire)
    if (!empty($search)) {
        $url = "https://newsapi.org/v2/everything?q=" . urlencode($search) . "&pageSize=5&sortBy=publishedAt&language=en&apiKey=" . $apiKey;
    }

    $response = wp_remote_get($url, [
        'headers' => [
            'User-Agent' => 'WordPress-local-dev/1.0'
        ],
        'timeout' => 10
    ]);

    if (is_wp_error($response)) {
        return ['articles' => []];
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (!isset($data['articles'])) {
        return ['articles' => []];
    }

    return $data;
}


// ==========================
// 🔥 REST API ROUTE
// ==========================
add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/news', array(
        'methods'  => 'GET',
        'callback' => 'get_belgium_news'
    ));
});
?>