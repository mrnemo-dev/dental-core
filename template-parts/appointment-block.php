<?php
$title = carbon_get_post_meta(get_the_ID(), 'crb_appointment_title');
$text  = carbon_get_post_meta(get_the_ID(), 'crb_appointment_text');
$bg_id = carbon_get_post_meta(get_the_ID(), 'crb_appointment_bg');
$bg_url = $bg_id ? wp_get_attachment_image_url($bg_id, 'full') : '';
$policy_url = carbon_get_post_meta(get_the_ID(), 'crb_appointment_policy_url') ?: '/privacy-policy/';
?>

<section id="appointment" class="appointment">
    <?php if ($bg_url) : ?>
        <div class="appointment__bg" style="background-image: url('<?php echo esc_url($bg_url); ?>')"></div>
    <?php endif; ?>
    <div class="appointment__overlay"></div>

    <div class="appointment__container">
        <div class="appointment__content">
            <?php if ($title) : ?>
                <h2 class="appointment__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <p class="appointment__text"><?php echo esc_html($text); ?></p>
            <?php endif; ?>
        </div>

        <form class="appointment__form" id="appointmentForm">
            <?php wp_nonce_field('dental_appointment_nonce', 'nonce'); ?>

            <div class="appointment__row">
                <div class="appointment__field">
                    <label>Ваше имя: <span class="required">*</span></label>
                    <input type="text" name="name" required placeholder="Иван Иванов">
                </div>
                <div class="appointment__field">
                    <label>Телефон: <span class="required">*</span></label>
                    <input type="tel" name="phone" required placeholder="+7 (999) 123-45-67">
                </div>
            </div>

            <div class="appointment__row">
                <div class="appointment__field">
                    <label>E-mail:</label>
                    <input type="email" name="email" placeholder="example@mail.ru">
                </div>
                <div class="appointment__field">
                    <label>Услуга:</label>
                    <input type="text" name="service" placeholder="Например, имплантация">
                </div>
            </div>

            <div class="appointment__field appointment__field--full">
                <label>Комментарий:</label>
                <textarea name="comment" rows="3" placeholder="Удобное время, вопросы..."></textarea>
            </div>

            <div class="appointment__consent">
                <label class="checkbox">
                    <input type="checkbox" name="consent" required>
                    <span class="checkbox__mark"></span>
                    <span>Я согласен на <a href="<?php echo esc_url($policy_url); ?>" target="_blank">обработку персональных данных</a>. <a href="<?php echo esc_url($policy_url); ?>" target="_blank">Политика обработки персональных данных</a></span>
                </label>
            </div>

            <button type="submit" class="appointment__submit">Отправить</button>
            <div class="appointment__message"></div>
        </form>
    </div>
</section>