<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class STM_Shortcode {
    private $majors = array(
        'cntt'      => 'CNTT',
        'kinh_te'   => 'Kinh tế',
        'marketing' => 'Marketing',
    );

    public function __construct() {
        add_shortcode( 'danh_sach_sinh_vien', array( $this, 'render_student_list' ) );
    }

    private function format_birth_date( $birth_date ) {
        if ( empty( $birth_date ) ) {
            return '';
        }

        $date = DateTime::createFromFormat( 'Y-m-d', $birth_date );
        if ( ! $date ) {
            return $birth_date;
        }

        return $date->format( 'd/m/Y' );
    }

    public function render_student_list() {
        wp_enqueue_style( 'student-manager-style' );

        $query = new WP_Query(
            array(
                'post_type'      => 'student',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'orderby'        => 'title',
                'order'          => 'ASC',
            )
        );

        ob_start();

        if ( ! $query->have_posts() ) {
            echo '<p>' . esc_html__( 'Chưa có sinh viên nào.', 'student-manager' ) . '</p>';
            return ob_get_clean();
        }
        ?>
        <div class="stm-table-wrapper">
            <table class="stm-student-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'STT', 'student-manager' ); ?></th>
                        <th><?php esc_html_e( 'MSSV', 'student-manager' ); ?></th>
                        <th><?php esc_html_e( 'Họ tên', 'student-manager' ); ?></th>
                        <th><?php esc_html_e( 'Lớp', 'student-manager' ); ?></th>
                        <th><?php esc_html_e( 'Ngày sinh', 'student-manager' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index = 1;
                    while ( $query->have_posts() ) :
                        $query->the_post();
                        $post_id    = get_the_ID();
                        $student_id = get_post_meta( $post_id, '_stm_student_id', true );
                        $major      = get_post_meta( $post_id, '_stm_major', true );
                        $birth_date = get_post_meta( $post_id, '_stm_birth_date', true );
                        ?>
                        <tr>
                            <td><?php echo esc_html( $index ); ?></td>
                            <td><?php echo esc_html( $student_id ); ?></td>
                            <td><?php echo esc_html( get_the_title() ); ?></td>
                            <td><?php echo esc_html( isset( $this->majors[ $major ] ) ? $this->majors[ $major ] : '' ); ?></td>
                            <td><?php echo esc_html( $this->format_birth_date( $birth_date ) ); ?></td>
                        </tr>
                        <?php
                        $index++;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </tbody>
            </table>
        </div>
        <?php

        return ob_get_clean();
    }
}
