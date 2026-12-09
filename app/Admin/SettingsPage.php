<?php
/**
 * Settings page
 *
 * @package NS_Category_Widget
 */

namespace NSCW\Admin;

use Nilambar\Optioner\Optioner;
use NSCW\Core\Option;

/**
 * Settings page class.
 *
 * @since 4.0.0
 */
class SettingsPage {

	/**
	 * Register.
	 *
	 * @since 4.0.0
	 */
	public function register() {
		add_action( 'optioner_admin_init', array( $this, 'register_plugin_options' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'load_assets' ) );
		add_action( 'wp_ajax_nscw_nsbl_get_posts', array( $this, 'get_posts_ajax_callback' ) );
	}

	/**
	 * Register options.
	 *
	 * @since 4.0.0
	 */
	public function register_plugin_options() {
		$obj = new Optioner();

		$obj->set_page(
			array(
				'page_title'    => esc_html__( 'NS Category Widget', 'ns-category-widget' ),
				/* translators: %s: Version. */
				'page_subtitle' => sprintf( esc_html__( 'Version: %s', 'ns-category-widget' ), NS_CATEGORY_WIDGET_VERSION ),
				'menu_title'    => esc_html__( 'NS Category Widget', 'ns-category-widget' ),
				'capability'    => 'manage_options',
				'menu_slug'     => 'ns-category-widget',
				'option_slug'   => 'nscw_plugin_options',
			)
		);

		$obj->set_quick_links(
			array(
				array(
					'text' => esc_html__( 'Plugin Page', 'ns-category-widget' ),
					'url'  => 'https://www.nilambar.net/2013/12/ns-category-widget-wordpress-plugin.html',
					'type' => 'primary',
				),
				array(
					'text' => esc_html__( 'Get Support', 'ns-category-widget' ),
					'url'  => 'https://wordpress.org/support/plugin/ns-category-widget/#new-post',
					'type' => 'secondary',
				),
			)
		);

		// Tab: nscw_settings_tab.
		$obj->add_tab(
			array(
				'id'    => 'nscw_settings_tab',
				'title' => esc_html__( 'Settings', 'ns-category-widget' ),
			)
		);

		// Field: nscw_field_enable_ns_category_widget.
		$obj->add_field(
			'nscw_settings_tab',
			array(
				'id'      => 'nscw_field_enable_ns_category_widget',
				'type'    => 'toggle',
				'title'   => esc_html__( 'Enable NS Category Widget', 'ns-category-widget' ),
				'default' => Option::defaults( 'nscw_field_enable_ns_category_widget' ),
			)
		);

		// Field: nscw_field_enable_tree_script.
		$obj->add_field(
			'nscw_settings_tab',
			array(
				'id'      => 'nscw_field_enable_tree_script',
				'type'    => 'toggle',
				'title'   => esc_html__( 'Enable Tree Script', 'ns-category-widget' ),
				'default' => Option::defaults( 'nscw_field_enable_tree_script' ),
			)
		);

		// Field: nscw_field_enable_tree_style.
		$obj->add_field(
			'nscw_settings_tab',
			array(
				'id'      => 'nscw_field_enable_tree_style',
				'type'    => 'toggle',
				'title'   => esc_html__( 'Enable Tree Style', 'ns-category-widget' ),
				'default' => Option::defaults( 'nscw_field_enable_tree_style' ),
			)
		);

		// Sidebar.
		$obj->set_sidebar(
			array(
				'render_callback' => array( $this, 'render_sidebar' ),
			)
		);

		// Run now.
		$obj->run();
	}

	/**
	 * Render sidebar.
	 *
	 * @since 4.0.0
	 *
	 * @param Optioner $obj Instance of Optioner.
	 */
	public function render_sidebar( $obj ) {
		$obj->render_sidebar_box(
			array(
				'title'   => esc_html__( 'Help & Support', 'ns-category-widget' ),
				'icon'    => 'dashicons-editor-help',
				'content' => '<h4>' . esc_html__( 'Questions, bugs or great ideas?', 'ns-category-widget' ) . '</h4>
				<p><a href="https://wordpress.org/support/plugin/ns-category-widget/#new-post" target="_blank">' . esc_html__( 'Visit our plugin support page', 'ns-category-widget' ) . '</a></p>
				<h4>' . esc_html__( 'Wanna help make this plugin better?', 'ns-category-widget' ) . '</h4>
				<p><a href="https://wordpress.org/support/plugin/ns-category-widget/reviews/#new-post" target="_blank">' .
				/* translators: %s: WordPress.org */
				sprintf( esc_html__( 'Review and rate this plugin on %s', 'ns-category-widget' ), 'WordPress.org' ) . '</a></p>',
			),
			$obj
		);

		$obj->render_sidebar_box(
			array(
				'title'   => esc_html__( 'Recommended Plugins', 'ns-category-widget' ),
				'content' => '<ul>
												<li><a href="https://wordpress.org/plugins/ns-featured-posts/" target="_blank">NS Featured Posts</a></li>
												<li><a href="https://wordpress.org/plugins/ns-category-widget/" target="_blank">NS Category Widget</a></li>
												<li><a href="https://wordpress.org/plugins/admin-customizer/" target="_blank">Admin Customizer</a></li>
												<li><a href="https://wordpress.org/plugins/date-today-nepali/" target="_blank">Date Today Nepali</a></li>
											</ul>',
			),
			$obj
		);

		$obj->render_sidebar_box(
			array(
				'title'   => esc_html__( 'Recent Blog Posts', 'ns-category-widget' ),
				'content' => '<div class="ns-blog-list"></div>',
			),
			$obj
		);
	}

	/**
	 * Load settings assets.
	 *
	 * @since 4.0.0
	 *
	 * @param string $hook Hook name.
	 */
	public function load_assets( $hook ) {
		if ( 'settings_page_ns-category-widget' !== $hook ) {
			return;
		}

		wp_enqueue_script( 'ns-category-widget-settings', NS_CATEGORY_WIDGET_URL . '/build/blog-posts.js', array(), NS_CATEGORY_WIDGET_VERSION, true );

		wp_localize_script(
			'ns-category-widget-settings',
			'nscwBlogPostsData',
			array(
				'loading_text' => __( 'Loading...', 'ns-category-widget' ),
			)
		);
	}

	/**
	 * AJAX callback for feed items.
	 *
	 * @since 4.0.0
	 */
	public function get_posts_ajax_callback() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		$output = array();

		$posts = $this->get_blog_feed_items();

		if ( ! empty( $posts ) ) {
			$output = $posts;
		}

		if ( ! empty( $output ) ) {
			wp_send_json_success( $output, 200 );
		} else {
			wp_send_json_error( $output, 404 );
		}
	}

	/**
	 * Returns blog feed items.
	 *
	 * @since 1.0.0
	 *
	 * @return array Feed items.
	 */
	private function get_blog_feed_items() {
		$output = array();

		$rss = fetch_feed( 'https://www.nilambar.net/category/wordpress/feed' );

		$maxitems = 0;

		$rss_items = array();

		if ( ! is_wp_error( $rss ) ) {
			$maxitems  = $rss->get_item_quantity( 5 );
			$rss_items = $rss->get_items( 0, $maxitems );
		}

		if ( ! empty( $rss_items ) ) {
			foreach ( $rss_items as $item ) {
				$feed_item = array();

				$feed_item['title'] = wp_strip_all_tags( $item->get_title() );
				$feed_item['url']   = esc_url_raw( $item->get_permalink() );

				$output[] = $feed_item;
			}
		}

		return $output;
	}
}
