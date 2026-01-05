<?php
/**
 * Jobnix Theme Functions
 * 
 * @package Jobnix
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue styles and scripts
 */
function jobnix_enqueue_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('jobnix-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue Tailwind CSS from CDN
    wp_enqueue_style('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null);
    
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Enqueue JavaScript files
    wp_enqueue_script('jobnix-config', get_template_directory_uri() . '/assets/js/script.js', array(), '1.0.0', false);
    wp_enqueue_script('jobnix-app', get_template_directory_uri() . '/assets/js/app.js', array('jquery'), '1.0.0', true);
    
    // Enqueue form script only on apply page
    if (is_page_template('template-apply.php')) {
        wp_enqueue_script('jobnix-form', get_template_directory_uri() . '/assets/js/form.js', array('jquery'), '1.0.0', true);
    }
    
    // Add inline script for mobile menu toggle
    wp_add_inline_script('jobnix-app', "
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    ");
}
add_action('wp_enqueue_scripts', 'jobnix_enqueue_scripts');

/**
 * Theme setup
 */
function jobnix_setup() {
    // Add title tag support
    add_theme_support('title-tag');
    
    // Add featured image support
    add_theme_support('post-thumbnails');
    
    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'jobnix'),
        'footer' => __('Footer Menu', 'jobnix'),
    ));
    
    // Add HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add support for editor styles
    add_theme_support('editor-styles');
}
add_action('after_setup_theme', 'jobnix_setup');

/**
 * Register Custom Post Type for Jobs
 */
function jobnix_register_job_post_type() {
    $labels = array(
        'name'               => 'Jobs',
        'singular_name'      => 'Job',
        'menu_name'          => 'Jobs',
        'add_new'            => 'Add New Job',
        'add_new_item'       => 'Add New Job',
        'edit_item'          => 'Edit Job',
        'new_item'           => 'New Job',
        'view_item'          => 'View Job',
        'search_items'       => 'Search Jobs',
        'not_found'          => 'No jobs found',
        'not_found_in_trash' => 'No jobs found in trash',
        'all_items'          => 'All Jobs',
    );
    
    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'jobs'),
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest'        => true,
    );
    
    register_post_type('job', $args);
}
add_action('init', 'jobnix_register_job_post_type');

/**
 * Register Job Taxonomies
 */
function jobnix_register_job_taxonomies() {
    // Job Category (remote, onsite, hybrid, freelance, internship)
    register_taxonomy('job_category', 'job', array(
        'label'        => 'Job Categories',
        'labels'       => array(
            'name'          => 'Job Categories',
            'singular_name' => 'Job Category',
            'add_new_item'  => 'Add New Category',
            'edit_item'     => 'Edit Category',
        ),
        'rewrite'      => array('slug' => 'job-category'),
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ));
    
    // Job Type (Full-time, Part-time, Contract, etc.)
    register_taxonomy('job_type', 'job', array(
        'label'        => 'Job Types',
        'labels'       => array(
            'name'          => 'Job Types',
            'singular_name' => 'Job Type',
            'add_new_item'  => 'Add New Type',
            'edit_item'     => 'Edit Type',
        ),
        'rewrite'      => array('slug' => 'job-type'),
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ));
    
    // Location
    register_taxonomy('job_location', 'job', array(
        'label'        => 'Locations',
        'labels'       => array(
            'name'          => 'Locations',
            'singular_name' => 'Location',
            'add_new_item'  => 'Add New Location',
            'edit_item'     => 'Edit Location',
        ),
        'rewrite'      => array('slug' => 'location'),
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ));
}
add_action('init', 'jobnix_register_job_taxonomies');

/**
 * Add custom fields support for jobs
 */
function jobnix_add_job_meta_boxes() {
    add_meta_box(
        'job_details',
        'Job Details',
        'jobnix_job_details_callback',
        'job',
        'normal',
        'high'
    );
    
    add_meta_box(
        'job_additional_info',
        'Additional Information',
        'jobnix_job_additional_info_callback',
        'job',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'jobnix_add_job_meta_boxes');

/**
 * Job Details Meta Box Callback
 */
function jobnix_job_details_callback($post) {
    wp_nonce_field('jobnix_save_job_details', 'jobnix_job_details_nonce');
    
    $company = get_post_meta($post->ID, '_job_company', true);
    $location = get_post_meta($post->ID, '_job_location', true);
    $salary = get_post_meta($post->ID, '_job_salary', true);
    $type = get_post_meta($post->ID, '_job_type', true);
    $experience = get_post_meta($post->ID, '_job_experience', true);
    $category = get_post_meta($post->ID, '_job_category', true);
    ?>
    <style>
        .job-meta-box table { width: 100%; }
        .job-meta-box th { text-align: left; padding: 10px 10px 10px 0; width: 150px; }
        .job-meta-box td { padding: 10px 0; }
        .job-meta-box input[type="text"],
        .job-meta-box select { width: 100%; padding: 5px; }
    </style>
    <table class="form-table job-meta-box">
        <tr>
            <th><label for="job_company">Company Name*</label></th>
            <td><input type="text" id="job_company" name="job_company" value="<?php echo esc_attr($company); ?>" class="widefat" required></td>
        </tr>
        <tr>
            <th><label for="job_location">Location*</label></th>
            <td><input type="text" id="job_location" name="job_location" value="<?php echo esc_attr($location); ?>" class="widefat" placeholder="e.g., San Francisco, CA or Remote" required></td>
        </tr>
        <tr>
            <th><label for="job_salary">Salary Range*</label></th>
            <td><input type="text" id="job_salary" name="job_salary" value="<?php echo esc_attr($salary); ?>" class="widefat" placeholder="e.g., $90,000 - $120,000" required></td>
        </tr>
        <tr>
            <th><label for="job_type">Employment Type*</label></th>
            <td>
                <select id="job_type" name="job_type" class="widefat" required>
                    <option value="">Select Type</option>
                    <option value="Full-time" <?php selected($type, 'Full-time'); ?>>Full-time</option>
                    <option value="Part-time" <?php selected($type, 'Part-time'); ?>>Part-time</option>
                    <option value="Contract" <?php selected($type, 'Contract'); ?>>Contract</option>
                    <option value="Freelance" <?php selected($type, 'Freelance'); ?>>Freelance</option>
                    <option value="Internship" <?php selected($type, 'Internship'); ?>>Internship</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="job_experience">Experience Level*</label></th>
            <td>
                <select id="job_experience" name="job_experience" class="widefat" required>
                    <option value="">Select Level</option>
                    <option value="entry" <?php selected($experience, 'entry'); ?>>Entry Level</option>
                    <option value="mid" <?php selected($experience, 'mid'); ?>>Mid Level</option>
                    <option value="senior" <?php selected($experience, 'senior'); ?>>Senior Level</option>
                    <option value="executive" <?php selected($experience, 'executive'); ?>>Executive</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="job_category">Job Category*</label></th>
            <td>
                <select id="job_category" name="job_category" class="widefat" required>
                    <option value="">Select Category</option>
                    <option value="remote" <?php selected($category, 'remote'); ?>>Remote</option>
                    <option value="onsite" <?php selected($category, 'onsite'); ?>>On-site</option>
                    <option value="hybrid" <?php selected($category, 'hybrid'); ?>>Hybrid</option>
                    <option value="freelance" <?php selected($category, 'freelance'); ?>>Freelance</option>
                    <option value="internship" <?php selected($category, 'internship'); ?>>Internship</option>
                </select>
            </td>
        </tr>
    </table>
    <p class="description">* Required fields</p>
    <?php
}

/**
 * Additional Job Information Meta Box Callback
 */
function jobnix_job_additional_info_callback($post) {
    $responsibilities = get_post_meta($post->ID, '_job_responsibilities', true);
    $requirements = get_post_meta($post->ID, '_job_requirements', true);
    $benefits = get_post_meta($post->ID, '_job_benefits', true);
    ?>
    <style>
        .job-textarea { width: 100%; min-height: 100px; padding: 8px; }
        .job-additional-info p { margin-bottom: 15px; }
        .job-additional-info label { display: block; font-weight: 600; margin-bottom: 5px; }
    </style>
    <div class="job-additional-info">
        <p>
            <label for="job_responsibilities">Responsibilities (one per line)</label>
            <textarea id="job_responsibilities" name="job_responsibilities" class="job-textarea" rows="5" placeholder="• Develop new user-facing features&#10;• Build reusable components&#10;• Optimize applications for performance"><?php echo esc_textarea($responsibilities); ?></textarea>
            <span class="description">Enter each responsibility on a new line</span>
        </p>
        
        <p>
            <label for="job_requirements">Requirements (one per line)</label>
            <textarea id="job_requirements" name="job_requirements" class="job-textarea" rows="5" placeholder="• 5+ years of experience with React&#10;• Strong JavaScript fundamentals&#10;• Experience with TypeScript"><?php echo esc_textarea($requirements); ?></textarea>
            <span class="description">Enter each requirement on a new line</span>
        </p>
        
        <p>
            <label for="job_benefits">Benefits (one per line)</label>
            <textarea id="job_benefits" name="job_benefits" class="job-textarea" rows="5" placeholder="• Health, dental, and vision insurance&#10;• 401(k) with company matching&#10;• Flexible work hours"><?php echo esc_textarea($benefits); ?></textarea>
            <span class="description">Enter each benefit on a new line</span>
        </p>
    </div>
    <?php
}

/**
 * Save Job Meta Data
 */
function jobnix_save_job_details($post_id) {
    // Check nonce
    if (!isset($_POST['jobnix_job_details_nonce']) || 
        !wp_verify_nonce($_POST['jobnix_job_details_nonce'], 'jobnix_save_job_details')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save basic job details
    $fields = array(
        'job_company', 
        'job_location', 
        'job_salary', 
        'job_type', 
        'job_experience',
        'job_category'
    );
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    // Save additional information (text areas)
    $text_fields = array(
        'job_responsibilities',
        'job_requirements',
        'job_benefits'
    );
    
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_textarea_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'jobnix_save_job_details');

/**
 * Widget Areas
 */
function jobnix_widgets_init() {
    register_sidebar(array(
        'name'          => 'Footer Widget 1',
        'id'            => 'footer-1',
        'description'   => 'Add widgets for footer column 1',
        'before_widget' => '<div class="widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'Footer Widget 2',
        'id'            => 'footer-2',
        'description'   => 'Add widgets for footer column 2',
        'before_widget' => '<div class="widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'jobnix_widgets_init');

/**
 * Handle Job Application Form Submission
 */
function jobnix_handle_job_application() {
    // Verify nonce
    if (!isset($_POST['job_application_nonce']) || 
        !wp_verify_nonce($_POST['job_application_nonce'], 'job_application_submit')) {
        wp_die('Security check failed');
    }
    
    // Sanitize and collect form data
    $application_data = array(
        'first_name' => sanitize_text_field($_POST['firstName']),
        'last_name' => sanitize_text_field($_POST['lastName']),
        'email' => sanitize_email($_POST['email']),
        'phone' => sanitize_text_field($_POST['phone']),
        'address' => sanitize_textarea_field($_POST['address']),
        'education' => isset($_POST['education']) ? $_POST['education'] : array(),
        'experience' => isset($_POST['experience']) ? $_POST['experience'] : array(),
    );
    
    // Here you can:
    // 1. Save to database
    // 2. Send email notification
    // 3. Create a custom post type for applications
    
    // Example: Send email to admin
    $admin_email = get_option('admin_email');
    $subject = 'New Job Application from ' . $application_data['first_name'] . ' ' . $application_data['last_name'];
    
    $message = "New job application received:\n\n";
    $message .= "Name: " . $application_data['first_name'] . " " . $application_data['last_name'] . "\n";
    $message .= "Email: " . $application_data['email'] . "\n";
    $message .= "Phone: " . $application_data['phone'] . "\n";
    
    wp_mail($admin_email, $subject, $message);
    
    // Redirect back with success message
    wp_redirect(add_query_arg('application', 'success', wp_get_referer()));
    exit;
}
add_action('admin_post_submit_job_application', 'jobnix_handle_job_application');
add_action('admin_post_nopriv_submit_job_application', 'jobnix_handle_job_application');

/**
 * Custom excerpt length
 */
function jobnix_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'jobnix_excerpt_length');

/**
 * Custom excerpt more text
 */
function jobnix_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'jobnix_excerpt_more');

/**
 * Add custom body classes
 */
function jobnix_body_classes($classes) {
    // Add page slug to body class
    if (is_page()) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }
    
    // Add template name to body class
    if (is_page_template()) {
        $template = get_page_template_slug();
        $template_name = str_replace('.php', '', basename($template));
        $classes[] = 'template-' . $template_name;
    }
    
    return $classes;
}
add_filter('body_class', 'jobnix_body_classes');

/**
 * Flush rewrite rules on theme activation
 */
function jobnix_rewrite_flush() {
    jobnix_register_job_post_type();
    jobnix_register_job_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'jobnix_rewrite_flush');

/**
 * Add custom admin notice for setup
 */
function jobnix_admin_notice() {
    global $pagenow;
    
    if ($pagenow == 'themes.php' && isset($_GET['activated'])) {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>Jobnix Theme Activated!</strong></p>
            <p>To get started:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Create a page with "Application Form" template for job applications</li>
                <li>Go to <a href="<?php echo admin_url('post-new.php?post_type=job'); ?>">Jobs → Add New</a> to add your first job listing</li>
                <li>Configure your <a href="<?php echo admin_url('options-reading.php'); ?>">homepage settings</a></li>
                <li>Set up your <a href="<?php echo admin_url('options-permalink.php'); ?>">permalinks</a> (recommended: Post name)</li>
            </ul>
        </div>
        <?php
    }
}
add_action('admin_notices', 'jobnix_admin_notice');

/**
 * Add custom columns to Jobs admin list
 */
function jobnix_job_columns($columns) {
    $new_columns = array();
    
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        
        if ($key == 'title') {
            $new_columns['company'] = 'Company';
            $new_columns['location'] = 'Location';
            $new_columns['salary'] = 'Salary';
            $new_columns['job_type'] = 'Type';
        }
    }
    
    return $new_columns;
}
add_filter('manage_job_posts_columns', 'jobnix_job_columns');

/**
 * Populate custom columns in Jobs admin list
 */
function jobnix_job_column_content($column, $post_id) {
    switch ($column) {
        case 'company':
            echo esc_html(get_post_meta($post_id, '_job_company', true));
            break;
        case 'location':
            echo esc_html(get_post_meta($post_id, '_job_location', true));
            break;
        case 'salary':
            echo esc_html(get_post_meta($post_id, '_job_salary', true));
            break;
        case 'job_type':
            echo esc_html(get_post_meta($post_id, '_job_type', true));
            break;
    }
}
add_action('manage_job_posts_custom_column', 'jobnix_job_column_content', 10, 2);

/**
 * Make custom columns sortable
 */
function jobnix_job_sortable_columns($columns) {
    $columns['company'] = 'company';
    $columns['location'] = 'location';
    $columns['job_type'] = 'job_type';
    
    return $columns;
}
add_filter('manage_edit-job_sortable_columns', 'jobnix_job_sortable_columns');

/**
 * Add theme support for Gutenberg
 */
function jobnix_gutenberg_support() {
    // Add support for wide and full aligned images
    add_theme_support('align-wide');
    
    // Add support for custom color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => 'Primary',
            'slug'  => 'primary',
            'color' => '#0ea5e9',
        ),
        array(
            'name'  => 'Secondary',
            'slug'  => 'secondary',
            'color' => '#8b5cf6',
        ),
        array(
            'name'  => 'Accent',
            'slug'  => 'accent',
            'color' => '#22c55e',
        ),
    ));
}
add_action('after_setup_theme', 'jobnix_gutenberg_support');