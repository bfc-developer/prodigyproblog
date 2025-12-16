<?php

/**
 * Plugin Name: Popup Newsletter Plugin
 * Plugin URI: https://bfccapital.com
 * Description: Prodigy Pro Subscribe Newsletter Plugin.
 * Version: 1.1
 * Author: Santosh Ranawat
 * Author URI: https://bfccapital.com
 * License: GPL2
 */

defined('ABSPATH') or die('No direct access allowed');

/* ✅ Create Database Table */
register_activation_hook(__FILE__, 'pnp_create_table');

function pnp_create_table()
{
    global $wpdb;
    $table = $wpdb->prefix . "popup_newsletter";
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id INT NOT NULL AUTO_INCREMENT,
        email VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

/* ✅ Load CSS & JS */
add_action('wp_enqueue_scripts', 'pnp_load_files');
function pnp_load_files()
{
    wp_enqueue_script('jquery');

    wp_enqueue_style(
        'pnp-style',
        plugin_dir_url(__FILE__) . 'assets/popup-style.css'
    );

    wp_enqueue_script(
        'pnp-script',
        plugin_dir_url(__FILE__) . 'assets/popup-script.js',
        array('jquery'),
        false,
        true
    );

    wp_localize_script('pnp-script', 'pnp_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('pnp_nonce')
    ));
}

/* ✅ Popup HTML (FIXED HOOK) */
add_action('wp_footer', 'pnp_popup_html');
function pnp_popup_html()
{ ?>
    <div id="pnp-popup" style="display:none;">
        <div class="pnp-box">
            <span id="pnp-close">×</span>
            <div class="container">
                <div class="row g-0">

                    <!-- Left image column -->
                    <div class="col-md-5 d-md-block d-none subscribepopupleft-bgcolor d-flex py-5">
                        <img
                            src="<?php echo plugin_dir_url(__FILE__); ?>/assets/images/newsletter1.png"
                            alt="Newsletter Image"
                            width="300"
                            height="400"
                            class="img-fluid m-auto py-3" />
                    </div>

                    <!-- Right form column -->
                    <div class="col-md-7 d-flex">
                        <div class="align-self-center model_subscribeform p-md-4">
                            <h3>Subscribe to our</h3>
                            <h1>Newsletter!</h1>
                            <p>Get weekly updates on the latest news, case studies and tips right in your mailbox.</p>

                            <form id="newsletterForm" action="#" method="post" class="mt-3">
                                <div class=" mt-4 pt-md-3">
                                    <input
                                        type="email"
                                        class="form-control"
                                        name="email"
                                        id="pnp-email"
                                        placeholder="Enter your email address"
                                        required />
                                </div>
                                <div class="text-center">
                                    <p class="m-0 mb-3 w-100 text-center text-danger fw-bold" id="pnp-msg"></p>
                                </div>

                                <button type="submit" id="pnp-submit" class="btn btn-primary w-100">Subscribe Now</button>

                            </form>

                            <p class="pp">Your email is safe with us, we don't spam.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

<?php }

/* ✅ AJAX Save Email (SECURED & FIXED) */
add_action('wp_ajax_pnp_save_email', 'pnp_save_email');
add_action('wp_ajax_nopriv_pnp_save_email', 'pnp_save_email');

function pnp_save_email()
{
    global $wpdb;
    $table = $wpdb->prefix . "popup_newsletter";

    // ✅ Nonce verification
    if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'pnp_nonce')) {
        echo "Security check failed!";
        wp_die();
    }

    if (empty($_POST['email'])) {
        echo "Email is required!";
        wp_die();
    }

    $email = sanitize_email($_POST['email']);

    if (! is_email($email)) {
        echo "Invalid email!";
        wp_die();
    }

    // ✅ Prevent duplicate emails
    $exists = $wpdb->get_var(
        $wpdb->prepare("SELECT id FROM $table WHERE email = %s", $email)
    );

    if ($exists) {
        echo "Email already subscribed!";
        wp_die();
    }

    $inserted = $wpdb->insert($table, [
        'email' => $email
    ]);

    if ($inserted) {
        echo "Subscribed Successfully!";
    } else {
        echo "Database error!";
    }

    wp_die();
}


/* ✅ Admin Menu */
add_action('admin_menu', 'pnp_admin_menu');
function pnp_admin_menu()
{
    add_menu_page(
        'Newsletter',
        'Newsletter',
        'manage_options',
        'popup-newsletter',
        'pnp_admin_page'
    );
}

/* ✅ FIXED CSV Export Handler */
add_action('admin_init', 'pnp_export_csv_fixed');

function pnp_export_csv_fixed()
{
    if (!isset($_POST['export_csv'])) return;
    if (!current_user_can('manage_options')) return;

    global $wpdb;
    $table = $wpdb->prefix . "popup_newsletter";
    $data = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC", ARRAY_A);

    if (empty($data)) return;

    if (ob_get_length()) ob_end_clean();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=newsletter-subscribers.csv');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // CSV Header Row
    fputcsv($output, ['ID', 'Email', 'Date']);

    foreach ($data as $row) {
        fputcsv($output, [
            $row['id'],
            $row['email'],
            $row['created_at']
        ]);
    }

    fclose($output);
    exit;
}

/* ✅ Show Newsletter Send Status in Post Editor */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'pnp_mail_status',
        'Newsletter Status',
        'pnp_mail_status_callback',
        'post',
        'side'
    );
});

function pnp_mail_status_callback($post)
{
    $sent = get_post_meta($post->ID, '_pnp_mail_sent', true);
    $count = get_post_meta($post->ID, '_pnp_mail_count', true);

    if ($sent) {
        echo "<p style='color:green;font-weight:bold;'>✅ Sent to {$count} subscribers</p>";
    } else {
        echo "<p style='color:red;'>❌ Not sent yet</p>";
    }
}

/* ✅ Auto Send Newsletter + Admin Status */
add_action('publish_post', 'pnp_auto_send_newsletter', 10, 2);

function pnp_auto_send_newsletter($post_id, $post)
{
    if (get_post_meta($post_id, '_pnp_mail_sent', true)) return;

    global $wpdb;
    $table = $wpdb->prefix . "popup_newsletter";
    $subscribers = $wpdb->get_col("SELECT email FROM $table");

    if (empty($subscribers)) return;

    $subject = get_the_title($post_id);
    $post_link = get_permalink($post_id);

    $message = "
    <h2>{$subject}</h2>
    <p>A new blog post has been published.</p>
    <p><a href='{$post_link}'>Read Full Article</a></p>
    ";

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>'
    ];

    $sent_count = 0;

    foreach ($subscribers as $email) {
        if (wp_mail($email, $subject, $message, $headers)) {
            $sent_count++;
        }
    }

    update_post_meta($post_id, '_pnp_mail_sent', 1);
    update_post_meta($post_id, '_pnp_mail_count', $sent_count);
}

/* ✅ Admin notice after publish */
add_action('admin_notices', 'pnp_mail_sent_notice');

function pnp_mail_sent_notice()
{
    if (!isset($_GET['post'])) return;

    $post_id = intval($_GET['post']);
    $sent = get_post_meta($post_id, '_pnp_mail_count', true);

    if ($sent) {
        echo "<div class='notice notice-success is-dismissible'>
            <p>✅ Newsletter sent successfully to <strong>{$sent}</strong> subscribers.</p>
        </div>";
    }
}


/* ✅ Full Featured Admin Page */
function pnp_admin_page()
{
    global $wpdb;
    $table = $wpdb->prefix . "popup_newsletter";

    /* ✅ Single Delete */
    if (isset($_GET['delete_id'])) {
        $wpdb->delete($table, ['id' => intval($_GET['delete_id'])]);
        echo "<div class='updated'><p>Subscriber Deleted!</p></div>";
    }

    /* ✅ Bulk Delete */
    if (isset($_POST['bulk_delete']) && !empty($_POST['ids'])) {
        foreach ($_POST['ids'] as $id) {
            $wpdb->delete($table, ['id' => intval($id)]);
        }
        echo "<div class='updated'><p>Selected Subscribers Deleted!</p></div>";
    }

    /* ✅ Delete All */
    if (isset($_POST['delete_all'])) {
        $wpdb->query("TRUNCATE TABLE $table");
        echo "<div class='updated'><p>All Subscribers Deleted!</p></div>";
    }

    /* ✅ Search */
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

    /* ✅ Pagination */
    $limit = 10;
    $page  = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
    $offset = ($page - 1) * $limit;

    $where = $search ? $wpdb->prepare("WHERE email LIKE %s", "%$search%") : '';
    $data = $wpdb->get_results("SELECT * FROM $table $where ORDER BY id DESC LIMIT $offset,$limit");

    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table $where");
    $total_pages = ceil($total / $limit);

    $latest = $wpdb->get_var("SELECT email FROM $table ORDER BY id DESC LIMIT 1");

    echo "<h1>Newsletter Subscribers</h1>";
    echo "<p><strong>Total Subscribers:</strong> $total</p>";
    echo "<p><strong>Latest Subscriber:</strong> $latest</p>";

    echo "<form method='get'>
            <input type='hidden' name='page' value='popup-newsletter'>
            <input type='search' name='s' value='$search' placeholder='Search email'>
            <button class='button'>Search</button>
          </form><br>";

    echo "<form method='post'>";
    echo "<table class='widefat' border='1' cellpadding='10'>
    <tr>
        <th><input type='checkbox' id='select_all'></th>
        <th>ID</th>
        <th>Email</th>
        <th>Date</th>
        <th>Action</th>
    </tr>";

    foreach ($data as $row) {
        echo "<tr>
        <td><input type='checkbox' name='ids[]' value='{$row->id}'></td>
        <td>{$row->id}</td>
        <td>{$row->email}</td>
        <td>{$row->created_at}</td>
        <td>
            <a href='?page=popup-newsletter&delete_id={$row->id}' onclick=\"return confirm('Delete subscriber?')\">❌ Delete</a>
        </td>
        </tr>";
    }

    echo "</table><br>";

    echo "<button type='submit' name='bulk_delete' class='button button-secondary'
            onclick=\"return confirm('Delete selected?')\">Bulk Delete</button>

          <button type='submit' name='delete_all' class='button button-danger'
            onclick=\"return confirm('Delete ALL permanently?')\">Delete All</button>

          <button type='submit' name='export_csv' class='button button-primary'>Export CSV</button>";

    echo "</form><br>";

    /* ✅ Pagination Links */
    for ($i = 1; $i <= $total_pages; $i++) {
        echo "<a class='button' href='?page=popup-newsletter&paged=$i&s=$search'>$i</a> ";
    }

    /* ✅ Select All Script */
    echo "
    <script>
    document.getElementById('select_all').addEventListener('click', function(){
        let checks = document.querySelectorAll(\"input[name='ids[]']\");
        checks.forEach(cb => cb.checked = this.checked);
    });
    </script>";
}


add_shortcode('newsletter_popup_button', 'pnp_popup_button');
function pnp_popup_button()
{
    return '<button class="pnp-open-popup rounded-pill subscribe_blogbtn px-3">Subscribe Now</button>';
}
