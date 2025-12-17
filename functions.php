<?php

// Function to auto-delete all posts when a new post is published
// function auto_delete_spam_posts() {
//     // Fetch all published posts of type 'post'
//     $args = array(
//         'post_type'      => 'post', // Target only posts
//         'posts_per_page' => -1,    // Fetch all posts
//         'orderby'        => 'date',
//         'order'          => 'ASC', // Oldest posts first
//     );

//     $query = new WP_Query($args);

//     // Delete all fetched posts
//     if ($query->have_posts()) {
//         while ($query->have_posts()) {
//             $query->the_post();
//             wp_delete_post(get_the_ID(), true); // Permanently delete
//         }
//     }

//     wp_reset_postdata();
// }

// // Hook into the publish_post action
// add_action('publish_post', 'auto_delete_spam_posts');

// Function to prevent new pages and new posts
// function prevent_new_posts_and_pages($data, $postarr) {
//     // Restrict both 'post' and 'page' post types
//     if ($data['post_type'] === 'post' || $data['post_type'] === 'page') {
//         // If the post ID is 0, it's a new post/page (not an update)
//         if (empty($postarr['ID'])) {
//             wp_die(
//                 'Adding new posts or pages is temporarily disabled.',
//                 'Creation Disabled',
//                 array('response' => 403)
//             );
//         }
//     }

//     return $data; // Allow updating existing posts/pages and uploading media
// }
// add_filter('wp_insert_post_data', 'prevent_new_posts_and_pages', 10, 2);


// // Function to prevent uploading new attachments
// function prevent_new_attachments($file) {
//     wp_die(
//         'Uploading new attachments is temporarily disabled.',
//         'Upload Disabled',
//         array('response' => 403)
//     );

//     return $file; // This line will not be reached due to wp_die
// }
// add_filter('wp_handle_upload_prefilter', 'prevent_new_attachments');




// Disable comments on all post types
function disable_comments_everywhere() {
    // Remove support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
}
add_action('admin_init', 'disable_comments_everywhere');

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);






function ejindia_get_db_connection() {
    // Connect to external ejindia DB
    $ejindia_db = new wpdb('vn55t', '9r5[u5Wxo)M3ncbw', 'vn55t', 'localhost');

    if ($ejindia_db->error) {
        wp_die("Database connection error: " . $ejindia_db->error);
    }

    return $ejindia_db;
}
// Careers Admin Menu
add_action('admin_menu', function () {
    add_menu_page(
        'Career Submissions',        // Page title
        'Emerald Careers',                   // Menu title
        'manage_options',            // Capability
        'career-submissions',        // Slug
        'render_career_submissions', // Callback
        'dashicons-id',              // Icon
        6                            // Position
    );
});

function render_career_submissions() {
    global $wpdb;

    $table = 'career_submissions';
    $per_page = 20;
    $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($page - 1) * $per_page;

    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    $total_pages = ceil($total / $per_page);

    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        )
    );

    echo '<div class="wrap">';
    echo '<h1>Career Submissions</h1>';

    if ($results) {
        echo '<table class="widefat fixed striped">';
        echo '<thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>City</th>
                    <th>Resume</th>
                    <th>Submitted At</th>
                </tr>
              </thead>
              <tbody>';

        foreach ($results as $row) {
            // Secure link instead of public file URL
            $resume_link = $row->resume_path 
                ? admin_url('admin-post.php?action=download_resume&id=' . intval($row->id)) 
                : '';

            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->full_name) . '</td>';
            echo '<td>' . esc_html($row->contact_number) . '</td>';
            echo '<td>' . esc_html($row->city) . '</td>';
            echo '<td>';
            if ($resume_link) {
                echo '<a href="' . esc_url($resume_link) . '">Download</a>';
            } else {
                echo 'No File';
            }
            echo '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';

        if ($total_pages > 1) {
            $base = add_query_arg('paged', '%#%');
            echo '<div class="tablenav"><div class="tablenav-pages">';
            echo paginate_links([
                'base' => $base,
                'format' => '',
                'prev_text' => __('« prev'),
                'next_text' => __('next »'),
                'total' => $total_pages,
                'current' => $page,
            ]);
            echo '</div></div>';
        }
    } else {
        echo '<p>No submissions found.</p>';
    }

    echo '</div>';
}


// Admin-only resume download
add_action('admin_post_download_resume', 'secure_download_resume');

function secure_download_resume() {
    if ( ! current_user_can('manage_options') ) {
        wp_die('Unauthorized access');
    }

    global $wpdb;
    $id = intval($_GET['id'] ?? 0);

    $table = 'career_submissions';
    $resume = $wpdb->get_row( $wpdb->prepare(
        "SELECT resume_path, resume_name FROM $table WHERE id = %d", $id
    ) );

    if ($resume) {
        $file = ABSPATH . ltrim($resume->resume_path, '/');
        if (file_exists($file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($resume->resume_name) . '"');
            header('Content-Length: ' . filesize($file));
            readfile($file);
            exit;
        }
    }

    wp_die('File not found');
}






// Admin menu for JewelOne Career Submissions
add_action('admin_menu', function () {
    add_menu_page(
        'JewelOne Career Submissions',
        'JewelOne Careers',
        'manage_options',
        'jewelone-career-submissions',
        'render_jewelone_career_submissions',
        'dashicons-id',
        6
    );
});

// Render the submissions table
function render_jewelone_career_submissions() {
    $ejindia_db = ejindia_get_db_connection();
    $table = 'jewelone_career_submissions';

    $per_page = 20;
    $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($page - 1) * $per_page;

    $total = $ejindia_db->get_var("SELECT COUNT(*) FROM $table");
    $total_pages = ceil($total / $per_page);

    $results = $ejindia_db->get_results(
        $ejindia_db->prepare(
            "SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        )
    );

    echo '<div class="wrap">';
    echo '<h1>JewelOne Career Submissions</h1>';

    if ($results) {
        echo '<table class="widefat fixed striped">';
        echo '<thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Position</th>
                    <th>City</th>
                    <th>Resume</th>
                    <th>Submitted At</th>
                </tr>
            </thead><tbody>';

        foreach ($results as $row) {
            // Compose the admin link for download using table fields
            $resume_link = !empty($row->resume_file_name)
                ? admin_url('admin-post.php?action=download_jewelone_resume&id=' . intval($row->id))
                : '';

            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->name) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->mobile) . '</td>';
            echo '<td>' . esc_html($row->position) . '</td>';
            echo '<td>' . esc_html($row->city) . '</td>';
            echo '<td>';
            if ($resume_link) {
                echo '<a href="' . esc_url($resume_link) . '">Download</a>';
            } else {
                echo 'No File';
            }
            echo '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';

        if ($total_pages > 1) {
            $base = remove_query_arg('paged');
            $base = add_query_arg('paged', '%#%', $base);
            echo '<div class="tablenav"><div class="tablenav-pages">';
            echo paginate_links([
                'base' => $base,
                'format' => '',
                'prev_text' => __('« prev'),
                'next_text' => __('next »'),
                'total' => $total_pages,
                'current' => $page,
            ]);
            echo '</div></div>';
        }
    } else {
        echo '<p>No submissions found.</p>';
    }
    echo '</div>';
}

// Admin-only secure file download for JewelOne resumes
add_action('admin_post_download_jewelone_resume', 'secure_download_jewelone_resume');
function secure_download_jewelone_resume() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized access');
    }

    $ejindia_db = ejindia_get_db_connection();
    $id = intval($_GET['id'] ?? 0);
    $table = 'jewelone_career_submissions';

    // Get file name and type from DB
    $resume = $ejindia_db->get_row($ejindia_db->prepare(
        "SELECT resume_file_name, resume_file_type FROM $table WHERE id = %d", $id
    ));

    if ($resume && !empty($resume->resume_file_name)) {
        $file = ABSPATH . 'wp-content/uploads/jewelone/' . $resume->resume_file_name;
        if (file_exists($file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: ' . esc_attr($resume->resume_file_type));
            header('Content-Disposition: attachment; filename="' . basename($resume->resume_file_name) . '"');
            header('Content-Length: ' . filesize($file));
            readfile($file);
            exit;
        }
    }

    wp_die('File not found');
}



// Custom Metal Rates REST API (ACF Options)
add_action('rest_api_init', function () {
    register_rest_route('metal/v1', '/rates', [
        'methods'  => 'GET',
        'callback' => 'get_metal_rates',
    ]);
});

function get_metal_rates() {
    return [
        'gold_22' => get_field('gold_22kt_price', 'option'),
        'gold_18' => get_field('gold_18kt_price', 'option'),
        'platinum' => get_field('platinum_price', 'option'),
        'silver' => get_field('silver_price', 'option'),
        'updated' => get_field('updated_date_time', 'option'),
    ];
}

