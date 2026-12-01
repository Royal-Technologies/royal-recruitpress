<?php
namespace RoyalRecruitPress;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles the registration of Custom Post Types and Taxonomies,
 * and manages the CPT's associated meta boxes (Expiry Date).
 */
class RRP_Post_Types {

    private $meta_key = '_rrp_job_expiry_date';

    public function __construct() {
        // Meta box and post save hooks are registered via RRP_RecruitPress Loader.
    }

    /**
     * Register the "Job Post" Custom Post Type.
     *
     * @since 1.0.0
     */
    public function register_rrp_post_types_and_taxonomies() {
        $labels = array(
            'name'                  => _x( 'Job Posts', 'Post Type General Name', 'royal-recruitpress' ),
            'singular_name'         => _x( 'Job Post', 'Post Type Singular Name', 'royal-recruitpress' ),
            'menu_name'             => __( 'Recruitment', 'royal-recruitpress' ),
            'name_admin_bar'        => __( 'Job Post', 'royal-recruitpress' ),
            'archives'              => __( 'Job Archives', 'royal-recruitpress' ),
            'attributes'            => __( 'Job Attributes', 'royal-recruitpress' ),
            'parent_item_colon'     => __( 'Parent Job:', 'royal-recruitpress' ),
            'all_items'             => __( 'All Job Posts', 'royal-recruitpress' ),
            'add_new_item'          => __( 'Add New Job Post', 'royal-recruitpress' ),
            'add_new'               => __( 'Add New', 'royal-recruitpress' ),
            'new_item'              => __( 'New Job Post', 'royal-recruitpress' ),
            'edit_item'             => __( 'Edit Job Post', 'royal-recruitpress' ),
            'update_item'           => __( 'Update Job Post', 'royal-recruitpress' ),
            'view_item'             => __( 'View Job Post', 'royal-recruitpress' ),
            'view_items'            => __( 'View Job Posts', 'royal-recruitpress' ),
            'search_items'          => __( 'Search Job Post', 'royal-recruitpress' ),
            'not_found'             => __( 'Not found', 'royal-recruitpress' ),
            'not_found_in_trash'    => __( 'Not found in Trash', 'royal-recruitpress' ),
            'featured_image'        => __( 'Job Banner Image', 'royal-recruitpress' ),
            'set_featured_image'    => __( 'Set job banner image', 'royal-recruitpress' ),
            'remove_featured_image' => __( 'Remove job banner image', 'royal-recruitpress' ),
            'use_featured_image'    => __( 'Use as job banner image', 'royal-recruitpress' ),
            'insert_into_item'      => __( 'Insert into job', 'royal-recruitpress' ),
            'uploaded_to_this_item' => __( 'Uploaded to this job', 'royal-recruitpress' ),
            'items_list'            => __( 'Job posts list', 'royal-recruitpress' ),
            'items_list_navigation' => __( 'Job posts list navigation', 'royal-recruitpress' ),
            'filter_items_list'     => __( 'Filter job posts list', 'royal-recruitpress' ),
        );

        $args = array(
            'label'                 => __( 'Job Post', 'royal-recruitpress' ),
            'description'           => __( 'Job posts for the recruitment board.', 'royal-recruitpress' ),
            'labels'                => $labels,
            'supports'              => array( 'title', 'editor', 'author', 'thumbnail', 'custom-fields', 'revisions' ),
            'taxonomies'            => array(),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => 'royal-recruitpress', 
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-id-alt',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => 'jobs',
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'rewrite'               => array( 'slug' => 'job' ),
        );
        register_post_type( 'royal_job_post', $args );
    }

    // --- Job Meta Box Logic ---

    /**
     * Registers the meta box with WordPress.
     */
    public function add_job_post_meta_box() {
        add_meta_box(
            'rrp_job_expiry_date',
            __( 'Job Expiry Date', 'royal-recruitpress' ),
            [ $this, 'render_meta_box_content' ],
            'royal_job_post',
            'side', 
            'default'
        );
    }

    /**
     * Renders the meta box content.
     */
    public function render_meta_box_content( $post ) {
        wp_nonce_field( 'rrp_save_job_meta', 'rrp_job_meta_nonce' );

        $expiry_date = get_post_meta( $post->ID, $this->meta_key, true );
        
        ?>
        <p>
            <label for="rrp_job_expiry_date"><strong><?php esc_html_e( 'Application Deadline:', 'royal-recruitpress' ); ?></strong></label>
            <input 
                type="date" 
                id="rrp_job_expiry_date" 
                name="rrp_job_expiry_date" 
                value="<?php echo esc_attr( $expiry_date ); ?>" 
                class="widefat"
                placeholder="YYYY-MM-DD"
            />
            <p class="description">
                <?php esc_html_e( 'The job post will be considered expired after this date.', 'royal-recruitpress' ); ?>
            </p>
        </p>
        <?php
    }

    /**
     * Saves the meta box data when the post is saved.
     * @param int $post_id The ID of the post being saved.
     */
    public function save_job_post_meta( $post_id ) {
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return $post_id;
        }
        if ( wp_is_post_revision( $post_id ) ) {
            return $post_id;
        }
        
        if ( ! isset( $_POST['rrp_job_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rrp_job_meta_nonce'] ), 'rrp_save_job_meta' ) ) {
            return $post_id;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }

        if ( 'royal_job_post' !== get_post_type( $post_id ) ) {
            return $post_id;
        }

        if ( isset( $_POST['rrp_job_expiry_date'] ) ) {
            $new_date = sanitize_text_field( $_POST['rrp_job_expiry_date'] );

            if ( preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_date) ) {
                update_post_meta( $post_id, $this->meta_key, $new_date );
            } elseif ( empty( $new_date ) ) {
                delete_post_meta( $post_id, $this->meta_key );
            }
        }

        return $post_id;
    }
}