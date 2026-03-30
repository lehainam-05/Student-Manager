<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class STM_Post_Type {
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => __( 'Sinh viên', 'student-manager' ),
            'singular_name'         => __( 'Sinh viên', 'student-manager' ),
            'menu_name'             => __( 'Sinh viên', 'student-manager' ),
            'name_admin_bar'        => __( 'Sinh viên', 'student-manager' ),
            'add_new'               => __( 'Thêm mới', 'student-manager' ),
            'add_new_item'          => __( 'Thêm sinh viên mới', 'student-manager' ),
            'new_item'              => __( 'Sinh viên mới', 'student-manager' ),
            'edit_item'             => __( 'Chỉnh sửa sinh viên', 'student-manager' ),
            'view_item'             => __( 'Xem sinh viên', 'student-manager' ),
            'all_items'             => __( 'Tất cả sinh viên', 'student-manager' ),
            'search_items'          => __( 'Tìm sinh viên', 'student-manager' ),
            'not_found'             => __( 'Không tìm thấy sinh viên nào.', 'student-manager' ),
            'not_found_in_trash'    => __( 'Không có sinh viên nào trong thùng rác.', 'student-manager' ),
            'featured_image'        => __( 'Ảnh đại diện', 'student-manager' ),
            'set_featured_image'    => __( 'Đặt ảnh đại diện', 'student-manager' ),
            'remove_featured_image' => __( 'Xóa ảnh đại diện', 'student-manager' ),
            'use_featured_image'    => __( 'Dùng làm ảnh đại diện', 'student-manager' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'has_archive'        => false,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-welcome-learn-more',
            'supports'           => array( 'title', 'editor' ),
            'rewrite'            => array( 'slug' => 'sinh-vien' ),
            'publicly_queryable' => true,
        );

        register_post_type( 'student', $args );
    }
}
