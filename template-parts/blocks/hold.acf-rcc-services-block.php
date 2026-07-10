<div class="my-custom-block">
    <h2><?php echo esc_html(get_the_title()); ?></h2>
    <div class="content">
        <?php
        // Display post content or excerpt
        if (has_excerpt()) {
            echo wp_kses_post(get_the_excerpt());
        } else {
            echo wp_kses_post(get_the_content());
        }
        ?>
    </div>
    <div class="custom-field">
        <?php echo esc_html(get_field('custom_url')); ?>
    </div>
</div>