<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class STM_Meta_Boxes {
    private $majors = array(
        'cntt'      => 'CNTT',
        'kinh_te'   => 'Kinh tế',
        'marketing' => 'Marketing',
    );

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
        add_action( 'save_post_student', array( $this, 'save_meta_boxes' ) );
    }

    public function register_meta_boxes() {
        add_meta_box(
            'stm_student_details',
            __( 'Thông tin sinh viên', 'student-manager' ),
            array( $this, 'render_meta_box' ),
            'student',
            'normal',
            'default'
        );
    }

    public function render_meta_box( $post ) {
        wp_nonce_field( 'stm_save_student_details', 'stm_student_nonce' );

        $student_id = get_post_meta( $post->ID, '_stm_student_id', true );
        $major      = get_post_meta( $post->ID, '_stm_major', true );
        $birth_date = get_post_meta( $post->ID, '_stm_birth_date', true );
        ?>
        <table class="form-table" role="presentation">
            <tbody>
                <tr>
                    <th scope="row">
                        <label for="stm_student_id"><?php esc_html_e( 'Mã số sinh viên (MSSV)', 'student-manager' ); ?></label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="stm_student_id"
                            name="stm_student_id"
                            class="regular-text"
                            value="<?php echo esc_attr( $student_id ); ?>"
                            placeholder="VD: SV001"
                        />
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_major"><?php esc_html_e( 'Lớp/Chuyên ngành', 'student-manager' ); ?></label>
                    </th>
                    <td>
                        <select id="stm_major" name="stm_major">
                            <option value=""><?php esc_html_e( '-- Chọn chuyên ngành --', 'student-manager' ); ?></option>
                            <?php foreach ( $this->majors as $value => $label ) : ?>
                                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $major, $value ); ?>>
                                    <?php echo esc_html( $label ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="stm_birth_date"><?php esc_html_e( 'Ngày sinh', 'student-manager' ); ?></label>
                    </th>
                    <td>
                        <input
                            type="date"
                            id="stm_birth_date"
                            name="stm_birth_date"
                            value="<?php echo esc_attr( $birth_date ); ?>"
                        />
                    </td>
                </tr>
            </tbody>
        </table>
        <?php
    }

    public function save_meta_boxes( $post_id ) {
        if ( ! isset( $_POST['stm_student_nonce'] ) ) {
            return;
        }

        $nonce = sanitize_text_field( wp_unslash( $_POST['stm_student_nonce'] ) );

        if ( ! wp_verify_nonce( $nonce, 'stm_save_student_details' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $student_id = isset( $_POST['stm_student_id'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_student_id'] ) ) : '';
        $major      = isset( $_POST['stm_major'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_major'] ) ) : '';
        $birth_date = isset( $_POST['stm_birth_date'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_birth_date'] ) ) : '';

        if ( '' !== $major && ! array_key_exists( $major, $this->majors ) ) {
            $major = '';
        }

        if ( '' !== $birth_date ) {
            $date = DateTime::createFromFormat( 'Y-m-d', $birth_date );
            if ( ! $date || $date->format( 'Y-m-d' ) !== $birth_date ) {
                $birth_date = '';
            }
        }

        update_post_meta( $post_id, '_stm_student_id', $student_id );
        update_post_meta( $post_id, '_stm_major', $major );
        update_post_meta( $post_id, '_stm_birth_date', $birth_date );
    }
}
