<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'wordpress' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'root' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '/EvWTyj..S^y`H2n+gLC$MZcKI3Pq0U~rZ{j rwDM3q!qqPY?ihqg29l&5Xebl&6' );
define( 'SECURE_AUTH_KEY',  'wAos^ {OfT]|3DpEUp;iXeZ.[xdl jqEM(=atRg|QJw9:MkFsLr+0R:ORQHf+|P ' );
define( 'LOGGED_IN_KEY',    'JWU!&}*))4Cgex%ntFtj$r~fIbBVz^GXzLH5}P9{T)X4F1~Ia!yBrcGxsb.^2l1U' );
define( 'NONCE_KEY',        '<{B0%uh3Ar468,nQ#6`=%n*@ Qf9VItF$W|/HgSeai5x/ROn]a,L7X$0VpI;<Po3' );
define( 'AUTH_SALT',        '`ECuPC>i+VM.<ap ;~E^)Wk131w?CKQF>Og$0:QW_Rj>bHJb/@q`Z1H~o_&ol;IJ' );
define( 'SECURE_AUTH_SALT', 'yj&p[QP`B,nhid:dmxQ/OJ[$H!Ad6xBk1Ex790h4-+^A8<27gA^rCjd^z{22R&`g' );
define( 'LOGGED_IN_SALT',   '~_gD3LC2J4q_cs7NuMg&O2W89P%33`((n8+cd^~ytq6+&MUrh9vjIjRp+wis-PIA' );
define( 'NONCE_SALT',       'f3y:`0T~E:tCXI4QyANU8cDC(T.Ch<~LR._SFNDKBHH$7V^wPIZ`06yf&[@R&&Oc' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
