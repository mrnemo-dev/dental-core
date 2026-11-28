<?php
$policy_url = carbon_get_theme_option('crb_appointment_policy_url') ?: '/privacy-policy/';
?>

<div class="appointment-modal" id="appointmentModal">
    <div class="appointment-modal__overlay"></div>
    <div class="appointment-modal__content">
        <button class="appointment-modal__close" aria-label="Закрыть">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>

        <h2 class="appointment-modal__title">Оставить заявку на запись</h2>
        <p class="appointment-modal__text">Наши администраторы ответят на ваши вопросы по услуге и подберут удобное время для записи.</p>

        <form class="appointment-modal__form" id="appointmentModalForm">
            <?php wp_nonce_field('dental_appointment_nonce', 'nonce'); ?>

            <div class="appointment-modal__row">
                <div class="appointment-modal__field">
                    <label>Ваше имя: <span class="required">*</span></label>
                    <input type="text" name="name" required>
                </div>
                <div class="appointment-modal__field">
                    <label>Телефон: <span class="required">*</span></label>
                    <input type="tel" name="phone" required>
                </div>
            </div>

            <div class="appointment-modal__row">
                <div class="appointment-modal__field">
                    <label>E-mail:</label>
                    <input type="email" name="email">
                </div>
                <div class="appointment-modal__field">
                    <label>Услуга:</label>
                    <input type="text" name="service">
                </div>
            </div>

            <div class="appointment-modal__field appointment-modal__field--full">
                <label>Комментарий:</label>
                <textarea name="comment" rows="3"></textarea>
            </div>

            <div class="appointment-modal__consent">
                <label class="checkbox">
                    <input type="checkbox" name="consent" required>
                    <span class="checkbox__mark"></span>
                    <span>Я согласен на <a href="<?php echo esc_url($policy_url); ?>" target="_blank">обработку персональных данных</a>. <a href="<?php echo esc_url($policy_url); ?>" target="_blank">Политика обработки персональных данных</a></span>
                </label>
            </div>

            <button type="submit" class="appointment-modal__submit">Отправить</button>
            <div class="appointment-modal__message"></div>
        </form>
    </div>
</div>