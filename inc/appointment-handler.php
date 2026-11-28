<?php
/**
 * Обработчик формы записи + отправка в Telegram
 */

add_action('wp_enqueue_scripts', 'dental_appointment_localize');
function dental_appointment_localize() {
    wp_localize_script('dental-appointment', 'dentalAppointment', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('dental_appointment_nonce'),
        'metrikaId'  => 0,  // ← замени на свой ID Метрики, если хочешь явно (например 12345678)
    ]);
}

add_action('wp_head', 'dental_metrika_id_script', 1);
function dental_metrika_id_script() {
    // Если метрика подключена через плагин — можно не задавать (ym найдёт счётчик).
    // Если вручную — замени 0 на свой ID счётчика.
    $metrika_id = 0; // ← свой ID, если хочешь явно
    if ( $metrika_id ) {
        echo '<script>window.dentalMetrikaId = ' . (int) $metrika_id . ';</script>' . "\n";
    }
}
/**
 * Валидация телефона (РФ + РБ) на сервере.
 *
 * Синхронизирована с клиентской маской phone-mask.js:
 *   - РФ: 11 цифр, начинается с 7 или 8 (мобильные и городские)
 *   - РБ: 12 цифр, 375 + код мобильного оператора (25, 29, 33, 44) + 7 цифр
 *
 * Возвращает true, если номер полный и корректный.
 * Клиентская проверка — это удобство, серверная — защита:
 * маску можно обойти через DevTools / curl, эту проверку — нет.
 */
function dental_validate_phone( $phone ) {
    $digits = preg_replace( '/\D/', '', $phone );

    // РФ: 11 цифр, начинается с 7 или 8
    if ( preg_match( '/^[78]\d{10}$/', $digits ) ) {
        return true;
    }
    // РБ: 375 + код мобильного оператора (25, 29, 33, 44) + 7 цифр
    if ( preg_match( '/^375(25|29|33|44)\d{7}$/', $digits ) ) {
        return true;
    }
    return false;
}

add_action('wp_ajax_dental_send_appointment', 'dental_handle_appointment');
add_action('wp_ajax_nopriv_dental_send_appointment', 'dental_handle_appointment');

function dental_handle_appointment() {
    // 1. Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'dental_appointment_nonce')) {
        wp_send_json_error(['message' => 'Ошибка безопасности']);
    }

    // 2. Санитизация
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $service = sanitize_text_field($_POST['service'] ?? '');
    $comment = sanitize_textarea_field($_POST['comment'] ?? '');
    $consent = isset($_POST['consent']) ? 'Да' : 'Нет';

    // 3. Валидация
    if (empty($name) || empty($phone)) {
        wp_send_json_error(['message' => 'Заполните имя и телефон']);
    }
    if (!dental_validate_phone($phone)) {
        wp_send_json_error([
            'message' => 'Проверьте номер телефона. Поддерживаются мобильные номера РФ (+7 XXX XXX-XX-XX) и Беларуси (+375 XX XXX-XX-XX).'
        ]);
    }
    if ($consent !== 'Да') {
        wp_send_json_error(['message' => 'Необходимо согласие на обработку ПД']);
    }

    // 4. Токены
    $bot_token = defined('TELEGRAM_BOT_TOKEN') ? TELEGRAM_BOT_TOKEN : '';
    $chat_id   = defined('TELEGRAM_CHAT_ID')   ? TELEGRAM_CHAT_ID   : '';

    if (empty($bot_token) || empty($chat_id)) {
        wp_send_json_error(['message' => 'Ошибка: не задан токен или ID чата']);
    }

    // 5. Формируем сообщение (HTML — чтобы символы в имени не ломали запрос)
    $message  = "🦷 <b>Новая заявка на запись</b>\n\n";
    $message .= "👤 <b>Имя:</b> " . htmlspecialchars($name) . "\n";
    $message .= "📞 <b>Телефон:</b> " . htmlspecialchars($phone) . "\n";
    if ($email)   $message .= "📧 <b>Email:</b> " . htmlspecialchars($email) . "\n";
    if ($service) $message .= "🏥 <b>Услуга:</b> " . htmlspecialchars($service) . "\n";
    if ($comment) $message .= "💬 <b>Комментарий:</b> " . htmlspecialchars($comment) . "\n";
    $message .= "✅ <b>Согласие на ПД:</b> {$consent}\n";
    $message .= "🕐 <b>Время:</b> " . current_time('d.m.Y H:i');

    // 6. Отправка в Telegram
    $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
    $response = wp_remote_post($url, [
        'body' => [
            'chat_id'    => $chat_id,
            'text'       => $message,
            'parse_mode' => 'HTML',
        ],
        'timeout' => 15,
    ]);

    // 7. Честная проверка результата
    if (is_wp_error($response)) {
        wp_send_json_error(['message' => 'Ошибка сети: ' . $response->get_error_message()]);
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (empty($body['ok'])) {
        $error_desc = $body['description'] ?? 'Неизвестная ошибка Telegram';
        wp_send_json_error(['message' => 'Telegram вернул ошибку: ' . $error_desc]);
    }

    // 8. Только если всё реально прошло успешно
    wp_send_json_success(['message' => 'Заявка отправлена! Мы перезвоним в течение 10 минут.']);
}